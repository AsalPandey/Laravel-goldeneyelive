<?php

namespace Tests\Feature;

use App\Models\Notice;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Http\UploadedFile;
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

final class SharedHostingNoticeNativeTest extends TestCase
{
    /** @var list<array{Process, string}> */
    private array $peers = [];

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
        $post = Notice::factory()->create(['status' => 'active']);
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
            $context->saveNotice($mutation, $receipt, 'correction', $id, ['title' => $name]);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }$context->releaseAfterDisposition();
        }
        $this->assertSame($name, DB::table('notices')->where('id', $id)->value('title'));
        $document = json_decode(DB::table('cms_content_documents')->value('payload'), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($name, $document['title']);
        $result = json_decode(DB::table('cms_mutations')->where('id', $receipt)->value('result'), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($name, $result['attributes']['title']);
        $this->withoutVite();
        config(['goldeneye.phase_iv_notices' => true]);
        $this->assertSame($name, $mutation->replayCandidate($receipt, 'correction', 'notice')['attributes']['title']);
        $this->assertSame($name, Notice::findOrFail($id)->title);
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

    public static function engines(): iterable
    {
        foreach (['mysql', 'mariadb'] as $driver) {
            foreach ([false, true] as $nonTransactional) {
                yield $driver.($nonTransactional ? '-MyISAM' : '-InnoDB') => [$driver, $nonTransactional];
            }
        }
    }

    #[DataProvider('engines')]
    public function test_notice_engine_admission_and_history_rollback(string $driver, bool $nonTransactional): void
    {
        $migration = require base_path('database/migrations/2026_10_19_231700_add_managed_document_authority_to_notices.php');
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
                $this->fail('Nontransactional Notice history must reject before adding authority.');
            } catch (RuntimeException $error) {
                $this->assertSame('Notice native ownership requires InnoDB for slug_redirects.', $error->getMessage());
            }
            $this->assertFalse(Schema::hasColumn('notices', 'current_document_id'));

            return;
        }
        $migration->up();
        $post = Notice::factory()->create(['badge' => 'engine-original']);
        DB::unprepared("CREATE TRIGGER notice_engine_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='notice engine refusal'");
        $mutation = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql')));
        try {
            $mutation->saveNotice((string) Str::uuid(), 'engine', $post->id, ['badge' => 'engine-changed']);
            $this->fail('Late native Notice failure required.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('notice engine refusal', $error->getMessage());
        }
        $this->assertDatabaseHas('notices', ['id' => $post->id, 'badge' => 'engine-original']);
        $this->assertDatabaseCount('slug_redirects', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
        $migration->down();
        $migration->up();
        $this->assertTrue(Schema::hasColumn('notices', 'current_document_id'));
    }

    public function test_wrong_notice_child_profile_rejects_before_child_sql_and_preserves_caller(): void
    {
        $post = Notice::factory()->create();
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
            $caller->exec("UPDATE notices SET subtitle='Caller pending' WHERE id=".$id);
            try {
                $context->saveNotice($wrong, $receipt, 'test', $id, ['title' => 'Must reject']);
                $this->fail('A mismatched Notice child must reject before SQL.');
            } catch (\LogicException) {
                $this->assertTrue($caller->inTransaction());
                $this->assertSame('Caller pending', $caller->query('SELECT subtitle FROM notices WHERE id='.$id)->fetchColumn());
                $this->assertSame(0, (int) $caller->query('SELECT COUNT(*) FROM cms_mutations')->fetchColumn());
            }
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('notices', ['id' => $id, 'subtitle' => 'Caller pending']);
    }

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

    private function peer(array $command): array
    {
        $gate = sys_get_temp_dir().'/ge-notice-peer-'.Str::uuid();
        $command['receipt'] ??= (string) Str::uuid();
        file_put_contents($gate.'.json', json_encode($command, JSON_THROW_ON_ERROR));
        $peer = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', base_path('tests/phase_iv_notice_peer.php'), $gate], base_path());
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

    private function finishPeer(Process $peer): array
    {
        $this->assertSame(0, $peer->wait(), $peer->getErrorOutput());

        return json_decode($peer->getOutput(), true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_two_profile_edits_merge_current_locked_fields_and_status_toggle_reads_current_state(): void
    {
        $notice = Notice::factory()->create(['status' => 'active', 'subtitle' => 'Original subtitle']);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $mutation = new CourseMutation($profile);
        foreach (['rename', 'toggle'] as $operation) {
            [$peer, $gate] = $this->peer(['operation' => $operation, 'id' => $notice->id, 'attributes' => ['title' => 'Peer name']]);
            $caller = $this->open($profile);
            $context = CourseCallerContext::enroll($caller, $profile);
            $context->begin();
            try {
                $context->saveNotice($mutation, (string) Str::uuid(), 'parent', $notice->id, ['subtitle' => 'Committed subtitle', 'status' => 'inactive']);
                file_put_contents($gate, 'go');
                $this->waitForPeer($caller, 'ON DUPLICATE KEY UPDATE');
                $context->commit();
            } finally {
                if ($caller->inTransaction()) {
                    $context->rollBack();
                }
                $context->releaseAfterDisposition();
            }
            $this->assertArrayHasKey('result', $this->finishPeer($peer));
            $this->assertDatabaseHas('notices', ['id' => $notice->id, 'title' => 'Peer name', 'subtitle' => 'Committed subtitle', 'status' => $operation === 'toggle' ? 'active' : 'inactive']);
        }
        $this->assertDatabaseCount('cms_mutations', 5);
    }

    public static function mediaDispositions(): iterable
    {
        yield 'commit' => [true];
        yield 'rollback' => [false];
    }

    #[DataProvider('mediaDispositions')]
    public function test_public_image_snapshot_waits_for_replacement_and_pins_committed_bytes(bool $commit): void
    {
        $notice = Notice::factory()->create(['status' => 'active']);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $directory = sys_get_temp_dir().'/ge-notice-concurrent-media-'.Str::uuid();
        $media = new ManagedCourseMedia($profile, $directory);
        $mutation = new CourseMutation($profile);
        $upload = static fn (string $name): UploadedFile => UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aRZkAAAAASUVORK5CYII=').$name);
        $old = $media->stage($upload('old.png'), (string) Str::uuid(), 'test', 'notice');
        $new = $media->stage($upload('new.png'), (string) Str::uuid(), 'test', 'notice');
        $mutation->saveNotice((string) Str::uuid(), 'test', $notice->id, [], $old);
        [$peer, $gate] = $this->peer(['operation' => 'snapshot', 'id' => $notice->id]);
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            $context->saveNotice($mutation, (string) Str::uuid(), 'parent', $notice->id, [], $new);
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'FROM notices WHERE id=');
            $commit ? $context->commit() : $context->rollBack();
            $context->releaseAfterDisposition();
            $snapshot = $this->finishPeer($peer)['result'];
            $this->assertSame($commit ? $new : $old, $snapshot['asset']);
            $held = $media->openHeldImage($snapshot['hold'], $snapshot['asset'], 'public');
            $this->assertIsArray($held);
            $this->assertStringEndsWith($commit ? 'new.png' : 'old.png', stream_get_contents($held['stream']));
            fclose($held['stream']);
            DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
            $this->assertSame(1, $media->collect()['deleted']);
            $this->assertNotNull($media->heldFile($snapshot['hold'], $snapshot['asset'], 'public'));
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
            $this->app['files']->deleteDirectory($directory);
        }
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

    /** @return iterable<string, array{string}> */
    public static function conflictingEdits(): iterable
    {
        yield 'delete overlapping edit' => ['delete'];
        yield 'stale edit overlapping edit' => ['revision'];
    }

    #[DataProvider('conflictingEdits')]
    public function test_conflicting_native_edits_reject_atomically_after_real_lock_wait(string $operation): void
    {
        $notice = Notice::factory()->create(['subtitle' => 'Original quote']);
        $attributes = ['title' => 'Rejected peer name'];
        if ($operation === 'revision') {
            $attributes['_expected_revision'] = 0;
        }
        [$peer, $gate] = $this->peer(['operation' => 'rename', 'id' => $notice->id, 'attributes' => $attributes]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $mutation = new CourseMutation($profile);
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            if ($operation === 'delete') {
                $context->deleteNotice($mutation, (string) Str::uuid(), 'parent', $notice->id);
            } else {
                $context->saveNotice($mutation, (string) Str::uuid(), 'parent', $notice->id, ['subtitle' => 'Committed original quote edit']);
            }
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'ON DUPLICATE KEY UPDATE');
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $result = $this->finishPeer($peer);
        $this->assertSame(match ($operation) {
            'delete' => 'notice', 'revision' => 'notice_revision'
        }, $result['rejected']);
        $this->assertDatabaseCount('cms_mutations', 2);
        if ($operation === 'delete') {
            $this->assertDatabaseMissing('notices', ['id' => $notice->id]);
        } else {
            $this->assertDatabaseHas('notices', ['id' => $notice->id, 'title' => $notice->title, 'subtitle' => $operation === 'revision' ? 'Committed original quote edit' : 'Original quote']);
        }
    }

    public static function surfaces(): iterable
    {
        yield 'popup empty set' => ['popup'];
        yield 'bar empty set' => ['bar'];
    }

    #[DataProvider('surfaces')]
    public function test_simultaneous_activation_serializes_even_without_existing_notices(string $surface): void
    {
        [$peer, $gate] = $this->peer(['operation' => 'rename', 'id' => null, 'attributes' => ['title' => 'Second activation', 'display_type' => $surface]]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $mutation = new CourseMutation($profile);
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            $first = $context->saveNotice($mutation, (string) Str::uuid(), 'parent', null, ['title' => 'First activation', 'display_type' => $surface]);
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'ON DUPLICATE KEY UPDATE');
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $second = $this->finishPeer($peer)['result'];
        $this->assertDatabaseHas('notices', ['id' => $first['id'], 'status' => 'inactive', 'content_revision' => 2]);
        $this->assertDatabaseHas('notices', ['id' => $second['id'], 'status' => 'active', 'content_revision' => 1]);
        $this->assertSame(1, DB::table('notices')->where('status', 'active')->count());
        $this->assertDatabaseCount('cms_content_documents', 3);
    }

    private function sessionState(PDO $caller): array
    {
        return $caller->query('SELECT @@character_set_client AS client,@@character_set_connection AS connection_charset,@@character_set_results AS results_charset,@@collation_connection AS collation,@@sql_mode AS mode,@@tx_isolation AS isolation_level,@@time_zone AS zone,@@foreign_key_checks AS fk')->fetch(PDO::FETCH_ASSOC);
    }
}
