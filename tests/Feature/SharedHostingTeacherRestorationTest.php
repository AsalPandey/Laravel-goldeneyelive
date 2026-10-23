<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\Teacher;
use App\Models\User;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TeacherSeeder;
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

final class SharedHostingTeacherRestorationTest extends TestCase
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
        $this->database = tempnam(sys_get_temp_dir(), 'ge-teacher-');
        config(['goldeneye.phase_iv_teachers' => false, 'goldeneye.phase_iv_categories' => false, 'goldeneye.phase_iv_courses' => false, 'goldeneye.phase_iv_blog' => false, 'goldeneye.release_containment' => true]);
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
        $this->mediaDirectory = sys_get_temp_dir().'/ge-teacher-media-'.Str::uuid();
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
        if (isset($this->mediaDirectory) && str_starts_with($this->mediaDirectory, sys_get_temp_dir().'/ge-teacher-media-')) {
            File::deleteDirectory($this->mediaDirectory);
        }
        parent::tearDown();
    }

    /** @return array<string, mixed> */
    private function payload(array $changes = []): array
    {
        return array_replace(['name' => 'Restored Teacher', 'designation' => 'Computer instructor', 'bio' => 'Profile biography', 'status' => 'active', 'is_featured' => true, 'mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'teacher/v1'], $changes);
    }

    public function test_teacher_opt_in_restores_create_with_a_durable_receipt(): void
    {
        config(['goldeneye.phase_iv_teachers' => true]);
        $payload = $this->payload();
        $this->post(route('admin.teachers.store'), $payload)->assertRedirect(route('admin.teachers.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('teachers', ['name' => 'Restored Teacher', 'designation' => 'Computer instructor']);
        $this->assertDatabaseHas('cms_mutations', ['id' => $payload['mutation_id'], 'scope' => 'teacher/v1', 'action' => 'teacher.save']);
    }

    public function test_teacher_rename_preserves_managed_course_authority(): void
    {
        $teacher = Teacher::factory()->create();
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'status' => 'active']);
        config(['goldeneye.phase_iv_teachers' => true, 'goldeneye.phase_iv_courses' => true, 'goldeneye.release_containment' => false]);
        $this->put(route('admin.teachers.update', $teacher), $this->payload())->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'instructor' => 'Restored Teacher']);
        $document = json_decode(DB::table('cms_content_documents')->where('id', $course->fresh()->getRawOriginal('current_document_id'))->value('payload'), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('Restored Teacher', $document['instructor']);
        $this->assertSame($teacher->id, $document['teacher_id']);
    }

    public function test_staff_creation_is_inactive_and_mutation_permissions_are_preserved(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->actingAs($staff);
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->post(route('admin.teachers.store'), $this->payload())->assertSessionHasNoErrors();
        $teacher = Teacher::firstOrFail();
        $this->assertSame('inactive', $teacher->status);
        $this->put(route('admin.teachers.update', $teacher), $this->payload())->assertForbidden();
        $this->patch(route('admin.teachers.toggle-status', $teacher->id), [])->assertForbidden();
        $this->delete(route('admin.teachers.destroy', $teacher), [])->assertForbidden();
        auth()->logout();
        $this->post(route('admin.teachers.store'), $this->payload())->assertRedirect(route('login'));
    }

    public function test_default_containment_includes_status_and_preserves_other_modules(): void
    {
        $teacher = Teacher::factory()->create();
        $this->post(route('admin.teachers.store'), $this->payload())->assertStatus(503);
        $this->patch(route('admin.teachers.toggle-status', $teacher->id), [])->assertStatus(503);
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->post(route('admin.courses.store'), [])->assertStatus(503);
        $this->post(route('admin.blog.store'), [])->assertStatus(503);
        $this->post(route('admin.testimonials.store'), [])->assertStatus(503);
        $this->post(route('admin.notices.store'), [])->assertStatus(503);
    }

    /** @return iterable<string, array{string}> */
    public static function unsupportedTeacherWriters(): iterable
    {
        foreach (['update', 'delete', 'base-update', 'upsert', 'push', 'increment', 'saveMany', 'createMany', 'forceCreateMany', 'saveManyQuietly', 'createManyQuietly', 'forceCreateManyQuietly'] as $writer) {
            yield $writer => [$writer];
        }
    }

    #[DataProvider('unsupportedTeacherWriters')]
    public function test_unsupported_bulk_writers_reject_before_any_owner_write(string $writer): void
    {
        $teacher = Teacher::factory()->create();
        $course = Course::factory()->make();
        config(['goldeneye.phase_iv_teachers' => true]);
        DB::connection()->enableQueryLog();
        DB::connection()->flushQueryLog();
        try {
            match ($writer) {
                'update' => Teacher::whereKey($teacher->id)->update(['name' => 'Unsafe']),
                'delete' => Teacher::whereKey($teacher->id)->delete(),
                'base-update' => Teacher::query()->toBase()->update(['name' => 'Unsafe']),
                'upsert' => Teacher::upsert([['name' => 'Unsafe']], 'name'),
                'push' => $teacher->push(),
                'increment' => $teacher->increment('is_featured'),
                'saveMany' => $teacher->courses()->saveMany([$course]),
                'createMany' => $teacher->courses()->createMany([$course->getAttributes()]),
                'forceCreateMany' => $teacher->courses()->forceCreateMany([$course->getAttributes()]),
                'saveManyQuietly' => $teacher->courses()->saveManyQuietly([$course]),
                'createManyQuietly' => $teacher->courses()->createManyQuietly([$course->getAttributes()]),
                'forceCreateManyQuietly' => $teacher->courses()->forceCreateManyQuietly([$course->getAttributes()]),
            };
            $this->fail('Unsupported writer was admitted.');
        } catch (LogicException) {
            $this->assertSame([], DB::connection()->getQueryLog());
            $this->assertSame(0, DB::connection()->transactionLevel());
        }
        $this->assertDatabaseCount('courses', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    private function rejectTeacherHead(): void
    {
        DB::unprepared(config('database.default') === 'mysql'
            ? "CREATE TRIGGER reject_teacher_head BEFORE UPDATE ON teachers FOR EACH ROW BEGIN IF NEW.current_document_id IS NOT NULL AND NOT (NEW.current_document_id <=> OLD.current_document_id) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='late-teacher-failure'; END IF; END"
            : "CREATE TRIGGER reject_teacher_head BEFORE UPDATE OF current_document_id ON teachers BEGIN SELECT RAISE(ABORT, 'late-teacher-failure'); END");
    }

    public function test_late_failure_rolls_back_teacher_course_documents_receipt_and_public_state(): void
    {
        $teacher = Teacher::factory()->create(['name' => 'Original teacher']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'instructor' => $teacher->name, 'status' => 'active']);
        $this->rejectTeacherHead();
        try {
            $this->mutation->saveTeacher((string) Str::uuid(), 'test', $teacher->id, ['name' => 'Rejected teacher']);
            $this->fail('Late SQL failure must escape.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('late-teacher-failure', $error->getMessage());
        }
        $this->assertSame('RolledBack', $this->mutation->lastOutcome['state']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'instructor' => 'Original teacher']);
        $this->assertDatabaseHas('teachers', ['id' => $teacher->id, 'name' => 'Original teacher']);
        foreach (['cms_mutations', 'cms_content_documents', 'cms_document_admissions', 'cms_media_references'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
        $this->get(route('courses-detail', $course->slug))->assertOk()->assertSee('Original teacher')->assertDontSee('Rejected teacher');
    }

    public function test_caller_preserves_parent_and_sibling_work_after_late_child_failure(): void
    {
        $teacher = Teacher::factory()->create();
        $this->rejectTeacherHead();
        $caller = $this->profile->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $caller->exec("UPDATE teachers SET bio='Parent description' WHERE id=".$teacher->id);
            try {
                $context->saveTeacher($this->mutation, (string) Str::uuid(), 'test', $teacher->id, ['name' => 'Rejected child']);
                $this->fail('Late child failure must escape.');
            } catch (PDOException $error) {
                $this->assertStringContainsString('late-teacher-failure', $error->getMessage());
                $this->assertTrue($caller->inTransaction());
            }
            $caller->exec('UPDATE teachers SET is_featured=1 WHERE id='.$teacher->id);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('teachers', ['id' => $teacher->id, 'name' => $teacher->name, 'bio' => 'Parent description', 'is_featured' => 1]);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_successful_child_is_provisional_until_caller_rollback(): void
    {
        $teacher = Teacher::factory()->create();
        $caller = $this->profile->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $result = $context->saveTeacher($this->mutation, (string) Str::uuid(), 'test', $teacher->id, ['name' => 'Provisional']);
            $this->assertSame('Provisional', $result['state']);
            $this->assertTrue($caller->inTransaction());
            $context->rollBack();
        } finally {
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('teachers', ['id' => $teacher->id, 'name' => $teacher->name]);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_foreign_framework_root_is_not_disposed_by_model_adapter(): void
    {
        $teacher = Teacher::factory()->create();
        config(['goldeneye.phase_iv_teachers' => true]);
        DB::beginTransaction();
        try {
            $teacher->update(['name' => 'Must reject']);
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
        $teacher = Teacher::factory()->create(['status' => 'active', 'name' => 'Cached old name']);
        Course::factory()->create(['teacher_id' => $teacher->id, 'status' => 'active']);
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->get('/')->assertOk();
        Event::listen(ForgettingKey::class, static function (ForgettingKey $event): void {
            if ($event->key === 'homepage_data') {
                throw new \RuntimeException('cache unavailable');
            }
        });
        $payload = $this->payload(['name' => 'Committed current name']);
        $this->put(route('admin.teachers.update', $teacher), $payload)->assertSessionHas('status', 'Teacher saved. The public cache refresh is pending.');
        $this->assertDatabaseHas('cms_mutations', ['id' => $payload['mutation_id'], 'cache_pending' => 1]);
        $this->get('/')->assertOk()->assertSee('Committed current name')->assertDontSee('Cached old name');
        Event::forget(ForgettingKey::class);
        $result = app(CourseCacheInvalidation::class)->flush('teacher');
        $this->assertFalse($result['pending']);
        $this->assertSame(1, $result['completed']);
        $this->artisan('courses:recover', ['--limit' => 1])->assertExitCode(0);
    }

    private function image(string $name = 'teacher.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aRZkAAAAASUVORK5CYII=').$name);
    }

    public function test_managed_teacher_image_holds_replacement_removal_and_deferred_cleanup(): void
    {
        config(['goldeneye.phase_iv_teachers' => true]);
        $payload = $this->payload(['photo' => $this->image()]);
        $this->post(route('admin.teachers.store'), $payload)->assertSessionHasNoErrors();
        $teacher = Teacher::firstOrFail();
        $first = $teacher->getRawOriginal('photo_asset_id');
        config(['goldeneye.phase_iv_teachers' => false]);
        Course::factory()->create(['teacher_id' => $teacher->id, 'status' => 'active']);
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->get('/about')->assertOk()->assertSee('/cms-media/');
        $hold = DB::table('cms_document_holds')->where('audience', 'public')->where('document_id', $teacher->getRawOriginal('current_document_id'))->value('id');
        $heldUrl = route('courses.managed-media', ['hold' => $hold, 'asset' => $first]);
        $this->get($heldUrl)->assertOk();
        $this->put(route('admin.teachers.update', $teacher), $this->payload(['photo_path' => '']))->assertSessionHasNoErrors();
        $this->assertSame($first, $teacher->fresh()->getRawOriginal('photo_asset_id'));
        $this->get(route('admin.teachers.edit', $teacher))->assertOk()->assertSee('/cms-media/')->assertSee('name="photo_path"', false);
        $this->put(route('admin.teachers.update', $teacher), $this->payload(['photo' => $this->image('replacement.png')]))->assertSessionHasNoErrors();
        $second = $teacher->fresh()->getRawOriginal('photo_asset_id');
        $this->assertNotSame($first, $second);
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->assertSame(0, app(ManagedCourseMedia::class)->collect()['deleted']);
        $this->get($heldUrl)->assertOk();
        $this->put(route('admin.teachers.update', $teacher), $this->payload(['remove_photo' => '1']))->assertSessionHasNoErrors();
        $this->assertNull($teacher->fresh()->getRawOriginal('photo_asset_id'));
        DB::table('cms_document_holds')->delete();
        $this->assertSame(2, app(ManagedCourseMedia::class)->collect()['deleted']);
        $this->post(route('admin.teachers.store'), $payload)->assertSessionHasNoErrors();
        $this->assertNull($teacher->fresh()->getRawOriginal('photo_asset_id'));
    }

    public function test_failed_image_sql_retains_old_and_new_bytes_and_legacy_edits_remain_supported(): void
    {
        $teacher = Teacher::factory()->create(['photo' => 'site/img/team-1.jpg']);
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->put(route('admin.teachers.update', $teacher), $this->payload(['photo_path' => 'site/img/team-1.jpg']))->assertSessionHasNoErrors();
        $this->assertNull($teacher->fresh()->getRawOriginal('photo_asset_id'));
        $this->put(route('admin.teachers.update', $teacher), $this->payload(['photo' => $this->image()]))->assertSessionHasNoErrors();
        $old = $teacher->fresh()->getRawOriginal('photo_asset_id');
        $new = app(ManagedCourseMedia::class)->stage($this->image('failed.png'), (string) Str::uuid(), 'test', 'teacher');
        $this->rejectTeacherHead();
        try {
            $this->mutation->saveTeacher((string) Str::uuid(), 'test', $teacher->id, ['name' => 'Failed image edit'], $new);
            $this->fail('Late failure did not escape.');
        } catch (PDOException) {
            $this->assertSame($old, $teacher->fresh()->getRawOriginal('photo_asset_id'));
        }
        foreach ([$old, $new] as $asset) {
            $key = DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
            $this->assertFileExists($this->mediaDirectory.'/'.$key);
        }
        $this->assertFileExists(public_path('site/img/team-1.jpg'));
    }

    public function test_named_teacher_owner_rejects_a_different_native_profile_before_sql(): void
    {
        $other = tempnam(sys_get_temp_dir(), 'ge-teacher-other-');
        $configuration = config('database.connections.'.config('database.default'));
        if (config('database.default') === 'mysql') {
            $configuration['database'] = 'phase_iv_c_unselected';
        } else {
            $configuration['database'] = $other;
        }
        config(['goldeneye.phase_iv_teachers' => true, 'database.connections.teacher_other' => $configuration]);
        $teacher = new Teacher(['name' => 'Wrong owner']);
        $teacher->setConnection('teacher_other');
        try {
            $teacher->save();
            $this->fail('A mismatching owner must reject.');
        } catch (LogicException) {
            $this->assertDatabaseCount('teachers', 0);
            $this->assertDatabaseCount('cms_mutations', 0);
        } finally {
            DB::purge('teacher_other');
            unlink($other);
        }
    }

    public function test_teacher_migration_rolls_back_and_reapplies_without_losing_legacy_relationships(): void
    {
        $teacher = Teacher::factory()->create(['photo' => 'site/img/team-1.jpg']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id]);
        $this->artisan('migrate:rollback', ['--step' => 4, '--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->assertFalse(Schema::hasColumn('teachers', 'current_document_id'));
        $this->assertDatabaseHas('teachers', ['id' => $teacher->id, 'photo' => 'site/img/team-1.jpg']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'teacher_id' => $teacher->id]);
        $this->artisan('migrate', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->assertNull($teacher->fresh()->getRawOriginal('current_document_id'));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'teacher_id' => $teacher->id]);
    }

    public function test_teacher_course_and_blog_heads_share_the_existing_media_retirement_barrier(): void
    {
        $teacher = Teacher::factory()->create();
        $course = Course::factory()->create();
        $blog = BlogPost::factory()->draft()->create();
        $media = app(ManagedCourseMedia::class);
        $asset = $media->stage($this->image(), (string) Str::uuid(), 'shared', 'teacher');
        $this->mutation->saveTeacher((string) Str::uuid(), 'shared', $teacher->id, [], $asset);
        $this->mutation->save((string) Str::uuid(), 'shared', $course->id, [], null, $asset);
        $this->mutation->saveBlog((string) Str::uuid(), 'shared', $blog->id, [], null, $asset);
        $key = DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->mutation->deleteTeacher((string) Str::uuid(), 'shared', $teacher->id);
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
        $teacher = Teacher::factory()->create(['name' => 'Main writer teacher']);
        $course = Course::factory()->create(['teacher_id' => null]);
        $other = tempnam(sys_get_temp_dir(), 'ge-teacher-relation-');
        config(['database.connections.teacher_other' => ['driver' => 'sqlite', 'database' => $other, 'prefix' => '', 'foreign_key_constraints' => true]]);
        $this->artisan('migrate', ['--database' => 'teacher_other', '--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $foreign = Teacher::factory()->connection('teacher_other')->create(['name' => 'Other writer teacher']);
        $this->assertSame($teacher->id, $foreign->id, 'Use colliding real owner IDs in different databases.');
        config(['goldeneye.phase_iv_teachers' => true]);
        try {
            $foreign->courses()->save($course);
            $this->assertNull($course->fresh()->teacher_id, 'A foreign Teacher relation silently assigned the default writer Course.');
            $this->fail('A foreign Teacher relation must reject.');
        } catch (LogicException) {
            $this->assertDatabaseHas('courses', ['id' => $course->id, 'teacher_id' => null]);
            $this->assertDatabaseCount('cms_mutations', 0);
        } finally {
            DB::purge('teacher_other');
            unlink($other);
        }
    }

    public function test_same_writer_inverse_save_and_quiet_helpers_preserve_assignment(): void
    {
        $teacher = Teacher::factory()->create();
        $first = Course::factory()->create(['teacher_id' => null]);
        $second = Course::factory()->create(['teacher_id' => null]);
        config(['goldeneye.phase_iv_teachers' => true]);
        $teacher->courses()->save($first);
        $teacher->courses()->saveQuietly($second);
        $this->assertSame($teacher->id, $first->fresh()->teacher_id);
        $this->assertSame($teacher->id, $second->fresh()->teacher_id);
        $this->assertSame($teacher->name, $first->fresh()->instructor);
        $this->assertSame($teacher->name, $second->fresh()->instructor);
        config(['database.connections.teacher_alias' => config('database.connections.'.config('database.default'))]);
        try {
            $alias = Teacher::on('teacher_alias')->findOrFail($teacher->id);
            $alias->courses()->save($first);
        } finally {
            DB::purge('teacher_alias');
        }
        $this->assertCount(2, $teacher->fresh()->courses);
        $this->assertDatabaseCount('cms_mutations', 3);
    }

    public function test_crud_toggles_receipt_replay_and_deletion_retain_course_history(): void
    {
        config(['goldeneye.phase_iv_teachers' => true]);
        $payload = $this->payload(['meta_title' => 'Retained metadata']);
        $this->post(route('admin.teachers.store'), $payload)->assertSessionHasNoErrors();
        $this->post(route('admin.teachers.store'), $payload)->assertSessionHasNoErrors();
        $teacher = Teacher::firstOrFail();
        $this->get(route('admin.teachers.create'))->assertOk()->assertSee('teacher/v1');
        $this->get(route('admin.teachers.edit', $teacher))->assertOk()->assertSee('teacher/v1');
        $this->get(route('admin.teachers.index', ['search' => 'Restored']))->assertOk()->assertSee('Restored Teacher');
        $this->post(route('admin.teachers.store'), array_replace($payload, ['name' => 'Conflicting intent']))->assertSessionHasErrors('mutation_id');
        $course = $teacher->courses()->create(Course::factory()->make(['rating_star' => '4.5'])->getAttributes());
        $another = $teacher->courses()->create(Course::factory()->make(['rating_star' => '4.5', 'status' => 'inactive'])->getAttributes());
        $this->assertCount(2, $teacher->courses);
        $edit = $this->payload(['name' => 'Changed Teacher']);
        $this->put(route('admin.teachers.update', $teacher), $edit)->assertSessionHasNoErrors();
        $this->put(route('admin.teachers.update', $teacher), $edit)->assertSessionHasNoErrors();
        $this->assertSame('Retained metadata', $teacher->fresh()->meta_title);
        $this->assertSame('Changed Teacher', $course->fresh()->instructor);
        foreach (['toggle-status', 'toggle-featured'] as $toggle) {
            $identity = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::TeacherScope];
            $this->patch(route('admin.teachers.'.$toggle, $teacher->id), $identity)->assertSessionHasNoErrors();
            $this->patch(route('admin.teachers.'.$toggle, $teacher->id), $identity)->assertSessionHasNoErrors();
        }
        $this->assertSame('inactive', $teacher->fresh()->status);
        $this->assertFalse((bool) $teacher->fresh()->is_featured);
        $this->get('/about')->assertOk()->assertDontSee('Changed Teacher');
        $delete = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::TeacherScope];
        $this->delete(route('admin.teachers.destroy', $teacher), $delete)->assertSessionHasNoErrors();
        $this->delete(route('admin.teachers.destroy', $teacher), $delete)->assertSessionHasNoErrors();
        $this->post(route('admin.teachers.store'), $payload)->assertSessionHasNoErrors();
        $this->put(route('admin.teachers.update', $teacher), $edit)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('teachers', 0);
        foreach ([$course, $another] as $row) {
            $fresh = $row->fresh();
            $this->assertNull($fresh->teacher_id);
            $this->assertSame('Changed Teacher', $fresh->instructor);
            $document = json_decode(DB::table('cms_content_documents')->where('id', $fresh->getRawOriginal('current_document_id'))->value('payload'), true, flags: JSON_THROW_ON_ERROR);
            $this->assertNull($document['teacher_id']);
            $this->assertSame('Changed Teacher', $document['instructor']);
        }
    }

    /** @return iterable<string, array{array<string, mixed>, string}> */
    public static function invalidTeacherInputs(): iterable
    {
        yield 'name' => [['name' => ''], 'name'];
        yield 'designation' => [['designation' => ''], 'designation'];
        yield 'bio' => [['bio' => str_repeat('b', 10001)], 'bio'];
        yield 'status' => [['status' => 'draft'], 'status'];
        yield 'social URL' => [['facebook_url' => 'invalid'], 'facebook_url'];
        yield 'image' => [['photo' => UploadedFile::fake()->create('evil.php', 1, 'text/plain')], 'photo'];
        yield 'receipt' => [['mutation_id' => null], 'mutation_id'];
        yield 'scope' => [['mutation_scope' => 'course/v1'], 'mutation_scope'];
        yield 'private embedded' => [['bio' => '<img src="/cms-managed/private.png">'], 'bio'];
        yield 'path' => [['photo_path' => '../private/image.png'], 'photo_path'];
    }

    #[DataProvider('invalidTeacherInputs')]
    public function test_invalid_inputs_reject_without_partial_state(array $changes, string $field): void
    {
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->post(route('admin.teachers.store'), $this->payload($changes))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('teachers', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_foreign_singleton_selection_rejects_before_changing_course_key(): void
    {
        $teacher = Teacher::factory()->create();
        $course = Course::factory()->create(['teacher_id' => null]);
        $configuration = config('database.connections.'.config('database.default'));
        $configuration['database'] = 'phase_iv_d_unselected';
        config(['goldeneye.phase_iv_teachers' => true, 'database.connections.teacher_foreign' => $configuration]);
        $foreign = new Teacher;
        $foreign->setRawAttributes(['id' => $teacher->id]);
        $foreign->exists = true;
        $foreign->setConnection('teacher_foreign');
        try {
            $course->teacher()->associate($foreign);
            $this->fail('Cross-writer selection must reject before copying the colliding key.');
        } catch (LogicException) {
            $this->assertNull($course->teacher_id);
            $this->assertNull($course->fresh()->teacher_id);
            $this->assertDatabaseCount('cms_mutations', 0);
        }
        $course->teacher()->associate($teacher);
        $course->save();
        $this->assertSame($teacher->name, $course->fresh()->instructor);
        $course->teacher()->dissociate();
        $course->saveQuietly();
        $this->assertNull($course->fresh()->teacher_id);
        $this->assertSame($teacher->name, $course->fresh()->instructor);
    }

    public function test_text_only_null_upload_preserves_photo_and_private_preview_has_matching_audience(): void
    {
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->post(route('admin.teachers.store'), $this->payload(['photo' => $this->image(), 'status' => 'inactive']))->assertSessionHasNoErrors();
        $teacher = Teacher::firstOrFail();
        $asset = $teacher->getRawOriginal('photo_asset_id');
        $this->put(route('admin.teachers.update', $teacher), $this->payload(['photo' => null, 'photo_path' => '', 'status' => 'inactive']))->assertSessionHasNoErrors();
        $this->assertSame($asset, $teacher->fresh()->getRawOriginal('photo_asset_id'));
        $this->get(route('admin.teachers.edit', $teacher))->assertOk()->assertSee('/cms-media/');
        $hold = DB::table('cms_document_holds')->where('audience', 'user:'.auth()->id())->latest('expires_at')->first();
        $url = route('courses.managed-media', ['hold' => $hold->id, 'asset' => $asset, 'preview' => 1]);
        $this->get($url)->assertOk();
        $this->get(route('courses.managed-media', ['hold' => $hold->id, 'asset' => $asset]))->assertNotFound();
        auth()->logout();
        $this->get($url)->assertNotFound();
    }

    public function test_profile_and_course_displays_follow_identity_and_active_visibility(): void
    {
        $teacher = Teacher::factory()->create(['name' => 'Faculty original']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'instructor' => $teacher->name, 'status' => 'active']);
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->put(route('admin.teachers.update', $teacher), $this->payload(['name' => 'Faculty current', 'photo' => $this->image()]))->assertSessionHasNoErrors();
        foreach (['/', '/about', route('courses-detail', $course->slug)] as $url) {
            $this->get($url)->assertOk()->assertSee('Faculty current')->assertSee('/cms-media/')->assertDontSee('Faculty original');
        }
        $this->mutation->toggleTeacher((string) Str::uuid(), 'test', $teacher->id);
        $this->get('/about')->assertOk()->assertDontSee('Faculty current');
        $this->get(route('courses-detail', $course->slug))->assertOk()->assertDontSee('Profile biography');
    }

    public function test_stale_staff_form_rejects_without_overwriting_another_committed_edit(): void
    {
        $teacher = Teacher::factory()->create(['bio' => 'Original bio']);
        config(['goldeneye.phase_iv_teachers' => true]);
        $first = $this->payload(['bio' => 'Committed bio', 'teacher_revision' => 0]);
        $this->put(route('admin.teachers.update', $teacher), $first)->assertSessionHasNoErrors();
        $second = $this->payload(['name' => 'Stale form name', 'bio' => 'Original bio', 'teacher_revision' => 0]);
        $this->put(route('admin.teachers.update', $teacher), $second)->assertSessionHasErrors('teacher_revision');
        $this->assertSame('Committed bio', $teacher->fresh()->bio);
        $this->assertSame('Restored Teacher', $teacher->fresh()->name);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->put(route('admin.teachers.update', $teacher), $first)->assertSessionHasNoErrors();
        $this->get(route('admin.teachers.edit', $teacher))->assertOk()->assertSee('name="teacher_revision"', false);
    }

    /** @return iterable<string, array{bool, bool, bool}> */
    public static function featureCombinations(): iterable
    {
        yield 'all off' => [false, false, false];
        yield 'teacher only' => [true, false, false];
        yield 'course only' => [false, true, false];
        yield 'teacher course' => [true, true, false];
        yield 'teacher category' => [true, false, true];
    }

    #[DataProvider('featureCombinations')]
    public function test_teacher_opt_in_is_independent_and_preserves_other_containment(bool $teachers, bool $courses, bool $categories): void
    {
        $teacher = Teacher::factory()->create();
        config(['goldeneye.phase_iv_teachers' => $teachers, 'goldeneye.phase_iv_courses' => $courses, 'goldeneye.phase_iv_categories' => $categories]);
        $response = $this->put(route('admin.teachers.update', $teacher), $this->payload());
        if ($teachers) {
            $response->assertRedirect()->assertSessionHasNoErrors();
            $this->assertSame('Restored Teacher', $teacher->fresh()->name);
        } else {
            $response->assertStatus(503);
            $this->patch(route('admin.teachers.toggle-featured', $teacher->id), [])->assertStatus(503);
        }
        foreach (['testimonials', 'notices', 'blog'] as $module) {
            $this->post(route('admin.'.$module.'.store'), [])->assertStatus(503);
        }
        $this->assertTrue(config('goldeneye.release_containment'));
    }

    public function test_real_teacher_seeder_replays_through_native_model_helpers(): void
    {
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->seed(TeacherSeeder::class);
        $count = Teacher::count();
        $teacher = Teacher::firstOrFail();
        $name = $teacher->name;
        $teacher->updateQuietly(['bio' => 'Temporary bio']);
        $this->seed(TeacherSeeder::class);
        $this->assertSame($count, Teacher::count());
        $this->assertSame($name, $teacher->fresh()->name);
        $this->assertNotSame('Temporary bio', $teacher->fresh()->bio);
        $this->assertNotNull($teacher->fresh()->getRawOriginal('current_document_id'));
    }

    public function test_failed_delete_republishing_rolls_back_every_teacher_and_course_change(): void
    {
        $teacher = Teacher::factory()->create();
        $first = Course::factory()->create(['teacher_id' => $teacher->id, 'instructor' => $teacher->name]);
        $second = Course::factory()->create(['teacher_id' => $teacher->id, 'instructor' => $teacher->name]);
        DB::unprepared(config('database.default') === 'mysql'
            ? "CREATE TRIGGER reject_teacher_course_delete BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='delete projection refused'"
            : "CREATE TRIGGER reject_teacher_course_delete BEFORE INSERT ON cms_content_documents BEGIN SELECT RAISE(ABORT, 'delete projection refused'); END");
        try {
            $this->mutation->deleteTeacher((string) Str::uuid(), 'test', $teacher->id);
            $this->fail('A failing Course projection must reject the complete delete.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('delete projection refused', $error->getMessage());
        }
        $this->assertModelExists($teacher);
        $this->assertSame($teacher->id, $first->fresh()->teacher_id);
        $this->assertSame($teacher->id, $second->fresh()->teacher_id);
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertDatabaseCount('cms_content_documents', 0);
    }

    public function test_teacher_only_course_form_reassigns_and_keeps_photo_faq_and_current_labels(): void
    {
        $teacher = Teacher::factory()->create();
        $target = Teacher::factory()->create();
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'category_id' => $category->id]);
        $faq = FAQ::factory()->create(['status' => 'active']);
        $asset = app(ManagedCourseMedia::class)->stage($this->image(), (string) Str::uuid(), 'test');
        $this->mutation->save((string) Str::uuid(), 'test', $course->id, [], null, $asset);
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->get(route('admin.courses.edit', $course))->assertOk()->assertSee('mutation_id');
        $payload = array_intersect_key($course->getAttributes(), array_flip(['name', 'slug', 'price', 'duration', 'instructor', 'capacity', 'description', 'course_outline', 'status']));
        $payload += ['category_id' => $category->id, 'teacher_id' => $target->id, 'mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::Scope, 'photo_path' => '', 'faqs' => [$faq->id]];
        $this->put(route('admin.courses.update', $course), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($target->name, $course->fresh()->instructor);
        $this->assertSame($asset, $course->fresh()->getRawOriginal('photo_asset_id'));
        $this->assertCount(0, $teacher->fresh()->courses);
        $this->assertCount(1, $target->fresh()->courses);
        $this->put(route('admin.faq.update', $faq->id), ['question' => 'Restored question', 'answer' => 'Preserved answer', 'status' => 'active', 'order_priority' => 1, 'courses' => [$course->id]])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('course_faq', ['course_id' => $course->id, 'faq_id' => $faq->id]);
        $payload['mutation_id'] = (string) Str::uuid();
        $payload['photo'] = $this->image('contained.png');
        $this->put(route('admin.courses.update', $course), $payload)->assertStatus(503);
        $this->assertFalse(config('goldeneye.phase_iv_courses'));
    }

    public function test_validation_return_shows_errors_and_retains_profile_values(): void
    {
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->from(route('admin.teachers.create'))->post(route('admin.teachers.store'), $this->payload(['name' => 'Retained name', 'designation' => '']))->assertRedirect(route('admin.teachers.create'))->assertSessionHasErrors('designation');
        $this->withCookie(config('session.cookie'), session()->getId());
        $this->get(route('admin.teachers.create'))->assertOk()->assertSee('Retained name')->assertSee('The designation field is required.');
    }

    public function test_teacher_social_reconciliation_command_uses_the_existing_owner(): void
    {
        $teacher = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/goldeneyeacademy', 'linkedin_url' => 'https://www.linkedin.com/in/personal-profile']);
        config(['goldeneye.phase_iv_teachers' => true]);
        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])->expectsOutputToContain('1 exact institutional Teacher social value(s) cleared.')->assertExitCode(0);
        $fresh = $teacher->fresh();
        $this->assertNull($fresh->facebook_url);
        $this->assertSame('https://www.linkedin.com/in/personal-profile', $fresh->linkedin_url);
        $this->assertNotNull($fresh->getRawOriginal('current_document_id'));
        $this->assertDatabaseHas('cms_mutations', ['scope' => 'teacher/v1', 'action' => 'teacher.save', 'actor' => 'command:reconcile-teacher-social-links']);
    }

    public function test_teacher_social_command_late_failure_preserves_every_prior_row_and_receipt(): void
    {
        $first = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/goldeneyeacademy']);
        $second = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/goldeneyeacademy']);
        config(['goldeneye.phase_iv_teachers' => true]);
        DB::unprepared(config('database.default') === 'mysql'
            ? 'CREATE TRIGGER reject_teacher_command BEFORE UPDATE ON teachers FOR EACH ROW BEGIN IF NEW.id='.$second->id." AND NEW.current_document_id IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='late command refusal'; END IF; END"
            : 'CREATE TRIGGER reject_teacher_command BEFORE UPDATE OF current_document_id ON teachers WHEN NEW.id='.$second->id." BEGIN SELECT RAISE(ABORT, 'late command refusal'); END");
        try {
            $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])->run();
            $this->fail('The complete command must fail after its second Teacher rejects.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('late command refusal', $error->getMessage());
        }
        foreach ([$first, $second] as $teacher) {
            $this->assertSame('https://www.facebook.com/goldeneyeacademy', $teacher->fresh()->facebook_url);
        }
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertDatabaseCount('cms_content_documents', 0);
        $this->assertFalse(NativeMutationBoundary::active());
    }

    public function test_homepage_uses_teacher_identity_when_two_profiles_share_a_name(): void
    {
        $first = Teacher::factory()->create(['name' => 'Shared faculty name', 'designation' => 'Identity one', 'status' => 'active']);
        $second = Teacher::factory()->create(['name' => 'Shared faculty name', 'designation' => 'Identity two', 'status' => 'active']);
        Course::factory()->create(['name' => 'Identity course alpha', 'teacher_id' => $first->id, 'instructor' => $first->name, 'status' => 'active']);
        Course::factory()->create(['name' => 'Identity course beta', 'teacher_id' => $second->id, 'instructor' => $second->name, 'status' => 'active']);
        Course::factory()->create(['name' => 'Legacy name-only course', 'teacher_id' => null, 'instructor' => $first->name, 'status' => 'active']);
        config(['goldeneye.phase_iv_teachers' => true]);
        $response = $this->get('/')->assertOk();
        $document = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML($response->getContent());
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new \DOMXPath($document);
        foreach (['Identity one' => ['Identity course alpha', 'Identity course beta'], 'Identity two' => ['Identity course beta', 'Identity course alpha']] as $designation => [$own, $other]) {
            $article = $xpath->query('//article[.//p[normalize-space(.)="'.$designation.'"]]')->item(0);
            $this->assertNotNull($article);
            $this->assertStringContainsString($own, $article->textContent);
            $this->assertStringNotContainsString($other, $article->textContent);
            $this->assertStringContainsString('Legacy name-only course', $article->textContent);
        }
    }
}
