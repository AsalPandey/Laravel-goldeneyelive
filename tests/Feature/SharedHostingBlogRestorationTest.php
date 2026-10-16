<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\User;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\ReadOnlyCourseFaqPivot;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Cache\Events\ForgettingKey;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use LogicException;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingBlogRestorationTest extends TestCase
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
        $this->database = tempnam(sys_get_temp_dir(), 'ge-blog-');
        config(['goldeneye.phase_iv_courses' => false, 'goldeneye.phase_iv_blog' => false, 'goldeneye.release_containment' => true]);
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
        $this->mediaDirectory = sys_get_temp_dir().'/ge-blog-media-'.Str::uuid();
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
        if (isset($this->mediaDirectory) && str_starts_with($this->mediaDirectory, sys_get_temp_dir().'/ge-blog-media-')) {
            File::deleteDirectory($this->mediaDirectory);
        }
        parent::tearDown();
    }

    public function test_opted_in_blog_create_restores_the_existing_form_with_a_durable_receipt(): void
    {
        config(['goldeneye.phase_iv_blog' => true]);
        $receipt = (string) Str::uuid();
        $this->post(route('admin.blog.store'), [
            'title' => 'Restored article', 'slug' => 'restored-article',
            'content' => '<p>Original content</p>', 'status' => 'draft',
            'category' => 'Study Guides', 'author' => 'Editorial Desk',
            'mutation_id' => $receipt,
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.blog.index'));
        $this->assertDatabaseHas('blog_posts', ['title' => 'Restored article', 'category' => 'Study Guides']);
        $this->assertDatabaseHas('cms_mutations', ['id' => $receipt, 'action' => 'blog.save']);
        $this->assertSame('draft', BlogPost::firstOrFail()->status);
    }

    /** @return array<string, mixed> */
    private function payload(array $changes = []): array
    {
        return array_replace(['title' => 'Academy guide', 'slug' => 'academy-guide', 'content' => '<p>Article content</p>',
            'status' => 'published', 'category' => 'Study Guides', 'author' => 'Editorial Desk',
            'meta_title' => 'Article SEO', 'meta_description' => 'Helpful learning guide', 'meta_keywords' => 'learning',
            'aeo_summary' => 'A concise guide', 'mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::BlogScope], $changes);
    }

    private function image(string $name = 'cover.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aRZkAAAAASUVORK5CYII=').$name);
    }

    public function test_edit_history_publication_category_courses_and_delete_replay(): void
    {
        $first = Course::factory()->create(['status' => 'active']);
        $second = Course::factory()->create(['status' => 'active']);
        config(['goldeneye.phase_iv_blog' => true]);
        $payload = $this->payload(['courses' => [$first->id]]);
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('blog_posts', 1);
        $post = BlogPost::firstOrFail();
        $this->get(route('blog-detail', $post->slug))->assertOk()->assertSee('Article SEO')->assertSee('BlogPosting');
        $edit = $this->payload(['title' => 'Changed title', 'slug' => 'changed-guide', 'category' => 'Admissions', 'courses' => [$second->id]]);
        $this->put(route('admin.blog.update', $post->id), $edit)->assertRedirect()->assertSessionHasNoErrors();
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'category' => 'Admissions']);
        $this->assertDatabaseMissing('blog_course', ['blog_id' => $post->id, 'course_id' => $first->id]);
        $this->assertDatabaseHas('blog_course', ['blog_id' => $post->id, 'course_id' => $second->id]);
        $this->get(route('blog-detail', 'academy-guide').'?ref=old')->assertRedirect(route('blog-detail', 'changed-guide').'?ref=old')->assertStatus(301);
        $this->get(route('blog-detail', 'changed-guide'))->assertOk()->assertSee('Changed title')->assertSee('Admissions');
        $delete = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::BlogScope];
        $this->delete(route('admin.blog.destroy', $post->id), $delete)->assertRedirect();
        $this->delete(route('admin.blog.destroy', $post->id), $delete)->assertRedirect();
        $this->assertDatabaseCount('blog_posts', 0);
        $this->assertDatabaseCount('blog_course', 0);
        $this->assertDatabaseCount('slug_redirects', 0);
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('blog_posts', 0);
    }

    public function test_scheduling_and_idempotent_toggle_preserve_public_visibility_and_preview(): void
    {
        config(['goldeneye.phase_iv_blog' => true]);
        $future = now()->addDay()->setTimezone('Asia/Kathmandu')->format('Y-m-d\TH:i');
        $this->post(route('admin.blog.store'), $this->payload(['published_at' => $future]))->assertRedirect()->assertSessionHasNoErrors();
        $post = BlogPost::firstOrFail();
        $this->get(route('blog-detail', $post->slug))->assertNotFound();
        $this->get(route('blog'))->assertDontSee('Academy guide');
        $this->get(route('admin.blog.preview', $post))->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
        $toggle = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::BlogScope];
        $this->patch(route('admin.blog.toggle-status', $post->id), $toggle)->assertRedirect();
        $this->patch(route('admin.blog.toggle-status', $post->id), $toggle)->assertRedirect();
        $this->assertSame('draft', $post->fresh()->status);
        $this->assertNotNull($post->fresh()->published_at);
        $this->put(route('admin.blog.update', $post->id), $this->payload(['published_at' => now()->subHour()->setTimezone('Asia/Kathmandu')->format('Y-m-d\TH:i')]))->assertRedirect()->assertSessionHasNoErrors();
        $this->get(route('blog-detail', $post->slug))->assertOk()->assertSee('Academy guide');
    }

    public function test_upload_public_media_and_unchanged_edit_replace_remove_and_cleanup(): void
    {
        config(['goldeneye.phase_iv_blog' => true]);
        $payload = $this->payload(['image' => $this->image()]);
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $post = BlogPost::firstOrFail();
        $asset = $post->getRawOriginal('image_asset_id');
        $key = DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
        $this->assertFileExists($this->mediaDirectory.'/'.$key);
        $this->get(route('blog-detail', $post->slug))->assertOk()->assertSee('/cms-media/');
        $this->put(route('admin.blog.update', $post->id), $this->payload(['title' => 'Text edit', 'image_path' => '']))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($asset, $post->fresh()->getRawOriginal('image_asset_id'));
        $this->put(route('admin.blog.update', $post->id), $this->payload(['image' => $this->image('new.png')]))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertNotSame($asset, $post->fresh()->getRawOriginal('image_asset_id'));
        $this->assertFileExists($this->mediaDirectory.'/'.$key);
        $this->put(route('admin.blog.update', $post->id), $this->payload(['remove_image' => '1']))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertNull($post->fresh()->getRawOriginal('image_asset_id'));
        $this->assertNull($post->fresh()->getRawOriginal('image'));
        DB::table('cms_document_holds')->delete();
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->assertSame(2, app(ManagedCourseMedia::class)->collect()['deleted']);
        $this->assertFileDoesNotExist($this->mediaDirectory.'/'.$key);
    }

    public function test_relationships_use_receipts_in_both_directions_and_keep_reads_working(): void
    {
        $post = BlogPost::factory()->draft()->create();
        $course = Course::factory()->create(['status' => 'active']);
        config(['goldeneye.phase_iv_blog' => true]);
        $this->assertSame([$course->id], $post->courses()->sync([$course->id])['attached']);
        $this->assertInstanceOf(ReadOnlyCourseFaqPivot::class, $post->fresh()->courses->first()->pivot);
        $this->assertSame(1, $course->blogs()->count());
        $this->assertSame([$post->id], $course->blogs()->sync([])['detached']);
        $course->blogs()->sync([$post->id]);
        $this->assertDatabaseCount('cms_mutations', 3);
        $this->assertCount(1, BlogPost::with('courses')->firstOrFail()->courses);
        $this->assertTrue($course->blogs()->exists());
    }

    /** @return iterable<string, array{string, string}> */
    public static function unsupportedWriters(): iterable
    {
        foreach (['forward', 'inverse'] as $direction) {
            foreach (['attach', 'detach', 'toggle', 'save', 'create', 'pivot-save', 'pivot-delete', 'factory-save', 'builder-update', 'related-base-update', 'related-builder-create',
                'attachOrFail', 'detachOrFail', 'syncWithoutDetaching', 'syncWithPivotValues', 'updateExistingPivot', 'saveMany', 'createMany', 'firstOrCreate',
                'pivot-saveOrFail', 'pivot-saveQuietly', 'pivot-updateQuietly', 'pivot-deleteOrFail', 'pivot-deleteQuietly', 'pivot-forceDelete', 'pivot-push', 'pivot-increment',
                'factory-delete', 'factory-quiet', 'related-forceCreate', 'related-firstOrCreate'] as $writer) {
                yield $direction.'-'.$writer => [$direction, $writer];
            }
        }
    }

    #[DataProvider('unsupportedWriters')]
    public function test_unsupported_relationship_writers_reject_before_sql(string $direction, string $writer): void
    {
        $post = BlogPost::factory()->draft()->create();
        $course = Course::factory()->create(['status' => 'active']);
        $post->courses()->attach($course);
        config(['goldeneye.phase_iv_blog' => true]);
        $parent = $direction === 'forward' ? $post : $course;
        $related = $direction === 'forward' ? $course : $post;
        $relation = $direction === 'forward' ? $post->courses() : $course->blogs();
        $pivot = $relation->firstOrFail()->pivot;
        $factory = $related->newPivot($parent, $pivot->getAttributes(), 'blog_course', true, Pivot::class);
        DB::connection()->enableQueryLog();
        DB::connection()->flushQueryLog();
        try {
            match ($writer) {
                'attach' => $relation->attach($related->id),
                'detach' => $relation->detach($related->id),
                'toggle' => $relation->toggle([$related->id]),
                'save' => $relation->save($related->replicate()),
                'create' => $relation->create($related->replicate()->getAttributes()),
                'pivot-save' => $pivot->save(),
                'pivot-delete' => $pivot->delete(),
                'factory-save' => $factory->save(),
                'builder-update' => $relation->newPivotStatement()->update(['course_id' => $course->id]),
                'related-base-update' => $relation->getQuery()->toBase()->update(['slug' => 'unsafe-write']),
                'related-builder-create' => $relation->getQuery()->create(array_replace($related->replicate()->getAttributes(), ['slug' => 'unsafe-related'])),
                'attachOrFail' => $relation->attachOrFail($related->id),
                'detachOrFail' => $relation->detachOrFail($related->id),
                'syncWithoutDetaching' => $relation->syncWithoutDetaching([$related->id]),
                'syncWithPivotValues' => $relation->syncWithPivotValues([$related->id], []),
                'updateExistingPivot' => $relation->updateExistingPivot($related->id, ['course_id' => $course->id]),
                'saveMany' => $relation->saveMany([$related->replicate()]),
                'createMany' => $relation->createMany([['slug' => 'new-related']]),
                'firstOrCreate' => $relation->firstOrCreate(['slug' => 'new-related']),
                'pivot-saveOrFail' => $pivot->saveOrFail(),
                'pivot-saveQuietly' => $pivot->saveQuietly(),
                'pivot-updateQuietly' => $pivot->updateQuietly(['course_id' => $course->id]),
                'pivot-deleteOrFail' => $pivot->deleteOrFail(),
                'pivot-deleteQuietly' => $pivot->deleteQuietly(),
                'pivot-forceDelete' => $pivot->forceDelete(),
                'pivot-push' => $pivot->push(),
                'pivot-increment' => $pivot->increment('course_id'),
                'factory-delete' => $factory->delete(),
                'factory-quiet' => $factory->saveQuietly(),
                'related-forceCreate' => $relation->getQuery()->forceCreate(['slug' => 'new-related']),
                'related-firstOrCreate' => $relation->getQuery()->firstOrCreate(['slug' => 'new-related']),
            };
            $this->fail('Unsupported relationship writer was admitted.');
        } catch (LogicException) {
            $this->assertSame([], DB::connection()->getQueryLog());
            $this->assertSame(0, DB::connection()->transactionLevel());
        }
    }

    public function test_late_sql_failure_rolls_back_blog_history_pivots_receipt_and_documents(): void
    {
        $post = BlogPost::factory()->create(['slug' => 'old-guide']);
        $course = Course::factory()->create(['status' => 'active']);
        config(['goldeneye.phase_iv_blog' => true]);
        DB::unprepared(config('database.default') === 'mysql'
            ? "CREATE TRIGGER reject_blog_head BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='late-blog-failure'"
            : "CREATE TRIGGER reject_blog_head BEFORE UPDATE OF current_document_id ON blog_posts BEGIN SELECT RAISE(ABORT, 'late-blog-failure'); END");
        $receipt = (string) Str::uuid();
        try {
            $this->mutation->saveBlog($receipt, 'test', $post->id, ['title' => 'Failed title', 'slug' => 'new-guide'], [$course->id]);
            $this->fail('Late SQL failure must escape.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('late-blog-failure', $error->getMessage());
        }
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'slug' => 'old-guide']);
        foreach (['blog_course', 'slug_redirects', 'cms_mutations', 'cms_content_documents', 'cms_document_admissions'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
        $this->get(route('blog-detail', 'old-guide'))->assertOk()->assertSee($post->title);
        $this->get(route('blog-detail', 'new-guide'))->assertNotFound();
    }

    public function test_foreign_laravel_root_rejects_without_disposing_the_root(): void
    {
        $post = BlogPost::factory()->draft()->create();
        config(['goldeneye.phase_iv_blog' => true]);
        DB::beginTransaction();
        try {
            $post->update(['title' => 'Must reject']);
            $this->fail('Unenrolled framework root must reject.');
        } catch (LogicException) {
            $this->assertSame(1, DB::connection()->transactionLevel());
            $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        } finally {
            DB::rollBack();
        }
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_native_caller_controls_whole_root_and_preserves_parent_after_child_failure(): void
    {
        $post = BlogPost::factory()->draft()->create();
        $caller = $this->profile->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $caller->exec("UPDATE blog_posts SET author='Parent author' WHERE id=".$post->id);
            $context->saveBlog($this->mutation, (string) Str::uuid(), 'test', $post->id, ['title' => 'Child edit'], null);
            try {
                $context->saveBlog($this->mutation, (string) Str::uuid(), 'test', $post->id, ['slug' => 'invalid slug'], null);
                $this->fail('Invalid child must fail.');
            } catch (CourseMutationRejected) {
                $this->assertTrue($caller->inTransaction());
            }
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'title' => 'Child edit', 'author' => 'Parent author']);
        $this->assertDatabaseCount('cms_mutations', 1);
    }

    /** @return iterable<string, array{array<string, mixed>, string}> */
    public static function invalidPayloads(): iterable
    {
        yield 'title' => [['title' => ''], 'title'];
        yield 'content' => [['content' => ''], 'content'];
        yield 'slug' => [['slug' => 'bad slug'], 'slug'];
        yield 'status' => [['status' => 'scheduled'], 'status'];
        yield 'date' => [['published_at' => 'bad-date'], 'published_at'];
        yield 'date range' => [['published_at' => '2040-01-01'], 'published_at'];
        yield 'category length' => [['category' => str_repeat('c', 256)], 'category'];
        yield 'course' => [['courses' => [99999]], 'courses.0'];
        yield 'SEO' => [['meta_title' => str_repeat('m', 71)], 'meta_title'];
        yield 'managed namespace' => [['content' => '<img src="/cms-managed/file.png">'], 'content'];
        yield 'missing identity' => [['mutation_id' => null], 'mutation_id'];
        yield 'missing scope' => [['mutation_scope' => null], 'mutation_scope'];
    }

    #[DataProvider('invalidPayloads')]
    public function test_invalid_input_has_useful_validation_without_committed_state(array $changes, string $field): void
    {
        config(['goldeneye.phase_iv_blog' => true]);
        $this->post(route('admin.blog.store'), $this->payload($changes))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('blog_posts', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_staff_can_create_only_drafts_and_cannot_edit_toggle_or_delete(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->actingAs($staff);
        config(['goldeneye.phase_iv_blog' => true]);
        $this->post(route('admin.blog.store'), $this->payload())->assertRedirect()->assertSessionHasNoErrors();
        $post = BlogPost::firstOrFail();
        $this->assertSame('draft', $post->status);
        $this->assertNull($post->published_at);
        $this->put(route('admin.blog.update', $post), $this->payload())->assertForbidden();
        $this->patch(route('admin.blog.toggle-status', $post->id), [])->assertForbidden();
        $this->delete(route('admin.blog.destroy', $post), [])->assertForbidden();
        $this->get(route('admin.blog.preview', $post))->assertOk();
        auth()->logout();
        $this->post(route('admin.blog.store'), $this->payload())->assertRedirect(route('login'));
    }

    public function test_receipt_actor_action_and_payload_conflicts_are_rejected_without_a_second_write(): void
    {
        config(['goldeneye.phase_iv_blog' => true]);
        $payload = $this->payload();
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->post(route('admin.blog.store'), array_replace($payload, ['title' => 'Conflict']))->assertSessionHasErrors('mutation_id');
        $post = BlogPost::firstOrFail();
        try {
            $this->mutation->deleteBlog($payload['mutation_id'], 'user:'.auth()->id(), $post->id);
            $this->fail('Action conflict must reject.');
        } catch (CourseMutationRejected $error) {
            $this->assertSame('mutation_id', $error->field);
        }
        try {
            $this->mutation->saveBlog($payload['mutation_id'], 'different actor', null, [], []);
            $this->fail('Actor conflict must reject.');
        } catch (CourseMutationRejected $error) {
            $this->assertSame('mutation_id', $error->field);
        }
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseCount('blog_posts', 1);
        $this->assertSame('Academy guide', $post->title);
    }

    public function test_inactive_assignments_are_retained_but_new_inactive_assignments_reject(): void
    {
        $post = BlogPost::factory()->draft()->create();
        $course = Course::factory()->create(['status' => 'active']);
        $inactive = Course::factory()->create(['status' => 'inactive']);
        $post->courses()->attach($course);
        $course->update(['status' => 'inactive']);
        config(['goldeneye.phase_iv_blog' => true]);
        $post->courses()->sync([$course->id]);
        $this->put(route('admin.blog.update', $post), $this->payload(['courses' => [$inactive->id]]))->assertSessionHasErrors('courses.0');
        $this->assertSame([$course->id], $post->fresh()->courses->modelKeys());
        $post->courses()->sync([]);
        $this->assertDatabaseCount('blog_course', 0);
    }

    public function test_shared_course_blog_image_and_snapshot_hold_survive_deletions(): void
    {
        $post = BlogPost::factory()->create();
        $course = Course::factory()->create(['status' => 'active']);
        $media = app(ManagedCourseMedia::class);
        $asset = $media->stage($this->image(), (string) Str::uuid(), 'shared', true);
        $this->mutation->saveBlog((string) Str::uuid(), 'shared', $post->id, [], null, $asset);
        $this->mutation->save((string) Str::uuid(), 'shared', $course->id, [], null, $asset);
        $hold = $media->snapshot($post->id, 'public', 'blog');
        $this->assertNotNull($hold);
        $this->mutation->deleteBlog((string) Str::uuid(), 'shared', $post->id);
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->assertSame(0, $media->collect()['deleted']);
        $this->mutation->delete((string) Str::uuid(), 'shared', $course->id);
        $this->assertSame(0, $media->collect()['deleted']);
        $this->assertNotNull($media->heldFile($hold['hold'], $asset));
        DB::table('cms_document_holds')->update(['expires_at' => '2000-01-01 00:00:00']);
        $this->assertSame(1, $media->collect()['deleted']);
        $this->assertNull($media->heldFile($hold['hold'], $asset));
    }

    public function test_failed_image_and_business_sql_preserve_existing_bytes(): void
    {
        $post = BlogPost::factory()->draft()->create(['image' => 'site/img/carousel-1.png']);
        config(['goldeneye.phase_iv_blog' => true]);
        $this->put(route('admin.blog.update', $post), $this->payload(['image' => UploadedFile::fake()->create('bad.txt', 1, 'text/plain')]))->assertSessionHasErrors('image');
        $media = app(ManagedCourseMedia::class);
        $asset = $media->stage($this->image(), (string) Str::uuid(), 'failure', true);
        $file = $this->mediaDirectory.'/'.DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
        $hash = hash_file('sha256', $file);
        try {
            $this->mutation->saveBlog((string) Str::uuid(), 'failure', $post->id, ['slug' => 'invalid slug'], null, $asset);
            $this->fail('Invalid business state must reject.');
        } catch (CourseMutationRejected) {
            $this->assertSame($hash, hash_file('sha256', $file));
        }
        $this->assertSame('site/img/carousel-1.png', $post->fresh()->getRawOriginal('image'));
        $this->assertDatabaseCount('cms_mutations', 0);
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->assertSame(1, $media->collect()['deleted']);
    }

    public function test_cached_public_data_is_refreshed_after_commit_and_drafts_never_leak(): void
    {
        config(['goldeneye.phase_iv_blog' => true]);
        $this->get(route('home'))->assertOk();
        $this->get('/sitemap.xml')->assertOk();
        $this->post(route('admin.blog.store'), $this->payload())->assertRedirect()->assertSessionHasNoErrors();
        $post = BlogPost::firstOrFail();
        $this->assertTrue($this->get(route('home'))->assertOk()->viewData('posts')->contains('id', $post->id));
        $this->get('/sitemap.xml')->assertOk()->assertSee('academy-guide');
        $this->put(route('admin.blog.update', $post), $this->payload(['status' => 'draft']))->assertRedirect()->assertSessionHasNoErrors();
        $this->get(route('blog-detail', $post->slug))->assertNotFound();
        $this->get(route('blog'))->assertOk()->assertDontSee('Academy guide');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('academy-guide');
        $this->assertFalse($this->get(route('home'))->assertOk()->viewData('posts')->contains('id', $post->id));
        $this->assertSame(0, DB::table('cms_mutations')->where('scope', CourseMutation::BlogScope)->where('cache_pending', 1)->count());
    }

    public function test_form_identities_and_legacy_image_reading_remain_available(): void
    {
        $post = BlogPost::factory()->draft()->create(['image' => 'site/img/carousel-1.png']);
        config(['goldeneye.phase_iv_blog' => true]);
        foreach (['admin.blog.create', 'admin.blog.index'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('mutation_id')->assertSee(CourseMutation::BlogScope);
        }
        $this->get(route('admin.blog.edit', $post))->assertOk()->assertSee('carousel-1.png')->assertSee('mutation_id');
        $post->update(['title' => 'Ordinary model edit']);
        $this->assertSame('Ordinary model edit', $post->fresh()->title);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->artisan('courses:recover', ['--no-interaction' => true])->assertExitCode(0);
        $this->assertSame(0, DB::table('cms_mutations')->where('cache_pending', 1)->count());
    }

    public function test_default_containment_blocks_blog_crud_and_preserves_the_existing_safe_toggle(): void
    {
        $post = BlogPost::factory()->draft()->create();
        $this->post(route('admin.blog.store'), $this->payload())->assertStatus(503);
        $this->put(route('admin.blog.update', $post), $this->payload())->assertStatus(503);
        $this->delete(route('admin.blog.destroy', $post))->assertStatus(503);
        $this->patch(route('admin.blog.toggle-status', $post->id))->assertRedirect();
        $this->assertSame('published', $post->fresh()->status);
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertFalse(config('goldeneye.phase_iv_courses'));
        $this->assertFalse(config('goldeneye.phase_iv_blog'));
        $this->assertTrue(config('goldeneye.release_containment'));
    }

    public function test_cache_failure_reports_committed_work_and_cannot_publish_a_stale_draft(): void
    {
        config(['goldeneye.phase_iv_blog' => true]);
        $this->post(route('admin.blog.store'), $this->payload())->assertRedirect()->assertSessionHasNoErrors();
        $post = BlogPost::firstOrFail();
        $this->get('/sitemap.xml')->assertOk()->assertSee('academy-guide');
        $this->get(route('home'))->assertOk();
        Event::listen(ForgettingKey::class, static function (): never {
            throw new \RuntimeException('Cache unavailable');
        });
        $this->put(route('admin.blog.update', $post), $this->payload(['status' => 'draft']))->assertRedirect()->assertSessionHas('status', 'Article saved. The public cache refresh is pending.');
        $this->assertSame('draft', $post->fresh()->status);
        $this->assertSame(1, DB::table('cms_mutations')->where('scope', CourseMutation::BlogScope)->where('cache_pending', 1)->count());
        $this->get(route('blog-detail', $post->slug))->assertNotFound();
        $this->assertFalse($this->get(route('home'))->assertOk()->viewData('posts')->contains('id', $post->id));
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('academy-guide');
        Event::forget(ForgettingKey::class);
        $this->assertFalse(app(CourseCacheInvalidation::class)->flush(true)['pending']);
        $this->assertSame(0, DB::table('cms_mutations')->where('scope', CourseMutation::BlogScope)->where('cache_pending', 1)->count());
    }

    public function test_model_or_fail_quiet_seed_helpers_and_large_content_use_native_receipts(): void
    {
        config(['goldeneye.phase_iv_blog' => true]);
        $attributes = ['title' => 'Seed article', 'slug' => 'seed-article', 'content' => str_repeat('नेपाली content ', 6000), 'status' => 'draft'];
        $post = BlogPost::firstOrCreate(['slug' => 'seed-article'], $attributes);
        $this->assertSame($post->id, BlogPost::firstOrCreate(['slug' => 'seed-article'], $attributes)->id);
        $this->assertGreaterThan(65535, strlen(DB::table('cms_mutations')->value('result')));
        $post->updateOrFail(['title' => 'OrFail edit']);
        $post->updateQuietly(['author' => 'Quiet author']);
        $post->saveOrFail();
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'title' => 'OrFail edit', 'author' => 'Quiet author']);
        $this->assertTrue($post->deleteQuietly());
        $this->assertDatabaseCount('blog_posts', 0);
        $this->assertDatabaseCount('cms_mutations', 5);
    }

    public function test_wrong_named_model_and_relationship_profiles_reject_before_sql(): void
    {
        $post = BlogPost::factory()->draft()->create();
        $course = Course::factory()->create(['status' => 'active']);
        $other = tempnam(sys_get_temp_dir(), 'ge-blog-other-');
        config(['goldeneye.phase_iv_blog' => true, 'database.connections.blog_other' => ['driver' => 'sqlite', 'database' => $other, 'prefix' => '']]);
        try {
            $post->setConnection('blog_other');
            try {
                $post->update(['title' => 'Wrong writer']);
                $this->fail('A different model profile must reject.');
            } catch (LogicException) {
                $this->assertDatabaseCount('cms_mutations', 0);
            }
            try {
                $post->courses()->sync([$course->id]);
                $this->fail('A different relationship profile must reject.');
            } catch (LogicException) {
                $this->assertDatabaseCount('cms_mutations', 0);
                $this->assertSame('blog_other', $post->courses()->getRelated()->getConnectionName());
            }
        } finally {
            DB::purge('blog_other');
            unlink($other);
        }
        $post->setConnection(config('database.default'));
        $post->exists = false;
        try {
            $post->courses()->sync([$course->id]);
            $this->fail('An unsaved association owner must reject before SQL.');
        } catch (LogicException) {
            $this->assertDatabaseCount('cms_mutations', 0);
        }
    }

    public function test_failed_delete_restores_owner_history_pivots_document_and_receipt(): void
    {
        $post = BlogPost::factory()->create(['slug' => 'delete-original']);
        $course = Course::factory()->create(['status' => 'active']);
        $post->courses()->attach($course);
        config(['goldeneye.phase_iv_blog' => true]);
        $this->mutation->saveBlog((string) Str::uuid(), 'test', $post->id, ['slug' => 'delete-current'], null);
        $tables = ['blog_posts', 'blog_course', 'slug_redirects', 'cms_mutations', 'cms_content_documents', 'cms_document_admissions'];
        $before = [];
        foreach ($tables as $table) {
            $before[$table] = DB::table($table)->get()->map(static fn (object $row): array => (array) $row)->all();
        }
        DB::unprepared(config('database.default') === 'mysql'
            ? "CREATE TRIGGER reject_blog_delete BEFORE DELETE ON blog_posts FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='late-blog-delete'"
            : "CREATE TRIGGER reject_blog_delete BEFORE DELETE ON blog_posts BEGIN SELECT RAISE(ABORT, 'late-blog-delete'); END");
        try {
            $this->mutation->deleteBlog((string) Str::uuid(), 'test', $post->id);
            $this->fail('Failed deletion must escape.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('late-blog-delete', $error->getMessage());
        }
        foreach ($tables as $table) {
            $this->assertSame($before[$table], DB::table($table)->get()->map(static fn (object $row): array => (array) $row)->all(), $table);
        }
        $this->get(route('blog-detail', 'delete-original'))->assertRedirect(route('blog-detail', 'delete-current'));
        $this->get(route('blog-detail', 'delete-current'))->assertOk();
    }

    public function test_legacy_media_vault_path_normalization_is_preserved(): void
    {
        $post = BlogPost::factory()->draft()->create();
        config(['goldeneye.phase_iv_blog' => true]);
        $this->put(route('admin.blog.update', $post), $this->payload(['image_path' => '/site/img/carousel-1.png']))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'image' => 'site/img/carousel-1.png']);
    }

    public function test_duplicate_live_slug_keeps_existing_suffix_policy_and_binds_replay_input(): void
    {
        $existing = BlogPost::factory()->draft()->create(['slug' => 'academy-guide']);
        config(['goldeneye.phase_iv_blog' => true]);
        $payload = $this->payload();
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $created = BlogPost::whereKeyNot($existing->id)->firstOrFail();
        $this->assertSame('academy-guide-1', $created->slug);
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('blog_posts', 2);
        $this->post(route('admin.blog.store'), array_replace($payload, ['slug' => 'changed-input']))->assertSessionHasErrors('mutation_id');
        $this->assertDatabaseCount('blog_posts', 2);
        $this->get(route('blog-detail', $created->slug))->assertOk()->assertSee('Academy guide');
    }

    public function test_slug_resolution_output_does_not_change_the_submitted_command_identity(): void
    {
        $receipt = (string) Str::uuid();
        $attributes = ['title' => 'Stable slug command', 'slug' => 'stable-slug-1', '_slug_input' => 'stable-slug', 'content' => '<p>Stable content</p>', 'status' => 'draft'];
        $first = $this->mutation->saveBlog($receipt, 'test', null, $attributes, []);
        $recompiled = array_replace($attributes, ['slug' => 'stable-slug']);
        $this->assertSame($first, $this->mutation->saveBlog($receipt, 'test', null, $recompiled, []));
        $this->assertDatabaseCount('blog_posts', 1);
        $this->assertDatabaseCount('cms_mutations', 1);
        try {
            $this->mutation->saveBlog($receipt, 'test', null, array_replace($attributes, ['_slug_input' => 'different-input']), []);
            $this->fail('A changed submitted slug must still conflict.');
        } catch (CourseMutationRejected $error) {
            $this->assertSame('mutation_id', $error->field);
        }
    }

    /** @return iterable<string, array{string}> */
    public static function malformedOwnerActions(): iterable
    {
        yield 'update' => ['update'];
        yield 'delete' => ['delete'];
        yield 'toggle' => ['toggle'];
    }

    #[DataProvider('malformedOwnerActions')]
    public function test_malformed_blog_owner_identity_cannot_alias_a_different_article(string $action): void
    {
        $post = BlogPost::factory()->draft()->create();
        config(['goldeneye.phase_iv_blog' => true]);
        $malformed = $post->id.'.5';
        $response = match ($action) {
            'update' => $this->put(route('admin.blog.update', $malformed), $this->payload()),
            'delete' => $this->delete(route('admin.blog.destroy', $malformed), $this->payload()),
            'toggle' => $this->patch(route('admin.blog.toggle-status', $malformed), $this->payload()),
        };
        $response->assertNotFound();
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'title' => $post->title, 'status' => 'draft']);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_valid_zero_slug_remains_publicly_readable(): void
    {
        config(['goldeneye.phase_iv_blog' => true]);
        $this->post(route('admin.blog.store'), $this->payload(['slug' => '0']))->assertRedirect()->assertSessionHasNoErrors();
        $this->get(route('blog-detail', '0'))->assertOk()->assertSee('Academy guide');
    }

    /** @return iterable<string, array{string}> */
    public static function publicationNeutralWriters(): iterable
    {
        yield 'forward selection' => ['forward'];
        yield 'inverse selection' => ['inverse'];
        yield 'model text edit' => ['model'];
    }

    #[DataProvider('publicationNeutralWriters')]
    public function test_non_public_legacy_null_publication_is_preserved_by_unrelated_writes(string $writer): void
    {
        $post = BlogPost::factory()->create(['status' => 'published', 'published_at' => null]);
        $course = Course::factory()->create(['status' => 'active']);
        config(['goldeneye.phase_iv_blog' => true]);

        match ($writer) {
            'forward' => $post->courses()->sync([$course->id]),
            'inverse' => $course->blogs()->sync([$post->id]),
            'model' => $post->update(['title' => 'Text only edit']),
        };

        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'status' => 'published', 'published_at' => null]);
        $this->assertNotNull($post->fresh()->getRawOriginal('current_document_id'));
        $this->assertFalse(BlogPost::publiclyVisible()->whereKey($post->id)->exists());
        $this->get(route('blog-detail', $post->getRawOriginal('slug')))->assertNotFound();

        if ($writer === 'model') {
            $new = new BlogPost(['title' => 'Explicit null publication', 'slug' => 'explicit-null-publication', 'content' => '<p>Hidden</p>', 'status' => 'published', 'published_at' => null]);
            $new->saveOrFail();
            $this->assertNull($new->fresh()->getRawOriginal('published_at'));
            $this->assertFalse(BlogPost::publiclyVisible()->whereKey($new->id)->exists());
        }
    }

    public function test_cms_blank_publication_still_publishes_and_replays_after_clock_advance(): void
    {
        $legacy = BlogPost::factory()->create(['status' => 'published', 'published_at' => null]);
        config(['goldeneye.phase_iv_blog' => true]);
        $payload = $this->payload(['published_at' => null]);
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $created = BlogPost::whereKeyNot($legacy->id)->firstOrFail();
        $createdDate = $created->getRawOriginal('published_at');
        $this->assertNotNull($createdDate);
        $this->travel(2)->minutes();
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($createdDate, $created->fresh()->getRawOriginal('published_at'));
        $this->assertDatabaseCount('blog_posts', 2);

        $update = $this->payload(['slug' => $legacy->slug, 'published_at' => null]);
        $this->put(route('admin.blog.update', $legacy->id), $update)->assertRedirect()->assertSessionHasNoErrors();
        $publishedDate = $legacy->fresh()->getRawOriginal('published_at');
        $this->assertNotNull($publishedDate);
        $this->travel(2)->minutes();
        $this->put(route('admin.blog.update', $legacy->id), $update)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($publishedDate, $legacy->fresh()->getRawOriginal('published_at'));
        $this->assertDatabaseCount('cms_mutations', 2);
        $this->travelBack();
    }

    public function test_native_publication_intent_binds_replay_without_a_resolved_timestamp_input(): void
    {
        $receipt = (string) Str::uuid();
        $attributes = ['title' => 'Explicit publication', 'slug' => 'explicit-publication', 'content' => '<p>Published</p>', 'status' => 'published', '_publish_now' => true];
        $first = $this->mutation->saveBlog($receipt, 'publication:test', null, $attributes, []);
        $this->assertNotNull($first['attributes']['published_at']);
        $this->assertArrayNotHasKey('_publish_now', $first['attributes']);
        $this->travel(5)->minutes();
        $this->assertSame($first, $this->mutation->saveBlog($receipt, 'publication:test', null, $attributes, []));
        try {
            $this->mutation->saveBlog($receipt, 'publication:test', null, array_replace($attributes, ['_publish_now' => false]), []);
            $this->fail('Changed publication intent must conflict with the claimed command.');
        } catch (CourseMutationRejected $error) {
            $this->assertSame('mutation_id', $error->field);
        }
        $this->assertDatabaseCount('blog_posts', 1);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
        $this->travelBack();
    }
}
