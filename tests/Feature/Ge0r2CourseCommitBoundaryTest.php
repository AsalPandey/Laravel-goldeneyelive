<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Cache\Repository;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use LogicException;
use PDOException;
use Tests\TestCase;

class Ge0r2CourseCommitBoundaryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private CourseCategory $category;

    private FAQ $faq;

    private string $fixtureRoot;

    private array $temporaryUploads = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
        $this->category = CourseCategory::factory()->create(['status' => 'active']);
        $this->faq = FAQ::factory()->create(['status' => 'active']);
        $this->fixtureRoot = storage_path('framework/testing/ge0r2-commit-'.uniqid());
        File::makeDirectory($this->fixtureRoot.'/site/img/courses', 0755, true);
        $this->app->usePublicPath($this->fixtureRoot);
    }

    /**
     * Exercise real commits without the usual test transaction wrapper.
     *
     * @return list<string>
     */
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

    protected function tearDown(): void
    {
        RefreshDatabaseState::$migrated = false;
        File::deleteDirectory($this->fixtureRoot);
        File::delete($this->temporaryUploads);
        parent::tearDown();
    }

    public function test_normal_create_commits_course_faq_and_uploaded_photo(): void
    {
        $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->payload())
            ->assertRedirect(route('admin.courses.index'))->assertSessionHasNoErrors();
        $course = Course::sole();
        $this->assertSame([$this->faq->id], $course->faqs()->pluck('f_a_q_s.id')->all());
        $this->assertFileExists(public_path($course->photo));
        $this->assertSame(0, DB::transactionLevel());
    }

    public function test_post_commit_cache_failure_reports_success_preserves_assets_and_logs_failure(): void
    {
        Log::spy();
        $store = $this->failingCache();
        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->payload());
        $this->assertDatabaseCount('courses', 1);
        $course = Course::sole();
        $this->assertSame([$this->faq->id], $course->faqs()->pluck('f_a_q_s.id')->all());
        $this->assertSame(0, DB::transactionLevel());
        $this->assertSame(0, $store->transactionLevelAtFailure);
        $this->assertFileExists(public_path($course->photo));
        $response->assertRedirect(route('admin.courses.index'))->assertSessionHas('alert.config');
        $this->assertStringContainsString('Course created successfully.', session('alert.config'));
        Log::shouldHaveReceived('warning')->withArgs(fn (string $message, array $context): bool => $message === 'Course change persisted, but public cache invalidation failed.'
            && $context['key'] === 'homepage_data'
            && $context['exception'] === QueryException::class
            && str_contains($context['message'], 'Injected cache forget failure')
        );
        $this->assertNull(cache()->get('site_used_assets'));
    }

    public function test_primary_faq_write_failure_rolls_back_course_and_removes_new_upload(): void
    {
        DB::unprepared("CREATE TRIGGER fail_faq BEFORE INSERT ON course_faq BEGIN SELECT RAISE(ABORT, 'Injected primary FAQ failure'); END");
        $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->payload())->assertStatus(500);
        $this->assertDatabaseCount('courses', 0);
        $this->assertDatabaseCount('course_faq', 0);
        $this->assertSame([], array_map(fn (\SplFileInfo $file): string => $file->getPathname(), File::allFiles($this->fixtureRoot)));
        $this->assertSame(0, DB::transactionLevel());
    }

    public function test_database_cache_driver_failure_after_real_commit_preserves_success(): void
    {
        Log::spy();
        app('cache')->setDefaultDriver('database');
        cache()->put('homepage_data', ['stale'], 60);
        DB::unprepared("CREATE TRIGGER fail_cache BEFORE DELETE ON cache BEGIN SELECT RAISE(ABORT, 'Injected database cache failure'); END");

        $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->payload())
            ->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseCount('courses', 1);
        $this->assertSame(0, DB::transactionLevel());
        $this->assertSame([$this->faq->id], Course::sole()->faqs()->pluck('f_a_q_s.id')->all());
        $this->assertFileExists(public_path(Course::sole()->photo));
        Log::shouldHaveReceived('warning')->withArgs(fn (string $message, array $context): bool => $context['key'] === 'homepage_data'
            && $context['exception'] === QueryException::class
            && str_contains($context['message'], 'Injected database cache failure')
        );
    }

    public function test_failure_before_commit_is_not_reclassified_as_cache_maintenance(): void
    {
        Log::spy();
        DB::connection()->beforeExecuting(function (string $query): void {
            if (str_starts_with($query, 'insert into "courses"')) {
                throw new LogicException('Injected primary programming error');
            }
        });
        $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->payload())->assertStatus(500);
        $this->assertDatabaseCount('courses', 0);
        $this->assertSame([], array_map(fn (\SplFileInfo $file): string => $file->getPathname(), File::allFiles($this->fixtureRoot)));
        Log::shouldNotHaveReceived('warning');
    }

    public function test_cache_programming_error_propagates_without_deleting_committed_upload(): void
    {
        $this->failingCache(new LogicException('Injected cache programming error'));
        $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->payload())->assertStatus(500);
        $this->assertDatabaseCount('courses', 1);
        $this->assertFileExists(public_path(Course::sole()->photo));
    }

    public function test_update_cache_failure_preserves_saved_course_and_replacement_photo(): void
    {
        $oldPath = 'site/img/courses/1700000000_OLDab.png';
        File::put(public_path($oldPath), 'old photo');
        $course = Course::factory()->create(['category_id' => $this->category->id, 'photo' => $oldPath]);
        Log::spy();
        $this->failingCache();
        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->payload())
            ->assertRedirect(route('admin.courses.index'));
        $this->assertSame('Integrity Course', $course->fresh()->name);
        $this->assertSame([$this->faq->id], $course->fresh()->faqs()->pluck('f_a_q_s.id')->all());
        $this->assertFileExists(public_path($course->fresh()->photo));
        $this->assertFileDoesNotExist(public_path($oldPath));
        Log::shouldHaveReceived('warning');
    }

    public function test_delete_cache_failure_keeps_successful_deletion_result(): void
    {
        $course = Course::factory()->create();
        Log::spy();
        $this->failingCache();
        $this->actingAs($this->admin)->delete(route('admin.courses.destroy', $course))->assertRedirect();
        $this->assertModelMissing($course);
        Log::shouldHaveReceived('warning');
    }

    private function failingCache(?\Exception $failure = null): DatabaseStore
    {
        $store = new class($failure ?? new QueryException('sqlite', 'delete cache', [], new PDOException('Injected cache forget failure'))) extends DatabaseStore
        {
            public ?int $transactionLevelAtFailure = null;

            public function __construct(private \Exception $failure)
            {
                parent::__construct(DB::connection(), 'cache', 'ge0r2-');
            }

            public function forget(mixed $key): bool
            {
                if ($key === 'homepage_data') {
                    $this->transactionLevelAtFailure = DB::transactionLevel();
                    throw $this->failure;
                }

                return parent::forget($key);
            }
        };
        $store->put('site_used_assets', ['stale'], 3600);
        app('cache')->setDefaultDriver('ge0r2');
        app('cache')->extend('ge0r2', fn (): Repository => new Repository($store));
        config(['cache.stores.ge0r2' => ['driver' => 'ge0r2']]);

        return $store;
    }

    private function payload(): array
    {
        $path = dirname($this->fixtureRoot).'/upload-'.bin2hex(random_bytes(12)).'.png';
        $this->temporaryUploads[] = $path;
        File::put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true));

        return [
            'name' => 'Integrity Course', 'slug' => 'integrity-course', 'category_id' => $this->category->id,
            'instructor' => 'Integrity Teacher', 'price' => '1000', 'duration' => 'One month', 'capacity' => '20',
            'description' => 'Integrity description', 'course_outline' => 'Integrity outline', 'status' => 'active',
            'faqs' => [$this->faq->id],
            'photo' => new UploadedFile($path, 'course.png', 'image/png', null, true),
        ];
    }
}
