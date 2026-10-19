<?php

namespace Tests\Feature\Console\Commands;

use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class ReconcileTeacherSocialLinksLegacyConcurrencyTest extends TestCase
{
    private const Facebook = 'https://www.facebook.com/goldeneyeacademy';

    private const Linkedin = 'https://www.linkedin.com/company/golden-eye-academy/';

    /** @var list<array{Process, string}> */
    private array $peers = [];

    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires the owned MariaDB concurrent legacy social fixture.');
        }
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        $this->assertSame('utf8mb4_unicode_ci', config('database.connections.mysql.collation'));
        config(['goldeneye.phase_iv_teachers' => false]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
    }

    protected function tearDown(): void
    {
        $directory = storage_path('app/teacher-social-concurrency');
        if ($this->peers !== []) {
            if (! is_dir($directory)) {
                mkdir($directory, 0700, true);
            }
            $evidence = [];
            foreach ($this->peers as [$peer, $gate]) {
                if ($peer->isRunning()) {
                    $peer->stop(1);
                }
                foreach (['.json', '.selected', '.resume', '.written', '.commit', '.done', '.wait'] as $suffix) {
                    if (is_file($gate.$suffix)) {
                        $evidence[basename($gate).$suffix] = file_get_contents($gate.$suffix);
                        unlink($gate.$suffix);
                    }
                }
            }
            file_put_contents($directory.'/'.Str::uuid().'.json', json_encode(['test' => $this->nameWithDataSet(), 'peers' => $evidence], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        }
        DB::purge();
        parent::tearDown();
    }

    /** @return iterable<string, array{string, string, bool, bool}> */
    public static function replacements(): iterable
    {
        yield 'Facebook personal' => ['facebook_url', 'https://www.facebook.com/personal-new', false, true];
        yield 'LinkedIn personal' => ['linkedin_url', 'https://www.linkedin.com/in/personal-new', false, true];
        yield 'Facebook case' => ['facebook_url', 'https://www.facebook.com/GoldenEyeAcademy', false, true];
        yield 'LinkedIn case' => ['linkedin_url', 'https://www.linkedin.com/company/Golden-Eye-Academy/', false, true];
        yield 'Facebook trailing space' => ['facebook_url', self::Facebook.' ', false, true];
        yield 'LinkedIn trailing space' => ['linkedin_url', self::Linkedin.' ', false, true];
        yield 'Facebook changed with exact LinkedIn' => ['facebook_url', 'https://www.facebook.com/GoldenEyeAcademy', true, true];
        yield 'LinkedIn changed with exact Facebook' => ['linkedin_url', self::Linkedin.' ', true, true];
        yield 'only selected Facebook changed' => ['facebook_url', 'https://www.facebook.com/GoldenEyeAcademy', false, false];
        yield 'only selected LinkedIn changed' => ['linkedin_url', self::Linkedin.' ', false, false];
        yield 'only selected Facebook became personal' => ['facebook_url', 'https://www.facebook.com/personal-new', false, false];
    }

    #[DataProvider('replacements')]
    public function test_current_nonexact_values_survive_real_lock_waits(string $field, string $replacement, bool $otherExact, bool $secondTeacher): void
    {
        $other = $field === 'facebook_url' ? 'linkedin_url' : 'facebook_url';
        $exact = $field === 'facebook_url' ? self::Facebook : self::Linkedin;
        $otherValue = $other === 'facebook_url' ? self::Facebook : self::Linkedin;
        $teacher = Teacher::factory()->create([$field => $exact, $other => $otherExact ? $otherValue : null]);
        $second = $secondTeacher ? Teacher::factory()->create(['facebook_url' => self::Facebook, 'linkedin_url' => self::Linkedin]) : null;
        [$command, $commandGate] = $this->peer(['operation' => 'command']);
        $selected = $this->await($command, $commandGate.'.selected');
        [$writer, $writerGate] = $this->peer(['operation' => 'update', 'id' => $teacher->id, 'attributes' => [$field => $replacement]]);
        $written = $this->await($writer, $writerGate.'.written');
        $this->assertNotSame($selected['session'], $written['session']);
        $this->assertNotSame($selected['pid'], $written['pid']);
        $this->assertSame($replacement, $written['written'][$field]);
        $this->assertSame($exact, $teacher->fresh()->getRawOriginal($field));
        touch($commandGate.'.resume');
        $this->waitForUpdate($command, $commandGate, $selected['session'], $field === 'linkedin_url' && ! $otherExact ? 'linkedin_url' : 'facebook_url');
        $this->assertTrue($writer->isRunning());
        touch($writerGate.'.commit');
        $committed = $this->finish($writer, $writerGate, 0);
        $result = $this->finish($command, $commandGate, 0);
        $this->assertSame($replacement, $committed['committed'][$field]);
        $this->assertSame($replacement, $teacher->fresh()->getRawOriginal($field));
        $this->assertNull($teacher->fresh()->getRawOriginal($other));
        if ($second !== null) {
            $this->assertNull($second->fresh()->facebook_url);
            $this->assertNull($second->fresh()->linkedin_url);
        }
        $cleared = ($secondTeacher ? 2 : 0) + ($otherExact ? 1 : 0);
        $this->assertStringContainsString($cleared.' exact institutional Teacher social value(s) cleared.', $result['output']);
        $this->assertSame($cleared > 0 ? null : 'preserve zero-clear cache', $result['cache']);
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertDatabaseCount('cms_content_documents', 0);
        $this->assertSame(0, $result['transaction_level']);
        $this->assertLessThan($result['finished'], $written['started']);
        $this->assertLessThan($written['started'], $selected['time']);
    }

    public function test_concurrent_deletion_preserves_other_selected_teachers_and_actual_count(): void
    {
        $deleted = Teacher::factory()->create(['facebook_url' => self::Facebook]);
        $kept = Teacher::factory()->create(['facebook_url' => self::Facebook, 'linkedin_url' => self::Linkedin]);
        [$command, $gate] = $this->peer(['operation' => 'command']);
        $selected = $this->await($command, $gate.'.selected');
        [$writer, $writerGate] = $this->peer(['operation' => 'delete', 'id' => $deleted->id]);
        $this->await($writer, $writerGate.'.written');
        touch($gate.'.resume');
        $this->waitForUpdate($command, $gate, $selected['session']);
        touch($writerGate.'.commit');
        $this->finish($writer, $writerGate, 0);
        $result = $this->finish($command, $gate, 0);
        $this->assertDatabaseMissing('teachers', ['id' => $deleted->id]);
        $this->assertNull($kept->fresh()->facebook_url);
        $this->assertNull($kept->fresh()->linkedin_url);
        $this->assertStringContainsString('2 exact institutional Teacher social value(s) cleared.', $result['output']);
    }

    public function test_unrelated_writer_does_not_block_or_broaden_the_command(): void
    {
        $selected = Teacher::factory()->create(['facebook_url' => self::Facebook]);
        $unrelated = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/personal-old']);
        [$command, $gate] = $this->peer(['operation' => 'command']);
        $this->await($command, $gate.'.selected');
        [$writer, $writerGate] = $this->peer(['operation' => 'update', 'id' => $unrelated->id, 'attributes' => ['facebook_url' => 'https://www.facebook.com/personal-new']]);
        $this->await($writer, $writerGate.'.written');
        touch($gate.'.resume');
        $result = $this->finish($command, $gate, 0);
        $this->assertTrue($writer->isRunning());
        touch($writerGate.'.commit');
        $this->finish($writer, $writerGate, 0);
        $this->assertNull($selected->fresh()->facebook_url);
        $this->assertSame('https://www.facebook.com/personal-new', $unrelated->fresh()->facebook_url);
        $this->assertStringContainsString('1 exact institutional Teacher social value(s) cleared.', $result['output']);
    }

    public function test_late_sql_failure_rolls_back_both_field_updates_without_success_or_cache_flush(): void
    {
        Teacher::factory()->create(['facebook_url' => self::Facebook, 'linkedin_url' => self::Linkedin]);
        $second = Teacher::factory()->create(['facebook_url' => self::Facebook, 'linkedin_url' => self::Linkedin]);
        $before = DB::table('teachers')->orderBy('id')->get()->toArray();
        DB::unprepared("CREATE TRIGGER teacher_social_late_failure BEFORE UPDATE ON teachers FOR EACH ROW BEGIN IF OLD.id = {$second->id} AND OLD.linkedin_url IS NOT NULL AND NEW.linkedin_url IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'late social test refusal'; END IF; END");
        try {
            [$command, $gate] = $this->peer(['operation' => 'command']);
            $this->await($command, $gate.'.selected');
            touch($gate.'.resume');
            $result = $this->finish($command, $gate, 1);
            $this->assertStringContainsString('late social test refusal', $result['message']);
            $this->assertStringNotContainsString('value(s) cleared.', $result['output']);
            $this->assertSame('preserve zero-clear cache', $result['cache']);
            $this->assertEquals($before, DB::table('teachers')->orderBy('id')->get()->toArray());
            $this->assertSame(0, $result['transaction_level']);
            $this->assertSame(2, count(array_filter($result['events'], static fn (array $event): bool => $event['phase'] === 'attempt')));
        } finally {
            DB::unprepared('DROP TRIGGER teacher_social_late_failure');
        }
    }

    public function test_real_lock_timeout_rolls_back_earlier_field_and_preserves_competitor(): void
    {
        $first = Teacher::factory()->create(['facebook_url' => self::Facebook, 'linkedin_url' => null]);
        $second = Teacher::factory()->create(['facebook_url' => null, 'linkedin_url' => self::Linkedin]);
        [$command, $gate] = $this->peer(['operation' => 'command', 'lock_timeout' => 1]);
        $selected = $this->await($command, $gate.'.selected');
        [$writer, $writerGate] = $this->peer(['operation' => 'update', 'id' => $second->id, 'attributes' => ['linkedin_url' => 'https://www.linkedin.com/in/timeout-competitor']]);
        $this->await($writer, $writerGate.'.written');
        touch($gate.'.resume');
        $this->waitForUpdate($command, $gate, $selected['session'], 'linkedin_url');
        $result = $this->finish($command, $gate, 1);
        $this->assertStringContainsString('1205', $result['message']);
        $this->assertStringNotContainsString('value(s) cleared.', $result['output']);
        $this->assertSame('preserve zero-clear cache', $result['cache']);
        $this->assertSame(self::Facebook, $first->fresh()->facebook_url);
        touch($writerGate.'.commit');
        $this->finish($writer, $writerGate, 0);
        $this->assertSame('https://www.linkedin.com/in/timeout-competitor', $second->fresh()->linkedin_url);
        $this->assertSame(0, $result['transaction_level']);
    }

    /** @return iterable<string, array{bool}> */
    public static function containmentModes(): iterable
    {
        yield 'containment on' => [true];
        yield 'containment off' => [false];
    }

    #[DataProvider('containmentModes')]
    public function test_legacy_normal_dry_run_and_repeat_with_both_containment_modes(bool $containment): void
    {
        $teacher = Teacher::factory()->create(['facebook_url' => self::Facebook, 'linkedin_url' => self::Linkedin]);
        config(['goldeneye.release_containment' => $containment]);
        $before = $teacher->fresh()->getRawOriginal();
        $this->artisan('goldeneye:reconcile-teacher-social-links')->expectsOutputToContain('Dry run complete')->assertSuccessful();
        $this->assertSame($before, $teacher->fresh()->getRawOriginal());
        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])->expectsOutputToContain('2 exact institutional Teacher social value(s) cleared.')->assertSuccessful();
        $this->assertNull($teacher->fresh()->facebook_url);
        $this->assertNull($teacher->fresh()->linkedin_url);
        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])->expectsOutputToContain('0 exact institutional Teacher social value(s) cleared.')->assertSuccessful();
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    /** @param array<string, mixed> $input
     * @return array{Process, string}
     */
    private function peer(array $input): array
    {
        $gate = sys_get_temp_dir().'/ge-teacher-social-'.Str::uuid();
        file_put_contents($gate.'.json', json_encode($input, JSON_THROW_ON_ERROR));
        $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', base_path('tests/phase_iv_teacher_social_peer.php'), $gate], base_path());
        $process->setTimeout(30);
        $process->start();
        $this->peers[] = [$process, $gate];

        return [$process, $gate];
    }

    /** @return array<string, mixed> */
    private function await(Process $process, string $path): array
    {
        $deadline = microtime(true) + 15;
        while (! is_file($path) && $process->isRunning() && microtime(true) < $deadline) {
            usleep(10000);
        }
        $this->assertFileExists($path, $process->getErrorOutput().$process->getOutput());

        return json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
    }

    private function waitForUpdate(Process $command, string $gate, int $session, string $field = 'facebook_url'): void
    {
        $deadline = microtime(true) + 5;
        $waiting = null;
        do {
            foreach (DB::select('SHOW FULL PROCESSLIST') as $row) {
                if ((int) $row->Id === $session && str_starts_with((string) $row->Info, 'update `teachers` set `'.$field.'`')) {
                    $waiting = (array) $row;
                    break;
                }
            }
            if ($waiting !== null || ! $command->isRunning()) {
                break;
            }
            usleep(10000);
        } while (microtime(true) < $deadline);
        $this->assertNotNull($waiting, $command->getOutput().$command->getErrorOutput());
        file_put_contents($gate.'.wait', json_encode(['process' => $waiting, 'time' => microtime(true)], JSON_THROW_ON_ERROR));
    }

    /** @return array<string, mixed> */
    private function finish(Process $process, string $gate, int $exit): array
    {
        $this->assertSame($exit, $process->wait(), $process->getOutput().$process->getErrorOutput());
        $result = json_decode(file_get_contents($gate.'.done'), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame($exit, $result['exit']);

        return $result;
    }
}
