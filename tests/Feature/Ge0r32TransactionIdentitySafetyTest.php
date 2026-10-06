<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadTransactionSafety;
use Closure;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('ge0r32')]
class Ge0r32TransactionIdentitySafetyTest extends TestCase
{
    use RefreshDatabase;

    private string $root;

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
        $this->root = storage_path('framework/testing/ge0r32-').bin2hex(random_bytes(8));
        File::makeDirectory($this->root.'/site/img', 0755, true);
        $this->app->usePublicPath($this->root);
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

    /** @return array<string, array{string, bool, bool}> */
    public static function outcomes(): array
    {
        return [
            'ordinary' => ['throw', false, false],
            'listener-write' => ['write', false, false],
            'native-commit' => ['native', true, true],
            'RV03-native-replacement' => ['native-replacement', true, true],
            'replacement-with-write' => ['native-replacement-write', true, true],
            'RV04-laravel-commit' => ['laravel', true, true],
            'laravel-replacement-record' => ['laravel-replacement', true, true],
            'laravel-native-replacement' => ['laravel-native-replacement', true, true],
            'native-rollback' => ['native-rollback', false, true],
            'laravel-rollback' => ['laravel-rollback', false, true],
            'rollback-replacement' => ['rollback-replacement', false, true],
        ];
    }

    #[DataProvider('outcomes')]
    public function test_real_notice_route_preserves_transaction_identity(string $mode, bool $durable, bool $retained): void
    {
        $notice = Notice::factory()->create(['title' => 'Before', 'display_version' => 1]);
        $before = $notice->fresh()->getAttributes();
        $primary = new \LogicException('Exact '.$mode.' primary');
        $connection = DB::connection();
        $pdo = $connection->getPdo();
        $dispatcher = $connection->getEventDispatcher();
        $image = $this->image();
        $bytes = File::get($image->getPathname());
        $path = null;
        $originalRecord = $replacementRecord = $replacementGeneration = null;
        $armed = true;
        app('events')->listen(TransactionBeginning::class, function () use ($mode, $notice, $primary, $pdo, $bytes, &$path, &$armed, &$originalRecord, &$replacementRecord, &$replacementGeneration): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $connection = DB::connection();
            $record = app('db.transactions')->getPendingTransactions()->last();
            $originalRecord = $record;
            $this->assertSame(1, $record->level);
            $this->assertNull($record->parent);
            $this->assertTrue(app(UploadTransactionSafety::class)->mustRetain($record));
            $this->assertSame($pdo, $connection->getPdo());
            $this->assertTrue($pdo->inTransaction());
            $this->assertCount(1, $this->files());
            $this->assertSame($bytes, File::get($this->files()[0]));
            $path = 'site/img/notices/'.basename($this->files()[0]);
            if ($mode !== 'throw') {
                $notice->update(['title' => 'Listener committed', 'image' => $path, 'display_version' => 2]);
            }
            if ($mode === 'laravel-rollback') {
                $connection->rollBack();
            } elseif (str_contains($mode, 'rollback')) {
                $pdo->rollBack();
            } elseif (str_starts_with($mode, 'laravel')) {
                $connection->commit();
                $this->assertFalse(app('db.transactions')->getPendingTransactions()->contains(fn ($pending): bool => $pending === $record));
            } elseif (str_starts_with($mode, 'native')) {
                $pdo->commit();
                $this->assertTrue(app('db.transactions')->getPendingTransactions()->contains(fn ($pending): bool => $pending === $record));
            }
            if (str_contains($mode, 'replacement')) {
                if ($mode === 'laravel-replacement') {
                    $connection->beginTransaction();
                    $replacement = app('db.transactions')->getPendingTransactions()->last();
                    $replacementRecord = $replacement;
                    $this->assertNotSame($record, $replacement);
                    $this->assertNull($replacement->parent);
                } else {
                    $pdo->beginTransaction();
                }
                $this->assertTrue($pdo->inTransaction());
                $pdo->exec('SAVEPOINT legacy_replacement_owner');
                $replacementGeneration = $pdo->nativeTransactionGeneration();
                if ($mode === 'native-replacement-write') {
                    $notice->update(['subtitle' => 'Replacement must roll back']);
                }
            }
            throw $primary;
        });
        Log::spy();
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(fn () => $this->put(route('admin.notices.update', $notice), [
            'title' => 'Callback must not run', 'status' => 'active', 'image' => $image,
        ])));
        $this->assertNotNull($path);
        $this->assertSame($dispatcher, $connection->getEventDispatcher());
        $this->assertSame($pdo, $connection->getPdo());
        if ($durable) {
            $this->assertSame('Listener committed', $notice->fresh()->title);
            $this->assertSame(2, $notice->fresh()->display_version);
            $this->assertSame($path, $notice->fresh()->image);
            $this->assertSame($mode === 'native-replacement-write' ? 'Replacement must roll back' : $before['subtitle'], $notice->fresh()->subtitle);
            $this->assertSame($bytes, File::get(public_path($path)));
        } else {
            $this->assertSame($before, $notice->fresh()->getAttributes());
        }
        $this->assertSame($retained, File::exists(public_path($path)));
        if ($retained) {
            Log::shouldHaveReceived('warning')->once();
        } else {
            Log::shouldNotHaveReceived('warning');
        }
        if (str_contains($mode, 'replacement')) {
            $this->assertTrue($pdo->inTransaction());
            $this->assertSame($replacementGeneration, $pdo->nativeTransactionGeneration());
            $this->assertSame($mode === 'laravel-native-replacement' ? 0 : 1, $connection->transactionLevel());
            $pending = app('db.transactions')->getPendingTransactions();
            if ($mode === 'laravel-native-replacement') {
                $this->assertCount(0, $pending);
            } else {
                $this->assertSame($replacementRecord ?? $originalRecord, $pending->last());
            }
            $pdo->exec('ROLLBACK TO legacy_replacement_owner');
        } else {
            $this->assertIdle();
            $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        }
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

    public function test_completed_begin_record_cannot_be_treated_as_a_successful_begin(): void
    {
        $notice = Notice::factory()->create(['title' => 'Before', 'display_version' => 1]);
        app('events')->listen(TransactionBeginning::class, function () use ($notice): void {
            $path = 'site/img/notices/'.basename($this->files()[0]);
            $notice->update(['title' => 'Committed in listener', 'image' => $path, 'display_version' => 2]);
            DB::commit();
        });
        $this->withoutExceptionHandling();
        $caught = $this->caught(fn () => $this->put(route('admin.notices.update', $notice), [
            'title' => 'Callback must not run', 'status' => 'active', 'image' => $this->image(),
        ]));
        $this->assertInstanceOf(\RuntimeException::class, $caught);
        $this->assertSame('Upload transaction begin outcome is uncertain.', $caught->getMessage());
        $this->assertSame('Committed in listener', $notice->fresh()->title);
        $this->assertSame(2, $notice->fresh()->display_version);
        $this->assertFileExists(public_path($notice->fresh()->image));
        $this->assertIdle();
    }

    public function test_prior_root_uncertainty_survives_a_proven_inner_begin_rollback(): void
    {
        DB::beginTransaction();
        $safety = app(UploadTransactionSafety::class);
        $root = $safety->root(DB::connection());
        $safety->uncertain($root);
        $notice = Notice::factory()->create();
        $primary = new \LogicException('Prior uncertainty');
        app('events')->listen(TransactionBeginning::class, fn () => throw $primary);
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(fn () => $this->put(route('admin.notices.update', $notice), [
            'title' => 'Never persisted', 'status' => 'active', 'image' => $this->image(),
        ])));
        $this->assertSame(1, DB::transactionLevel());
        $this->assertTrue($safety->mustRetain($root));
        $this->assertCount(1, $this->files());
        DB::rollBack();
        $this->assertCount(1, $this->files());
        $this->assertIdle();
    }

    public function test_sequential_roots_restore_dispatcher_and_do_not_reuse_uncertainty(): void
    {
        $notice = Notice::factory()->create(['title' => 'Before', 'display_version' => 1]);
        $dispatcher = DB::connection()->getEventDispatcher();
        $armed = true;
        $primary = new \LogicException('First root committed');
        $roots = [];
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $primary, &$armed, &$roots): void {
            $roots[] = app('db.transactions')->getPendingTransactions()->last();
            if ($armed) {
                $armed = false;
                $notice->update(['image' => 'site/img/notices/'.basename($this->files()[0]), 'display_version' => 2]);
                DB::commit();
                throw $primary;
            }
        });
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(fn () => $this->put(route('admin.notices.update', $notice), [
            'title' => 'Never persisted', 'status' => 'active', 'image' => $this->image(),
        ])));
        $first = $notice->fresh()->image;
        $this->put(route('admin.notices.update', $notice), [
            'title' => 'Second root persisted', 'status' => 'active', 'image' => $this->image(),
        ])->assertRedirect();
        $this->assertSame('Second root persisted', $notice->fresh()->title);
        $this->assertSame(3, $notice->fresh()->display_version);
        $this->assertFileExists(public_path($notice->fresh()->image));
        $this->assertFileDoesNotExist(public_path($first));
        $this->assertNotSame($roots[0], $roots[1]);
        $this->assertSame($dispatcher, DB::connection()->getEventDispatcher());
        $this->assertIdle();
    }

    /** @return array<string, array{string}> */
    public static function nestedModes(): array
    {
        return ['throw' => ['throw'], 'logical-commit' => ['commit'], 'rollback' => ['rollback'], 'native-release' => ['release']];
    }

    #[DataProvider('nestedModes')]
    public function test_caller_outer_transaction_survives_inner_notification_changes(string $mode): void
    {
        $notice = Notice::factory()->create(['title' => 'Before', 'subtitle' => null, 'display_version' => 1]);
        DB::beginTransaction();
        $notice->update(['subtitle' => 'Outer pending']);
        $root = app(UploadTransactionSafety::class)->root(DB::connection());
        $primary = new \LogicException('Inner '.$mode);
        app('events')->listen(TransactionBeginning::class, function () use ($mode, $notice, $root, $primary): void {
            $record = app('db.transactions')->getPendingTransactions()->last();
            $this->assertSame($root, $record->parent);
            $notice->update(['title' => 'Inner pending']);
            if ($mode === 'commit') {
                DB::commit();
            } elseif ($mode === 'rollback') {
                DB::rollBack();
            } elseif ($mode === 'release') {
                DB::connection()->getPdo()->exec('RELEASE SAVEPOINT trans2');
            }
            throw $primary;
        });
        $this->withoutExceptionHandling();
        $this->assertSame($primary, $this->caught(fn () => $this->put(route('admin.notices.update', $notice), [
            'title' => 'Never persisted', 'status' => 'active', 'image' => $this->image(),
        ])));
        $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        $this->assertSame('Outer pending', $notice->fresh()->subtitle);
        if ($mode === 'release') {
            // The listener destroyed Laravel's savepoint; caller root rollback is still valid.
            $this->assertSame(2, DB::transactionLevel());
            $this->assertCount(1, $this->files());
            $this->assertTrue(app(UploadTransactionSafety::class)->mustRetain($root));
            DB::rollBack(0);
            $this->assertNull($notice->fresh()->subtitle);
        } else {
            $this->assertSame(1, DB::transactionLevel());
            $this->assertSame('Before', $notice->fresh()->title);
            $this->assertCount($mode === 'rollback' ? 1 : 0, $this->files());
            $this->assertSame($mode === 'rollback', app(UploadTransactionSafety::class)->mustRetain($root));
            DB::commit();
            $this->assertSame('Outer pending', $notice->fresh()->subtitle);
        }
        $this->assertIdle();
    }

    /** @return array<string, array{string}> */
    public static function callers(): array
    {
        return ['course' => ['course'], 'branding' => ['branding'], 'testimonial' => ['testimonial']];
    }

    #[DataProvider('callers')]
    public function test_committed_begin_retains_upload_through_other_real_controllers(string $caller): void
    {
        $course = Course::factory()->create(['name' => 'Boundary Course', 'slug' => 'boundary-course', 'instructor' => 'Boundary Teacher', 'category_id' => CourseCategory::factory()->create()->id]);
        $testimonial = Testimonial::factory()->create();
        $primary = new \LogicException('Committed cross caller');
        $path = null;
        $armed = true;
        app('events')->listen(TransactionBeginning::class, function () use ($caller, $course, $testimonial, $primary, &$path, &$armed): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $this->assertCount(1, $this->files());
            $file = $this->files()[0];
            $path = str_replace('\\', '/', substr($file, strlen(public_path()) + 1));
            if ($caller === 'course') {
                $course->update(['photo' => $path]);
            } elseif ($caller === 'testimonial') {
                $testimonial->update(['photo' => $path]);
            } else {
                SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => $path]);
            }
            $pdo = DB::connection()->getPdo();
            $pdo->commit();
            $pdo->beginTransaction();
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
        $this->assertNotNull($path);
        $this->assertFileExists(public_path($path));
        $this->assertSame($path, match ($caller) {
            'course' => $course->fresh()->photo,
            'testimonial' => $testimonial->fresh()->photo,
            default => SiteSetting::where('key', 'about_image')->value('value'),
        });
        $this->assertSame(1, DB::transactionLevel());
        $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        $this->assertCount(1, app('db.transactions')->getPendingTransactions());
    }
}
