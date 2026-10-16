<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\FAQ;
use App\Models\User;
use App\Services\CourseMutation;
use App\Support\CourseMutationRejected;
use App\Support\ReadOnlyCourseFaqPivot;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingCourseCorrectionTest extends TestCase
{
    private string $database;

    private string $ignoreArgs;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ignoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        config(['goldeneye.phase_iv_courses' => false, 'goldeneye.release_containment' => true]);
        $this->database = tempnam(sys_get_temp_dir(), 'ge-correction-');
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->app->instance(SharedHostingConnectionProfile::class, $profile);
        $this->app->instance(CourseMutation::class, new CourseMutation($profile));
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
        } if (isset($this->ignoreArgs)) {
            ini_set('zend.exception_ignore_args', $this->ignoreArgs);
        } parent::tearDown();
    }

    public function test_inverse_selection_uses_receipt_and_retains_assigned_inactive_without_duplicates(): void
    {
        $course = Course::factory()->create();
        $faq = FAQ::factory()->create(['status' => 'active']);
        config(['goldeneye.phase_iv_courses' => true]);
        $changes = $faq->courses()->sync([$course->id, $course->id]);
        $this->assertSame([$course->id], $changes['attached']);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
        $faq->update(['status' => 'inactive']);
        $faq->courses()->syncOrFail([$course->id]);
        $this->assertDatabaseCount('course_faq', 1);
        $faq->courses()->sync([]);
        $this->assertDatabaseCount('course_faq', 0);
    }

    public function test_inverse_new_inactive_assignment_rejects_without_partial_membership_or_receipt(): void
    {
        $course = Course::factory()->create();
        $faq = FAQ::factory()->create(['status' => 'inactive']);
        config(['goldeneye.phase_iv_courses' => true]);
        try {
            $faq->courses()->sync([$course->id]);
            $this->fail('New inactive inverse assignment must reject.');
        } catch (CourseMutationRejected $error) {
            $this->assertSame('courses', $error->field);
        }
        $this->assertDatabaseCount('course_faq', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_admin_faq_parent_and_selection_create_update_delete_are_atomic_and_receipted(): void
    {
        $first = Course::factory()->create(['status' => 'active']);
        $second = Course::factory()->create(['status' => 'active']);
        $this->admin();
        config(['goldeneye.phase_iv_courses' => true]);
        $payload = ['question' => 'Protected FAQ', 'answer' => 'Original answer', 'status' => 'active', 'courses' => [$first->id], 'mutation_id' => (string) Str::uuid()];
        $this->post(route('admin.faq.store'), $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->post(route('admin.faq.store'), $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('f_a_q_s', 1);
        $faq = FAQ::firstOrFail();
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->put(route('admin.faq.update', $faq->id), array_replace($payload, ['question' => 'Changed FAQ', 'courses' => [$second->id], 'mutation_id' => (string) Str::uuid()]))->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('course_faq', ['course_id' => $first->id, 'faq_id' => $faq->id]);
        $this->assertDatabaseHas('course_faq', ['course_id' => $second->id, 'faq_id' => $faq->id]);
        $this->assertSame('Changed FAQ', $faq->fresh()->question);
        $omittedSelection = array_replace($payload, ['mutation_id' => (string) Str::uuid()]);
        unset($omittedSelection['courses']);
        $this->put(route('admin.faq.update', $faq->id), $omittedSelection)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('course_faq', 0);
        $this->put(route('admin.faq.update', $faq->id), array_replace($payload, ['courses' => [$second->id], 'mutation_id' => (string) Str::uuid()]))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('course_faq', ['course_id' => $second->id, 'faq_id' => $faq->id]);
        $this->delete(route('admin.faq.destroy', $faq->id), ['mutation_id' => (string) Str::uuid()])->assertRedirect();
        $this->assertDatabaseCount('f_a_q_s', 0);
        $this->assertDatabaseCount('course_faq', 0);
        $this->assertDatabaseCount('cms_mutations', 5);
    }

    public function test_admin_new_inactive_selection_is_normal_validation_without_partial_parent(): void
    {
        $course = Course::factory()->create(['status' => 'active']);
        $this->admin();
        config(['goldeneye.phase_iv_courses' => true]);
        $this->post(route('admin.faq.store'), ['question' => 'Invalid assignment', 'answer' => 'Answer', 'status' => 'inactive', 'courses' => [$course->id]])->assertSessionHasErrors('courses');
        $this->assertDatabaseCount('f_a_q_s', 0);
        $this->assertDatabaseCount('course_faq', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    /** @return iterable<string, array{bool}> */
    public static function parentOperations(): iterable
    {
        yield 'create' => [false];
        yield 'update' => [true];
    }

    #[DataProvider('parentOperations')]
    public function test_late_membership_failure_restores_parent_and_every_course_selection(bool $update): void
    {
        $course = Course::factory()->create(['status' => 'active']);
        $other = Course::factory()->create(['status' => 'active']);
        $faq = FAQ::factory()->create(['question' => 'Original FAQ', 'status' => 'active']);
        $faq->courses()->attach($course);
        $this->admin();
        config(['goldeneye.phase_iv_courses' => true]);
        DB::unprepared(config('database.default') === 'mysql' ? "CREATE TRIGGER ge_correction_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='correction late refusal'" : "CREATE TRIGGER ge_correction_refusal BEFORE INSERT ON cms_content_documents BEGIN SELECT RAISE(ABORT, 'correction late refusal'); END");
        $payload = ['question' => 'Failed FAQ', 'answer' => 'Failed answer', 'status' => 'active', 'courses' => [$other->id], 'mutation_id' => (string) Str::uuid()];
        $response = $update ? $this->put(route('admin.faq.update', $faq->id), $payload) : $this->post(route('admin.faq.store'), $payload);
        $response->assertServerError();
        $this->assertSame('Original FAQ', $faq->fresh()->question);
        $this->assertDatabaseCount('f_a_q_s', 1);
        $this->assertDatabaseHas('course_faq', ['course_id' => $course->id, 'faq_id' => $faq->id]);
        $this->assertDatabaseMissing('course_faq', ['course_id' => $other->id, 'faq_id' => $faq->id]);
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertDatabaseCount('cms_content_documents', 0);
    }

    /** @return iterable<string, array{bool, string}> */
    public static function pivotWriters(): iterable
    {
        foreach ([false, true] as $inverse) {
            foreach (['new-save', 'existing-save', 'model-new-save', 'model-custom-save', 'save-ignore', 'instance-increment', 'instance-decrement', 'save-quiet', 'save-fail', 'update', 'update-quiet', 'update-fail', 'delete', 'delete-quiet', 'delete-fail', 'force-delete', 'increment', 'decrement', 'raw-update', 'raw-delete'] as $writer) {
                yield ($inverse ? 'inverse-' : 'forward-').$writer => [$inverse, $writer];
            }
        }
    }

    #[DataProvider('pivotWriters')]
    public function test_materialized_pivot_writers_reject_before_queries_or_helper_transactions(bool $inverse, string $writer): void
    {
        $course = Course::factory()->create();
        $faq = FAQ::factory()->create();
        $course->faqs()->attach($faq);
        config(['goldeneye.phase_iv_courses' => true]);
        $relation = $inverse ? $faq->courses() : $course->faqs();
        $related = $inverse ? $course : $faq;
        $parent = $inverse ? $faq : $course;
        $pivot = $relation->firstOrFail()->pivot;
        $this->assertSame($course->id, $pivot->course_id);
        $this->assertSame($faq->id, $pivot->faq_id);
        $queries = 0;
        $begins = 0;
        DB::listen(static function () use (&$queries): void {
            $queries++;
        });
        Event::listen(TransactionBeginning::class, static function () use (&$begins): void {
            $begins++;
        });
        try {
            match ($writer) {
                'new-save' => $relation->newPivot(['course_id' => $course->id, 'faq_id' => $faq->id], false)->save(),
                'existing-save' => $relation->newExistingPivot(['course_id' => $course->id, 'faq_id' => $faq->id])->save(),
                'model-new-save' => $related->newPivot($parent, ['course_id' => $course->id, 'faq_id' => $faq->id], 'course_faq', false)->save(),
                'model-custom-save' => $related->newPivot($parent, ['course_id' => $course->id, 'faq_id' => $faq->id], 'course_faq', false, Pivot::class)->save(),
                'save-ignore' => $pivot->saveOrIgnore(),
                'instance-increment' => $pivot->increment('faq_id'),
                'instance-decrement' => $pivot->decrement('faq_id'),
                'save-quiet' => $pivot->saveQuietly(),'save-fail' => $pivot->saveOrFail(),
                'update' => $pivot->update(['faq_id' => $faq->id + 100]),'update-quiet' => $pivot->updateQuietly(['faq_id' => $faq->id + 100]),'update-fail' => $pivot->updateOrFail(['faq_id' => $faq->id + 100]),
                'delete' => $pivot->delete(),'delete-quiet' => $pivot->deleteQuietly(),'delete-fail' => $pivot->deleteOrFail(),
                'force-delete' => $pivot->newQuery()->forceDelete(),'increment' => $pivot->newQuery()->increment('faq_id'),'decrement' => $pivot->newQuery()->decrement('faq_id'),
                'raw-update' => $pivot->newQuery()->toBase()->update(['faq_id' => $faq->id + 100]),'raw-delete' => $pivot->newQuery()->getQuery()->delete(),
            };
            $this->fail('Materialized Course/FAQ pivots must be read-only.');
        } catch (LogicException) {
            $this->assertSame(0, $queries);
            $this->assertSame(0, $begins);
        }
    }

    public function test_membership_reads_and_ordinary_blog_pivots_remain_normal(): void
    {
        $course = Course::factory()->create();
        $faq = FAQ::factory()->create();
        $course->faqs()->attach($faq);
        config(['goldeneye.phase_iv_courses' => true]);
        $this->assertSame(1, $course->faqs()->count());
        $this->assertTrue($faq->courses()->exists());
        $this->assertSame([$faq->id], $course->faqs()->pluck('f_a_q_s.id')->all());
        $this->assertSame($course->id, $course->load('faqs')->faqs->first()->pivot->course_id);
        $this->assertSame($faq->id, $faq->load('courses')->courses->first()->pivot->faq_id);
        $this->assertSame($faq->id, $course->faqs()->withPivot('faq_id')->first()->pivot->faq_id);
        $this->assertInstanceOf(ReadOnlyCourseFaqPivot::class, $course->faqs()->using(Pivot::class)->first()->pivot);
        $this->assertSame($faq->id, $course->faqs()->findOrFail($faq->id)->id);
        $this->assertInstanceOf(ReadOnlyCourseFaqPivot::class, $faq->newPivot($course, [], 'course_faq', false));
        $this->assertInstanceOf(ReadOnlyCourseFaqPivot::class, $course->newPivot($faq, [], 'course_faq', false, Pivot::class));
        $post = BlogPost::factory()->create();
        $post->courses()->attach($course);
        $this->assertSame($course->id, $post->courses()->first()->pivot->course_id);
        $post->courses()->detach($course);
        $this->assertSame(0, $post->courses()->count());
    }

    /** @return iterable<string, array{bool, string}> */
    public static function membershipWriters(): iterable
    {
        foreach ([false, true] as $inverse) {
            foreach (['attach', 'detach', 'toggle', 'update-pivot', 'sync-without', 'sync-values', 'save', 'create', 'raw-statement', 'raw-query', 'raw-id'] as $writer) {
                yield ($inverse ? 'inverse-' : 'forward-').$writer => [$inverse, $writer];
            }
        }
    }

    #[DataProvider('membershipWriters')]
    public function test_unsupported_membership_writers_reject_before_sql(bool $inverse, string $writer): void
    {
        $course = Course::factory()->create();
        $faq = FAQ::factory()->create();
        $course->faqs()->attach($faq);
        config(['goldeneye.phase_iv_courses' => true]);
        $relation = $inverse ? $faq->courses() : $course->faqs();
        $related = $inverse ? $course : $faq;
        $queries = 0;
        DB::listen(static function () use (&$queries): void {
            $queries++;
        });
        try {
            match ($writer) {
                'attach' => $relation->attach($related),
                'detach' => $relation->detach($related),
                'toggle' => $relation->toggle([$related->id]),
                'update-pivot' => $relation->updateExistingPivot($related->id, ['faq_id' => 900]),
                'sync-without' => $relation->syncWithoutDetaching([$related->id]),
                'sync-values' => $relation->syncWithPivotValues([$related->id], ['faq_id' => 900]),
                'save' => $relation->save($related),
                'create' => $relation->create([]),
                'raw-statement' => $relation->newPivotStatement()->delete(),
                'raw-query' => $relation->newPivotQuery()->delete(),
                'raw-id' => $relation->newPivotStatementForId($related->id)->delete(),
            };
            $this->fail('Unsupported membership writes must reject.');
        } catch (LogicException) {
            $this->assertSame(0, $queries);
        }
    }

    public function test_model_faq_delete_failure_restores_membership_and_unadmitted_outer_root_rejects(): void
    {
        $course = Course::factory()->create();
        $faq = FAQ::factory()->create();
        $course->faqs()->attach($faq);
        config(['goldeneye.phase_iv_courses' => true]);
        DB::unprepared(config('database.default') === 'mysql' ? "CREATE TRIGGER ge_delete_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='delete refusal'" : "CREATE TRIGGER ge_delete_refusal BEFORE INSERT ON cms_content_documents BEGIN SELECT RAISE(ABORT, 'delete refusal'); END");
        try {
            $faq->deleteOrFail();
            $this->fail('Late deletion failure required.');
        } catch (\PDOException $error) {
            $this->assertStringContainsString('delete refusal', $error->getMessage());
        }
        $this->assertDatabaseCount('f_a_q_s', 1);
        $this->assertDatabaseCount('course_faq', 1);
        $this->assertDatabaseCount('cms_mutations', 0);
        DB::beginTransaction();
        try {
            try {
                $faq->delete();
                $this->fail('Unadmitted caller root must reject.');
            } catch (LogicException) {
                $this->assertSame(1, DB::transactionLevel());
            }
        } finally {
            DB::rollBack();
        }
    }

    private function admin(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
    }
}
