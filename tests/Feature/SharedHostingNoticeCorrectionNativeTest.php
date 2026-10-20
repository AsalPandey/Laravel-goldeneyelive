<?php

namespace Tests\Feature;

use App\Models\Notice;
use App\Services\CourseMutation;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingNoticeCorrectionNativeTest extends TestCase
{
    private SharedHostingConnectionProfile $profile;

    private CourseMutation $mutation;

    /** @var list<array{Process, string}> */
    private array $peers = [];

    /** @var array<string, mixed> */
    private array $evidence = [];

    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires isolated native MariaDB Notice correction qualification.');
        }
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        config(['goldeneye.phase_iv_notices' => false, 'goldeneye.release_containment' => true]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $this->profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $this->mutation = new CourseMutation($this->profile);
        $this->app->instance(CourseMutation::class, $this->mutation);
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        if (isset($this->profile)) {
            $this->evidence['final_notices'] = DB::table('notices')->orderBy('id')->get()->toArray();
            $this->evidence['documents'] = DB::table('cms_content_documents')->orderBy('id')->get()->toArray();
            $this->evidence['receipts'] = DB::table('cms_mutations')->orderBy('scope')->orderBy('id')->get()->toArray();
            $directory = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
            if (is_string($directory) && $directory !== '') {
                if (! is_dir($directory)) {
                    mkdir($directory, 0777, true);
                }
                file_put_contents($directory.'/'.preg_replace('/[^a-zA-Z0-9_-]/', '_', $this->nameWithDataSet()).'.json', json_encode($this->evidence, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
            }
        }
        foreach ($this->peers as [$peer, $input]) {
            if ($peer->isRunning()) {
                $peer->stop(1);
            }
            foreach (['', '.started'] as $suffix) {
                if (is_file($input.$suffix)) {
                    unlink($input.$suffix);
                }
            }
        }
        DB::purge();
        parent::tearDown();
    }

    private function open(): PDO
    {
        $boundary = NativeMutationBoundary::enter();
        try {
            return $this->profile->open();
        } finally {
            NativeMutationBoundary::leave($boundary);
        }
    }

    /** @param array<string, mixed> $command */
    private function start(array $command): Process
    {
        $input = tempnam(sys_get_temp_dir(), 'ge-notice-correction-peer-');
        $command['receipt'] ??= (string) Str::uuid();
        file_put_contents($input, json_encode($command, JSON_THROW_ON_ERROR));
        $this->evidence['commands'][] = $command;
        $peer = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', base_path('tests/phase_iv_notice_correction_peer.php'), $input], base_path());
        $peer->setTimeout(30);
        $peer->start();
        $this->peers[] = [$peer, $input];
        $deadline = microtime(true) + 10;
        while (! is_file($input.'.started') && $peer->isRunning() && microtime(true) < $deadline) {
            usleep(10000);
        }
        $this->assertFileExists($input.'.started', $peer->getErrorOutput());
        $this->evidence['worker_started'][] = json_decode(file_get_contents($input.'.started'), true, flags: JSON_THROW_ON_ERROR);

        return $peer;
    }

    private function observeWait(PDO $observer, string $sql): void
    {
        $deadline = microtime(true) + 10;
        do {
            $rows = array_values(array_filter($observer->query('SHOW FULL PROCESSLIST')->fetchAll(PDO::FETCH_ASSOC), static fn (array $row): bool => str_contains((string) $row['Info'], $sql)));
            if ($rows !== []) {
                break;
            }
            usleep(10000);
        } while (microtime(true) < $deadline);
        $this->evidence['waiting_sessions'][] = $rows;
        $this->assertCount(1, $rows, 'Observe the actual competing SQL before releasing the lock.');
    }

    /** @return array<string, mixed> */
    private function finish(Process $peer): array
    {
        $this->assertSame(0, $peer->wait(), $peer->getErrorOutput());
        $result = json_decode($peer->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        $this->evidence['workers'][] = $result;
        $this->assertSame('Committed', $result['result']['state']);

        return $result;
    }

    /** @return iterable<string, array{string, string, bool}> */
    public static function overlappingSchedules(): iterable
    {
        yield 'bar expires while blocked' => ['expires', 'bar', false];
        yield 'standard expires behind popup' => ['expires', 'standard', false];
        yield 'bar starts while blocked' => ['starts', 'bar', true];
        yield 'standard starts behind popup' => ['starts', 'standard', true];
        yield 'bar remains eligible' => ['eligible', 'bar', true];
        yield 'bar remains future' => ['future', 'bar', false];
    }

    #[DataProvider('overlappingSchedules')]
    public function test_effective_publication_follows_schedule_after_real_gate_wait(string $schedule, string $surface, bool $displaces): void
    {
        $live = $this->mutation->saveNotice((string) Str::uuid(), 'correction', null, ['title' => 'Current live announcement', 'display_type' => $surface === 'bar' ? 'bar' : 'popup']);
        $pdo = $this->open();
        $context = CourseCallerContext::enroll($pdo, $this->profile);
        $context->begin();
        try {
            $context->saveNotice($this->mutation, (string) Str::uuid(), 'correction', $live['id'], ['subtitle' => 'Competing routine edit']);
            $expectedLive = $pdo->query('SELECT * FROM notices WHERE id='.(int) $live['id'])->fetch(PDO::FETCH_ASSOC);
            $this->evidence['caller_session'] = $pdo->query('SELECT CONNECTION_ID()')->fetchColumn();
            $boundary = time() + 3;
            $attributes = ['title' => 'Contending scheduled announcement', 'display_type' => $surface];
            if ($schedule === 'expires' || $schedule === 'eligible') {
                $attributes['expires_at'] = gmdate('Y-m-d H:i:s', $boundary + ($schedule === 'eligible' ? 60 : 0));
            } else {
                $attributes['starts_at'] = gmdate('Y-m-d H:i:s', $boundary + ($schedule === 'future' ? 60 : 0));
            }
            $receiptId = (string) Str::uuid();
            $peer = $this->start(['id' => null, 'receipt' => $receiptId, 'attributes' => $attributes]);
            $this->observeWait($pdo, 'ON DUPLICATE KEY UPDATE');
            $this->assertLessThanOrEqual($boundary, time(), 'The peer must reach the gate before the schedule boundary.');
            $deadline = microtime(true) + 8;
            while (time() <= $boundary && microtime(true) < $deadline) {
                usleep(10000);
            }
            $this->assertGreaterThan($boundary, time());
            $this->evidence['schedule_boundary'] = gmdate('Y-m-d H:i:s', $boundary);
            $this->evidence['gate_released_at'] = gmdate('Y-m-d H:i:s');
            $context->commit();
        } finally {
            if ($pdo->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $result = $this->finish($peer)['result'];
        $currentLive = (array) DB::table('notices')->where('id', $live['id'])->sole();
        $this->evidence['eligible_after_disposition'] = Notice::currentlyEligible()->orderBy('id')->get()->toArray();
        config(['goldeneye.phase_iv_notices' => true]);
        $public = $this->get('/')->assertOk();
        $this->evidence['public_bar_visible'] = str_contains($public->getContent(), 'id="siteNoticeStrip"');
        $this->evidence['public_live_content'] = str_contains($public->getContent(), 'Current live announcement');
        $this->assertSame($displaces ? 'inactive' : 'active', $currentLive['status']);
        if (! $displaces) {
            $this->assertSame($expectedLive, $currentLive, 'An ineligible target must not revise the live peer or its document head.');
        }
        $receipt = DB::table('cms_mutations')->where('scope', 'notice/v1')->where('id', $receiptId)->sole();
        $target = (array) DB::table('notices')->where('id', $result['id'])->sole();
        $this->assertLessThan($this->evidence['gate_released_at'], $target['updated_at']);
        $this->assertSame($target['created_at'], $target['updated_at']);
        $this->assertSame($target['updated_at'], $receipt->completed_at);
        $this->assertSame($target['updated_at'], $result['attributes']['updated_at']);
        $this->assertSame(1, $receipt->cache_pending);
        $public->assertSee($displaces ? 'Contending scheduled announcement' : 'Current live announcement');
        $this->assertTrue(Notice::currentlyEligible()->whereKey($displaces ? $result['id'] : $live['id'])->exists());
    }

    /** @return iterable<string, array{?string, ?string, ?string, ?string, bool}> */
    public static function exactBoundaries(): iterable
    {
        $before = '2030-01-01 00:00:00';
        $decision = '2030-01-01 00:01:00';
        yield 'target already expired' => [null, '2029-12-31 23:59:59', null, null, false];
        yield 'target expired since metadata' => [null, '2030-01-01 00:00:30', null, null, false];
        yield 'target expiry equality' => [null, $decision, null, null, true];
        yield 'target expiry later' => [null, '2030-01-01 00:01:01', null, null, true];
        yield 'target still future' => ['2030-01-01 00:01:01', null, null, null, false];
        yield 'target start equality' => [$decision, null, null, null, true];
        yield 'target started since metadata' => ['2030-01-01 00:00:30', null, null, null, true];
        yield 'target previously started' => [$before, null, null, null, true];
        yield 'peer expired since metadata' => [null, null, null, '2030-01-01 00:00:30', false];
        yield 'peer started since metadata' => [null, null, '2030-01-01 00:00:30', null, true];
    }

    #[DataProvider('exactBoundaries')]
    public function test_target_and_peer_share_decision_time_without_rewriting_mutation_metadata(?string $starts, ?string $expires, ?string $peerStarts, ?string $peerExpires, bool $displaces): void
    {
        $live = Notice::factory()->create(['title' => 'Boundary peer', 'status' => 'active', 'display_type' => 'bar', 'starts_at' => $peerStarts, 'expires_at' => $peerExpires]);
        $before = (array) DB::table('notices')->where('id', $live->id)->sole();
        $receiptId = (string) Str::uuid();
        $peer = $this->start(['id' => null, 'receipt' => $receiptId, 'attributes' => ['title' => 'Boundary target', 'display_type' => 'bar', 'starts_at' => $starts, 'expires_at' => $expires], 'clock' => ['metadata' => '2030-01-01 00:00:00', 'publication' => '2030-01-01 00:01:00']]);
        $result = $this->finish($peer)['result'];
        $after = (array) DB::table('notices')->where('id', $live->id)->sole();
        $this->assertSame($displaces ? 'inactive' : 'active', $after['status']);
        if (! $displaces) {
            $this->assertSame($before, $after);
        }
        $receipt = (array) DB::table('cms_mutations')->where('scope', 'notice/v1')->where('id', $receiptId)->sole();
        $this->assertSame('2030-01-01 00:00:00', $receipt['completed_at']);
        $this->assertSame('2030-01-01 00:00:00', $result['attributes']['created_at']);
        $this->assertSame('2030-01-01 00:00:00', $result['attributes']['updated_at']);
        $this->assertSame($result['document_id'], DB::table('notices')->where('id', $result['id'])->value('current_document_id'));
        $metadata = DB::table('cms_mutations')->where('scope', 'notice/publication/v1')->sole();
        $this->assertSame(0, $metadata->cache_pending);
        if ($displaces) {
            $this->assertSame('2030-01-01 00:00:00', $after['updated_at']);
            $this->assertSame((int) $before['content_revision'] + 1, $after['content_revision']);
        }
    }

    public function test_expiry_crossed_during_target_row_wait_also_preserves_live_peer(): void
    {
        $live = $this->mutation->saveNotice((string) Str::uuid(), 'correction', null, ['title' => 'Live row-wait peer', 'display_type' => 'bar']);
        $target = Notice::factory()->create(['status' => 'inactive', 'display_type' => 'bar']);
        $before = (array) DB::table('notices')->where('id', $live['id'])->sole();
        $pdo = $this->open();
        $pdo->beginTransaction();
        try {
            $pdo->query('SELECT id FROM notices WHERE id='.(int) $target->id.' FOR UPDATE')->fetchAll();
            $boundary = time() + 3;
            $peer = $this->start(['id' => $target->id, 'attributes' => ['status' => 'active', 'expires_at' => gmdate('Y-m-d H:i:s', $boundary)]]);
            $this->observeWait($pdo, 'SELECT * FROM notices WHERE id=');
            while (time() <= $boundary) {
                usleep(10000);
            }
            $pdo->commit();
        } finally {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
        $this->finish($peer);
        $this->assertSame($before, (array) DB::table('notices')->where('id', $live['id'])->sole());
    }
}
