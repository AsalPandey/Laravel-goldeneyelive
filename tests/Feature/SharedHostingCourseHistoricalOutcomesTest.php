<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\FAQ;
use App\Models\JoinNowQuery;
use App\Models\Testimonial;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingCourseHistoricalOutcomesTest extends TestCase
{
    private string $database;

    private string $directory;

    private string $originalIgnoreArgs;

    private SharedHostingConnectionProfile $profile;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalIgnoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        config(['goldeneye.phase_iv_courses' => false]);
        $this->database = tempnam(sys_get_temp_dir(), 'ge-history-');
        $this->directory = $this->database.'-bytes';
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
            $this->app['files']->deleteDirectory($this->directory);
        }
        ini_set('zend.exception_ignore_args', $this->originalIgnoreArgs);
        parent::tearDown();
    }

    /** @return iterable<string, array{string, bool}> */
    public static function deletionCases(): iterable
    {
        foreach (['success', 'owned-failure', 'fresh-root', 'native-generation', 'different-pdo', 'foreign-child', 'owned-child', 'deleted-failure'] as $case) {
            foreach ([true, false] as $commit) {
                yield 'course-'.$case.($commit ? '-caller-commit' : '-caller-rollback') => [$case, $commit];
            }
        }
    }

    #[DataProvider('deletionCases')]
    public function test_course_delete_preserves_atomic_state_exact_bytes_and_caller_choice(string $case, bool $commit): void
    {
        $course = Course::factory()->create(['slug' => 'original-course']);
        $faq = FAQ::factory()->create();
        $course->faqs()->attach($faq);
        $course->blogs()->attach(BlogPost::factory()->create());
        JoinNowQuery::factory()->create(['course_id' => $course->id, 'course' => $course->name, 'course_slug' => $course->slug]);
        Testimonial::factory()->create(['course_id' => $course->id, 'course_name' => $course->name]);
        DB::table('slug_redirects')->insert(['redirectable_type' => Course::class, 'redirectable_id' => $course->id, 'old_slug' => 'old-course']);
        $mutation = new CourseMutation($this->profile);
        $media = new ManagedCourseMedia($this->profile, $this->directory);
        $asset = $media->stage(UploadedFile::fake()->createWithContent('course.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=')), (string) Str::uuid(), 'history');
        $mutation->save((string) Str::uuid(), 'history', $course->id, [], null, $asset);
        $filename = $this->directory.'/'.DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
        $hash = hash_file('sha256', $filename);
        $before = $this->snapshot();
        $courseId = (int) $course->getKey();
        $deleteReceipt = (string) Str::uuid();
        $foreignFile = null;
        $callerProfile = $this->profile;
        $compose = in_array($case, ['fresh-root', 'native-generation', 'foreign-child', 'owned-child'], true);
        if (! $compose && ($this->profile->driver === 'sqlite' || $case === 'different-pdo')) {
            $foreignFile = tempnam(sys_get_temp_dir(), 'ge-foreign-');
            $callerProfile = SharedHostingConnectionProfile::fromConfiguration(['driver' => 'sqlite', 'database' => $foreignFile]);
        }
        $caller = $this->native($callerProfile);
        $caller->exec('CREATE TABLE phase_iv_history_parent (id INT PRIMARY KEY, value VARCHAR(80))');
        $context = CourseCallerContext::enroll($caller, $callerProfile);
        if (in_array($case, ['fresh-root', 'native-generation'], true)) {
            $context->begin();
            $case === 'fresh-root' ? $context->commit() : $context->rollBack();
            $context->releaseAfterDisposition();
            $context = CourseCallerContext::enroll($caller, $callerProfile);
        }
        if ($case !== 'success') {
            $timing = $case === 'deleted-failure' || $case === 'owned-child' ? 'AFTER' : 'BEFORE';
            DB::unprepared($this->profile->driver === 'mysql'
                ? "CREATE TRIGGER phase_iv_delete_refusal {$timing} DELETE ON courses FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='native deletion failure'"
                : "CREATE TRIGGER phase_iv_delete_refusal {$timing} DELETE ON courses BEGIN SELECT RAISE(ABORT, 'native deletion failure'); END");
        }
        $context->begin();
        $caller->exec("INSERT INTO phase_iv_history_parent (id,value) VALUES (1,'parent pending')");
        if ($compose) {
            $caller->exec('SAVEPOINT caller_sibling');
        }
        try {
            try {
                if ($compose) {
                    $context->delete($mutation, $deleteReceipt, 'history', $courseId);
                } else {
                    $mutation->delete($deleteReceipt, 'history', $courseId);
                }
                $this->assertSame('success', $case);
            } catch (PDOException $primary) {
                $this->assertNotSame('success', $case);
                $this->assertStringContainsString('native deletion failure', $primary->getMessage());
            }
            $this->assertTrue($caller->inTransaction());
            $this->assertSame('parent pending', $caller->query('SELECT value FROM phase_iv_history_parent WHERE id=1')->fetchColumn());
            $observer = $this->native($callerProfile);
            $this->assertSame(0, (int) $observer->query('SELECT COUNT(*) FROM phase_iv_history_parent')->fetchColumn());
            $observer = null;
            $this->assertSame($hash, hash_file('sha256', $filename), 'Bytes must survive before caller completion.');
            if ($case !== 'success') {
                $this->assertSame($before, $this->snapshot(), 'Owner/history/pivots/labels/document/receipt/outbox must restore.');
            } else {
                $this->assertDatabaseMissing('courses', ['id' => $course->id]);
                $this->assertDatabaseCount('slug_redirects', 0);
                $this->assertDatabaseCount('course_faq', 0);
            }
            if ($compose) {
                $caller->exec('RELEASE SAVEPOINT caller_sibling');
            }
            $commit ? $context->commit() : $context->rollBack();
            $context->releaseAfterDisposition();
            $this->assertSame($commit ? 1 : 0, (int) $caller->query('SELECT COUNT(*) FROM phase_iv_history_parent')->fetchColumn());
            $this->assertSame($hash, hash_file('sha256', $filename));
            $this->assertFalse(NativeMutationBoundary::active());
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
            $caller = null;
            $context = null;
            if ($foreignFile !== null) {
                unlink($foreignFile);
            }
        }
    }

    /** @return array<string, list<array<string, mixed>>> */
    private function snapshot(): array
    {
        $snapshot = [];
        foreach (['courses', 'slug_redirects', 'course_faq', 'blog_course', 'join_now_queries', 'testimonials', 'cms_mutations', 'cms_content_documents', 'cms_document_admissions', 'cms_media_assets', 'cms_asset_admissions', 'cms_media_references', 'cms_document_holds'] as $table) {
            $snapshot[$table] = array_map(static fn (object $row): array => (array) $row, DB::table($table)->get()->all());
        }

        return $snapshot;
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
}
