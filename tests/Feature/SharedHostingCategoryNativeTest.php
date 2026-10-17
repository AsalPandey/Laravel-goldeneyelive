<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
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
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingCategoryNativeTest extends TestCase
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
        $post = CourseCategory::factory()->create(['status' => 'active']);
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
            $context->saveCategory($mutation, $receipt, 'correction', $id, ['name' => $name]);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }$context->releaseAfterDisposition();
        }
        $this->assertSame($name, DB::table('course_categories')->where('id', $id)->value('name'));
        $document = json_decode(DB::table('cms_content_documents')->value('payload'), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($name, $document['name']);
        $result = json_decode(DB::table('cms_mutations')->where('id', $receipt)->value('result'), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($name, $result['attributes']['name']);
        $this->withoutVite();
        config(['goldeneye.phase_iv_categories' => true]);
        $this->assertSame($name, $mutation->replayCandidate($receipt, 'correction', 'category')['attributes']['name']);
        $this->assertSame($name, CourseCategory::findOrFail($id)->name);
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
    public function test_category_engine_admission_and_history_rollback(string $driver, bool $nonTransactional): void
    {
        $migration = require base_path('database/migrations/2026_10_17_131035_add_managed_document_authority_to_course_categories.php');
        config(['database.connections.mysql.driver' => $driver]);
        DB::purge('mysql');
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $migration->down();
        $this->assertSame($driver, DB::connection()->getDriverName());
        if ($nonTransactional) {
            $this->assertSame('latin1', config('database.connections.mysql.charset'));
            DB::statement('ALTER TABLE slug_redirects ENGINE=MyISAM');
        }
        if ($nonTransactional) {
            try {
                $migration->up();
                $this->fail('Nontransactional Category history must reject before adding authority.');
            } catch (RuntimeException $error) {
                $this->assertSame('Category native ownership requires InnoDB for slug_redirects.', $error->getMessage());
            }
            $this->assertFalse(Schema::hasColumn('course_categories', 'current_document_id'));

            return;
        }
        $migration->up();
        $post = CourseCategory::factory()->create(['slug' => 'engine-original']);
        DB::unprepared("CREATE TRIGGER category_engine_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='category engine refusal'");
        $mutation = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql')));
        try {
            $mutation->saveCategory((string) Str::uuid(), 'engine', $post->id, ['slug' => 'engine-changed']);
            $this->fail('Late native Category failure required.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('category engine refusal', $error->getMessage());
        }
        $this->assertDatabaseHas('course_categories', ['id' => $post->id, 'slug' => 'engine-original']);
        $this->assertDatabaseCount('slug_redirects', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
        $migration->down();
        $migration->up();
        $this->assertTrue(Schema::hasColumn('course_categories', 'current_document_id'));
    }

    public function test_wrong_category_child_profile_rejects_before_child_sql_and_preserves_caller(): void
    {
        $post = CourseCategory::factory()->create();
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
            $caller->exec("UPDATE course_categories SET description='Caller pending' WHERE id=".$id);
            try {
                $context->saveCategory($wrong, $receipt, 'test', $id, ['name' => 'Must reject']);
                $this->fail('A mismatched Category child must reject before SQL.');
            } catch (\LogicException) {
                $this->assertTrue($caller->inTransaction());
                $this->assertSame('Caller pending', $caller->query('SELECT description FROM course_categories WHERE id='.$id)->fetchColumn());
                $this->assertSame(0, (int) $caller->query('SELECT COUNT(*) FROM cms_mutations')->fetchColumn());
            }
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('course_categories', ['id' => $id, 'description' => 'Caller pending']);
    }

    /** @var list<array{Process, string}> */
    private array $peers = [];

    protected function tearDown(): void
    {
        foreach ($this->peers as [$peer, $gate]) {
            if ($peer->isRunning()) {
                $peer->stop(1);
            }
            foreach (['', '.json', '.ready'] as $suffix) {
                if (is_file($gate.$suffix)) {
                    unlink($gate.$suffix);
                }
            }
        }
        DB::purge();
        parent::tearDown();
    }

    /** @param array<string, mixed> $command
     * @return array{Process, string}
     */
    private function peer(array $command): array
    {
        $gate = sys_get_temp_dir().'/ge-category-peer-'.Str::uuid();
        $command['receipt'] ??= (string) Str::uuid();
        file_put_contents($gate.'.json', json_encode($command, JSON_THROW_ON_ERROR));
        $peer = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', base_path('tests/phase_iv_category_peer.php'), $gate], base_path());
        $peer->setTimeout(30);
        $peer->start();
        $this->peers[] = [$peer, $gate];
        $deadline = microtime(true) + 10;
        while (! is_file($gate.'.ready') && microtime(true) < $deadline) {
            usleep(20000);
        }
        $this->assertFileExists($gate.'.ready', $peer->getErrorOutput());

        return [$peer, $gate];
    }

    private function waitForPeer(PDO $caller, string $sql): void
    {
        $deadline = microtime(true) + 10;
        do {
            $waiting = array_filter($caller->query('SHOW FULL PROCESSLIST')->fetchAll(PDO::FETCH_ASSOC), static fn (array $row): bool => str_contains((string) $row['Info'], $sql));
            if (count($waiting) === 1) {
                break;
            }
            usleep(20000);
        } while (microtime(true) < $deadline);
        $this->assertCount(1, $waiting, 'Observe the competing native statement before disposition.');
    }

    /** @return array<string, mixed> */
    private function finishPeer(Process $peer): array
    {
        $this->assertSame(0, $peer->wait(), $peer->getErrorOutput());

        return json_decode($peer->getOutput(), true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_rename_waiting_on_course_does_not_overwrite_committed_reassignment(): void
    {
        $category = CourseCategory::factory()->create();
        $target = CourseCategory::factory()->create();
        $course = Course::factory()->create(['category_id' => $category->id]);
        [$peer, $gate] = $this->peer(['operation' => 'rename', 'id' => $category->id, 'attributes' => ['name' => 'Renamed old category']]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            $context->save(new CourseMutation($profile), (string) Str::uuid(), 'parent', $course->id, ['category_id' => $target->id], null);
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'SELECT id FROM courses WHERE id=');
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertArrayHasKey('result', $this->finishPeer($peer));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'category_id' => $target->id, 'category' => $target->name, 'category_slug' => $target->slug]);
        $this->assertDatabaseHas('course_categories', ['id' => $category->id, 'name' => 'Renamed old category']);
    }

    public function test_assignment_waits_for_rename_and_publishes_current_target_labels(): void
    {
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->create(['category_id' => $category->id]);
        [$peer, $gate] = $this->peer(['operation' => 'assign', 'id' => $course->id, 'attributes' => ['category_id' => $category->id]]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            $context->saveCategory(new CourseMutation($profile), (string) Str::uuid(), 'parent', $category->id, ['name' => 'Committed rename', 'slug' => 'committed-rename']);
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'SELECT * FROM courses WHERE id=');
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertArrayHasKey('result', $this->finishPeer($peer));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'category' => 'Committed rename', 'category_slug' => 'committed-rename']);
    }

    /** @return iterable<string,array{string}> */
    public static function ownerOperations(): iterable
    {
        yield 'rename' => ['rename'];
        yield 'delete' => ['delete'];
    }

    #[DataProvider('ownerOperations')]
    public function test_new_assignment_while_category_waits_rejects_before_partial_writes(string $operation): void
    {
        $category = CourseCategory::factory()->create();
        $original = $category->name;
        $attributes = Course::factory()->make(['category_id' => $category->id])->getAttributes();
        unset($attributes['created_at'], $attributes['updated_at']);
        $attributes['rating_star'] = (string) $attributes['rating_star'];
        [$peer, $gate] = $this->peer(['operation' => $operation, 'id' => $category->id, 'attributes' => ['name' => 'Unsafe concurrent rename']]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            $caller->query('SELECT id FROM course_categories WHERE id='.(int) $category->id.' FOR UPDATE')->fetchColumn();
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'SELECT * FROM course_categories WHERE id=');
            $created = $context->save(new CourseMutation($profile), (string) Str::uuid(), 'parent', null, $attributes, null);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertSame('courses', $this->finishPeer($peer)['rejected']);
        $this->assertDatabaseHas('course_categories', ['id' => $category->id, 'name' => $original]);
        $this->assertDatabaseHas('courses', ['id' => $created['id'], 'category_id' => $category->id, 'category' => $original]);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
    }

    public function test_concurrent_create_with_same_slug_rejects_normally_without_partial_receipt(): void
    {
        $attributes = ['name' => 'Concurrent category', 'slug' => 'concurrent-category'];
        [$peer, $gate] = $this->peer(['operation' => 'rename', 'id' => null, 'attributes' => $attributes]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            $context->saveCategory(new CourseMutation($profile), (string) Str::uuid(), 'parent', null, $attributes);
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'INSERT INTO course_categories');
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertSame('slug', $this->finishPeer($peer)['rejected']);
        $this->assertDatabaseCount('course_categories', 1);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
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
