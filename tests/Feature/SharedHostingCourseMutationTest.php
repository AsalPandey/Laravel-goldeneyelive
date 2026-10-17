<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\JoinNowQuery;
use App\Models\Testimonial;
use App\Services\CourseMutation;
use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PDO;
use PDOException;
use Tests\TestCase;

final class SharedHostingCourseMutationTest extends TestCase
{
    private string $database;

    private string $originalIgnoreArgs;

    private SharedHostingConnectionProfile $profile;

    private CourseMutation $mutation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalIgnoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'phase-iv-');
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
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
        }
        ini_set('zend.exception_ignore_args', $this->originalIgnoreArgs);
        parent::tearDown();
    }

    public function test_create_and_matching_receipt_replay_produce_one_course_and_one_complete_document(): void
    {
        $attributes = $this->attributes();
        $receipt = (string) Str::uuid();
        $faq = FAQ::factory()->create();
        $result = $this->mutation->save($receipt, 'admin:1', null, $attributes, [$faq->id]);
        $replay = $this->mutation->save($receipt, 'admin:1', null, $attributes, [$faq->id]);
        $this->assertSame($result, $replay);
        $this->assertSame('Committed', $result['state']);
        $this->assertDatabaseCount('courses', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseHas('course_faq', ['course_id' => $result['id'], 'faq_id' => $faq->id]);
        $this->assertNotNull(DB::table('cms_mutations')->value('completed_at'));
        $this->assertFalse(NativeMutationBoundary::active());
    }

    public function test_update_keeps_omitted_faqs_supports_explicit_empty_and_updates_history_and_labels(): void
    {
        $course = Course::factory()->create(['slug' => 'original-course']);
        $faq = FAQ::factory()->create(['status' => 'inactive']);
        $course->faqs()->attach($faq);
        JoinNowQuery::factory()->create(['course_id' => $course->id, 'course' => $course->name, 'course_slug' => $course->slug]);
        Testimonial::factory()->create(['course_id' => $course->id, 'course_name' => $course->name]);
        $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, ['name' => 'Changed course', 'slug' => 'changed-course'], null);
        $this->assertDatabaseHas('course_faq', ['course_id' => $course->id, 'faq_id' => $faq->id]);
        $this->assertDatabaseHas('slug_redirects', ['redirectable_id' => $course->id, 'old_slug' => 'original-course']);
        $this->assertDatabaseHas('join_now_queries', ['course_id' => $course->id, 'course' => 'Changed course', 'course_slug' => 'changed-course']);
        $this->assertDatabaseHas('testimonials', ['course_id' => $course->id, 'course_name' => 'Changed course']);
        $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, [], [$faq->id]);
        $this->assertDatabaseCount('course_faq', 1);
        $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, [], []);
        $this->assertDatabaseCount('course_faq', 0);
    }

    public function test_failed_new_inactive_faq_assignment_rolls_back_owner_history_and_receipt(): void
    {
        $course = Course::factory()->create(['slug' => 'original-course']);
        $faq = FAQ::factory()->create(['status' => 'inactive']);
        $receipt = (string) Str::uuid();
        try {
            $this->mutation->save($receipt, 'admin:1', $course->id, ['slug' => 'failed-course'], [$faq->id]);
            $this->fail('Inactive new assignment must reject.');
        } catch (CourseMutationRejected) {
            $this->assertSame('RolledBack', $this->mutation->lastOutcome['state']);
        }
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'slug' => 'original-course']);
        $this->assertDatabaseMissing('cms_mutations', ['id' => $receipt]);
        $this->assertDatabaseCount('slug_redirects', 0);
    }

    public function test_native_late_sql_failure_preserves_existing_course_and_faqs(): void
    {
        $course = Course::factory()->create(['slug' => 'original-course']);
        $faq = FAQ::factory()->create();
        $course->faqs()->attach($faq);
        DB::unprepared(config('database.default') === 'mysql'
            ? "CREATE TRIGGER phase_iv_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='native late failure'"
            : "CREATE TRIGGER phase_iv_refusal BEFORE INSERT ON cms_content_documents BEGIN SELECT RAISE(ABORT, 'native late failure'); END");
        try {
            $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, ['slug' => 'failed-course'], []);
            $this->fail('The native trigger must reject.');
        } catch (PDOException $exception) {
            $this->assertStringContainsString('native late failure', $exception->getMessage());
            $this->assertNull($exception->getPrevious());
        }
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'slug' => 'original-course']);
        $this->assertDatabaseHas('course_faq', ['course_id' => $course->id, 'faq_id' => $faq->id]);
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertDatabaseCount('slug_redirects', 0);
    }

    public function test_caller_composes_on_exact_b_without_native_lifecycle_and_controls_final_rollback(): void
    {
        $course = Course::factory()->create(['name' => 'Original name']);
        $courseId = (int) $course->getKey();
        $receipt = (string) Str::uuid();
        $caller = $this->native();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        try {
            $context->begin();
            $caller->exec('SAVEPOINT caller_child');
            $result = $context->save($this->mutation, $receipt, 'admin:1', $courseId, ['name' => 'Pending name'], null);
            $this->assertSame('Provisional', $result['state']);
            $this->assertTrue($caller->inTransaction());
            $this->assertTrue(NativeMutationBoundary::active());
            $this->assertSame('Pending name', $caller->query('SELECT name FROM courses')->fetchColumn());
            $this->assertSame('Original name', $this->native()->query('SELECT name FROM courses')->fetchColumn());
            $caller->exec('RELEASE SAVEPOINT caller_child');
            $context->rollBack();
            $context->releaseAfterDisposition();
            $this->assertSame('Original name', $this->native()->query('SELECT name FROM courses')->fetchColumn());
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
        }
        $this->assertFalse(NativeMutationBoundary::active());
    }

    public function test_receipt_payload_conflict_cannot_change_business_data(): void
    {
        $attributes = $this->attributes();
        $receipt = (string) Str::uuid();
        $this->mutation->save($receipt, 'admin:1', null, $attributes, []);
        try {
            $this->mutation->save($receipt, 'admin:1', null, array_replace($attributes, ['name' => 'Conflicting name']), []);
            $this->fail('Conflicting replay must reject.');
        } catch (CourseMutationRejected) {
            $this->assertDatabaseMissing('courses', ['name' => 'Conflicting name']);
            $this->assertDatabaseCount('courses', 1);
        }
    }

    public function test_long_course_content_is_preserved_in_the_complete_receipt_and_on_replay(): void
    {
        $attributes = $this->attributes();
        $attributes['description'] = '<a href="https://example.test/managed-media/course">Course details</a><p>'.str_repeat('Course content नेपाली ', 6000).'</p>';
        $receipt = (string) Str::uuid();
        $saved = $this->mutation->save($receipt, 'admin:1', null, $attributes, []);
        $this->assertGreaterThan(65535, strlen(DB::table('cms_mutations')->where('id', $receipt)->value('result')));
        $this->assertSame($attributes['description'], DB::table('courses')->where('id', $saved['id'])->value('description'));
        $this->assertSame($saved, $this->mutation->save($receipt, 'admin:1', null, $attributes, []));
        $this->assertDatabaseCount('courses', 1);
    }

    public function test_both_new_migrations_roll_back_and_reapply_on_the_actual_driver(): void
    {
        $this->artisan('migrate:rollback', ['--step' => 4, '--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->assertFalse(Schema::hasColumn('courses', 'current_document_id'));
        $this->assertFalse(Schema::hasTable('cms_mutations'));
        $this->artisan('migrate', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->assertTrue(Schema::hasColumn('courses', 'current_document_id'));
        $this->assertTrue(Schema::hasTable('cms_mutations'));
    }

    /** @return array<string, string|int> */
    private function attributes(): array
    {
        $category = CourseCategory::factory()->create();

        return ['name' => 'Native course', 'slug' => 'native-course', 'description' => '<p>Native content</p>',
            'course_outline' => '<p>Outline</p>', 'capacity' => '20', 'price' => '100', 'duration' => '2 Months',
            'instructor' => 'Native instructor', 'category_id' => $category->id];
    }

    private function native(): PDO
    {
        $state = NativeMutationBoundary::enter();
        try {
            return $this->profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
    }
}
