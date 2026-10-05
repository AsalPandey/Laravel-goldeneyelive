<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\NoticeController;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadTransactionSafety;
use Closure;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('ge0r33')]
class Ge0r33CompleteBeginBoundaryTest extends TestCase
{
    use RefreshDatabase;

    private string $root;

    private NoticeController $noticeController;

    /** @return list<string> */
    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function beforeRefreshingDatabase(): void
    {
        RefreshDatabaseState::$migrated = false;
    }

    protected function afterRefreshingDatabase(): void
    {
        $manager = new DatabaseTransactionsManager;
        $this->app->instance('db.transactions', $manager);
        DB::connection()->setTransactionManager($manager);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->root = storage_path('framework/testing/ge0r33-').bin2hex(random_bytes(8));
        File::makeDirectory($this->root.'/site/img', 0755, true);
        $this->app->usePublicPath($this->root);
        $this->noticeController = new NoticeController;
        $this->app->instance(NoticeController::class, $this->noticeController);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->root);
        RefreshDatabaseState::$migrated = false;
        parent::tearDown();
    }

    private function image(): UploadedFile
    {
        $path = $this->root.'/source-'.bin2hex(random_bytes(8)).'.png';
        File::put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));

        return new UploadedFile($path, 'boundary.png', 'image/png', null, true);
    }

    /** @return list<string> */
    private function files(): array
    {
        return array_map(fn (\SplFileInfo $file): string => $file->getPathname(), File::allFiles(public_path('site/img')));
    }

    private function assertIdle(): void
    {
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
    }

    private function caught(Closure $operation): ?\Throwable
    {
        try {
            $operation();
        } catch (\Throwable $exception) {
            return $exception;
        }

        return null;
    }

    private function uploadedPath(): string
    {
        $files = $this->files();
        $this->assertCount(1, $files);

        return str_replace('\\', '/', substr($files[0], strlen(public_path()) + 1));
    }

    private function updateNotice(Notice $notice): void
    {
        $this->put(route('admin.notices.update', $notice), [
            'title' => 'Persistence must not run', 'status' => 'active', 'image' => $this->image(),
        ]);
    }

    private function assertOwnershipRetired(): void
    {
        $this->assertSame([], (new \ReflectionProperty(NoticeController::class, 'ownedUploads'))->getValue($this->noticeController));
    }

    /** @return array<string, array{string}> */
    public static function rootModes(): array
    {
        return [
            'throw' => ['throw'], 'autocommit' => ['autocommit'], 'native-open' => ['native-open'],
            'native-commit' => ['native-commit'], 'native-rollback' => ['native-rollback'],
            'laravel-commit' => ['laravel-commit'], 'revert' => ['revert'],
        ];
    }

    #[DataProvider('rootModes')]
    public function test_notice_pre_start_failure_retains_upload_and_exact_primary(string $mode): void
    {
        $notice = Notice::factory()->create(['title' => 'Before', 'image' => null, 'display_version' => 1]);
        $connection = DB::connection();
        $dispatcher = $connection->getEventDispatcher();
        $primary = new \LogicException('Exact pre-start '.$mode);
        $path = null;
        $armed = true;
        $beginnings = 0;
        app('events')->listen(TransactionBeginning::class, function () use (&$beginnings): void {
            $beginnings++;
        });
        $connection->beforeStartingTransaction(function (Connection $received) use ($notice, $mode, $primary, &$path, &$armed): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $this->assertSame(DB::connection(), $received);
            $this->assertSame(0, $received->transactionLevel());
            $this->assertFalse($received->getPdo()->inTransaction());
            $path = $this->uploadedPath();
            if (str_starts_with($mode, 'native')) {
                $received->getPdo()->beginTransaction();
            } elseif ($mode === 'laravel-commit') {
                $received->beginTransaction();
            }
            if ($mode !== 'throw') {
                $notice->update(['title' => 'Pre-start reference', 'image' => $path, 'display_version' => 2]);
            }
            if ($mode === 'native-commit') {
                $received->getPdo()->commit();
            } elseif ($mode === 'native-rollback') {
                $received->getPdo()->rollBack();
            } elseif ($mode === 'laravel-commit') {
                $received->commit();
            } elseif ($mode === 'revert') {
                $notice->update(['title' => 'Before', 'image' => null, 'display_version' => 1]);
            }
            throw $primary;
        });
        Log::spy();
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertOwnershipRetired();
        $this->assertNotNull($path);
        $this->assertFileExists(public_path($path));
        $this->assertSame($dispatcher, $connection->getEventDispatcher());
        $this->assertSame($mode === 'laravel-commit' ? 1 : 0, $beginnings);
        $this->assertSame(0, $connection->transactionLevel());
        if ($mode === 'native-open') {
            $this->assertTrue($connection->getPdo()->inTransaction());
            $connection->getPdo()->commit();
        }
        $durable = in_array($mode, ['autocommit', 'native-open', 'native-commit', 'laravel-commit'], true);
        $this->assertSame($durable ? 'Pre-start reference' : 'Before', $notice->fresh()->title);
        $this->assertSame($durable ? $path : null, $notice->fresh()->image);
        $this->assertSame($durable ? 2 : 1, $notice->fresh()->display_version);
        $this->assertFileExists(public_path($path));
        $this->assertIdle();
        Log::shouldHaveReceived('warning')->once();
    }

    /** @return array<string, array{bool, bool, bool}> */
    public static function outerModes(): array
    {
        return [
            'write-commit' => [true, true, false], 'write-rollback' => [true, false, false],
            'throw-commit' => [false, true, false], 'throw-rollback' => [false, false, false],
            'uncertain-commit' => [true, true, true], 'uncertain-rollback' => [true, false, true],
        ];
    }

    #[DataProvider('outerModes')]
    public function test_caller_outer_root_owns_pre_start_reference(bool $write, bool $commit, bool $uncertain): void
    {
        $notice = Notice::factory()->create(['title' => 'Before', 'image' => null, 'display_version' => 1]);
        DB::beginTransaction();
        $safety = app(UploadTransactionSafety::class);
        $root = $safety->root(DB::connection());
        if ($uncertain) {
            $safety->uncertain($root);
        }
        $primary = new \LogicException('Outer pre-start primary');
        $path = null;
        DB::connection()->beforeStartingTransaction(function () use ($notice, $write, $primary, &$path): void {
            $this->assertSame(1, DB::transactionLevel());
            $this->assertTrue(DB::connection()->getPdo()->inTransaction());
            $path = $this->uploadedPath();
            if ($write) {
                $notice->update(['title' => 'Outer reference', 'image' => $path, 'display_version' => 2]);
            }
            throw $primary;
        });
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertOwnershipRetired();
        $this->assertFileExists(public_path($path));
        $this->assertSame(1, DB::transactionLevel());
        $this->assertSame($root, $safety->root(DB::connection()));
        $this->assertTrue($safety->mustRetain($root));
        if ($commit) {
            DB::commit();
        } else {
            DB::rollBack();
        }
        $this->assertSame($write && $commit ? $path : null, $notice->fresh()->image);
        $this->assertSame($write && $commit ? 2 : 1, $notice->fresh()->display_version);
        $this->assertFileExists(public_path($path));
        $this->assertIdle();
    }

    /** @return array<string, array{string}> */
    public static function handoffModes(): array
    {
        return ['listener' => ['listener'], 'persistence' => ['persistence'], 'commit' => ['commit']];
    }

    #[DataProvider('handoffModes')]
    public function test_durable_pre_start_write_is_not_cleared_by_later_positive_rollback(string $mode): void
    {
        $notice = Notice::factory()->create(['title' => 'Before', 'image' => null, 'display_version' => 1]);
        $path = null;
        $primary = new \LogicException('Handoff '.$mode);
        DB::connection()->beforeStartingTransaction(function () use ($notice, &$path): void {
            $path = $this->uploadedPath();
            $notice->update(['title' => 'Durable pre-start', 'image' => $path, 'display_version' => 2]);
        });
        if ($mode === 'listener') {
            app('events')->listen(TransactionBeginning::class, fn () => throw $primary);
        } elseif ($mode === 'persistence') {
            Notice::updating(function (Notice $updating) use ($primary): void {
                if ($updating->title === 'Persistence must not run') {
                    throw $primary;
                }
            });
        } else {
            app('events')->listen(TransactionCommitting::class, fn () => throw $primary);
        }
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertOwnershipRetired();
        $this->assertSame('Durable pre-start', $notice->fresh()->title);
        $this->assertSame(2, $notice->fresh()->display_version);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertFileExists(public_path($path));
        $this->assertIdle();
    }

    /** @return array<string, array{string, bool}> */
    public static function callers(): array
    {
        return [
            'course-autocommit' => ['course', false], 'course-outer' => ['course', true],
            'testimonial-autocommit' => ['testimonial', false], 'testimonial-outer' => ['testimonial', true],
            'branding-autocommit' => ['branding', false], 'branding-outer' => ['branding', true],
        ];
    }

    #[DataProvider('callers')]
    public function test_other_authenticated_callers_retain_pre_start_references(string $caller, bool $outer): void
    {
        $course = Course::factory()->create(['name' => 'Boundary Course', 'slug' => 'boundary-course', 'instructor' => 'Boundary Teacher', 'category_id' => CourseCategory::factory()->create()->id]);
        $testimonial = Testimonial::factory()->create();
        if ($caller === 'branding') {
            SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '', 'type' => 'image']);
        }
        if ($outer) {
            DB::beginTransaction();
        }
        $primary = new \LogicException('Cross caller '.$caller);
        $path = null;
        $armed = true;
        DB::connection()->beforeStartingTransaction(function () use ($caller, $course, $testimonial, $primary, &$path, &$armed): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->uploadedPath();
            if ($caller === 'course') {
                $course->update(['photo' => $path]);
            } elseif ($caller === 'testimonial') {
                $testimonial->update(['photo' => $path]);
            } else {
                SiteSetting::where('key', 'about_image')->update(['value' => $path]);
            }
            throw $primary;
        });
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(function () use ($caller, $course, $testimonial): void {
            if ($caller === 'course') {
                $payload = $course->getAttributes();
                $payload['photo'] = $this->image();
                $this->put(route('admin.courses.update', $course), $payload);
            } elseif ($caller === 'testimonial') {
                $this->put(route('admin.testimonials.update', $testimonial), [
                    'student_name' => 'Never persisted', 'content' => 'Changed', 'rating' => 5,
                    'status' => 'active', 'photo' => $this->image(),
                ]);
            } else {
                $this->post(route('admin.branding.update'), ['about_image' => $this->image()]);
            }
        }));
        $this->assertFileExists(public_path($path));
        $this->assertSame($outer ? 1 : 0, DB::transactionLevel());
        if ($outer) {
            DB::commit();
        }
        $this->assertSame($path, match ($caller) {
            'course' => $course->fresh()->photo,
            'testimonial' => $testimonial->fresh()->photo,
            default => SiteSetting::where('key', 'about_image')->value('value'),
        });
        $this->assertFileExists(public_path($path));
        $this->assertIdle();
    }

    /** @return array<string, array{bool}> */
    public static function setupModes(): array
    {
        return ['autocommit' => [false], 'outer' => [true]];
    }

    #[DataProvider('setupModes')]
    public function test_fallible_attempt_setup_retains_earlier_reference(bool $outer): void
    {
        $notice = Notice::factory()->create(['image' => null, 'display_version' => 1]);
        if ($outer) {
            DB::beginTransaction();
        }
        $primary = new \LogicException('Attempt setup primary');
        $path = null;
        $this->app->bind(UploadTransactionSafety::class, function () use ($notice, $primary, &$path): never {
            $path = $this->uploadedPath();
            $notice->update(['image' => $path, 'display_version' => 2]);
            throw $primary;
        });
        $dispatcher = DB::connection()->getEventDispatcher();
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertOwnershipRetired();
        $this->assertSame($dispatcher, DB::connection()->getEventDispatcher());
        $this->assertFileExists(public_path($path));
        $this->app->instance(UploadTransactionSafety::class, new UploadTransactionSafety);
        if ($outer) {
            DB::commit();
        }
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame(2, $notice->fresh()->display_version);
        $this->assertFileExists(public_path($path));
        $this->assertIdle();
    }

    public function test_pre_start_callbacks_keep_order_and_stop_on_exact_exception(): void
    {
        $notice = Notice::factory()->create(['image' => null, 'display_version' => 1]);
        $primary = new \LogicException('Second hook');
        $order = [];
        $path = null;
        DB::connection()->beforeStartingTransaction(function () use ($notice, &$path, &$order): void {
            $order[] = 'write';
            $path = $this->uploadedPath();
            $notice->update(['image' => $path, 'display_version' => 2]);
        });
        DB::connection()->beforeStartingTransaction(function () use ($primary, &$order): void {
            $order[] = 'throw';
            throw $primary;
        });
        DB::connection()->beforeStartingTransaction(function () use (&$order): void {
            $order[] = 'unreachable';
        });
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertSame(['write', 'throw'], $order);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertFileExists(public_path($path));
    }
}
