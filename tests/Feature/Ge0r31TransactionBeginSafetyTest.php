<?php

namespace Tests\Feature;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Traits\InteractsWithAssets;
use Closure;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Database\Events\TransactionRolledBack;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('ge0r31')]
class Ge0r31TransactionBeginSafetyTest extends TestCase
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
        $this->root = storage_path('framework/testing/ge0r31-').bin2hex(random_bytes(8));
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

    public function test_notice_begin_event_failure_rolls_back_and_compensates_the_real_uploaded_image(): void
    {
        $notice = Notice::factory()->create(['title' => 'Before begin', 'display_version' => 1]);
        $before = $notice->fresh()->getAttributes();
        $primary = new \LogicException('Exact Notice beginning failure');
        $image = $this->image();
        $bytes = File::get($image->getPathname());
        $began = false;
        app('events')->listen(TransactionBeginning::class, function () use ($primary, $bytes, &$began): void {
            $began = true;
            $this->assertSame(1, DB::transactionLevel());
            $this->assertTrue(DB::connection()->getPdo()->inTransaction());
            $this->assertCount(1, $this->files());
            $this->assertSame($bytes, File::get($this->files()[0]));
            throw $primary;
        });
        $this->withoutExceptionHandling();
        $caught = null;
        try {
            $this->put(route('admin.notices.update', $notice), ['title' => 'Never persisted', 'status' => 'active', 'image' => $image]);
        } catch (\Throwable $exception) {
            $caught = $exception;
        }
        $this->assertTrue($began);
        $this->assertSame($primary, $caught);
        $this->assertSame($before, $notice->fresh()->getAttributes());
        $this->assertSame(1, $notice->fresh()->display_version);
        $this->assertDatabaseCount('notices', 1);
        $this->assertIdle();
        $this->assertSame([], $this->files(), 'Confirmed partial-begin rollback must compensate the owned upload.');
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

    /** @return array<string, array{string}> */
    public static function callers(): array
    {
        return ['course' => ['course'], 'branding' => ['branding'], 'testimonial' => ['testimonial']];
    }

    #[DataProvider('callers')]
    public function test_partial_begin_compensation_is_shared_by_real_controller_callers(string $caller): void
    {
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->create(['category_id' => $category->id]);
        $testimonial = Testimonial::factory()->create();
        $beforeCourse = $course->fresh()->getAttributes();
        $beforeTestimonial = $testimonial->fresh()->getAttributes();
        $beforeSettings = SiteSetting::orderBy('key')->get()->toArray();
        $primary = new \LogicException('Cross-caller begin failure');
        app('events')->listen(TransactionBeginning::class, function () use ($primary): void {
            $this->assertTrue(DB::connection()->getPdo()->inTransaction());
            $this->assertCount(1, $this->files());
            throw $primary;
        });
        $this->withoutExceptionHandling();
        $caught = $this->caught(function () use ($caller, $course, $testimonial): void {
            if ($caller === 'course') {
                $payload = $course->getAttributes();
                $payload['photo'] = $this->image();
                $payload['name'] = 'Never persisted';
                $this->put(route('admin.courses.update', $course), $payload);
            } elseif ($caller === 'testimonial') {
                $this->put(route('admin.testimonials.update', $testimonial), [
                    'student_name' => 'Never persisted', 'content' => 'Changed', 'rating' => 5,
                    'status' => 'active', 'photo' => $this->image(),
                ]);
            } else {
                $this->post(route('admin.branding.update'), ['hero_title' => 'Never persisted', 'about_image' => $this->image()]);
            }
        });
        $this->assertSame($primary, $caught);
        $this->assertSame($beforeCourse, $course->fresh()->getAttributes());
        $this->assertSame($beforeTestimonial, $testimonial->fresh()->getAttributes());
        $this->assertSame($beforeSettings, SiteSetting::orderBy('key')->get()->toArray());
        $this->assertSame([], $this->files());
        $this->assertIdle();
    }

    public function test_cleanup_failure_is_diagnosed_without_skipping_later_owned_uploads(): void
    {
        $harness = new TransactionBeginAssetHarness;
        $first = $harness->upload($this->image());
        $second = $harness->upload($this->image());
        $filesystem = new class(public_path($first)) extends Filesystem
        {
            /** @var list<string> */
            public array $attempts = [];

            public function __construct(private string $failure) {}

            public function delete(mixed $paths): bool
            {
                $this->attempts[] = $paths;

                return $paths === $this->failure ? false : parent::delete($paths);
            }
        };
        File::swap($filesystem);
        Log::spy();
        $primary = new \LogicException('Begin with cleanup failure');
        app('events')->listen(TransactionBeginning::class, fn () => throw $primary);
        $this->assertSame($primary, $this->caught(fn () => $harness->persist(fn () => $this->fail('Callback must not start'), [$first, $second])));
        $this->assertSame([public_path($first), public_path($second)], $filesystem->attempts);
        $this->assertFileExists(public_path($first));
        $this->assertFileDoesNotExist(public_path($second));
        $this->assertSame([], $harness->owned());
        Log::shouldHaveReceived('warning')->with('Asset filesystem deletion failed.', ['asset' => $first, 'result' => false])->once();
        $this->assertIdle();
    }

    public function test_rollback_event_and_diagnostic_failures_preserve_primary_and_retain_upload(): void
    {
        $harness = new TransactionBeginAssetHarness;
        $path = $harness->upload($this->image());
        $primary = new \LogicException('Primary beginning failure');
        app('events')->listen(TransactionBeginning::class, fn () => throw $primary);
        app('events')->listen(TransactionRolledBack::class, fn () => throw new \RuntimeException('Rollback notification failure'));
        Log::shouldReceive('warning')->once()->andThrow(new \RuntimeException('Diagnostic unavailable'));
        $this->assertSame($primary, $this->caught(fn () => $harness->persist(fn () => $this->fail('Callback must not start'), [$path])));
        $this->assertFileExists(public_path($path));
        $this->assertIdle();
    }

    /** @return array<string, array{bool}> */
    public static function uncertainBegins(): array
    {
        return ['inspection-unavailable' => [false], 'native-rollback-fails' => [true]];
    }

    #[DataProvider('uncertainBegins')]
    public function test_partial_begin_retains_upload_when_native_safety_cannot_be_proven(bool $rollbackFails): void
    {
        $harness = new TransactionBeginAssetHarness;
        $path = $harness->upload($this->image());
        $connection = DB::connection();
        $native = $connection->getPdo();
        $primary = new \LogicException('Uncertain partial begin');
        $proxy = new class($native, $rollbackFails) extends \PDO
        {
            private bool $firstInspection = true;

            public function __construct(private \PDO $native, private bool $rollbackFails) {}

            public function beginTransaction(): bool
            {
                return $this->native->beginTransaction();
            }

            public function exec(string $statement): int|false
            {
                return $this->native->exec($statement);
            }

            public function inTransaction(): bool
            {
                if (! $this->rollbackFails && $this->firstInspection) {
                    $this->firstInspection = false;
                    throw new \RuntimeException('Native inspection unavailable');
                }

                return $this->native->inTransaction();
            }

            public function rollBack(): bool
            {
                if ($this->rollbackFails) {
                    throw new \RuntimeException('Native rollback unavailable');
                }

                return $this->native->rollBack();
            }
        };
        $connection->setPdo($proxy);
        app('events')->listen(TransactionBeginning::class, fn () => throw $primary);
        Log::spy();
        try {
            $this->assertSame($primary, $this->caught(fn () => $harness->persist(fn () => $this->fail('Callback must not start'), [$path])));
            $this->assertFileExists(public_path($path));
            $this->assertSame($rollbackFails ? 1 : 0, $connection->transactionLevel());
            $this->assertSame($rollbackFails, $native->inTransaction());
            Log::shouldHaveReceived('warning')->atLeast()->once();
        } finally {
            if ($native->inTransaction()) {
                $native->rollBack();
            }
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack();
            }
            $connection->setPdo($native);
        }
        $this->assertIdle();
    }

    public function test_begin_listener_with_already_durable_native_write_retains_referenced_upload(): void
    {
        $harness = new TransactionBeginAssetHarness;
        $path = $harness->upload($this->image());
        $primary = new \LogicException('Listener committed before failing');
        app('events')->listen(TransactionBeginning::class, function () use ($path, $primary): void {
            Notice::factory()->create(['image' => $path]);
            DB::connection()->getPdo()->commit();
            throw $primary;
        });
        Log::spy();
        $this->assertSame($primary, $this->caught(fn () => $harness->persist(fn () => $this->fail('Callback must not start'), [$path])));
        $this->assertDatabaseHas('notices', ['image' => $path]);
        $this->assertFileExists(public_path($path));
        $this->assertSame([], $harness->owned());
        Log::shouldHaveReceived('warning')->once();
        $this->assertIdle();
    }

    /** @return array<string, array{string}> */
    public static function failureStages(): array
    {
        return ['before-native-begin' => ['before'], 'callback' => ['callback'], 'precommit' => ['precommit'], 'ambiguous-native-commit' => ['ambiguous']];
    }

    #[DataProvider('failureStages')]
    public function test_existing_failure_boundaries_preserve_notice_and_upload_safety(string $stage): void
    {
        $notice = Notice::factory()->create(['title' => 'Before', 'display_version' => 1]);
        $harness = new TransactionBeginAssetHarness;
        $path = $harness->upload($this->image());
        $primary = new \LogicException('Exact '.$stage.' failure');
        if ($stage === 'before') {
            DB::connection()->beforeStartingTransaction(fn () => throw $primary);
        } elseif ($stage !== 'callback') {
            app('events')->listen(TransactionCommitting::class, function () use ($stage, $primary): void {
                if ($stage === 'ambiguous') {
                    DB::connection()->getPdo()->commit();
                }
                throw $primary;
            });
        }
        $caught = $this->caught(fn () => $harness->persist(function () use ($notice, $path, $stage, $primary): void {
            $notice->update(['title' => 'After', 'image' => $path, 'display_version' => 2]);
            if ($stage === 'callback') {
                throw $primary;
            }
        }, [$path]));
        $this->assertSame($primary, $caught);
        $this->assertSame($stage === 'ambiguous' ? 'After' : 'Before', $notice->fresh()->title);
        $this->assertSame($stage === 'ambiguous' ? 2 : 1, $notice->fresh()->display_version);
        $this->assertSame(in_array($stage, ['before', 'ambiguous'], true), File::exists(public_path($path)));
        $this->assertSame([], $harness->owned());
        $this->assertIdle();
    }

    public function test_nested_partial_begin_does_not_delete_successfully_committed_outer_upload(): void
    {
        $outer = new TransactionBeginAssetHarness;
        $inner = new TransactionBeginAssetHarness;
        $outerPath = $outer->upload($this->image());
        $innerPath = $inner->upload($this->image());
        $primary = new \LogicException('Inner begin failure');
        app('events')->listen(TransactionBeginning::class, function () use ($primary): void {
            if (DB::transactionLevel() === 2) {
                throw $primary;
            }
        });
        $outer->persist(function () use ($outerPath, $innerPath, $inner, $primary): void {
            Notice::factory()->create(['image' => $outerPath]);
            $this->assertSame($primary, $this->caught(fn () => $inner->persist(fn () => $this->fail('Inner callback'), [$innerPath])));
            $this->assertSame(1, DB::transactionLevel());
        }, [$outerPath]);
        $this->assertDatabaseHas('notices', ['image' => $outerPath]);
        $this->assertFileExists(public_path($outerPath));
        $this->assertFileDoesNotExist(public_path($innerPath));
        $this->assertSame([], $outer->owned());
        $this->assertSame([], $inner->owned());
        $this->assertIdle();
    }

    public function test_caller_owned_outer_transaction_survives_partial_inner_begin(): void
    {
        DB::beginTransaction();
        $notice = Notice::factory()->create();
        $harness = new TransactionBeginAssetHarness;
        $path = $harness->upload($this->image());
        $primary = new \LogicException('Caller inner begin failure');
        app('events')->listen(TransactionBeginning::class, fn () => throw $primary);
        $this->assertSame($primary, $this->caught(fn () => $harness->persist(fn () => $this->fail('Inner callback'), [$path])));
        $this->assertSame(1, DB::transactionLevel());
        $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        $this->assertDatabaseHas('notices', ['id' => $notice->id]);
        $this->assertFileDoesNotExist(public_path($path));
        DB::rollBack();
        $this->assertDatabaseCount('notices', 0);
        $this->assertIdle();
    }

    public function test_sequential_operations_do_not_leak_partial_begin_safety_state(): void
    {
        $harness = new TransactionBeginAssetHarness;
        $first = $harness->upload($this->image());
        $primary = new \LogicException('First begin failure');
        $armed = true;
        app('events')->listen(TransactionBeginning::class, function () use ($primary, &$armed): void {
            if ($armed) {
                $armed = false;
                throw $primary;
            }
        });
        $this->assertSame($primary, $this->caught(fn () => $harness->persist(fn () => $this->fail('First callback'), [$first])));
        $second = $harness->upload($this->image());
        $harness->persist(fn () => Notice::factory()->create(['image' => $second]), [$second]);
        $this->assertFileDoesNotExist(public_path($first));
        $this->assertFileExists(public_path($second));
        $this->assertDatabaseHas('notices', ['image' => $second]);
        $this->assertSame([], $harness->owned());
        $this->assertIdle();
    }
}

final class TransactionBeginAssetHarness extends Controller
{
    use InteractsWithAssets;

    public function upload(UploadedFile $file): string
    {
        return $this->uploadAsset($file);
    }

    /** @param list<string|null> $paths */
    public function persist(Closure $callback, array $paths): mixed
    {
        return $this->persistWithUploadedAssets($callback, $paths);
    }

    /** @return array<string, true> */
    public function owned(): array
    {
        return $this->ownedUploads;
    }
}
