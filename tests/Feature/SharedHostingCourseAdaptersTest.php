<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\FAQ;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use InvalidArgumentException;
use LogicException;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingCourseAdaptersTest extends TestCase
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
        config(['goldeneye.phase_iv_courses' => false]);
        $this->database = tempnam(sys_get_temp_dir(), 'phase-iv-adapter-');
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
        $this->app->instance(SharedHostingConnectionProfile::class, $this->profile);
        $this->app->instance(CourseMutation::class, $this->mutation);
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

    public function test_model_and_faq_sync_variants_use_the_native_plan_without_framework_mutation_hooks(): void
    {
        $course = Course::factory()->create();
        $faq = FAQ::factory()->create(['status' => 'active']);
        config(['goldeneye.phase_iv_courses' => true]);
        $hooks = 0;
        Course::updating(static function () use (&$hooks): void {
            $hooks++;
        });
        Course::deleting(static function () use (&$hooks): void {
            $hooks++;
        });
        Event::listen(TransactionBeginning::class, static function () use (&$hooks): void {
            $hooks++;
        });
        $course->name = 'Saved by native adapter';
        $this->assertTrue($course->saveOrFail());
        $this->assertSame('Saved by native adapter', $course->getRawOriginal('name'));
        $this->assertNotNull($course->created_at);
        $this->assertTrue($course->updateOrFail(['fit_note' => 'Native fit']));
        $this->assertTrue($course->saveQuietly());
        $changes = $course->faqs()->syncOrFail([$faq->id]);
        $this->assertSame([$faq->id], $changes['attached']);
        $this->assertDatabaseHas('course_faq', ['course_id' => $course->id, 'faq_id' => $faq->id]);
        $this->assertTrue($course->deleteOrFail());
        $this->assertFalse($course->exists);
        $this->assertSame(0, $hooks);
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        Course::flushEventListeners();
    }

    public function test_unadmitted_outer_writers_reject_before_any_target_or_pivot_sql(): void
    {
        $course = Course::factory()->create();
        $faq = FAQ::factory()->create();
        config(['goldeneye.phase_iv_courses' => true]);
        $writers = [
            static fn () => Course::query()->update(['name' => 'Forbidden']),
            static fn () => Course::query()->delete(),
            static fn () => Course::query()->insert(['name' => 'Forbidden']),
            static fn () => Course::query()->upsert([['name' => 'Forbidden']], ['id']),
            static fn () => Course::query()->getQuery()->insertGetId(['name' => 'Forbidden']),
            static fn () => $course->saveOrIgnore(),
            static fn () => $course->push(),
            static fn () => $course->faqs()->create(['question' => 'Forbidden', 'answer' => 'Must never be inserted']),
            static fn () => $course->faqs()->attachOrFail([$faq->id]),
            static fn () => $faq->courses()->create(['name' => 'Forbidden']),
        ];
        $queries = 0;
        $begins = 0;
        $record = false;
        DB::listen(static function () use (&$record, &$queries): void {
            if ($record) {
                $queries++;
            }
        });
        Event::listen(TransactionBeginning::class, static function () use (&$record, &$begins): void {
            if ($record) {
                $begins++;
            }
        });
        foreach ($writers as $writer) {
            $record = true;
            try {
                $writer();
                $this->fail('This writer must reject before inherited helper work.');
            } catch (LogicException) {
                $this->assertSame(0, $queries);
                $this->assertSame(0, $begins);
            } finally {
                $record = false;
            }
        }
        $this->assertDatabaseCount('courses', 1);
        $this->assertDatabaseCount('f_a_q_s', 1);
        $this->assertDatabaseCount('course_faq', 0);
    }

    /** @return iterable<string, array{bool}> */
    public static function callerChoices(): iterable
    {
        yield 'caller commits' => [true];
        yield 'caller rolls back' => [false];
    }

    #[DataProvider('callerChoices')]
    public function test_failed_child_preserves_parent_and_caller_alone_disposes_the_root(bool $commit): void
    {
        $course = Course::factory()->create(['name' => 'Original Course']);
        $inactive = FAQ::factory()->create(['status' => 'inactive']);
        DB::statement('CREATE TABLE phase_iv_parent (value VARCHAR(80) NOT NULL)');
        cache()->put('homepage_data', 'prior cache', 600);
        $cache = new CourseCacheInvalidation($this->mutation);
        $cacheStore = cache()->getStore();
        $courseId = (int) $course->getKey();
        $inactiveId = (int) $inactive->getKey();
        $failedReceipt = (string) Str::uuid();
        $continuedReceipt = (string) Str::uuid();
        $caller = $this->native($this->profile);
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $caller->exec("INSERT INTO phase_iv_parent (value) VALUES ('pending parent')");
            $caller->exec('SAVEPOINT parent_scope');
            $caller->exec('SAVEPOINT ge_course_1');
            try {
                $context->save($this->mutation, $failedReceipt, 'application', $courseId, ['name' => 'Must roll back'], [$inactiveId]);
                $this->fail('A newly assigned inactive FAQ must reject.');
            } catch (CourseMutationRejected $exception) {
                $this->assertSame('faqs', $exception->field);
            }
            $this->assertSame('Original Course', $caller->query('SELECT name FROM courses')->fetchColumn());
            $this->assertSame('pending parent', $caller->query('SELECT value FROM phase_iv_parent')->fetchColumn());
            $context->save($this->mutation, $continuedReceipt, 'application', $courseId, ['name' => 'Caller continuation'], null);
            $this->assertSame('prior cache', $cacheStore->get('homepage_data'));
            try {
                $cache->flush();
                $this->fail('Cache effects must wait for caller disposition.');
            } catch (LogicException) {
                $this->assertTrue($caller->inTransaction());
            }
            $caller->exec('RELEASE SAVEPOINT ge_course_1');
            $caller->exec('RELEASE SAVEPOINT parent_scope');
            if ($commit) {
                $context->commit();
            } else {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
            $this->assertFalse(NativeMutationBoundary::active());
            $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => $commit ? 'Caller continuation' : 'Original Course']);
            $this->assertSame($commit ? 1 : 0, DB::table('phase_iv_parent')->count());
            $result = $cache->flush();
            $this->assertFalse($result['pending']);
            $this->assertSame($commit ? null : 'prior cache', cache()->get('homepage_data'));
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
        }
    }

    public function test_wrong_database_stale_context_and_reentrant_enrollment_cannot_admit_child_sql(): void
    {
        $course = Course::factory()->create(['name' => 'Original Course']);
        $courseId = (int) $course->getKey();
        $wrongReceipt = (string) Str::uuid();
        $staleReceipt = (string) Str::uuid();
        $other = tempnam(sys_get_temp_dir(), 'phase-iv-other-');
        $otherProfile = SharedHostingConnectionProfile::fromConfiguration(['driver' => 'sqlite', 'database' => $other]);
        $wrong = $this->native($otherProfile);
        $wrongMutation = new CourseMutation($otherProfile);
        $caller = $this->native($this->profile);
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            try {
                $context->save($wrongMutation, $wrongReceipt, 'application', $courseId, ['name' => 'Forbidden'], null);
                $this->fail('A foreign writer profile must not compose.');
            } catch (LogicException) {
                $this->assertTrue($caller->inTransaction());
            }
            try {
                CourseCallerContext::enroll($wrong, $this->profile);
                $this->fail('A wrongly declared PDO database must reject at enrollment.');
            } catch (InvalidArgumentException) {
                $this->assertTrue(NativeMutationBoundary::active());
            }
            $rejected = false;
            $fiber = new \Fiber(function () use ($wrong, $otherProfile, &$rejected): void {
                try {
                    CourseCallerContext::enroll($wrong, $otherProfile);
                } catch (LogicException) {
                    $rejected = true;
                }
            });
            $fiber->start();
            $this->assertTrue($rejected);
            $context->rollBack();
            $context->releaseAfterDisposition();
            $caller->beginTransaction();
            try {
                $context->save($this->mutation, $staleReceipt, 'application', $courseId, ['name' => 'Forbidden'], null);
                $this->fail('A retired capability must not authorize a new native root on the same PDO.');
            } catch (LogicException) {
                $this->assertTrue($caller->inTransaction());
            }
            $caller->rollBack();
            $this->assertFalse(NativeMutationBoundary::active());
            $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Original Course']);
        } finally {
            $wrong = null;
            if ($caller->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
            unlink($other);
        }
    }

    private function native(SharedHostingConnectionProfile $profile): PDO
    {
        $state = NativeMutationBoundary::enter();
        try {
            return $profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
    }

    public function test_seed_helpers_create_read_and_update_through_native_plans_without_framework_savepoints(): void
    {
        $attributes = Course::factory()->make()->getAttributes();
        config(['goldeneye.phase_iv_courses' => true]);
        $begins = 0;
        Event::listen(TransactionBeginning::class, static function () use (&$begins): void {
            $begins++;
        });
        $created = Course::firstOrCreate(['slug' => $attributes['slug']], $attributes);
        $this->assertTrue($created->wasRecentlyCreated);
        $this->assertNotNull($created->getRawOriginal('current_document_id'));
        $same = Course::createOrFirst(['slug' => $attributes['slug']], $attributes);
        $this->assertSame($created->id, $same->id);
        $updated = Course::updateOrCreate(['slug' => $attributes['slug']], ['name' => 'Seed update']);
        $this->assertSame($created->id, $updated->id);
        $this->assertDatabaseHas('courses', ['id' => $created->id, 'name' => 'Seed update']);
        $this->assertSame(0, $begins);
        $this->assertDatabaseCount('courses', 1);
    }

    public function test_explicit_disposal_closes_pending_caller_without_relying_on_context_destruction(): void
    {
        DB::statement('CREATE TABLE phase_iv_disposal (value VARCHAR(80) NOT NULL)');
        $caller = $this->native($this->profile);
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        $caller->exec("INSERT INTO phase_iv_disposal (value) VALUES ('pending')");
        $alias = $caller;
        try {
            $context->disposeConnection($caller);
            $this->fail('An additional live caller alias must keep the fatal lease active.');
        } catch (LogicException $exception) {
            $this->assertStringContainsString('aliases', $exception->getMessage());
            $this->assertTrue($alias->inTransaction());
            $this->assertTrue(NativeMutationBoundary::active());
        }
        $alias = null;
        $context->disposeConnection($caller);
        $this->assertNull($caller);
        $this->assertTrue(NativeMutationBoundary::active());
        $context->releaseAfterDisposition();
        $this->assertFalse(NativeMutationBoundary::active());
        $this->assertDatabaseCount('phase_iv_disposal', 0);
    }

    public function test_named_model_and_faq_adapter_cannot_silently_write_the_ambient_default_database(): void
    {
        $course = Course::factory()->create(['name' => 'Correct database']);
        $other = tempnam(sys_get_temp_dir(), 'ge-model-writer-');
        config(['database.connections.phase_iv_other' => ['driver' => 'sqlite', 'database' => $other], 'goldeneye.phase_iv_courses' => true]);
        $course->setConnection('phase_iv_other');
        $course->name = 'Wrong database';
        try {
            foreach ([static fn () => $course->save(), static fn () => $course->faqs()->sync([])] as $write) {
                try {
                    $write();
                    $this->fail('A named owner must not silently use the ambient default writer.');
                } catch (LogicException $exception) {
                    $this->assertStringContainsString('another writer', $exception->getMessage());
                }
            }
            $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Correct database']);
            $this->assertDatabaseCount('cms_mutations', 0);
        } finally {
            DB::purge('phase_iv_other');
            unlink($other);
        }
    }
}
