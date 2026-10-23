<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Services\CourseMutation;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use InvalidArgumentException;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

final class SharedHostingBlogNativeQualificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires owned native MariaDB correction qualification.');
        }
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        ini_set('zend.exception_ignore_args', '1');
        config(['goldeneye.phase_iv_courses' => false]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
    }

    /** @return iterable<string,array{string}> */
    public static function mismatches(): iterable
    {
        foreach (['charset', 'collation', 'sql_mode', 'isolation', 'timezone', 'foreign_keys'] as $setting) {
            yield $setting => [$setting];
        }
    }

    #[DataProvider('mismatches')]
    public function test_caller_session_mismatch_rejects_before_begin_without_repair(string $setting): void
    {
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $caller = $this->open($profile);
        $sql = match ($setting) {
            'charset' => 'SET NAMES latin1','collation' => "SET SESSION collation_connection='utf8mb4_general_ci'",'sql_mode' => "SET SESSION sql_mode=''",'isolation' => 'SET SESSION TRANSACTION ISOLATION LEVEL SERIALIZABLE','timezone' => "SET SESSION time_zone='+05:45'",'foreign_keys' => 'SET SESSION foreign_key_checks=0'
        };
        $caller->exec($sql);
        $before = $this->sessionState($caller);
        $context = null;
        try {
            $context = CourseCallerContext::enroll($caller, $profile);
            $this->fail('A mismatching native caller must reject enrollment.');
        } catch (InvalidArgumentException) {
            $this->assertFalse($caller->inTransaction());
            $this->assertFalse(NativeMutationBoundary::active());
        } finally {
            if ($context !== null) {
                $context->disposeConnection($caller);
                $context->releaseAfterDisposition();
            }
        }
        $this->assertSame($before, $this->sessionState($caller));
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_matching_caller_persists_unicode_exactly_and_wrong_database_still_rejects(): void
    {
        $post = BlogPost::factory()->create(['status' => 'published']);
        $id = (int) $post->id;
        $name = 'नेपाली Course';
        $receipt = (string) Str::uuid();
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $mutation = new CourseMutation($profile);
        $caller = $this->open($profile);
        $before = $this->sessionState($caller);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            $context->saveBlog($mutation, $receipt, 'correction', $id, ['title' => $name], null);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }$context->releaseAfterDisposition();
        }
        $this->assertSame($name, DB::table('blog_posts')->where('id', $id)->value('title'));
        $document = json_decode(DB::table('cms_content_documents')->value('payload'), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($name, $document['title']);
        $result = json_decode(DB::table('cms_mutations')->where('id', $receipt)->value('result'), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($name, $result['attributes']['title']);
        $this->withoutVite();
        config(['goldeneye.phase_iv_blog' => true]);
        $this->get(route('blog-detail', ['slug' => $post->slug]))->assertOk()->assertSee($name);
        $this->assertSame($name, BlogPost::findOrFail($id)->title);
        $this->assertSame($before, $this->sessionState($caller));
        $other = tempnam(sys_get_temp_dir(), 'ge-wrong-profile-');
        $wrongProfile = SharedHostingConnectionProfile::fromConfiguration(['driver' => 'sqlite', 'database' => $other]);
        $wrong = $this->open($wrongProfile);
        try {
            try {
                CourseCallerContext::enroll($wrong, $profile);
                $this->fail('Wrong database must reject.');
            } catch (InvalidArgumentException) {
                $this->assertFalse(NativeMutationBoundary::active());
            }
        } finally {
            $wrong = null;
            unlink($other);
        }
    }

    /** @return iterable<string,array{string,bool}> */
    public static function engines(): iterable
    {
        foreach (['mysql', 'mariadb'] as $driver) {
            foreach ([false, true] as $nonTransactional) {
                yield $driver.($nonTransactional ? '-MyISAM' : '-InnoDB') => [$driver, $nonTransactional];
            }
        }
    }

    #[DataProvider('engines')]
    public function test_blog_engine_admission_and_history_rollback(string $driver, bool $nonTransactional): void
    {
        $brandingMigration = require base_path('database/migrations/2026_10_23_150236_add_managed_document_authority_to_branding_settings.php');
        $brandingMigration->down();
        $noticeMigration = require base_path('database/migrations/2026_10_19_231700_add_managed_document_authority_to_notices.php');
        $noticeMigration->down();
        $testimonialMigration = require base_path('database/migrations/2026_10_19_175257_add_managed_document_authority_to_testimonials.php');
        $testimonialMigration->down();
        $teacherMigration = require base_path('database/migrations/2026_10_18_163533_add_managed_document_authority_to_teachers.php');
        $teacherMigration->down();
        $categoryMigration = require base_path('database/migrations/2026_10_17_131035_add_managed_document_authority_to_course_categories.php');
        $categoryMigration->down();
        $migration = require base_path('database/migrations/2026_10_16_155630_add_managed_document_authority_to_blog_posts.php');
        $migration->down();
        $courseMigration = require base_path('database/migrations/2026_10_15_010731_add_managed_document_authority_to_courses.php');
        $foundation = require base_path('database/migrations/2026_10_15_010729_create_shared_hosting_mutation_media_tables.php');
        $courseMigration->down();
        $foundation->down();
        config(['database.connections.mysql.driver' => $driver]);
        DB::purge('mysql');
        $this->assertSame($driver, DB::connection()->getDriverName());
        $foundation->up();
        $courseMigration->up();
        if ($nonTransactional) {
            $this->assertSame('latin1', config('database.connections.mysql.charset'));
            DB::statement('ALTER TABLE slug_redirects ENGINE=MyISAM');
        }
        if ($nonTransactional) {
            try {
                $migration->up();
                $this->fail('Nontransactional Blog history must reject before adding authority.');
            } catch (RuntimeException $error) {
                $this->assertSame('Blog native ownership requires InnoDB for slug_redirects.', $error->getMessage());
            }
            $this->assertFalse(Schema::hasColumn('blog_posts', 'current_document_id'));

            return;
        }
        $migration->up();
        $testimonialMigration->up();
        $noticeMigration->up();
        $brandingMigration->up();
        $post = BlogPost::factory()->create(['slug' => 'engine-original']);
        DB::unprepared("CREATE TRIGGER blog_engine_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='blog engine refusal'");
        $mutation = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql')));
        try {
            $mutation->saveBlog((string) Str::uuid(), 'engine', $post->id, ['slug' => 'engine-changed'], null);
            $this->fail('Late native Blog failure required.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('blog engine refusal', $error->getMessage());
        }
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'slug' => 'engine-original']);
        $this->assertDatabaseCount('slug_redirects', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
        $migration->down();
        $migration->up();
        $this->assertTrue(Schema::hasColumn('blog_posts', 'current_document_id'));
    }

    public function test_wrong_blog_child_profile_rejects_before_child_sql_and_preserves_caller(): void
    {
        $post = BlogPost::factory()->create();
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $other = config('database.connections.mysql');
        $other['database'] = 'phase_iv_b_unselected';
        $wrong = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration($other));
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $id = (int) $post->id;
        $receipt = (string) Str::uuid();
        $context->begin();
        try {
            $caller->exec("UPDATE blog_posts SET author='Caller pending' WHERE id=".$id);
            try {
                $context->saveBlog($wrong, $receipt, 'test', $id, ['title' => 'Must reject'], null);
                $this->fail('A mismatched Blog child must reject before SQL.');
            } catch (\LogicException) {
                $this->assertTrue($caller->inTransaction());
                $this->assertSame('Caller pending', $caller->query('SELECT author FROM blog_posts WHERE id='.$id)->fetchColumn());
                $this->assertSame(0, (int) $caller->query('SELECT COUNT(*) FROM cms_mutations')->fetchColumn());
            }
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('blog_posts', ['id' => $id, 'author' => 'Caller pending']);
    }

    private function open(SharedHostingConnectionProfile $profile): PDO
    {
        $state = NativeMutationBoundary::enter();
        try {
            return $profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
    }

    /** @return array<string,mixed> */
    private function sessionState(PDO $caller): array
    {
        return $caller->query('SELECT @@character_set_client AS client,@@character_set_connection AS connection_charset,@@character_set_results AS results_charset,@@collation_connection AS collation,@@sql_mode AS mode,@@tx_isolation AS isolation_level,@@time_zone AS zone,@@foreign_key_checks AS fk')->fetch(PDO::FETCH_ASSOC);
    }
}
