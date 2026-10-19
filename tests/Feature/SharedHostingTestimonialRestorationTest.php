<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\FAQ;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\SharedHostingConnectionProfile;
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

final class SharedHostingTestimonialRestorationTest extends TestCase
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
        $this->database = tempnam(sys_get_temp_dir(), 'ge-testimonial-');
        config(['goldeneye.phase_iv_testimonials' => false, 'goldeneye.phase_iv_categories' => false, 'goldeneye.phase_iv_courses' => false, 'goldeneye.phase_iv_blog' => false, 'goldeneye.release_containment' => true]);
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
        $this->mediaDirectory = sys_get_temp_dir().'/ge-testimonial-media-'.Str::uuid();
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
        if (isset($this->mediaDirectory) && str_starts_with($this->mediaDirectory, sys_get_temp_dir().'/ge-testimonial-media-')) {
            File::deleteDirectory($this->mediaDirectory);
        }
        parent::tearDown();
    }

    /** @return array<string, mixed> */
    private function payload(array $changes = []): array
    {
        return array_replace(['student_name' => 'Restored Testimonial', 'content' => 'Original learner quote', 'rating' => 4, 'status' => 'active', 'is_featured' => true, 'mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'testimonial/v1'], $changes);
    }

    public function test_testimonial_opt_in_restores_create_with_a_durable_receipt(): void
    {
        config(['goldeneye.phase_iv_testimonials' => true]);
        $payload = $this->payload();
        $this->post(route('admin.testimonials.store'), $payload)->assertRedirect(route('admin.testimonials.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('testimonials', ['student_name' => 'Restored Testimonial', 'rating' => 4]);
        $this->assertDatabaseHas('cms_mutations', ['id' => $payload['mutation_id'], 'scope' => 'testimonial/v1', 'action' => 'testimonial.save']);
    }

    public function test_staff_creation_is_inactive_and_mutation_permissions_are_preserved(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->actingAs($staff);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->post(route('admin.testimonials.store'), $this->payload())->assertSessionHasNoErrors();
        $testimonial = Testimonial::firstOrFail();
        $this->assertSame('inactive', $testimonial->status);
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload())->assertForbidden();
        $this->patch(route('admin.testimonials.toggle-status', $testimonial->id), [])->assertForbidden();
        $this->delete(route('admin.testimonials.destroy', $testimonial), [])->assertForbidden();
        auth()->logout();
        $this->post(route('admin.testimonials.store'), $this->payload())->assertRedirect(route('login'));
    }

    private function rejectTestimonialHead(): void
    {
        DB::unprepared(config('database.default') === 'mysql'
            ? "CREATE TRIGGER reject_testimonial_head BEFORE UPDATE ON testimonials FOR EACH ROW BEGIN IF NEW.current_document_id IS NOT NULL AND NOT (NEW.current_document_id <=> OLD.current_document_id) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='late-testimonial-failure'; END IF; END"
            : "CREATE TRIGGER reject_testimonial_head BEFORE UPDATE OF current_document_id ON testimonials BEGIN SELECT RAISE(ABORT, 'late-testimonial-failure'); END");
    }

    public function test_caller_preserves_parent_and_sibling_work_after_late_child_failure(): void
    {
        $testimonial = Testimonial::factory()->create();
        $this->rejectTestimonialHead();
        $caller = $this->profile->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $caller->exec("UPDATE testimonials SET content='Parent description' WHERE id=".$testimonial->id);
            try {
                $context->saveTestimonial($this->mutation, (string) Str::uuid(), 'test', $testimonial->id, ['student_name' => 'Rejected child']);
                $this->fail('Late child failure must escape.');
            } catch (PDOException $error) {
                $this->assertStringContainsString('late-testimonial-failure', $error->getMessage());
                $this->assertTrue($caller->inTransaction());
            }
            $caller->exec('UPDATE testimonials SET is_featured=1 WHERE id='.$testimonial->id);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('testimonials', ['id' => $testimonial->id, 'student_name' => $testimonial->student_name, 'content' => 'Parent description', 'is_featured' => 1]);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_successful_child_is_provisional_until_caller_rollback(): void
    {
        $testimonial = Testimonial::factory()->create();
        $caller = $this->profile->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $result = $context->saveTestimonial($this->mutation, (string) Str::uuid(), 'test', $testimonial->id, ['student_name' => 'Provisional']);
            $this->assertSame('Provisional', $result['state']);
            $this->assertTrue($caller->inTransaction());
            $context->rollBack();
        } finally {
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('testimonials', ['id' => $testimonial->id, 'student_name' => $testimonial->student_name]);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_foreign_framework_root_is_not_disposed_by_model_adapter(): void
    {
        $testimonial = Testimonial::factory()->create();
        config(['goldeneye.phase_iv_testimonials' => true]);
        DB::beginTransaction();
        try {
            $testimonial->update(['student_name' => 'Must reject']);
            $this->fail('Foreign root was admitted.');
        } catch (LogicException) {
            $this->assertSame(1, DB::connection()->transactionLevel());
            $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        } finally {
            DB::rollBack();
        }
    }

    public function test_committed_cache_failure_is_truthful_and_recoverable_without_stale_homepage(): void
    {
        $testimonial = Testimonial::factory()->create(['status' => 'active', 'student_name' => 'Cached old name']);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->get('/')->assertOk();
        Event::listen(ForgettingKey::class, static function (ForgettingKey $event): void {
            if ($event->key === 'homepage_data') {
                throw new \RuntimeException('cache unavailable');
            }
        });
        $payload = $this->payload(['student_name' => 'Committed current name']);
        $this->put(route('admin.testimonials.update', $testimonial), $payload)->assertSessionHas('status', 'Testimonial saved. The public cache refresh is pending.');
        $this->assertDatabaseHas('cms_mutations', ['id' => $payload['mutation_id'], 'cache_pending' => 1]);
        $this->get('/')->assertOk()->assertSee('Committed current name')->assertDontSee('Cached old name');
        Event::forget(ForgettingKey::class);
        $result = app(CourseCacheInvalidation::class)->flush('testimonial');
        $this->assertFalse($result['pending']);
        $this->assertSame(1, $result['completed']);
        $this->artisan('courses:recover', ['--limit' => 1])->assertExitCode(0);
    }

    private function image(string $name = 'testimonial.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aRZkAAAAASUVORK5CYII=').$name);
    }

    public function test_managed_testimonial_image_holds_replacement_removal_and_deferred_cleanup(): void
    {
        config(['goldeneye.phase_iv_testimonials' => true]);
        $payload = $this->payload(['photo' => $this->image()]);
        $this->post(route('admin.testimonials.store'), $payload)->assertSessionHasNoErrors();
        $testimonial = Testimonial::firstOrFail();
        $first = $testimonial->getRawOriginal('photo_asset_id');
        config(['goldeneye.phase_iv_testimonials' => false]);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->get('/')->assertOk()->assertSee('/cms-media/');
        $hold = DB::table('cms_document_holds')->where('audience', 'public')->where('document_id', $testimonial->getRawOriginal('current_document_id'))->value('id');
        $heldUrl = route('courses.managed-media', ['hold' => $hold, 'asset' => $first]);
        $this->get($heldUrl)->assertOk();
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload(['photo_path' => '']))->assertSessionHasNoErrors();
        $this->assertSame($first, $testimonial->fresh()->getRawOriginal('photo_asset_id'));
        $this->get(route('admin.testimonials.edit', $testimonial))->assertOk()->assertSee('/cms-media/')->assertSee('name="photo_path"', false);
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload(['photo' => $this->image('replacement.png')]))->assertSessionHasNoErrors();
        $second = $testimonial->fresh()->getRawOriginal('photo_asset_id');
        $this->assertNotSame($first, $second);
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->assertSame(0, app(ManagedCourseMedia::class)->collect()['deleted']);
        $this->get($heldUrl)->assertOk();
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload(['remove_photo' => '1']))->assertSessionHasNoErrors();
        $this->assertNull($testimonial->fresh()->getRawOriginal('photo_asset_id'));
        DB::table('cms_document_holds')->delete();
        $this->assertSame(2, app(ManagedCourseMedia::class)->collect()['deleted']);
        $this->post(route('admin.testimonials.store'), $payload)->assertSessionHasNoErrors();
        $this->assertNull($testimonial->fresh()->getRawOriginal('photo_asset_id'));
    }

    public function test_failed_image_sql_retains_old_and_new_bytes_and_legacy_edits_remain_supported(): void
    {
        $testimonial = Testimonial::factory()->create(['photo' => 'site/img/team-1.jpg']);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload(['photo_path' => 'site/img/team-1.jpg']))->assertSessionHasNoErrors();
        $this->assertNull($testimonial->fresh()->getRawOriginal('photo_asset_id'));
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload(['photo' => $this->image()]))->assertSessionHasNoErrors();
        $old = $testimonial->fresh()->getRawOriginal('photo_asset_id');
        $new = app(ManagedCourseMedia::class)->stage($this->image('failed.png'), (string) Str::uuid(), 'test', 'testimonial');
        $this->rejectTestimonialHead();
        try {
            $this->mutation->saveTestimonial((string) Str::uuid(), 'test', $testimonial->id, ['student_name' => 'Failed image edit'], $new);
            $this->fail('Late failure did not escape.');
        } catch (PDOException) {
            $this->assertSame($old, $testimonial->fresh()->getRawOriginal('photo_asset_id'));
        }
        foreach ([$old, $new] as $asset) {
            $key = DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
            $this->assertFileExists($this->mediaDirectory.'/'.$key);
        }
        $this->assertFileExists(public_path('site/img/team-1.jpg'));
    }

    public function test_named_testimonial_owner_rejects_a_different_native_profile_before_sql(): void
    {
        $other = tempnam(sys_get_temp_dir(), 'ge-testimonial-other-');
        $configuration = config('database.connections.'.config('database.default'));
        if (config('database.default') === 'mysql') {
            $configuration['database'] = 'phase_iv_c_unselected';
        } else {
            $configuration['database'] = $other;
        }
        config(['goldeneye.phase_iv_testimonials' => true, 'database.connections.testimonial_other' => $configuration]);
        $testimonial = new Testimonial(['student_name' => 'Wrong owner']);
        $testimonial->setConnection('testimonial_other');
        try {
            $testimonial->save();
            $this->fail('A mismatching owner must reject.');
        } catch (LogicException) {
            $this->assertDatabaseCount('testimonials', 0);
            $this->assertDatabaseCount('cms_mutations', 0);
        } finally {
            DB::purge('testimonial_other');
            unlink($other);
        }
    }

    public function test_testimonial_course_and_blog_heads_share_the_existing_media_retirement_barrier(): void
    {
        $testimonial = Testimonial::factory()->create();
        $course = Course::factory()->create();
        $blog = BlogPost::factory()->draft()->create();
        $media = app(ManagedCourseMedia::class);
        $asset = $media->stage($this->image(), (string) Str::uuid(), 'shared', 'testimonial');
        $this->mutation->saveTestimonial((string) Str::uuid(), 'shared', $testimonial->id, [], $asset);
        $this->mutation->save((string) Str::uuid(), 'shared', $course->id, [], null, $asset);
        $this->mutation->saveBlog((string) Str::uuid(), 'shared', $blog->id, [], null, $asset);
        $key = DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->mutation->deleteTestimonial((string) Str::uuid(), 'shared', $testimonial->id);
        $this->assertSame(0, $media->collect()['deleted']);
        $this->assertFileExists($this->mediaDirectory.'/'.$key);
        $this->mutation->delete((string) Str::uuid(), 'shared', $course->id);
        $this->assertSame(0, $media->collect()['deleted']);
        $this->assertFileExists($this->mediaDirectory.'/'.$key);
        $this->mutation->deleteBlog((string) Str::uuid(), 'shared', $blog->id);
        $this->assertSame(1, $media->collect()['deleted']);
        $this->assertFileDoesNotExist($this->mediaDirectory.'/'.$key);
    }

    public function test_text_only_null_upload_preserves_photo_and_private_preview_has_matching_audience(): void
    {
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->post(route('admin.testimonials.store'), $this->payload(['photo' => $this->image(), 'status' => 'inactive']))->assertSessionHasNoErrors();
        $testimonial = Testimonial::firstOrFail();
        $asset = $testimonial->getRawOriginal('photo_asset_id');
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload(['photo' => null, 'photo_path' => '', 'status' => 'inactive']))->assertSessionHasNoErrors();
        $this->assertSame($asset, $testimonial->fresh()->getRawOriginal('photo_asset_id'));
        $this->get(route('admin.testimonials.edit', $testimonial))->assertOk()->assertSee('/cms-media/');
        $hold = DB::table('cms_document_holds')->where('audience', 'user:'.auth()->id())->latest('expires_at')->first();
        $url = route('courses.managed-media', ['hold' => $hold->id, 'asset' => $asset, 'preview' => 1]);
        $this->get($url)->assertOk();
        $this->get(route('courses.managed-media', ['hold' => $hold->id, 'asset' => $asset]))->assertNotFound();
        auth()->logout();
        $this->get($url)->assertNotFound();
    }

    public function test_stale_staff_form_rejects_without_overwriting_another_committed_edit(): void
    {
        $testimonial = Testimonial::factory()->create(['content' => 'Original content']);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $first = $this->payload(['content' => 'Committed content', 'testimonial_revision' => 0]);
        $this->put(route('admin.testimonials.update', $testimonial), $first)->assertSessionHasNoErrors();
        $second = $this->payload(['student_name' => 'Stale form name', 'content' => 'Original content', 'testimonial_revision' => 0]);
        $this->put(route('admin.testimonials.update', $testimonial), $second)->assertSessionHasErrors('testimonial_revision');
        $this->assertSame('Committed content', $testimonial->fresh()->content);
        $this->assertSame('Restored Testimonial', $testimonial->fresh()->student_name);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->put(route('admin.testimonials.update', $testimonial), $first)->assertSessionHasNoErrors();
        $this->get(route('admin.testimonials.edit', $testimonial))->assertOk()->assertSee('name="testimonial_revision"', false);
    }

    public function test_default_containment_includes_both_quick_toggles(): void
    {
        $testimonial = Testimonial::factory()->create();
        $before = $testimonial->fresh()->getRawOriginal();
        foreach (['toggle-status', 'toggle-featured'] as $action) {
            $this->patch(route('admin.testimonials.'.$action, $testimonial), [])->assertStatus(503);
        }
        $this->post(route('admin.testimonials.store'), $this->payload())->assertStatus(503);
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload())->assertStatus(503);
        $this->delete(route('admin.testimonials.destroy', $testimonial))->assertStatus(503);
        $this->assertSame($before, $testimonial->fresh()->getRawOriginal());
    }

    public function test_opt_in_does_not_enable_unrelated_mutations(): void
    {
        config(['goldeneye.phase_iv_testimonials' => true]);
        foreach (['courses', 'teachers', 'categories', 'blog', 'notices'] as $module) {
            $this->post(route('admin.'.$module.'.store'), [])->assertStatus(503);
        }
        $this->assertTrue(config('goldeneye.release_containment'));
    }

    public function test_crud_receipts_preserve_authentic_fields_and_existing_metadata(): void
    {
        $course = Course::factory()->create(['status' => 'active']);
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id, 'course_name' => $course->name]);
        DB::table('testimonials')->where('id', $testimonial->id)->update(['meta_title' => 'Original metadata', 'schema_markup' => '{"original":true}']);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $payload = $this->payload(['student_name' => 'Learner नेपाली', 'content' => 'Exact quote <script>alert(1)</script> & meaning.', 'rating' => 2, 'course_id' => $course->id]);
        $this->put(route('admin.testimonials.update', $testimonial), $payload)->assertSessionHasNoErrors();
        $this->put(route('admin.testimonials.update', $testimonial), $payload)->assertSessionHasNoErrors();
        $fresh = $testimonial->fresh();
        $this->assertSame($payload['content'], $fresh->content);
        $this->assertSame($payload['student_name'], $fresh->student_name);
        $this->assertSame(2, (int) $fresh->rating);
        $this->assertSame('Original metadata', $fresh->meta_title);
        $this->assertSame('{"original":true}', $fresh->schema_markup);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->get('/')->assertOk()->assertSee('Learner नेपाली')->assertDontSee('<script>alert(1)</script>', false);
        foreach (['toggle-featured', 'toggle-status'] as $action) {
            $identity = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'testimonial/v1'];
            $this->patch(route('admin.testimonials.'.$action, $testimonial), $identity)->assertSessionHasNoErrors();
            $this->patch(route('admin.testimonials.'.$action, $testimonial), $identity)->assertSessionHasNoErrors();
        }
        $this->assertSame('inactive', $testimonial->fresh()->status);
        $this->assertSame(0, (int) $testimonial->fresh()->is_featured);
        $this->get('/')->assertOk()->assertDontSee('Learner नेपाली');
        $delete = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'testimonial/v1'];
        $this->delete(route('admin.testimonials.destroy', $testimonial), $delete)->assertSessionHasNoErrors();
        $this->delete(route('admin.testimonials.destroy', $testimonial->id), $delete)->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
        $this->assertDatabaseHas('courses', ['id' => $course->id]);
        $this->assertDatabaseCount('cms_mutations', 4);
    }

    /** @return iterable<string, array{array<string, mixed>, string}> */
    public static function invalidInputs(): iterable
    {
        yield 'missing name' => [['student_name' => ''], 'student_name'];
        yield 'long name' => [['student_name' => str_repeat('x', 256)], 'student_name'];
        yield 'missing quote' => [['content' => ''], 'content'];
        yield 'long quote' => [['content' => str_repeat('x', 10001)], 'content'];
        yield 'rating below' => [['rating' => 0], 'rating'];
        yield 'rating above' => [['rating' => 6], 'rating'];
        yield 'rating fraction' => [['rating' => 2.5], 'rating'];
        yield 'status' => [['status' => 'published'], 'status'];
        yield 'course' => [['course_id' => 999999], 'course_id'];
        yield 'receipt' => [['mutation_id' => null], 'mutation_id'];
        yield 'scope' => [['mutation_scope' => 'course/v1'], 'mutation_scope'];
        yield 'private embedded' => [['content' => '<img src="/cms-managed/private.png">'], 'content'];
        yield 'path' => [['photo_path' => '../private/image.png'], 'photo_path'];
        yield 'image' => [['photo' => UploadedFile::fake()->create('evil.php', 1, 'text/plain')], 'photo'];
    }

    #[DataProvider('invalidInputs')]
    public function test_invalid_inputs_reject_without_partial_state(array $changes, string $field): void
    {
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->post(route('admin.testimonials.store'), $this->payload($changes))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('testimonials', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_course_rename_unlink_and_delete_reconcile_authoritative_documents(): void
    {
        $course = Course::factory()->create(['status' => 'active']);
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id, 'course_name' => $course->name]);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->mutation->saveTestimonial((string) Str::uuid(), 'test', $testimonial->id, []);
        $this->mutation->save((string) Str::uuid(), 'test', $course->id, ['name' => 'Changed course'], null);
        $fresh = $testimonial->fresh();
        $document = json_decode(DB::table('cms_content_documents')->where('id', $fresh->getRawOriginal('current_document_id'))->value('payload'), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('Changed course', $fresh->course_name);
        $this->assertSame('Changed course', $document['course_name']);
        $this->assertSame((int) $course->id, (int) $document['course_id']);
        $this->mutation->delete((string) Str::uuid(), 'test', $course->id);
        $fresh = $testimonial->fresh();
        $document = json_decode(DB::table('cms_content_documents')->where('id', $fresh->getRawOriginal('current_document_id'))->value('payload'), true, flags: JSON_THROW_ON_ERROR);
        $this->assertNull($fresh->course_id);
        $this->assertNull($document['course_id']);
        $this->assertSame('Changed course', $document['course_name']);
    }

    public function test_explicit_unlink_preserves_legacy_attribution_without_inferring_a_new_link(): void
    {
        $course = Course::factory()->create();
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id, 'course_name' => 'Historical attribution']);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload(['course_id' => null, 'course_name' => 'Unauthorized replacement']))->assertSessionHasNoErrors();
        $this->assertNull($testimonial->fresh()->course_id);
        $this->assertSame('Historical attribution', $testimonial->fresh()->course_name);
        $this->mutation->save((string) Str::uuid(), 'test', $course->id, ['name' => 'Later rename'], null);
        $this->assertSame('Historical attribution', $testimonial->fresh()->course_name);
    }

    public function test_late_sql_failure_retains_every_owner_document_and_receipt(): void
    {
        $testimonial = Testimonial::factory()->create();
        $before = $testimonial->fresh()->getRawOriginal();
        $this->rejectTestimonialHead();
        try {
            $this->mutation->saveTestimonial((string) Str::uuid(), 'test', $testimonial->id, ['content' => 'Must roll back']);
            $this->fail('Late SQL failure required.');
        } catch (PDOException $exception) {
            $this->assertStringContainsString('late-testimonial-failure', $exception->getMessage());
        }
        $this->assertSame($before, $testimonial->fresh()->getRawOriginal());
        foreach (['cms_mutations', 'cms_content_documents', 'cms_document_admissions', 'cms_media_references'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }

    public function test_course_inverse_failure_rolls_back_course_and_all_testimonials(): void
    {
        $course = Course::factory()->create();
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id, 'course_name' => $course->name]);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->mutation->saveTestimonial((string) Str::uuid(), 'test', $testimonial->id, []);
        $this->rejectTestimonialHead();
        try {
            $this->mutation->save((string) Str::uuid(), 'test', $course->id, ['name' => 'Rejected inverse rename'], null);
            $this->fail('Inverse head failure required.');
        } catch (PDOException $exception) {
            $this->assertStringContainsString('late-testimonial-failure', $exception->getMessage());
        }
        $this->assertSame($course->name, $course->fresh()->name);
        $this->assertSame($course->name, $testimonial->fresh()->course_name);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
    }

    public function test_migration_roundtrip_preserves_complete_legacy_rows(): void
    {
        $course = Course::factory()->create();
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id]);
        DB::table('testimonials')->where('id', $testimonial->id)->update(['schema_markup' => '{"preserve":"exact"}']);
        $before = $testimonial->fresh()->getRawOriginal();
        $migration = require base_path('database/migrations/2026_10_19_175257_add_managed_document_authority_to_testimonials.php');
        $migration->down();
        $this->assertFalse(Schema::hasColumn('testimonials', 'current_document_id'));
        $migration->up();
        $this->assertSame($before, $testimonial->fresh()->getRawOriginal());
    }

    public function test_validation_return_retains_values_photo_and_mutation_identity(): void
    {
        config(['goldeneye.phase_iv_testimonials' => true]);
        $payload = $this->payload(['rating' => 9, 'photo_path' => 'site/img/testimonial-1.jpg']);
        $this->from(route('admin.testimonials.create'))->post(route('admin.testimonials.store'), $payload)->assertSessionHasErrors('rating');
        $this->get(route('admin.testimonials.create'))->assertOk()->assertSee($payload['mutation_id'])->assertSee('Restored Testimonial')->assertSee('site/img/testimonial-1.jpg');
    }

    /** @return iterable<string, array{string}> */
    public static function unsupportedWriters(): iterable
    {
        foreach (['update', 'delete', 'base-update', 'upsert', 'push', 'increment', 'destroy', 'saveMany', 'createMany', 'forceCreateMany', 'saveManyQuietly', 'createManyQuietly', 'forceCreateManyQuietly'] as $writer) {
            yield $writer => [$writer];
        }
    }

    #[DataProvider('unsupportedWriters')]
    public function test_unsupported_writers_reject_before_partial_changes(string $writer): void
    {
        $course = Course::factory()->create();
        $testimonial = Testimonial::factory()->create();
        config(['goldeneye.phase_iv_testimonials' => true]);
        DB::connection()->enableQueryLog();
        DB::connection()->flushQueryLog();
        try {
            match ($writer) {
                'update' => Testimonial::whereKey($testimonial->id)->update(['student_name' => 'Unsafe']),
                'delete' => Testimonial::whereKey($testimonial->id)->delete(),
                'base-update' => Testimonial::query()->toBase()->update(['student_name' => 'Unsafe']),
                'upsert' => Testimonial::upsert([['student_name' => 'Unsafe']], 'student_name'),
                'push' => $testimonial->push(),
                'increment' => $testimonial->increment('rating'),
                'destroy' => Testimonial::destroy($testimonial->id),
                'saveMany' => $course->testimonials()->saveMany([$testimonial]),
                'createMany' => $course->testimonials()->createMany([$testimonial->getAttributes()]),
                'forceCreateMany' => $course->testimonials()->forceCreateMany([$testimonial->getAttributes()]),
                'saveManyQuietly' => $course->testimonials()->saveManyQuietly([$testimonial]),
                'createManyQuietly' => $course->testimonials()->createManyQuietly([$testimonial->getAttributes()]),
                'forceCreateManyQuietly' => $course->testimonials()->forceCreateManyQuietly([$testimonial->getAttributes()]),
            };
            $this->fail('Unsupported writer admitted.');
        } catch (LogicException) {
            $this->assertSame([], DB::connection()->getQueryLog());
        }
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertSame($testimonial->student_name, $testimonial->fresh()->student_name);
    }

    public function test_course_selection_and_inverse_save_are_qualified_to_the_actual_writer(): void
    {
        $course = Course::factory()->create();
        $testimonial = Testimonial::factory()->create(['course_id' => null]);
        $configuration = config('database.connections.'.config('database.default'));
        $configuration['database'] = 'unselected_foreign_database';
        config(['goldeneye.phase_iv_testimonials' => true, 'database.connections.testimonial_foreign' => $configuration]);
        $foreign = new Course;
        $foreign->setRawAttributes(['id' => $course->id]);
        $foreign->exists = true;
        $foreign->setConnection('testimonial_foreign');
        try {
            $testimonial->course()->associate($foreign);
            $this->fail('Foreign selection must reject before copying its colliding key.');
        } catch (LogicException) {
            $this->assertNull($testimonial->course_id);
        }
        try {
            $foreign->testimonials()->save($testimonial);
            $this->fail('Foreign inverse must reject before changing the Testimonial.');
        } catch (LogicException) {
            $this->assertNull($testimonial->fresh()->course_id);
            $this->assertDatabaseCount('cms_mutations', 0);
        }
        $course->testimonials()->saveQuietly($testimonial);
        $this->assertSame((int) $course->id, (int) $testimonial->fresh()->course_id);
        $this->assertSame($course->name, $testimonial->fresh()->course_name);
        $testimonial->course()->dissociate();
        $testimonial->saveQuietly();
        $this->assertNull($testimonial->fresh()->course_id);
        $this->assertSame($course->name, $testimonial->fresh()->course_name);
    }

    public function test_native_creation_defaults_and_receipt_mismatch_are_explicit(): void
    {
        $receipt = (string) Str::uuid();
        $first = $this->mutation->saveTestimonial($receipt, 'test', null, ['student_name' => 'Original learner', 'content' => 'Unchanged original quotation']);
        $this->assertDatabaseHas('testimonials', ['id' => $first['id'], 'status' => 'active', 'rating' => 5, 'is_featured' => 0, 'photo' => null, 'course_id' => null]);
        foreach (['actor', 'payload'] as $difference) {
            try {
                $this->mutation->saveTestimonial($receipt, $difference === 'actor' ? 'other' : 'test', null, ['student_name' => 'Original learner', 'content' => $difference === 'payload' ? 'Changed quotation' : 'Unchanged original quotation']);
                $this->fail('Receipt reuse with a different identity must reject.');
            } catch (CourseMutationRejected $exception) {
                $this->assertSame('mutation_id', $exception->field);
            }
        }
        $this->assertDatabaseCount('testimonials', 1);
        $this->assertDatabaseCount('cms_mutations', 1);
    }

    public function test_course_detail_and_legacy_library_photograph_selection_remain_publicly_visible(): void
    {
        $course = Course::factory()->create(['status' => 'active']);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->post(route('admin.testimonials.store'), $this->payload(['course_id' => $course->id, 'photo_path' => 'site/img/testimonial-1.jpg']))->assertSessionHasNoErrors();
        $testimonial = Testimonial::firstOrFail();
        $this->assertSame('site/img/testimonial-1.jpg', $testimonial->getRawOriginal('photo'));
        $this->put(route('admin.testimonials.update', $testimonial), $this->payload(['course_id' => $course->id, 'photo' => $this->image()]))->assertSessionHasNoErrors();
        $this->get(route('courses-detail', $course->slug))->assertOk()->assertSee('Original learner quote')->assertSee('/cms-media/');
        $this->patch(route('admin.testimonials.toggle-status', $testimonial), ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'testimonial/v1'])->assertSessionHasNoErrors();
        $this->get(route('courses-detail', $course->slug))->assertOk()->assertDontSee('Original learner quote');
    }

    public function test_search_pagination_and_deletion_confirmation_keep_existing_staff_layout(): void
    {
        Testimonial::factory()->count(16)->create(['student_name' => 'Matching student']);
        Testimonial::factory()->create(['student_name' => 'Different student']);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->get(route('admin.testimonials.index', ['search' => 'Matching']))->assertOk()->assertSee('Matching student')->assertDontSee('Different student')->assertSee('Permanently delete this testimonial?')->assertSee('search=Matching', false)->assertSee('name="mutation_scope"', false);
    }

    public function test_testimonial_only_mode_preserves_receipted_faq_course_membership(): void
    {
        $course = Course::factory()->create(['status' => 'active']);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $payload = ['question' => 'Existing course FAQ', 'answer' => 'Original answer', 'status' => 'active', 'courses' => [$course->id], 'mutation_id' => (string) Str::uuid()];
        $this->post(route('admin.faq.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->post(route('admin.faq.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('f_a_q_s', 1);
        $this->assertDatabaseCount('course_faq', 1);
        $this->assertDatabaseCount('cms_mutations', 1);
        $faq = FAQ::firstOrFail();
        $this->delete(route('admin.faq.destroy', $faq), ['mutation_id' => (string) Str::uuid()])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('f_a_q_s', 0);
        $this->assertDatabaseCount('course_faq', 0);
    }

    public function test_deleted_legacy_model_cannot_be_saved_as_a_new_testimonial(): void
    {
        $testimonial = Testimonial::factory()->create();
        config(['goldeneye.phase_iv_testimonials' => true]);
        $testimonial->delete();
        DB::connection()->enableQueryLog();
        DB::connection()->flushQueryLog();
        try {
            $testimonial->save();
            $this->fail('A confirmed deleted instance must not recreate a testimonial.');
        } catch (LogicException) {
            $this->assertSame([], DB::connection()->getQueryLog());
        }
        $this->assertDatabaseCount('testimonials', 0);
        $this->assertDatabaseCount('cms_mutations', 1);
    }

    public function test_persisted_model_key_changes_cannot_write_another_testimonial(): void
    {
        $first = Testimonial::factory()->create(['student_name' => 'First owner']);
        $other = Testimonial::factory()->create(['student_name' => 'Other owner']);
        config(['goldeneye.phase_iv_testimonials' => true]);
        $first->forceFill(['id' => $other->id, 'student_name' => 'Unintended target edit']);
        DB::connection()->enableQueryLog();
        DB::connection()->flushQueryLog();
        try {
            $first->save();
            $this->fail('A persisted owner key must not be reassigned before save.');
        } catch (LogicException) {
            $this->assertSame([], DB::connection()->getQueryLog());
        }
        $this->assertDatabaseHas('testimonials', ['id' => $other->id, 'student_name' => 'Other owner']);
        $this->assertDatabaseCount('cms_mutations', 0);
    }
}
