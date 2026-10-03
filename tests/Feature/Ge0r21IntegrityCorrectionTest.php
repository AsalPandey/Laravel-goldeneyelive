<?php

namespace Tests\Feature;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Traits\InteractsWithAssets;
use Database\Seeders\RoleSeeder;
use Error;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Cache\Events\ForgettingKey;
use Illuminate\Cache\FileStore;
use Illuminate\Cache\Repository;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Events\TransactionCommitted;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Database\QueryException;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use LogicException;
use OutOfBoundsException;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Symfony\Component\Finder\SplFileInfo;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Tests\TestCase;
use Throwable;
use TypeError;
use UnexpectedValueException;

final class Ge0r21IntegrityCorrectionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private string $root;

    private array $temps = [];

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
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
        $this->root = storage_path('framework/testing').'/ge0r21/'.uniqid('probe-');
        File::makeDirectory($this->root.'/site/img/testimonials', 0755, true);
        File::makeDirectory($this->root.'/site/img/courses', 0755, true);
        $this->app->usePublicPath($this->root);
    }

    protected function tearDown(): void
    {
        RefreshDatabaseState::$migrated = false;
        $fs = new Filesystem;
        $fs->deleteDirectory($this->root);
        $fs->delete($this->temps);
        parent::tearDown();
    }

    private function image(): UploadedFile
    {
        $path = dirname($this->root).'/upload-'.bin2hex(random_bytes(12)).'.png';
        $this->temps[] = $path;
        File::put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));

        return new UploadedFile($path, 'probe.png', 'image/png', null, true);
    }

    private function files(): array
    {
        return array_map(fn (SplFileInfo $file): string => $file->getPathname(), File::allFiles($this->root.'/site'));
    }

    private function coursePayload(): array
    {
        return ['name' => 'Adversarial Course', 'slug' => 'adversarial-course', 'category_id' => CourseCategory::factory()->create()->id,
            'price' => '100', 'duration' => '1 month', 'capacity' => '10', 'instructor' => 'Review', 'description' => 'Review description',
            'course_outline' => 'Review outline', 'status' => 'active', 'photo' => $this->image(), 'faqs' => [FAQ::factory()->create(['status' => 'active'])->id]];
    }

    private function reviewPayload(): array
    {
        return ['student_name' => 'Review', 'course_id' => null, 'content' => 'Review content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()];
    }

    private function failCache(Throwable $error, string $key = 'homepage_data'): DatabaseStore
    {
        $store = new class($error, $key) extends DatabaseStore
        {
            public array $attempts = [];

            public function __construct(private Throwable $error, private string $failedKey)
            {
                parent::__construct(DB::connection(), 'cache', 'ge0r21-');
            }

            public function forget(mixed $key): bool
            {
                $this->attempts[] = $key;
                if ($key === $this->failedKey) {
                    throw $this->error;
                }

                return parent::forget($key);
            }
        };
        $store->put('site_used_assets', ['stale'], 3600);
        $store->put('site_shared_data', ['stale'], 3600);
        app('cache')->extend('adversarial', fn () => new Repository($store));
        config(['cache.stores.adversarial' => ['driver' => 'adversarial']]);
        app('cache')->setDefaultDriver('adversarial');

        return $store;
    }

    public static function cacheErrors(): array
    {
        return [
            'runtime programming' => [RuntimeException::class], 'unexpected value programming' => [UnexpectedValueException::class],
            'out of bounds programming' => [OutOfBoundsException::class], 'logic programming' => [LogicException::class],
            'type programming' => [TypeError::class], 'error programming' => [Error::class],
        ];
    }

    #[DataProvider('cacheErrors')]
    public function test_cache_exception_classification(string $class): void
    {
        $payload = $this->coursePayload();
        $failure = new $class('Adversarial '.$class);
        Log::spy();
        $this->failCache($failure);
        $this->withoutExceptionHandling();
        $caught = null;
        try {
            $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertSame($failure, $caught);
        $this->assertDatabaseCount('courses', 1);
        $this->assertFileExists(public_path(Course::sole()->photo));
        $this->assertSame($payload['faqs'], Course::sole()->faqs()->pluck('f_a_q_s.id')->all());
        $this->assertSame(0, DB::transactionLevel());
        Log::shouldNotHaveReceived('warning');
    }

    public function test_later_cache_failure_continues_keys(): void
    {
        $payload = $this->coursePayload();
        Log::spy();
        $store = $this->failCache(new QueryException('sqlite', 'delete cache', [], new PDOException('late outage')), 'site_settings');
        $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload)->assertRedirect();
        $this->assertContains('homepage_data', $store->attempts);
        $this->assertContains('site_shared_data', $store->attempts);
        $this->assertNull(cache()->get('site_used_assets'));
        $this->assertNull(cache()->get('site_shared_data'));
        Log::shouldHaveReceived('warning');
    }

    public function test_real_cache_event_programming_bug_propagates(): void
    {
        $payload = $this->coursePayload();
        Log::spy();
        app('events')->listen(ForgettingKey::class, function (ForgettingKey $event): void {
            if ($event->key === 'homepage_data') {
                throw new UnexpectedValueException('Programming bug in cache listener');
            }
        });
        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);
        $this->assertDatabaseCount('courses', 1);
        $this->assertFileExists(public_path(Course::sole()->photo));
        $response->assertStatus(500);
    }

    public static function uploadFlows(): array
    {
        return ['branding' => ['branding'], 'testimonial create' => ['create'], 'testimonial update' => ['update']];
    }

    #[DataProvider('uploadFlows')]
    public function test_compensation_when_database_remains_unavailable(string $flow): void
    {
        $owner = null;
        if ($flow === 'branding') {
            SiteSetting::factory()->create(['key' => 'hero_title', 'value' => 'old']);
            $payload = ['hero_title' => 'new', 'about_image' => $this->image(), 'hero_image' => $this->image()];
            $table = 'site_settings';
            $method = 'post';
            $url = route('admin.branding.update');
        } else {
            $payload = $this->reviewPayload();
            $table = 'testimonials';
            $method = $flow === 'update' ? 'put' : 'post';
            if ($flow === 'update') {
                $old = 'site/img/1700000000_OLDab.png';
                File::put(public_path($old), 'old');
                $owner = Testimonial::factory()->create(['photo' => $old]);
            }
            $url = route($flow === 'update' ? 'admin.testimonials.update' : 'admin.testimonials.store', $owner ? [$owner] : []);
        }
        $before = $this->files();
        $primary = new RuntimeException('PRIMARY DATABASE OUTAGE');
        $outage = false;
        $active = true;
        DB::connection()->beforeExecuting(function (string $query) use ($table, $primary, &$outage, &$active): void {
            if (! $active) {
                return;
            }
            if ((str_starts_with($query, 'insert into') || str_starts_with($query, 'update')) && str_contains($query, '"'.$table.'"')) {
                $outage = true;
                throw $primary;
            }
            if ($outage) {
                throw new RuntimeException('SECONDARY DATABASE UNAVAILABLE DURING COMPENSATION');
            }
        });
        $this->withoutExceptionHandling();
        $caught = null;
        try {
            $this->actingAs($this->admin)->{$method}($url, $payload);
        } catch (Throwable $error) {
            $caught = $error;
        } finally {
            $active = false;
        }
        $this->assertNotNull($caught);
        $this->assertSame(0, DB::transactionLevel());
        if ($flow === 'branding') {
            $this->assertSame('old', SiteSetting::where('key', 'hero_title')->value('value'));
        } elseif ($flow === 'create') {
            $this->assertDatabaseCount('testimonials', 0);
        } else {
            $this->assertSame($old, $owner->fresh()->photo);
            $this->assertFileExists(public_path($old));
        }
        $this->assertSame($before, $this->files(), 'New uploads must be compensated despite persistence outage.');
        $this->assertSame($primary, $caught);
    }

    public function test_failed_compensation_delete_is_observable(): void
    {
        $payload = $this->reviewPayload();
        $logger = Log::getFacadeRoot();
        Log::spy();
        Log::shouldReceive('error')->andReturnUsing(function (string $message, array $context = []) use ($logger): void {
            $logger->error($message, $context);
        });
        DB::unprepared("CREATE TRIGGER fail_probe BEFORE INSERT ON testimonials BEGIN SELECT RAISE(ABORT, 'PRIMARY INSERT FAILURE'); END");
        File::partialMock()->shouldReceive('delete')->andReturn(false);
        $response = $this->actingAs($this->admin)->post(route('admin.testimonials.store'), $payload);
        $this->assertSame(500, $response->status(), 'Validation errors: '.json_encode(session('errors')?->getBag('default')->toArray()));
        $this->assertDatabaseCount('testimonials', 0);
        $this->assertCount(1, $this->files());
        $this->assertFileExists($this->files()[0]);
        Log::shouldHaveReceived('warning')->atLeast()->once();
    }

    public function test_postcommit_old_asset_delete_failure_is_observable(): void
    {
        $old = 'site/img/1700000000_OLDab.png';
        File::put(public_path($old), 'old');
        SiteSetting::factory()->create(['key' => 'about_image', 'value' => $old, 'type' => 'image']);
        Log::spy();
        File::partialMock()->shouldReceive('delete')->andReturn(false);
        $this->actingAs($this->admin)->post(route('admin.branding.update'), ['about_image' => $this->image()])->assertRedirect();
        $new = SiteSetting::where('key', 'about_image')->value('value');
        $this->assertNotSame($old, $new);
        $this->assertFileExists(public_path($new));
        $this->assertFileExists(public_path($old));
        Log::shouldHaveReceived('warning')->atLeast()->once();
    }

    public static function owners(): array
    {
        return ['course' => [Course::class], 'blog' => [BlogPost::class]];
    }

    #[DataProvider('owners')]
    public function test_same_instance_retry_after_delete_rollback(string $class): void
    {
        $owner = $class::factory()->create();
        $owner->slugRedirects()->create(['old_slug' => 'review-old']);
        DB::unprepared("CREATE TRIGGER fail_probe BEFORE DELETE ON slug_redirects BEGIN SELECT RAISE(ABORT, 'HISTORY DELETE FAILURE'); END");
        try {
            $owner->delete();
            $this->fail('Missing failure');
        } catch (QueryException) {
        }
        $this->assertModelExists($owner);
        $this->assertSame(1, $owner->slugRedirects()->count());
        DB::unprepared('DROP TRIGGER fail_probe');
        $retry = $owner->delete();
        $this->assertTrue($retry, 'A rolled back deletion must remain retryable on the same model instance.');
    }

    #[DataProvider('owners')]
    public function test_earlier_deleted_listener_cannot_skip_history_cleanup(string $class): void
    {
        $event = 'eloquent.deleted: '.$class;
        app('events')->forget($event);
        $class::clearBootedModels();
        app('events')->listen($event, fn () => false);
        $owner = $class::factory()->create();
        $owner->slugRedirects()->create(['old_slug' => 'review-old']);
        $this->assertTrue($owner->delete());
        $this->assertModelMissing($owner);
        $this->assertSame(0, $owner->slugRedirects()->count());
    }

    #[DataProvider('owners')]
    public function test_nested_delete_or_fail_destroy_force_and_repeated_delete(string $class): void
    {
        $owner = $class::factory()->create();
        $owner->slugRedirects()->create(['old_slug' => 'review-old']);
        $levels = [];
        app('events')->listen('eloquent.deleting: '.$class, function () use (&$levels): void {
            $levels[] = DB::transactionLevel();
        });
        DB::beginTransaction();
        $this->assertTrue($owner->deleteOrFail());
        $this->assertSame(0, $owner->slugRedirects()->count());
        $this->assertSame(1, DB::transactionLevel());
        DB::rollBack();
        $this->assertModelExists($owner);
        $fresh = $class::findOrFail($owner->id);
        $this->assertSame(1, $class::destroy($fresh->id));
        $this->assertSame(0, $fresh->slugRedirects()->count());
        $another = $class::factory()->create();
        $another->slugRedirects()->create(['old_slug' => 'review-other']);
        $this->assertTrue($another->forceDelete());
        $this->assertNull($another->delete());
        $this->assertFalse($another->deleteOrFail());
    }

    public function test_repeated_course_names_keep_link_and_history_semantics(): void
    {
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id, 'name' => 'A']);
        $linked = Testimonial::factory()->create(['course_id' => $course->id, 'course_name' => 'A']);
        $unlinked = Testimonial::factory()->create(['course_id' => null, 'course_name' => 'A']);
        foreach (['B', 'C'] as $name) {
            $payload = $course->getAttributes();
            unset($payload['id'], $payload['photo']);
            $payload['name'] = $name;
            $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $payload)->assertRedirect();
            $course->refresh();
            $this->assertSame($course->id, $linked->fresh()->course_id);
            $this->assertSame($name, $linked->fresh()->course_name);
            $this->assertNull($unlinked->fresh()->course_id);
            $this->assertSame('A', $unlinked->fresh()->course_name);
        }
    }

    public static function protectedFlows(): array
    {
        return ['branding shared' => ['branding', false], 'branding protected' => ['branding', true], 'testimonial shared' => ['testimonial', false], 'testimonial protected' => ['testimonial', true]];
    }

    #[DataProvider('protectedFlows')]
    public function test_successful_replacement_retains_shared_and_protected_assets(string $flow, bool $protected): void
    {
        $old = $protected ? 'site/img/about.jpg' : 'site/img/1700000000_OLDab.png';
        File::put(public_path($old), 'old');
        if (! $protected) {
            Course::factory()->create(['photo' => $old]);
        }
        if ($flow === 'branding') {
            SiteSetting::factory()->create(['key' => 'about_image', 'value' => $old, 'type' => 'image']);
            $this->actingAs($this->admin)->post(route('admin.branding.update'), ['about_image' => $this->image()])->assertRedirect();
            $new = SiteSetting::where('key', 'about_image')->value('value');
        } else {
            $owner = Testimonial::factory()->create(['photo' => $old]);
            $this->actingAs($this->admin)->put(route('admin.testimonials.update', $owner), $this->reviewPayload())->assertRedirect();
            $new = $owner->fresh()->photo;
        }
        $this->assertNotSame($old, $new);
        $this->assertFileExists(public_path($old));
        $this->assertFileExists(public_path($new));
    }

    public static function primaryFailures(): array
    {
        return ['insert' => ['insert'], 'precommit' => ['precommit'], 'upload' => ['upload']];
    }

    #[DataProvider('primaryFailures')]
    public function test_primary_course_failures_are_not_qualified_success(string $position): void
    {
        $payload = $this->coursePayload();
        if ($position === 'insert') {
            DB::unprepared("CREATE TRIGGER fail_probe BEFORE INSERT ON courses BEGIN SELECT RAISE(ABORT, 'PRIMARY COURSE INSERT FAILURE'); END");
        }
        if ($position === 'precommit') {
            app('events')->listen(TransactionCommitting::class, function (): void {
                throw new LogicException('Before commit failure');
            });
        }
        if ($position === 'upload') {
            $file = $payload['photo'];
            $payload['photo'] = new class($file->getPathname(), 'probe.png', 'image/png', null, true) extends UploadedFile
            {
                public function move(string $directory, ?string $name = null): \Symfony\Component\HttpFoundation\File\File
                {
                    throw new FileException('Upload failure');
                }
            };
        }
        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);
        if ($position === 'upload') {
            $response->assertSessionHasErrors('photo');
        } else {
            $response->assertStatus(500);
        }
        if ($position === 'precommit') {
            $nativeActive = DB::connection()->getPdo()->inTransaction();
            $reportedLevel = DB::transactionLevel();
            if ($nativeActive) {
                DB::connection()->getPdo()->rollBack();
            } $this->assertFalse($nativeActive);
            $this->assertSame(0, $reportedLevel);
        } $this->assertDatabaseCount('courses', 0);
        $this->assertDatabaseCount('course_faq', 0);
        $this->assertSame([], $this->files());
        $this->assertSame(0, DB::transactionLevel());
    }

    public function test_file_cache_operational_delete_failure_is_observable(): void
    {
        $payload = $this->coursePayload();
        Log::spy();
        $fs = new class extends Filesystem
        {
            public function delete($paths): bool
            {
                return false;
            }
        };
        $store = new FileStore($fs, $this->root.'/cache');
        $repo = new Repository($store);
        $repo->put('homepage_data', ['stale'], 3600);
        app('cache')->extend('filefailure', fn () => $repo);
        config(['cache.stores.filefailure' => ['driver' => 'filefailure']]);
        app('cache')->setDefaultDriver('filefailure');
        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);
        $this->assertDatabaseCount('courses', 1);
        $this->assertFileExists(public_path(Course::sole()->photo));
        $this->assertSame(['stale'], cache()->get('homepage_data'));
        Log::shouldHaveReceived('warning');
    }

    public function test_postcommit_old_asset_exception_does_not_rollback_settings(): void
    {
        $old = 'site/img/1700000000_OLDab.png';
        File::put(public_path($old), 'old');
        SiteSetting::factory()->create(['key' => 'about_image', 'value' => $old, 'type' => 'image']);
        File::partialMock()->shouldReceive('delete')->andThrow(new RuntimeException('Old file deletion failed'));
        $response = $this->actingAs($this->admin)->post(route('admin.branding.update'), ['about_image' => $this->image()]);
        $response->assertStatus(500);
        $new = SiteSetting::where('key', 'about_image')->value('value');
        $this->assertNotSame($old, $new);
        $this->assertFileExists(public_path($old));
        $this->assertFileExists(public_path($new));
        $this->assertSame(0, DB::transactionLevel());
    }

    public static function cacheOperations(): array
    {
        $cases = [];
        foreach (['create', 'update', 'status', 'featured', 'delete'] as $operation) {
            foreach (['normal', 'absent', 'operational', 'boolean', 'programming'] as $mode) {
                foreach (['homepage_data', 'site_settings'] as $key) {
                    $cases[$operation.' '.$mode.' '.$key] = [$operation, $mode, $key];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('cacheOperations')]
    public function test_course_cache_boundary_matrix(string $operation, string $mode, string $key): void
    {
        $payload = $this->coursePayload();
        $old = 'site/img/courses/1700000000_OLDab.png';
        $course = null;
        if ($operation !== 'create') {
            File::put(public_path($old), 'old');
            $course = Course::factory()->create(['category_id' => $payload['category_id'], 'photo' => $old, 'status' => 'inactive', 'is_featured' => false]);
        }
        $error = new UnexpectedValueException('Cache application defect');
        $filesystem = new class($mode, $error) extends Filesystem
        {
            public string $failedPath;

            public array $attempts = [];

            public function __construct(private string $mode, private Throwable $error) {}

            public function delete($paths): bool
            {
                $this->attempts[] = $paths;
                if ($paths === $this->failedPath) {
                    if ($this->mode === 'programming') {
                        throw $this->error;
                    }
                    if ($this->mode === 'boolean') {
                        return false;
                    }
                }

                return parent::delete($paths);
            }
        };
        $store = new FileStore($filesystem, $this->root.'/cache');
        $filesystem->failedPath = $store->path($key);
        if ($mode === 'operational') {
            $store = new class(DB::connection(), $key) extends DatabaseStore
            {
                public function __construct(ConnectionInterface $connection, private string $failedKey)
                {
                    parent::__construct($connection, 'cache', 'matrix-');
                }

                public function forget($key): bool
                {
                    if ($key === $this->failedKey) {
                        throw new QueryException('sqlite', 'delete cache', [], new PDOException('Database cache outage'));
                    }

                    return parent::forget($key);
                }
            };
        }
        $repository = new Repository($store);
        if ($mode !== 'absent') {
            foreach (['homepage_data', 'site_settings', 'site_shared_data'] as $cacheKey) {
                $repository->put($cacheKey, ['stale'], 3600);
            }
        }
        app('cache')->extend('matrix', fn () => $repository);
        config(['cache.stores.matrix' => ['driver' => 'matrix']]);
        app('cache')->setDefaultDriver('matrix');
        Log::spy();
        $this->withoutExceptionHandling();
        $caught = null;
        $response = null;
        try {
            $response = match ($operation) {
                'create' => $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload),
                'update' => $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $payload),
                'status' => $this->actingAs($this->admin)->patch(route('admin.courses.toggle-status', $course)),
                'featured' => $this->actingAs($this->admin)->patch(route('admin.courses.toggle-featured', $course)),
                'delete' => $this->actingAs($this->admin)->delete(route('admin.courses.destroy', $course)),
            };
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        if ($mode === 'programming') {
            $this->assertSame($error, $caught);
            Log::shouldNotHaveReceived('warning');
            $this->assertSame(['stale'], $store->get('site_shared_data'));
        } else {
            $this->assertNull($caught);
            $response->assertRedirect();
            $this->assertNull($store->get('site_shared_data'));
            if (in_array($mode, ['operational', 'boolean'], true)) {
                Log::shouldHaveReceived('warning')->withArgs(fn ($message, $context) => $context['key'] === $key)->once();
            } else {
                Log::shouldNotHaveReceived('warning');
            }
        }
        if ($key === 'site_settings' && $mode !== 'absent') {
            $this->assertNull($store->get('homepage_data'));
        }
        if ($mode === 'boolean') {
            $this->assertSame(['stale'], $store->get($key));
        }
        if ($operation === 'delete') {
            $this->assertModelMissing($course);
            $this->assertFileDoesNotExist(public_path($old));
        } else {
            $saved = Course::sole();
            $this->assertFileExists(public_path($saved->photo));
            if (in_array($operation, ['create', 'update'], true)) {
                $this->assertSame($payload['faqs'], $saved->faqs()->pluck('f_a_q_s.id')->all());
                $this->assertSame('Adversarial Course', $saved->name);
            } elseif ($operation === 'status') {
                $this->assertSame('active', $saved->status);
            } else {
                $this->assertTrue((bool) $saved->is_featured);
            }
        }
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
    }

    public static function cleanupFailures(): array
    {
        return ['filesystem exception' => ['filesystem'], 'unexpected cleanup error' => ['programming'], 'false result' => ['false']];
    }

    #[DataProvider('cleanupFailures')]
    public function test_mixed_branding_compensation_preserves_primary_identity_and_attempts_all_files(string $mode): void
    {
        $payload = ['about_image' => $this->image(), 'popup_image' => $this->image(), 'hero_image' => $this->image()];
        $primary = new RuntimeException('Primary database outage');
        $secondary = $mode === 'programming' ? new LogicException('Unexpected cleanup failure') : new FileException('Second file cannot be removed');
        $active = true;
        DB::connection()->beforeExecuting(function (string $query) use ($primary, &$active): void {
            if ($active && str_starts_with($query, 'insert into "site_settings"')) {
                throw $primary;
            }
        });
        $filesystem = new Filesystem;
        $attempts = [];
        File::partialMock()->shouldReceive('delete')->andReturnUsing(function (string $path) use (&$attempts, $filesystem, $secondary, $mode): bool {
            $attempts[] = $path;
            if (count($attempts) === 2) {
                if ($mode === 'false') {
                    return false;
                }
                throw $secondary;
            }

            return $filesystem->delete($path);
        });
        Log::spy();
        $this->withoutExceptionHandling();
        $caught = null;
        try {
            $this->actingAs($this->admin)->post(route('admin.branding.update'), $payload);
        } catch (Throwable $exception) {
            $caught = $exception;
        } finally {
            $active = false;
        }
        $this->assertSame($primary, $caught);
        $this->assertCount(3, $attempts);
        $this->assertFileDoesNotExist($attempts[0]);
        $this->assertFileExists($attempts[1]);
        $this->assertFileDoesNotExist($attempts[2]);
        $this->assertDatabaseCount('site_settings', 0);
        Log::shouldHaveReceived('warning')->withArgs(fn ($message, $context) => $mode === 'false' ? ($context['result'] ?? null) === false : ($context['exception'] ?? null) === $secondary::class)->once();
    }

    public static function deletionListeners(): array
    {
        $cases = [];
        foreach ([Course::class, BlogPost::class] as $class) {
            foreach (['early-false', 'early-throw', 'late-throw', 'cancel', 'ordinary'] as $mode) {
                $cases[$class.' '.$mode] = [$class, $mode];
            }
        }

        return $cases;
    }

    #[DataProvider('deletionListeners')]
    public function test_slug_integrity_and_external_listener_order(string $class, string $mode): void
    {
        $event = 'eloquent.deleted: '.$class;
        app('events')->forget($event);
        $class::clearBootedModels();
        $calls = [];
        $failure = new LogicException('Deleted listener failure');
        app('events')->listen($event, function (Model $owner) use (&$calls, $mode, $failure): ?bool {
            $calls[] = 'early';
            if ($mode === 'early-false') {
                return false;
            }
            if ($mode === 'early-throw') {
                $owner->setAttribute('slug', 'listener-mutation');
                $owner->syncChanges();
                $owner->getRelation('slugRedirects')->pop();
                throw $failure;
            }

            return null;
        });
        $owner = $class::factory()->create();
        $owner->slugRedirects()->createMany([['old_slug' => 'old-one'], ['old_slug' => 'old-two'], ['old_slug' => 'old-three']]);
        $owner->load('slugRedirects');
        $owner->setAttribute('slug', 'dirty-before-delete');
        $before = [$owner->exists, $owner->wasRecentlyCreated, $owner->getAttributes(), $owner->getRawOriginal(), $owner->getChanges(), $owner->getPrevious(), $owner->relationsToArray()];
        app('events')->listen($event, function () use (&$calls, $mode, $failure): void {
            $calls[] = 'late';
            if ($mode === 'late-throw') {
                throw $failure;
            }
        });
        if ($mode === 'cancel') {
            app('events')->listen('eloquent.deleting: '.$class, fn () => false);
        }
        $caught = null;
        $result = null;
        try {
            $result = $owner->delete();
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        if (str_ends_with($mode, 'throw')) {
            $this->assertSame($failure, $caught);
            $this->assertModelExists($owner);
            $this->assertSame(3, $owner->slugRedirects()->count());
            $this->assertFalse($owner->relationLoaded('slugRedirects'));
            $owner->load('slugRedirects');
            $this->assertSame($before, [$owner->exists, $owner->wasRecentlyCreated, $owner->getAttributes(), $owner->getRawOriginal(), $owner->getChanges(), $owner->getPrevious(), $owner->relationsToArray()]);
            app('events')->forget($event);
            $this->assertTrue($owner->delete());
            $this->assertModelMissing($owner);
            $this->assertFalse($owner->exists);
            $this->assertSame(0, $owner->slugRedirects()->count());
        } elseif ($mode === 'cancel') {
            $this->assertFalse($result);
            $this->assertSame([], $calls);
            $this->assertTrue($owner->exists);
            $this->assertModelExists($owner);
            $this->assertSame(3, $owner->slugRedirects()->count());
        } else {
            $this->assertTrue($result);
            $this->assertFalse($owner->exists);
            $this->assertModelMissing($owner);
            $this->assertSame(0, $owner->slugRedirects()->count());
        }
        if ($mode !== 'cancel') {
            $this->assertSame(in_array($mode, ['early-false', 'early-throw'], true) ? ['early'] : ['early', 'late'], $calls);
        }
        $this->assertSame(0, DB::transactionLevel());
    }

    public static function courseTransactionFailures(): array
    {
        $cases = [];
        foreach (['create', 'update'] as $operation) {
            foreach (['before-write', 'committing', 'committed', 'uncertain-commit', 'outer-rollback', 'nested-failure'] as $mode) {
                $cases[$operation.' '.$mode] = [$operation, $mode];
            }
        }

        return $cases;
    }

    #[DataProvider('courseTransactionFailures')]
    public function test_course_transaction_native_state_and_upload_ownership(string $operation, string $mode): void
    {
        $payload = $this->coursePayload();
        $course = null;
        $old = 'site/img/courses/1700000000_OLDab.png';
        if ($operation === 'update') {
            File::put(public_path($old), 'old');
            $course = Course::factory()->create(['category_id' => $payload['category_id'], 'photo' => $old]);
        }
        $before = $this->files();
        $failure = new LogicException('Exact primary transaction failure');
        $active = true;
        if ($mode === 'before-write' || $mode === 'nested-failure') {
            DB::connection()->beforeExecuting(function (string $query) use ($failure, &$active): void {
                if ($active && (str_starts_with($query, 'insert into "courses"') || str_starts_with($query, 'update "courses"'))) {
                    throw $failure;
                }
            });
        } elseif ($mode === 'committing' || $mode === 'committed' || $mode === 'uncertain-commit') {
            app('events')->listen($mode !== 'committed' ? TransactionCommitting::class : TransactionCommitted::class, function () use ($failure, $mode): void {
                if ($mode === 'uncertain-commit') {
                    DB::connection()->getPdo()->commit();
                }
                if ($mode !== 'committed' || DB::transactionLevel() === 0) {
                    throw $failure;
                }
            });
        }
        if ($mode === 'outer-rollback' || $mode === 'nested-failure') {
            DB::beginTransaction();
        }
        $this->withoutExceptionHandling();
        $caught = null;
        try {
            $response = $operation === 'create'
                ? $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload)
                : $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $payload);
            $response->assertRedirect();
        } catch (Throwable $exception) {
            $caught = $exception;
        } finally {
            $active = false;
        }
        if ($mode === 'outer-rollback' || $mode === 'nested-failure') {
            $this->assertSame(1, DB::transactionLevel());
            $this->assertTrue(DB::connection()->getPdo()->inTransaction());
            DB::rollBack();
        }
        if ($mode !== 'outer-rollback') {
            $this->assertSame($failure, $caught);
        } else {
            $this->assertNull($caught);
        }
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        if ($mode === 'committed' || $mode === 'uncertain-commit') {
            $saved = Course::sole();
            $this->assertFileExists(public_path($saved->photo));
            $this->assertSame($payload['faqs'], $saved->faqs()->pluck('f_a_q_s.id')->all());
        } else {
            $this->assertSame($before, $this->files());
            $this->assertDatabaseCount('courses', $operation === 'create' ? 0 : 1);
            $this->assertDatabaseCount('course_faq', 0);
            if ($course) {
                $this->assertSame($old, $course->fresh()->photo);
            }
        }
    }

    public function test_exclusive_filename_reservation_preserves_existing_vault_file(): void
    {
        $payload = $this->reviewPayload();
        $existing = 'site/img/testimonials/'.time().'_OLDab.png';
        File::put(public_path($existing), 'Existing Media Vault asset');
        $calls = 0;
        Str::createRandomStringsUsing(function (int $length) use (&$calls): string {
            if ($length === 5) {
                return ++$calls === 1 ? 'OLDab' : 'NEWab';
            }

            return substr(bin2hex(random_bytes($length)), 0, $length);
        });
        try {
            $this->actingAs($this->admin)->post(route('admin.testimonials.store'), $payload)->assertRedirect();
        } finally {
            Str::createRandomStringsNormally();
        }
        $saved = Testimonial::sole();
        $this->assertNotSame($existing, $saved->photo);
        $this->assertSame('Existing Media Vault asset', File::get(public_path($existing)));
        $this->assertFileExists(public_path($saved->photo));
    }

    public function test_guarded_and_nonexistent_assets_do_not_emit_cleanup_failure(): void
    {
        $controller = new class extends Controller
        {
            use InteractsWithAssets;

            public function remove(string $path): bool
            {
                return $this->deleteAsset($path);
            }

            public function compensate(array $paths): void
            {
                $this->compensateUploadedAssets($paths);
            }
        };
        $shared = 'site/img/1700000000_OLDab.png';
        foreach ([$shared, 'site/img/about.jpg', 'site/img/manual.png'] as $path) {
            File::put(public_path($path), 'retained');
        }
        Course::factory()->create(['photo' => $shared]);
        Log::spy();
        foreach ([$shared, 'site/img/about.jpg', 'site/img/manual.png', 'site/img/1700000000_MISSa.png', '../outside.png'] as $path) {
            $this->assertFalse($controller->remove($path));
        }
        $controller->compensate([$shared, 'site/img/about.jpg', 'site/img/manual.png']);
        $this->assertCount(3, $this->files());
        $this->assertDatabaseCount('courses', 1);
        Log::shouldNotHaveReceived('warning');
    }

    public function test_database_cache_programming_exception_is_not_an_outage(): void
    {
        $payload = $this->coursePayload();
        $failure = new QueryException('sqlite', 'delete cache', [], new UnexpectedValueException('Database cache application hook defect'));
        $store = new class(DB::connection(), $failure) extends DatabaseStore
        {
            public function __construct(ConnectionInterface $connection, private Throwable $failure)
            {
                parent::__construct($connection, 'cache', '');
            }

            public function forget($key): bool
            {
                throw $this->failure;
            }
        };
        app('cache')->extend('db-programming', fn () => new Repository($store));
        config(['cache.stores.db-programming' => ['driver' => 'db-programming']]);
        app('cache')->setDefaultDriver('db-programming');
        Log::spy();
        $this->withoutExceptionHandling();
        $caught = null;
        try {
            $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertSame($failure, $caught);
        $this->assertDatabaseCount('courses', 1);
        $this->assertFileExists(public_path(Course::sole()->photo));
        Log::shouldNotHaveReceived('warning');
    }

    public static function deletionCommits(): array
    {
        $cases = [];
        foreach ([Course::class, BlogPost::class] as $class) {
            foreach (['committing', 'committed', 'uncertain'] as $mode) {
                $cases[$class.' '.$mode] = [$class, $mode];
            }
        }

        return $cases;
    }

    #[DataProvider('deletionCommits')]
    public function test_delete_instance_state_follows_effective_commit(string $class, string $mode): void
    {
        $owner = $class::factory()->create();
        $owner->slugRedirects()->create(['old_slug' => 'old-commit']);
        $failure = new LogicException('Deletion commit failure');
        app('events')->listen($mode === 'committed' ? TransactionCommitted::class : TransactionCommitting::class, function () use ($failure, $mode): void {
            if ($mode === 'uncertain') {
                DB::connection()->getPdo()->commit();
            }
            throw $failure;
        });
        $caught = null;
        try {
            $owner->delete();
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertSame($failure, $caught);
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        if ($mode === 'committing') {
            $this->assertTrue($owner->exists);
            $this->assertModelExists($owner);
            $this->assertSame(1, $owner->slugRedirects()->count());
        } else {
            $this->assertFalse($owner->exists);
            $this->assertModelMissing($owner);
            $this->assertSame(0, $owner->slugRedirects()->count());
        }
    }

    #[DataProvider('owners')]
    public function test_repeated_nested_delete_cannot_overwrite_surviving_instance_snapshot(string $class): void
    {
        $owner = $class::factory()->create();
        $owner->slugRedirects()->create(['old_slug' => 'nested-repeat']);
        DB::beginTransaction();
        $this->assertTrue($owner->delete());
        $this->assertNull($owner->delete());
        $this->assertFalse($owner->exists);
        $this->assertSame(1, DB::transactionLevel());
        DB::rollBack();
        $this->assertModelExists($owner);
        $this->assertTrue($owner->exists);
        $this->assertSame(1, $owner->slugRedirects()->count());
        $this->assertTrue($owner->delete());
        $this->assertModelMissing($owner);
        $this->assertFalse($owner->exists);
        $this->assertSame(0, $owner->slugRedirects()->count());
    }

    #[DataProvider('owners')]
    public function test_delete_or_fail_preserves_commit_failure_state_and_same_instance_retry(string $class): void
    {
        $owner = $class::factory()->create();
        $owner->slugRedirects()->create(['old_slug' => 'delete-or-fail']);
        $failure = new LogicException('DeleteOrFail committing failure');
        app('events')->listen(TransactionCommitting::class, function () use ($failure): void {
            throw $failure;
        });
        $caught = null;
        try {
            $owner->deleteOrFail();
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $level = DB::transactionLevel();
        $nativeActive = DB::connection()->getPdo()->inTransaction();
        if ($nativeActive && $level === 0) {
            DB::connection()->getPdo()->rollBack();
        }
        $this->assertSame($failure, $caught);
        $this->assertSame(0, $level);
        $this->assertFalse($nativeActive);
        $this->assertTrue($owner->exists);
        $this->assertModelExists($owner);
        $this->assertSame(1, $owner->slugRedirects()->count());
        app('events')->forget(TransactionCommitting::class);
        $this->assertTrue($owner->deleteOrFail());
        $this->assertFalse($owner->exists);
        $this->assertModelMissing($owner);
        $this->assertSame(0, $owner->slugRedirects()->count());
    }
}
