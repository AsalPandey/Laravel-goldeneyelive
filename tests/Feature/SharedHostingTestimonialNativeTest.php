<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Testimonial;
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

final class SharedHostingTestimonialNativeTest extends TestCase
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
        $post = Testimonial::factory()->create(['status' => 'active']);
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
            $context->saveTestimonial($mutation, $receipt, 'correction', $id, ['student_name' => $name]);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }$context->releaseAfterDisposition();
        }
        $this->assertSame($name, DB::table('testimonials')->where('id', $id)->value('student_name'));
        $document = json_decode(DB::table('cms_content_documents')->value('payload'), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($name, $document['student_name']);
        $result = json_decode(DB::table('cms_mutations')->where('id', $receipt)->value('result'), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($name, $result['attributes']['student_name']);
        $this->withoutVite();
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->assertSame($name, $mutation->replayCandidate($receipt, 'correction', 'testimonial')['attributes']['student_name']);
        $this->assertSame($name, Testimonial::findOrFail($id)->student_name);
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
    public function test_testimonial_engine_admission_and_history_rollback(string $driver, bool $nonTransactional): void
    {
        $migration = require base_path('database/migrations/2026_10_19_175257_add_managed_document_authority_to_testimonials.php');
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
                $this->fail('Nontransactional Testimonial history must reject before adding authority.');
            } catch (RuntimeException $error) {
                $this->assertSame('Testimonial native ownership requires InnoDB for slug_redirects.', $error->getMessage());
            }
            $this->assertFalse(Schema::hasColumn('testimonials', 'current_document_id'));

            return;
        }
        $migration->up();
        $post = Testimonial::factory()->create(['course_name' => 'engine-original']);
        DB::unprepared("CREATE TRIGGER testimonial_engine_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='testimonial engine refusal'");
        $mutation = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql')));
        try {
            $mutation->saveTestimonial((string) Str::uuid(), 'engine', $post->id, ['course_name' => 'engine-changed']);
            $this->fail('Late native Testimonial failure required.');
        } catch (PDOException $error) {
            $this->assertStringContainsString('testimonial engine refusal', $error->getMessage());
        }
        $this->assertDatabaseHas('testimonials', ['id' => $post->id, 'course_name' => 'engine-original']);
        $this->assertDatabaseCount('slug_redirects', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
        $migration->down();
        $migration->up();
        $this->assertTrue(Schema::hasColumn('testimonials', 'current_document_id'));
    }

    public function test_wrong_testimonial_child_profile_rejects_before_child_sql_and_preserves_caller(): void
    {
        $post = Testimonial::factory()->create();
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
            $caller->exec("UPDATE testimonials SET content='Caller pending' WHERE id=".$id);
            try {
                $context->saveTestimonial($wrong, $receipt, 'test', $id, ['student_name' => 'Must reject']);
                $this->fail('A mismatched Testimonial child must reject before SQL.');
            } catch (\LogicException) {
                $this->assertTrue($caller->inTransaction());
                $this->assertSame('Caller pending', $caller->query('SELECT content FROM testimonials WHERE id='.$id)->fetchColumn());
                $this->assertSame(0, (int) $caller->query('SELECT COUNT(*) FROM cms_mutations')->fetchColumn());
            }
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('testimonials', ['id' => $id, 'content' => 'Caller pending']);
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
        $gate = sys_get_temp_dir().'/ge-testimonial-peer-'.Str::uuid();
        $command['receipt'] ??= (string) Str::uuid();
        file_put_contents($gate.'.json', json_encode($command, JSON_THROW_ON_ERROR));
        $peer = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', base_path('tests/phase_iv_testimonial_peer.php'), $gate], base_path());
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
        $testimonial = Testimonial::factory()->create(['status' => 'active', 'content' => 'Original content']);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $mutation = new CourseMutation($profile);
        foreach (['rename', 'toggle'] as $operation) {
            [$peer, $gate] = $this->peer(['operation' => $operation, 'id' => $testimonial->id, 'attributes' => ['student_name' => 'Peer name']]);
            $caller = $this->open($profile);
            $context = CourseCallerContext::enroll($caller, $profile);
            $context->begin();
            try {
                $context->saveTestimonial($mutation, (string) Str::uuid(), 'parent', $testimonial->id, ['content' => 'Committed content', 'status' => 'inactive']);
                file_put_contents($gate, 'go');
                $this->waitForPeer($caller, 'SELECT * FROM testimonials WHERE id=');
                $context->commit();
            } finally {
                if ($caller->inTransaction()) {
                    $context->rollBack();
                }
                $context->releaseAfterDisposition();
            }
            $this->assertArrayHasKey('result', $this->finishPeer($peer));
            $this->assertDatabaseHas('testimonials', ['id' => $testimonial->id, 'student_name' => 'Peer name', 'content' => 'Committed content', 'status' => $operation === 'toggle' ? 'active' : 'inactive']);
        }
        $this->assertDatabaseCount('cms_mutations', 4);
    }

    public static function mediaDispositions(): iterable
    {
        yield 'commit' => [true];
        yield 'rollback' => [false];
    }

    #[DataProvider('mediaDispositions')]
    public function test_public_photo_snapshot_waits_for_replacement_and_pins_committed_bytes(bool $commit): void
    {
        $testimonial = Testimonial::factory()->create(['status' => 'active']);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $directory = sys_get_temp_dir().'/ge-testimonial-concurrent-media-'.Str::uuid();
        $media = new ManagedCourseMedia($profile, $directory);
        $mutation = new CourseMutation($profile);
        $upload = static fn (string $name): UploadedFile => UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aRZkAAAAASUVORK5CYII=').$name);
        $old = $media->stage($upload('old.png'), (string) Str::uuid(), 'test', 'testimonial');
        $new = $media->stage($upload('new.png'), (string) Str::uuid(), 'test', 'testimonial');
        $mutation->saveTestimonial((string) Str::uuid(), 'test', $testimonial->id, [], $old);
        [$peer, $gate] = $this->peer(['operation' => 'snapshot', 'id' => $testimonial->id]);
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            $context->saveTestimonial($mutation, (string) Str::uuid(), 'parent', $testimonial->id, [], $new);
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'FROM testimonials WHERE id=');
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
        yield 'reassignment overlapping edit' => ['assignment'];
    }

    #[DataProvider('conflictingEdits')]
    public function test_conflicting_native_edits_reject_atomically_after_real_lock_wait(string $operation): void
    {
        $course = Course::factory()->create();
        $target = Course::factory()->create();
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id, 'course_name' => $course->name, 'content' => 'Original quote']);
        $attributes = ['student_name' => 'Rejected peer name'];
        if ($operation === 'revision') {
            $attributes['_expected_revision'] = 0;
        }
        [$peer, $gate] = $this->peer(['operation' => 'rename', 'id' => $testimonial->id, 'attributes' => $attributes]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $mutation = new CourseMutation($profile);
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            if ($operation === 'delete') {
                $context->deleteTestimonial($mutation, (string) Str::uuid(), 'parent', $testimonial->id);
            } else {
                $context->saveTestimonial($mutation, (string) Str::uuid(), 'parent', $testimonial->id, $operation === 'assignment' ? ['course_id' => $target->id] : ['content' => 'Committed original quote edit']);
            }
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'SELECT name FROM courses WHERE id=');
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $result = $this->finishPeer($peer);
        $this->assertSame(match ($operation) {
            'delete' => 'testimonial', 'revision' => 'testimonial_revision', 'assignment' => 'course_id'
        }, $result['rejected']);
        $this->assertDatabaseCount('cms_mutations', 1);
        if ($operation === 'delete') {
            $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
        } else {
            $this->assertDatabaseHas('testimonials', ['id' => $testimonial->id, 'student_name' => $testimonial->student_name, 'content' => $operation === 'revision' ? 'Committed original quote edit' : 'Original quote', 'course_id' => $operation === 'assignment' ? $target->id : $course->id]);
        }
    }

    public function test_course_rename_then_waiting_testimonial_reassignment_uses_current_course_label(): void
    {
        $course = Course::factory()->create();
        $target = Course::factory()->create(['name' => 'Target current label']);
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id]);
        [$peer, $gate] = $this->peer(['operation' => 'rename', 'id' => $testimonial->id, 'attributes' => ['course_id' => $target->id]]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $mutation = new CourseMutation($profile);
        $caller = $this->open($profile);
        $context = CourseCallerContext::enroll($caller, $profile);
        $context->begin();
        try {
            $context->save($mutation, (string) Str::uuid(), 'parent', $course->id, ['name' => 'Renamed former course'], null);
            file_put_contents($gate, 'go');
            $this->waitForPeer($caller, 'SELECT name FROM courses WHERE id=');
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->assertArrayHasKey('result', $this->finishPeer($peer));
        $this->assertDatabaseHas('testimonials', ['id' => $testimonial->id, 'course_id' => $target->id, 'course_name' => 'Target current label']);
        $document = json_decode(DB::table('cms_content_documents')->where('owner_type', 'testimonial')->value('payload'), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('Target current label', $document['course_name']);
    }

    private function sessionState(PDO $caller): array
    {
        return $caller->query('SELECT @@character_set_client AS client,@@character_set_connection AS connection_charset,@@character_set_results AS results_charset,@@collation_connection AS collation,@@sql_mode AS mode,@@tx_isolation AS isolation_level,@@time_zone AS zone,@@foreign_key_checks AS fk')->fetch(PDO::FETCH_ASSOC);
    }
}
