<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\User;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CmsContentSanitizer;
use App\Support\PublicAsset;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class SharedHostingCourseHttpTest extends TestCase
{
    private string $database;

    private string $directory;

    private string $originalIgnoreArgs;

    private string $legacyPath;

    private CourseCategory $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalIgnoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'phase-iv-http-');
        $this->directory = $this->database.'-bytes';
        $this->legacyPath = 'site/img/phase-iv-http-'.bin2hex(random_bytes(8)).'.png';
        $this->app['files']->ensureDirectoryExists(dirname(public_path($this->legacyPath)));
        file_put_contents(public_path($this->legacyPath), $this->png());
        config(['goldeneye.phase_iv_courses' => false, 'goldeneye.release_containment' => true]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->category = CourseCategory::factory()->create(['status' => 'active']);
        $this->withoutVite();
        config(['goldeneye.phase_iv_courses' => true]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->app->instance(SharedHostingConnectionProfile::class, $profile);
        $this->app->instance(ManagedCourseMedia::class, new ManagedCourseMedia($profile, $this->directory));
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
            $this->app['files']->deleteDirectory($this->directory);
            unlink(public_path($this->legacyPath));
        }
        ini_set('zend.exception_ignore_args', $this->originalIgnoreArgs);
        parent::tearDown();
    }

    public function test_staff_create_admin_edit_media_and_public_frontend_stay_synchronized(): void
    {
        $faq = FAQ::factory()->create(['status' => 'active', 'question' => 'Committed FAQ question']);
        $receipt = (string) Str::uuid();
        $payload = $this->payload() + ['mutation_id' => $receipt, 'photo' => $this->image(), 'faqs' => [$faq->id]];
        $this->post(route('admin.courses.store'), $payload)->assertSessionHasNoErrors()->assertRedirect(route('admin.courses.index'));
        $course = Course::firstOrFail();
        $this->assertDatabaseCount('cms_media_assets', 1);
        $this->assertDatabaseHas('course_faq', ['course_id' => $course->id, 'faq_id' => $faq->id]);
        $page = $this->get(route('courses-detail', ['slug' => 'native-course']));
        $page->assertOk()->assertSee('Native Course')->assertSee('Committed FAQ question')->assertSee('/cms-media/', false);
        $this->get('/')->assertOk()->assertSee('Native Course')->assertSee('/cms-media/', false);
        $this->get(route('catalogue'))->assertOk()->assertSee('Native Course')->assertSee('/cms-media/', false);
        $this->get(route('courses-all'))->assertOk()->assertSee('Native Course')->assertSee('/cms-media/', false);
        $post = BlogPost::factory()->create(['status' => 'published', 'published_at' => now()->subMinute()]);
        $post->courses()->attach($course);
        $this->get(route('blog-detail', $post->slug))->assertOk()->assertSee('Native Course')->assertSee('/cms-media/', false);
        $snapshot = app(ManagedCourseMedia::class)->snapshot($course->id);
        $url = route('courses.managed-media', ['hold' => $snapshot['hold'], 'asset' => $snapshot['asset']]);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png')->assertStreamedContent($this->png());
        $update = array_replace($this->payload(), ['mutation_id' => (string) Str::uuid(), 'name' => 'Changed Native Course', 'slug' => 'changed-native-course', 'photo_path' => '', 'faqs_present' => '1']);
        $this->put(route('admin.courses.update', $course->id), $update)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('course_faq', 0);
        $this->get(route('courses-detail', ['slug' => 'changed-native-course']))->assertOk()->assertSee('Changed Native Course')
            ->assertViewHas('faqs', fn ($faqs): bool => $faqs->isEmpty())->assertDontSee('id="courseFaqAccordion"', false);
        $this->get(route('courses-detail', ['slug' => 'native-course']))->assertRedirect(route('courses-detail', ['slug' => 'changed-native-course']));
        $this->get(route('admin.courses.edit', $course->id))->assertOk()->assertSee('name="mutation_id"', false);
    }

    public function test_status_toggle_replay_is_idempotent_and_delete_keeps_image_until_cleanup(): void
    {
        $this->post(route('admin.courses.store'), $this->payload() + ['mutation_id' => (string) Str::uuid(), 'photo' => $this->image()])->assertSessionHasNoErrors();
        $id = (int) DB::table('courses')->value('id');
        $receipt = (string) Str::uuid();
        $this->patch(route('admin.courses.toggle-status', $id), ['mutation_id' => $receipt, 'mutation_scope' => CourseMutation::Scope])->assertRedirect();
        $this->patch(route('admin.courses.toggle-status', $id), ['mutation_id' => $receipt, 'mutation_scope' => CourseMutation::Scope])->assertRedirect();
        $this->assertDatabaseHas('courses', ['id' => $id, 'status' => 'inactive']);
        $this->get(route('courses-detail', ['slug' => 'native-course']))->assertNotFound();
        $key = DB::table('cms_media_assets')->value('object_key');
        $this->delete(route('admin.courses.destroy', $id), ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::Scope])->assertRedirect();
        $this->assertDatabaseMissing('courses', ['id' => $id]);
        $this->assertFileExists($this->directory.'/'.$key);
    }

    public function test_validation_failure_does_not_prepare_bytes_or_write_owner(): void
    {
        $this->post(route('admin.courses.store'), ['mutation_id' => (string) Str::uuid(), 'photo' => $this->image()])
            ->assertSessionHasErrors(['name', 'slug', 'category_id']);
        $this->assertDatabaseCount('courses', 0);
        $this->assertDatabaseCount('cms_media_assets', 0);
    }

    public function test_create_replay_bypasses_obsolete_uniqueness_checks_without_reupload_or_duplicate_work(): void
    {
        $receipt = (string) Str::uuid();
        $payload = $this->payload() + ['mutation_id' => $receipt, 'photo' => $this->image()];
        $this->post(route('admin.courses.store'), $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->post(route('admin.courses.store'), $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('courses', 1);
        $this->assertDatabaseCount('cms_media_assets', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->post(route('admin.courses.store'), array_replace($payload, ['name' => 'Conflicting replay']))
            ->assertSessionHasErrors('mutation_id');
        $this->assertDatabaseMissing('courses', ['name' => 'Conflicting replay']);
    }

    public function test_replayed_upload_checks_original_bytes_and_cannot_prepare_a_different_image(): void
    {
        $receipt = (string) Str::uuid();
        $payload = $this->payload() + ['mutation_id' => $receipt, 'photo' => $this->image()];
        $this->post(route('admin.courses.store'), $payload)->assertSessionHasNoErrors();
        $this->post(route('admin.courses.store'), array_replace($payload, [
            'photo' => UploadedFile::fake()->createWithContent('other.png', $this->png().'different bytes'),
        ]))->assertSessionHasErrors('photo');
        $this->assertDatabaseCount('cms_media_assets', 1);
        $this->assertDatabaseCount('courses', 1);
    }

    public function test_old_create_replay_after_deletion_and_byte_cleanup_cannot_resurrect_owner_or_filename(): void
    {
        $receipt = (string) Str::uuid();
        $payload = $this->payload() + ['mutation_id' => $receipt, 'photo' => $this->image()];
        $this->post(route('admin.courses.store'), $payload)->assertSessionHasNoErrors();
        $id = (int) DB::table('courses')->value('id');
        $key = DB::table('cms_media_assets')->value('object_key');
        $this->delete(route('admin.courses.destroy', $id), ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::Scope])->assertRedirect();
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->assertSame(1, app(ManagedCourseMedia::class)->collect()['deleted']);
        $this->post(route('admin.courses.store'), $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('courses', 0);
        $this->assertDatabaseCount('cms_media_assets', 1);
        $this->assertDatabaseHas('cms_media_assets', ['object_key' => $key, 'state' => 'Deleted']);
        $this->assertFileDoesNotExist($this->directory.'/'.$key);
    }

    public function test_photo_replacement_legacy_selection_featured_and_order_reflect_on_public_pages(): void
    {
        $this->post(route('admin.courses.store'), $this->payload() + ['mutation_id' => (string) Str::uuid(), 'photo' => $this->image()])->assertSessionHasNoErrors();
        $id = (int) DB::table('courses')->value('id');
        $old = DB::table('cms_media_assets')->value('object_key');
        $update = $this->payload() + ['mutation_id' => (string) Str::uuid(), 'photo' => UploadedFile::fake()->createWithContent('new.png', $this->png().'replacement'), 'is_featured' => '1', 'display_order' => '3'];
        $this->put(route('admin.courses.update', $id), $update)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('cms_media_assets', 2);
        $this->assertDatabaseHas('courses', ['id' => $id, 'is_featured' => 1, 'display_order' => 3]);
        $this->assertFileExists($this->directory.'/'.$old);
        $update = $this->payload() + ['mutation_id' => (string) Str::uuid(), 'photo_path' => $this->legacyPath];
        $this->put(route('admin.courses.update', $id), $update)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('courses', ['id' => $id, 'photo_asset_id' => null, 'photo' => $this->legacyPath]);
        $this->get(route('courses-detail', ['slug' => 'native-course']))->assertOk()->assertSee($this->legacyPath, false);
        $this->get('/')->assertOk()->assertSee('Native Course');
        $this->patch(route('admin.courses.toggle-featured', $id), ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::Scope])->assertRedirect();
        $this->assertDatabaseHas('courses', ['id' => $id, 'is_featured' => 1]);
        $this->patch(route('admin.courses.toggle-status', 999999), ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::Scope])->assertNotFound();
    }

    public function test_staff_submission_stays_inactive_and_inverse_faq_management_remains_functional(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->actingAs($staff);
        $this->post(route('admin.courses.store'), $this->payload() + [
            'mutation_id' => (string) Str::uuid(), 'is_featured' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('courses', ['slug' => 'native-course', 'status' => 'inactive', 'is_featured' => 0]);
        $this->get(route('courses-detail', ['slug' => 'native-course']))->assertNotFound();
        $admin = User::role('Admin')->firstOrFail();
        $this->actingAs($admin);
        $id = (int) DB::table('courses')->value('id');
        app(CourseMutation::class)->toggle((string) Str::uuid(), 'user:'.$admin->id, $id, 'status');
        $this->post(route('admin.faq.store'), ['question' => 'Inverse association', 'answer' => 'A valid FAQ answer', 'status' => 'active', 'courses' => [$id]])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.faq.index'));
        $faq = FAQ::where('question', 'Inverse association')->firstOrFail();
        $this->assertDatabaseHas('course_faq', ['course_id' => $id, 'faq_id' => $faq->id]);
    }

    public function test_generic_renderers_deny_raw_managed_paths_and_course_uses_immutable_payload(): void
    {
        $this->post(route('admin.courses.store'), $this->payload() + ['mutation_id' => (string) Str::uuid(), 'photo' => $this->image()])->assertSessionHasNoErrors();
        DB::table('courses')->update(['name' => 'Untrusted projection', 'photo' => 'cms-managed/forged.png']);
        $this->get(route('courses-detail', ['slug' => 'native-course']))->assertOk()->assertSee('Native Course')->assertDontSee('Untrusted projection')->assertDontSee('forged.png');
        $this->assertSame(PublicAsset::url(null), PublicAsset::url('https://example.test/%63ms-managed/forged.png'));
        $sanitized = CmsContentSanitizer::html('<img src="/cms-media/forged/forged"><img src="/cms-managed/forged.png">');
        $this->assertStringNotContainsString('src=', $sanitized);
    }

    public function test_unpublish_between_the_public_query_and_snapshot_acquisition_returns_404_without_rendering_a_broken_card(): void
    {
        $this->post(route('admin.courses.store'), $this->payload() + ['mutation_id' => (string) Str::uuid()])->assertSessionHasNoErrors();
        $id = (int) DB::table('courses')->value('id');
        $mutation = app(CourseMutation::class);
        $armed = true;
        DB::listen(static function ($event) use (&$armed, $id, $mutation): void {
            if ($armed && preg_match('/^select \* from ["`]?courses["`]? /i', $event->sql)) {
                $armed = false;
                $mutation->toggle((string) Str::uuid(), 'race:publisher', $id, 'status');
            }
        });
        $this->get(route('courses-detail', ['slug' => 'native-course']))->assertNotFound();
        $this->assertFalse($armed, 'The mutation must occur after the actual public row query.');
        $this->assertDatabaseHas('courses', ['id' => $id, 'status' => 'inactive']);
    }

    /** @return array<string, string|int> */
    private function payload(): array
    {
        return ['mutation_scope' => CourseMutation::Scope, 'name' => 'Native Course', 'slug' => 'native-course', 'category_id' => $this->category->id,
            'price' => '100', 'duration' => '2 Months', 'instructor' => 'Native Instructor', 'capacity' => '20',
            'description' => '<p>Committed description</p>', 'course_outline' => '<p>Committed outline</p>', 'status' => 'active'];
    }

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('course.png', $this->png());
    }

    private function png(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=');
    }
}
