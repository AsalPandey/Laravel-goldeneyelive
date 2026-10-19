<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\User;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\CourseCategorySeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Cache\Events\ForgettingKey;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use LogicException;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingCategoryRestorationTest extends TestCase
{
    private string $database;

    private string $ignoreArgs;

    private string $mediaDirectory;

    private SharedHostingConnectionProfile $profile;

    private CourseMutation $mutation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ignoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'ge-category-');
        config(['goldeneye.phase_iv_categories' => false, 'goldeneye.phase_iv_courses' => false, 'goldeneye.phase_iv_blog' => false, 'goldeneye.release_containment' => true]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->mutation = new CourseMutation($this->profile);
        $this->mediaDirectory = sys_get_temp_dir().'/ge-category-media-'.Str::uuid();
        $this->app->instance(SharedHostingConnectionProfile::class, $this->profile);
        $this->app->instance(CourseMutation::class, $this->mutation);
        $this->app->instance(ManagedCourseMedia::class, new ManagedCourseMedia($this->profile, $this->mediaDirectory));
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
        }
        if (isset($this->ignoreArgs)) {
            ini_set('zend.exception_ignore_args', $this->ignoreArgs);
        }
        if (isset($this->mediaDirectory) && str_starts_with($this->mediaDirectory, sys_get_temp_dir().'/ge-category-media-')) {
            File::deleteDirectory($this->mediaDirectory);
        }
        parent::tearDown();
    }

    /** @return array<string, mixed> */
    private function payload(array $changes = []): array
    {
        return array_replace(['name' => 'Restored department', 'slug' => 'restored-department', 'status' => 'active',
            'order_priority' => 17, 'description' => 'Department description', 'mutation_id' => (string) Str::uuid(),
            'mutation_scope' => 'category/v1'], $changes);
    }

    public function test_category_opt_in_restores_create_with_a_durable_receipt(): void
    {
        config(['goldeneye.phase_iv_categories' => true]);
        $payload = $this->payload();
        $this->post(route('admin.categories.store'), $payload)->assertRedirect(route('admin.categories.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('course_categories', ['name' => 'Restored department', 'order_priority' => 17]);
        $this->assertDatabaseHas('cms_mutations', ['id' => $payload['mutation_id'], 'scope' => 'category/v1', 'action' => 'category.save']);
    }

    public function test_category_rename_preserves_managed_course_authority(): void
    {
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->create(['category_id' => $category->id, 'status' => 'active']);
        config(['goldeneye.phase_iv_categories' => true, 'goldeneye.phase_iv_courses' => true, 'goldeneye.release_containment' => false]);
        $this->put(route('admin.categories.update', $category), $this->payload())->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'category' => 'Restored department', 'category_slug' => 'restored-department']);
        $this->assertNotNull($course->fresh()->getRawOriginal('current_document_id'));
    }

    public function test_create_edit_delete_and_old_receipts_never_recreate_an_owner(): void
    {
        config(['goldeneye.phase_iv_categories' => true]);
        $create = $this->payload();
        $this->post(route('admin.categories.store'), $create)->assertSessionHasNoErrors();
        $this->post(route('admin.categories.store'), $create)->assertSessionHasNoErrors();
        $category = CourseCategory::firstOrFail();
        $edit = $this->payload(['name' => 'New department', 'slug' => 'New Department', 'order_priority' => '']);
        $this->put(route('admin.categories.update', $category), $edit)->assertSessionHasNoErrors();
        $this->put(route('admin.categories.update', $category), $edit)->assertSessionHasNoErrors();
        $this->post(route('admin.categories.store'), $create)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('course_categories', ['id' => $category->id, 'name' => 'New department', 'slug' => 'new-department', 'order_priority' => 0]);
        $toggle = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::CategoryScope];
        $this->patch(route('admin.categories.toggle-status', $category->id), $toggle)->assertSessionHasNoErrors();
        $this->patch(route('admin.categories.toggle-status', $category->id), $toggle)->assertSessionHasNoErrors();
        $this->assertSame('inactive', $category->fresh()->status);
        $delete = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::CategoryScope];
        $this->delete(route('admin.categories.destroy', $category), $delete)->assertSessionHasNoErrors();
        $this->delete(route('admin.categories.destroy', $category), $delete)->assertSessionHasNoErrors();
        $this->post(route('admin.categories.store'), $create)->assertSessionHasNoErrors();
        $this->put(route('admin.categories.update', $category), $edit)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('course_categories', 0);
        $this->assertDatabaseCount('cms_mutations', 4);
        $this->assertDatabaseCount('slug_redirects', 0);
    }

    /** @return iterable<string, array{array<string, mixed>, string}> */
    public static function invalidCategoryInputs(): iterable
    {
        yield 'name' => [['name' => ''], 'name'];
        yield 'slug' => [['slug' => '!!!'], 'slug'];
        yield 'slug length' => [['slug' => str_repeat('s', 256)], 'slug'];
        yield 'status' => [['status' => 'draft'], 'status'];
        yield 'negative order' => [['order_priority' => -1], 'order_priority'];
        yield 'maximum order' => [['order_priority' => 10000], 'order_priority'];
        yield 'description' => [['description' => str_repeat('d', 10001)], 'description'];
        yield 'missing receipt' => [['mutation_id' => null], 'mutation_id'];
        yield 'wrong scope' => [['mutation_scope' => 'course/v1'], 'mutation_scope'];
        yield 'private reference' => [['description' => '<img src="/cms-managed/x.png">'], 'description'];
        yield 'invalid image path' => [['image_path' => '../private/image.png'], 'image_path'];
    }

    #[DataProvider('invalidCategoryInputs')]
    public function test_invalid_inputs_reject_without_partial_state(array $changes, string $field): void
    {
        config(['goldeneye.phase_iv_categories' => true]);
        $this->post(route('admin.categories.store'), $this->payload($changes))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('course_categories', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_slug_and_receipt_conflicts_have_normal_validation(): void
    {
        config(['goldeneye.phase_iv_categories' => true]);
        $payload = $this->payload();
        $this->post(route('admin.categories.store'), $payload)->assertSessionHasNoErrors();
        $this->post(route('admin.categories.store'), array_replace($payload, ['name' => 'Changed intent']))->assertSessionHasErrors('mutation_id');
        $this->post(route('admin.categories.store'), $this->payload())->assertSessionHasErrors('slug');
        $category = CourseCategory::firstOrFail();
        foreach (['actor', 'action'] as $conflict) {
            try {
                if ($conflict === 'actor') {
                    $this->mutation->saveCategory($payload['mutation_id'], 'other actor', null, []);
                } else {
                    $this->mutation->deleteCategory($payload['mutation_id'], 'user:'.auth()->id(), $category->id);
                }
                $this->fail('Conflicting claim was admitted.');
            } catch (CourseMutationRejected $error) {
                $this->assertSame('mutation_id', $error->field);
            }
        }
        $this->assertDatabaseCount('cms_mutations', 1);
    }

    public function test_delete_refuses_even_inactive_courses_until_qualified_reassignment(): void
    {
        $old = CourseCategory::factory()->create();
        $new = CourseCategory::factory()->create();
        $course = Course::factory()->create(['category_id' => $old->id, 'status' => 'inactive']);
        config(['goldeneye.phase_iv_categories' => true]);
        $identity = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::CategoryScope];
        $this->delete(route('admin.categories.destroy', $old), $identity)->assertSessionHasErrors('courses');
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertSame($old->id, $course->fresh()->category_id);
        $course->courseCategory()->associate($new);
        $course->saveOrFail();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'category_id' => $new->id, 'category' => $new->name, 'category_slug' => $new->slug]);
        $this->delete(route('admin.categories.destroy', $old), $identity)->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('course_categories', ['id' => $old->id]);
        $this->assertDatabaseCount('courses', 1);
    }

    public function test_staff_creation_is_inactive_and_mutation_permissions_are_preserved(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->actingAs($staff);
        config(['goldeneye.phase_iv_categories' => true]);
        $this->post(route('admin.categories.store'), $this->payload())->assertSessionHasNoErrors();
        $category = CourseCategory::firstOrFail();
        $this->assertSame('inactive', $category->status);
        $this->put(route('admin.categories.update', $category), $this->payload())->assertForbidden();
        $this->patch(route('admin.categories.toggle-status', $category->id), [])->assertForbidden();
        $this->delete(route('admin.categories.destroy', $category), [])->assertForbidden();
        auth()->logout();
        $this->post(route('admin.categories.store'), $this->payload())->assertRedirect(route('login'));
    }

    public function test_default_containment_includes_status_and_preserves_other_modules(): void
    {
        $category = CourseCategory::factory()->create();
        $this->post(route('admin.categories.store'), $this->payload())->assertStatus(503);
        $this->patch(route('admin.categories.toggle-status', $category->id), [])->assertStatus(503);
        config(['goldeneye.phase_iv_categories' => true]);
        $this->post(route('admin.courses.store'), [])->assertStatus(503);
        $this->post(route('admin.blog.store'), [])->assertStatus(503);
        $this->post(route('admin.teachers.store'), [])->assertStatus(503);
    }

    public function test_legacy_seed_helpers_single_course_relations_and_native_documents_work(): void
    {
        config(['goldeneye.phase_iv_categories' => true]);
        $category = CourseCategory::updateOrCreate(['slug' => 'seed-category'], ['name' => 'Seed department']);
        CourseCategory::updateOrCreate(['slug' => 'seed-category'], ['name' => 'Seed revision']);
        $course = $category->courses()->create(Course::factory()->make(['slug' => 'related-course'])->getAttributes());
        $this->assertSame($category->id, $course->category_id);
        $this->assertSame('Seed revision', $course->category);
        $this->assertCount(1, $category->fresh()->courses);
        $this->assertSame($category->id, $course->courseCategory->id);
        $category->updateQuietly(['name' => 'Quiet revision']);
        $this->assertSame('Quiet revision', $course->fresh()->category);
        $this->assertNotNull($course->fresh()->getRawOriginal('current_document_id'));
    }

    /** @return iterable<string, array{string}> */
    public static function unsupportedCategoryWriters(): iterable
    {
        foreach (['update', 'delete', 'base-update', 'upsert', 'push', 'increment', 'saveMany', 'createMany', 'forceCreateMany', 'saveManyQuietly', 'createManyQuietly', 'forceCreateManyQuietly'] as $writer) {
            yield $writer => [$writer];
        }
    }

    #[DataProvider('unsupportedCategoryWriters')]
    public function test_unsupported_bulk_writers_reject_before_any_owner_write(string $writer): void
    {
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->make();
        config(['goldeneye.phase_iv_categories' => true]);
        DB::connection()->enableQueryLog();
        DB::connection()->flushQueryLog();
        try {
            match ($writer) {
                'update' => CourseCategory::whereKey($category->id)->update(['name' => 'Unsafe']),
                'delete' => CourseCategory::whereKey($category->id)->delete(),
                'base-update' => CourseCategory::query()->toBase()->update(['name' => 'Unsafe']),
                'upsert' => CourseCategory::upsert([['name' => 'Unsafe']], 'slug'),
                'push' => $category->push(),
                'increment' => $category->increment('order_priority'),
                'saveMany' => $category->courses()->saveMany([$course]),
                'createMany' => $category->courses()->createMany([$course->getAttributes()]),
                'forceCreateMany' => $category->courses()->forceCreateMany([$course->getAttributes()]),
                'saveManyQuietly' => $category->courses()->saveManyQuietly([$course]),
                'createManyQuietly' => $category->courses()->createManyQuietly([$course->getAttributes()]),
                'forceCreateManyQuietly' => $category->courses()->forceCreateManyQuietly([$course->getAttributes()]),
            };
            $this->fail('Unsupported writer was admitted.');
        } catch (LogicException) {
            $this->assertSame([], DB::connection()->getQueryLog());
            $this->assertSame(0, DB::connection()->transactionLevel());
        }
        $this->assertDatabaseCount('courses', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    private function rejectCategoryHead(): void
    {
        DB::unprepared(config('database.default') === 'mysql'
            ? "CREATE TRIGGER reject_category_head BEFORE UPDATE ON course_categories FOR EACH ROW BEGIN IF NEW.current_document_id IS NOT NULL AND NOT (NEW.current_document_id <=> OLD.current_document_id) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='late-category-failure'; END IF; END"
            : "CREATE TRIGGER reject_category_head BEFORE UPDATE OF current_document_id ON course_categories BEGIN SELECT RAISE(ABORT, 'late-category-failure'); END");
    }

    public function test_late_failure_rolls_back_category_course_documents_receipt_and_public_state(): void
    {
        $category = CourseCategory::factory()->create(['name' => 'Original department', 'slug' => 'original-department']);
        $course = Course::factory()->create(['category_id' => $category->id, 'category' => $category->name, 'category_slug' => $category->slug, 'status' => 'active']);
        $this->rejectCategoryHead();
        try {
            $this->mutation->saveCategory((string) Str::uuid(), 'test', $category->id, ['name' => 'Rejected department', 'slug' => 'rejected-department']);
            $this->fail('Late SQL failure must escape.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('late-category-failure', $error->getMessage());
        }
        $this->assertSame('RolledBack', $this->mutation->lastOutcome['state']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'category' => 'Original department', 'category_slug' => 'original-department']);
        $this->assertDatabaseHas('course_categories', ['id' => $category->id, 'slug' => 'original-department']);
        foreach (['cms_mutations', 'cms_content_documents', 'cms_document_admissions', 'cms_media_references'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
        $this->get(route('courses-detail', $course->slug))->assertOk()->assertSee('Original department')->assertDontSee('Rejected department');
    }

    public function test_caller_preserves_parent_and_sibling_work_after_late_child_failure(): void
    {
        $category = CourseCategory::factory()->create();
        $this->rejectCategoryHead();
        $caller = $this->profile->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $caller->exec("UPDATE course_categories SET description='Parent description' WHERE id=".$category->id);
            try {
                $context->saveCategory($this->mutation, (string) Str::uuid(), 'test', $category->id, ['name' => 'Rejected child']);
                $this->fail('Late child failure must escape.');
            } catch (PDOException $error) {
                $this->assertStringContainsString('late-category-failure', $error->getMessage());
                $this->assertTrue($caller->inTransaction());
            }
            $caller->exec('UPDATE course_categories SET order_priority=26 WHERE id='.$category->id);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('course_categories', ['id' => $category->id, 'name' => $category->name, 'description' => 'Parent description', 'order_priority' => 26]);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_successful_child_is_provisional_until_caller_rollback(): void
    {
        $category = CourseCategory::factory()->create();
        $caller = $this->profile->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $result = $context->saveCategory($this->mutation, (string) Str::uuid(), 'test', $category->id, ['name' => 'Provisional']);
            $this->assertSame('Provisional', $result['state']);
            $this->assertTrue($caller->inTransaction());
            $context->rollBack();
        } finally {
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('course_categories', ['id' => $category->id, 'name' => $category->name]);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_foreign_framework_root_is_not_disposed_by_model_adapter(): void
    {
        $category = CourseCategory::factory()->create();
        config(['goldeneye.phase_iv_categories' => true]);
        DB::beginTransaction();
        try {
            $category->update(['name' => 'Must reject']);
            $this->fail('Foreign root was admitted.');
        } catch (LogicException) {
            $this->assertSame(1, DB::connection()->transactionLevel());
            $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        } finally {
            DB::rollBack();
        }
    }

    public function test_public_consumers_follow_committed_names_links_order_and_visibility(): void
    {
        $category = CourseCategory::factory()->create(['name' => 'Original pathway', 'slug' => 'original-pathway', 'status' => 'active']);
        $course = Course::factory()->create(['name' => 'Public learning course', 'category_id' => $category->id, 'category' => $category->name, 'category_slug' => $category->slug, 'status' => 'active']);
        config(['goldeneye.phase_iv_categories' => true]);
        $this->get('/')->assertOk()->assertSee('Original pathway');
        $this->put(route('admin.categories.update', $category), $this->payload(['name' => 'New public pathway', 'slug' => 'new-public-pathway']))->assertSessionHasNoErrors();
        foreach (['/', route('courses-all'), route('courses-detail', $course->slug), route('catalogue')] as $url) {
            $this->get($url)->assertOk()->assertSee('New public pathway')->assertDontSee('Original pathway');
        }
        $this->get(route('course-category', 'new-public-pathway'))->assertStatus(301)->assertRedirect(route('courses-all', ['category' => 'new-public-pathway']));
        $this->get(route('courses-all', ['category' => 'new-public-pathway']))->assertSee('Public learning course');
        $this->assertDatabaseCount('slug_redirects', 0);
        $toggle = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::CategoryScope];
        $this->patch(route('admin.categories.toggle-status', $category->id), $toggle)->assertSessionHasNoErrors();
        $this->get(route('courses-detail', $course->slug))->assertNotFound();
        $this->get(route('courses-all'))->assertDontSee('Public learning course')->assertDontSee('New public pathway');
    }

    public function test_committed_cache_failure_is_truthful_and_recoverable_without_stale_homepage(): void
    {
        $category = CourseCategory::factory()->create(['status' => 'active', 'name' => 'Cached old name']);
        Course::factory()->create(['category_id' => $category->id, 'status' => 'active']);
        config(['goldeneye.phase_iv_categories' => true]);
        $this->get('/')->assertOk();
        Event::listen(ForgettingKey::class, static function (ForgettingKey $event): void {
            if ($event->key === 'homepage_data') {
                throw new \RuntimeException('cache unavailable');
            }
        });
        $payload = $this->payload(['name' => 'Committed current name']);
        $this->put(route('admin.categories.update', $category), $payload)->assertSessionHas('status', 'Category saved. The public cache refresh is pending.');
        $this->assertDatabaseHas('cms_mutations', ['id' => $payload['mutation_id'], 'cache_pending' => 1]);
        $this->get('/')->assertOk()->assertSee('Committed current name')->assertDontSee('Cached old name');
        Event::forget(ForgettingKey::class);
        $result = app(CourseCacheInvalidation::class)->flush('category');
        $this->assertFalse($result['pending']);
        $this->assertSame(1, $result['completed']);
        $this->artisan('courses:recover', ['--limit' => 1])->assertExitCode(0);
    }

    private function image(string $name = 'category.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aRZkAAAAASUVORK5CYII=').$name);
    }

    public function test_managed_category_image_holds_replacement_removal_and_deferred_cleanup(): void
    {
        config(['goldeneye.phase_iv_categories' => true]);
        $payload = $this->payload(['image' => $this->image()]);
        $this->post(route('admin.categories.store'), $payload)->assertSessionHasNoErrors();
        $category = CourseCategory::firstOrFail();
        $first = $category->getRawOriginal('image_asset_id');
        config(['goldeneye.phase_iv_categories' => false]);
        Course::factory()->create(['category_id' => $category->id, 'status' => 'active']);
        config(['goldeneye.phase_iv_categories' => true]);
        $this->get(route('catalogue'))->assertOk()->assertSee('/cms-media/');
        $hold = DB::table('cms_document_holds')->where('audience', 'public')->where('document_id', $category->getRawOriginal('current_document_id'))->value('id');
        $heldUrl = route('courses.managed-media', ['hold' => $hold, 'asset' => $first]);
        $this->get($heldUrl)->assertOk();
        $this->put(route('admin.categories.update', $category), $this->payload(['image_path' => '']))->assertSessionHasNoErrors();
        $this->assertSame($first, $category->fresh()->getRawOriginal('image_asset_id'));
        $this->get(route('admin.categories.edit', $category))->assertOk()->assertSee('/cms-media/')->assertSee('name="image_path"', false);
        $this->put(route('admin.categories.update', $category), $this->payload(['image' => $this->image('replacement.png')]))->assertSessionHasNoErrors();
        $second = $category->fresh()->getRawOriginal('image_asset_id');
        $this->assertNotSame($first, $second);
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->assertSame(0, app(ManagedCourseMedia::class)->collect()['deleted']);
        $this->get($heldUrl)->assertOk();
        $this->put(route('admin.categories.update', $category), $this->payload(['remove_image' => '1']))->assertSessionHasNoErrors();
        $this->assertNull($category->fresh()->getRawOriginal('image_asset_id'));
        DB::table('cms_document_holds')->delete();
        $this->assertSame(2, app(ManagedCourseMedia::class)->collect()['deleted']);
        $this->post(route('admin.categories.store'), $payload)->assertSessionHasNoErrors();
        $this->assertNull($category->fresh()->getRawOriginal('image_asset_id'));
    }

    public function test_failed_image_sql_retains_old_and_new_bytes_and_legacy_edits_remain_supported(): void
    {
        $category = CourseCategory::factory()->create(['image' => 'site/img/cat-1.jpg']);
        config(['goldeneye.phase_iv_categories' => true]);
        $this->put(route('admin.categories.update', $category), $this->payload(['image_path' => 'site/img/cat-1.jpg']))->assertSessionHasNoErrors();
        $this->assertNull($category->fresh()->getRawOriginal('image_asset_id'));
        $this->put(route('admin.categories.update', $category), $this->payload(['image' => $this->image()]))->assertSessionHasNoErrors();
        $old = $category->fresh()->getRawOriginal('image_asset_id');
        $new = app(ManagedCourseMedia::class)->stage($this->image('failed.png'), (string) Str::uuid(), 'test', 'category');
        $this->rejectCategoryHead();
        try {
            $this->mutation->saveCategory((string) Str::uuid(), 'test', $category->id, ['name' => 'Failed image edit'], $new);
            $this->fail('Late failure did not escape.');
        } catch (PDOException) {
            $this->assertSame($old, $category->fresh()->getRawOriginal('image_asset_id'));
        }
        foreach ([$old, $new] as $asset) {
            $key = DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
            $this->assertFileExists($this->mediaDirectory.'/'.$key);
        }
        $this->assertFileExists(public_path('site/img/cat-1.jpg'));
    }

    public function test_category_only_opt_in_preserves_contained_course_edits_and_faq_memberships(): void
    {
        $category = CourseCategory::factory()->create();
        $other = CourseCategory::factory()->create();
        $course = Course::factory()->create(['category_id' => $category->id, 'status' => 'active']);
        $faq = FAQ::factory()->create(['status' => 'active']);
        config(['goldeneye.phase_iv_categories' => true]);
        $this->get(route('admin.courses.edit', $course))->assertOk()->assertSee('mutation_id');
        $payload = array_intersect_key($course->getAttributes(), array_flip(['name', 'slug', 'price', 'duration', 'instructor', 'capacity', 'description', 'course_outline', 'status']));
        $payload += ['category_id' => $other->id, 'mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::Scope, 'faqs' => [$faq->id]];
        $this->put(route('admin.courses.update', $course), $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'category_id' => $other->id, 'category' => $other->name]);
        $this->put(route('admin.faq.update', $faq->id), ['question' => 'Restored membership question', 'answer' => 'Preserved answer', 'status' => 'active', 'order_priority' => 1, 'courses' => [$course->id]])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('course_faq', ['course_id' => $course->id, 'faq_id' => $faq->id]);
        $this->assertFalse(config('goldeneye.phase_iv_courses'));
        $this->assertFalse(config('goldeneye.phase_iv_blog'));
    }

    public function test_named_category_owner_rejects_a_different_native_profile_before_sql(): void
    {
        $other = tempnam(sys_get_temp_dir(), 'ge-category-other-');
        $configuration = config('database.connections.'.config('database.default'));
        if (config('database.default') === 'mysql') {
            $configuration['database'] = 'phase_iv_c_unselected';
        } else {
            $configuration['database'] = $other;
        }
        config(['goldeneye.phase_iv_categories' => true, 'database.connections.category_other' => $configuration]);
        $category = new CourseCategory(['name' => 'Wrong owner', 'slug' => 'wrong-owner']);
        $category->setConnection('category_other');
        try {
            $category->save();
            $this->fail('A mismatching owner must reject.');
        } catch (LogicException) {
            $this->assertDatabaseCount('course_categories', 0);
            $this->assertDatabaseCount('cms_mutations', 0);
        } finally {
            DB::purge('category_other');
            unlink($other);
        }
    }

    public function test_category_migration_rolls_back_and_reapplies_without_losing_legacy_relationships(): void
    {
        $category = CourseCategory::factory()->create(['image' => 'site/img/cat-1.jpg']);
        $course = Course::factory()->create(['category_id' => $category->id]);
        $this->artisan('migrate:rollback', ['--step' => 3, '--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->assertFalse(Schema::hasColumn('course_categories', 'current_document_id'));
        $this->assertDatabaseHas('course_categories', ['id' => $category->id, 'image' => 'site/img/cat-1.jpg']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'category_id' => $category->id]);
        $this->artisan('migrate', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->assertNull($category->fresh()->getRawOriginal('current_document_id'));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'category_id' => $category->id]);
    }

    public function test_maintained_category_seeder_replays_through_the_same_native_owner(): void
    {
        config(['goldeneye.phase_iv_categories' => true]);
        $this->seed(CourseCategorySeeder::class);
        $count = CourseCategory::count();
        $category = CourseCategory::firstOrFail();
        $canonicalName = $category->name;
        $course = Course::factory()->create(['category_id' => $category->id]);
        $category->update(['name' => 'Temporary department label']);
        $this->assertSame('Temporary department label', $course->fresh()->category);
        $this->seed(CourseCategorySeeder::class);
        $this->assertSame($count, CourseCategory::count());
        $this->assertSame($canonicalName, $course->fresh()->category);
        $this->assertSame($canonicalName, $category->fresh()->name);
        $this->assertNotNull($category->fresh()->getRawOriginal('current_document_id'));
    }

    public function test_category_course_and_blog_heads_share_the_existing_media_retirement_barrier(): void
    {
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->create();
        $blog = BlogPost::factory()->draft()->create();
        $media = app(ManagedCourseMedia::class);
        $asset = $media->stage($this->image(), (string) Str::uuid(), 'shared', 'category');
        $this->mutation->saveCategory((string) Str::uuid(), 'shared', $category->id, [], $asset);
        $this->mutation->save((string) Str::uuid(), 'shared', $course->id, [], null, $asset);
        $this->mutation->saveBlog((string) Str::uuid(), 'shared', $blog->id, [], null, $asset);
        $key = DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->mutation->deleteCategory((string) Str::uuid(), 'shared', $category->id);
        $this->assertSame(0, $media->collect()['deleted']);
        $this->assertFileExists($this->mediaDirectory.'/'.$key);
        $this->mutation->delete((string) Str::uuid(), 'shared', $course->id);
        $this->assertSame(0, $media->collect()['deleted']);
        $this->assertFileExists($this->mediaDirectory.'/'.$key);
        $this->mutation->deleteBlog((string) Str::uuid(), 'shared', $blog->id);
        $this->assertSame(1, $media->collect()['deleted']);
        $this->assertFileDoesNotExist($this->mediaDirectory.'/'.$key);
    }

    public function test_named_inverse_relation_cannot_write_a_course_on_the_ambient_writer(): void
    {
        $category = CourseCategory::factory()->create(['name' => 'Main writer category']);
        $course = Course::factory()->create(['category_id' => null]);
        $other = tempnam(sys_get_temp_dir(), 'ge-category-relation-');
        config(['database.connections.category_other' => ['driver' => 'sqlite', 'database' => $other, 'prefix' => '', 'foreign_key_constraints' => true]]);
        $this->artisan('migrate', ['--database' => 'category_other', '--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $foreign = CourseCategory::factory()->connection('category_other')->create(['name' => 'Other writer category']);
        $this->assertSame($category->id, $foreign->id, 'Use colliding real owner IDs in different databases.');
        config(['goldeneye.phase_iv_categories' => true]);
        try {
            $foreign->courses()->save($course);
            $this->assertNull($course->fresh()->category_id, 'A foreign Category relation silently assigned the default writer Course.');
            $this->fail('A foreign Category relation must reject.');
        } catch (LogicException) {
            $this->assertDatabaseHas('courses', ['id' => $course->id, 'category_id' => null]);
            $this->assertDatabaseCount('cms_mutations', 0);
        } finally {
            DB::purge('category_other');
            unlink($other);
        }
    }

    public function test_same_writer_inverse_save_and_quiet_helpers_preserve_assignment(): void
    {
        $category = CourseCategory::factory()->create();
        $first = Course::factory()->create(['category_id' => null]);
        $second = Course::factory()->create(['category_id' => null]);
        config(['goldeneye.phase_iv_categories' => true]);
        $category->courses()->save($first);
        $category->courses()->saveQuietly($second);
        $this->assertSame($category->id, $first->fresh()->category_id);
        $this->assertSame($category->id, $second->fresh()->category_id);
        $this->assertSame($category->name, $first->fresh()->category);
        $this->assertSame($category->name, $second->fresh()->category);
        config(['database.connections.category_alias' => config('database.connections.'.config('database.default'))]);
        try {
            $alias = CourseCategory::on('category_alias')->findOrFail($category->id);
            $alias->courses()->save($first);
        } finally {
            DB::purge('category_alias');
        }
        $this->assertCount(2, $category->fresh()->courses);
        $this->assertDatabaseCount('cms_mutations', 3);
    }

    public function test_category_only_course_content_edit_preserves_existing_managed_photo_from_its_form(): void
    {
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->create(['category_id' => $category->id]);
        $asset = app(ManagedCourseMedia::class)->stage($this->image(), (string) Str::uuid(), 'test');
        $this->mutation->save((string) Str::uuid(), 'test', $course->id, [], null, $asset);
        config(['goldeneye.phase_iv_categories' => true]);
        $this->get(route('admin.courses.edit', $course))->assertOk()->assertSee('name="photo_path"', false);
        $payload = array_intersect_key($course->getAttributes(), array_flip(['name', 'slug', 'price', 'duration', 'instructor', 'capacity', 'description', 'course_outline', 'status']));
        $payload += ['category_id' => $category->id, 'mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::Scope, 'photo_path' => ''];
        $this->put(route('admin.courses.update', $course), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($asset, $course->fresh()->getRawOriginal('photo_asset_id'));
        $payload['mutation_id'] = (string) Str::uuid();
        $payload['photo'] = $this->image('blocked.png');
        $this->put(route('admin.courses.update', $course), $payload)->assertStatus(503);
        unset($payload['photo']);
        $payload['photo_path'] = 'site/img/carousel-1.png';
        $this->put(route('admin.courses.update', $course), $payload)->assertStatus(503);
        $this->assertSame($asset, $course->fresh()->getRawOriginal('photo_asset_id'));
        $this->assertDatabaseCount('cms_mutations', 2);
    }
}
