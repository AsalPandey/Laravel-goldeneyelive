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

final class SharedHostingNoticePeerCorrectionNativeTest extends TestCase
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

    /** @return iterable<string, array{string, string}> */
    public static function peerSchedules(): iterable
    {
        yield 'target expires behind bar' => ['target-expires', 'bar'];
        yield 'standard expires behind popup' => ['target-expires', 'standard'];
        yield 'target remains eligible' => ['target-eligible', 'bar'];
        yield 'target start reached' => ['target-starts', 'bar'];
        yield 'target remains future' => ['target-future', 'bar'];
        yield 'peer expires' => ['peer-expires', 'bar'];
        yield 'peer start reached' => ['peer-starts', 'bar'];
        yield 'multiple peer windows' => ['mixed', 'bar'];
    }

    /** @param array<string, string|null> $attributes
     * @return array<string, mixed>
     */
    private function seedPeer(array $attributes): array
    {
        $notice = Notice::factory()->create($attributes + ['status' => 'active', 'display_type' => 'bar', 'starts_at' => null, 'expires_at' => null]);
        $result = $this->mutation->saveNotice((string) Str::uuid(), 'peer-correction', $notice->id, ['subtitle' => 'Authoritative peer']);

        return (array) DB::table('notices')->where('id', $result['id'])->sole();
    }

    private function observeSustainedPeerWait(PDO $observer, Process $worker): void
    {
        $this->observeWait($observer, 'FROM notices WHERE');
        $first = $this->evidence['waiting_sessions'][array_key_last($this->evidence['waiting_sessions'])];
        usleep(150000);
        $second = array_values(array_filter($observer->query('SHOW FULL PROCESSLIST')->fetchAll(PDO::FETCH_ASSOC), static fn (array $row): bool => str_contains((string) $row['Info'], 'FROM notices WHERE')));
        $this->evidence['sustained_waits'][] = ['first' => $first, 'second' => $second, 'utc' => gmdate('Y-m-d H:i:s')];
        $this->assertTrue($worker->isRunning());
        $this->assertCount(1, $second);
        $this->assertSame($first[0]['Id'], $second[0]['Id']);
    }

    /** @param array<string, mixed> $result */
    private function assertCoherentPublication(array $result, string $receiptId): void
    {
        $target = (array) DB::table('notices')->where('id', $result['id'])->sole();
        $document = DB::table('cms_content_documents')->where('id', $target['current_document_id'])->sole();
        $receipt = DB::table('cms_mutations')->where('scope', 'notice/v1')->where('id', $receiptId)->sole();
        $payload = json_decode($document->payload, true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame($result['document_id'], $target['current_document_id']);
        $this->assertSame(hash('sha256', $document->payload), $document->payload_hash);
        $this->assertSame($target['status'], $payload['status']);
        $this->assertSame($target['updated_at'], $result['attributes']['updated_at']);
        $this->assertSame($target['content_revision'], $document->revision);
        $this->assertSame($target['updated_at'], $receipt->completed_at);
        $this->assertSame('correction-peer', $receipt->actor);
        $this->assertSame('notice.save', $receipt->action);
        $this->assertSame(1, $receipt->cache_pending);
        $this->assertSame($result['id'], json_decode($receipt->result, true, flags: JSON_THROW_ON_ERROR)['id']);
        $gate = DB::table('cms_mutations')->where('scope', 'notice/publication/v1')->sole();
        $this->assertSame(0, $gate->cache_pending);
    }

    #[DataProvider('peerSchedules')]
    public function test_publication_uses_current_schedules_after_every_real_peer_wait(string $mode, string $surface): void
    {
        $boundary = time() + 4;
        $peerAttributes = ['title' => 'Existing peer announcement', 'display_type' => $surface === 'bar' ? 'bar' : 'popup'];
        if (in_array($mode, ['peer-expires', 'mixed'], true)) {
            $peerAttributes['expires_at'] = gmdate('Y-m-d H:i:s', $boundary);
        }
        if ($mode === 'peer-starts') {
            $peerAttributes['starts_at'] = gmdate('Y-m-d H:i:s', $boundary);
        }
        $before = $this->seedPeer($peerAttributes);
        $others = [];
        if ($mode === 'mixed') {
            $others[] = $this->seedPeer(['title' => 'Future peer', 'starts_at' => gmdate('Y-m-d H:i:s', $boundary + 60)]);
            $others[] = $this->seedPeer(['title' => 'Newly started peer', 'starts_at' => gmdate('Y-m-d H:i:s', $boundary)]);
        }
        $pdo = $this->open();
        $caller = CourseCallerContext::enroll($pdo, $this->profile);
        $caller->begin();
        $receiptId = (string) Str::uuid();
        try {
            $pdo->query('SELECT id FROM notices WHERE id='.(int) $before['id'].' FOR UPDATE')->fetchAll();
            $this->evidence['holder_session'] = $pdo->query('SELECT CONNECTION_ID()')->fetchColumn();
            $attributes = ['title' => 'New target announcement', 'display_type' => $surface];
            if ($mode === 'target-expires') {
                $attributes['expires_at'] = gmdate('Y-m-d H:i:s', $boundary);
            } elseif ($mode === 'target-starts') {
                $attributes['starts_at'] = gmdate('Y-m-d H:i:s', $boundary);
            } elseif ($mode === 'target-future') {
                $attributes['starts_at'] = gmdate('Y-m-d H:i:s', $boundary + 60);
            } else {
                $attributes['expires_at'] = gmdate('Y-m-d H:i:s', $boundary + 60);
            }
            $worker = $this->start(['id' => null, 'receipt' => $receiptId, 'attributes' => $attributes]);
            $this->observeSustainedPeerWait($pdo, $worker);
            $this->assertLessThan($boundary, time(), 'Observe the row wait before crossing the schedule boundary.');
            while (time() <= $boundary) {
                usleep(10000);
            }
            $this->evidence['schedule_boundary'] = gmdate('Y-m-d H:i:s', $boundary);
            $this->evidence['peer_released_at'] = gmdate('Y-m-d H:i:s');
            $caller->commit();
        } finally {
            if ($pdo->inTransaction()) {
                $caller->rollBack();
            }
            $caller->releaseAfterDisposition();
        }
        $result = $this->finish($worker)['result'];
        $this->assertCoherentPublication($result, $receiptId);
        $displaces = ! in_array($mode, ['target-expires', 'target-future', 'peer-expires', 'mixed'], true);
        $after = (array) DB::table('notices')->where('id', $before['id'])->sole();
        $this->evidence['peer_before'] = $before;
        $this->assertSame($displaces ? 'inactive' : 'active', $after['status']);
        if (! $displaces) {
            $this->assertSame($before, $after, 'Excluded peers must retain their exact row, revision and document head.');
        } else {
            $this->assertSame((int) $before['content_revision'] + 1, $after['content_revision']);
            $this->assertNotSame($before['current_document_id'], $after['current_document_id']);
        }
        foreach ($others as $other) {
            $current = (array) DB::table('notices')->where('id', $other['id'])->sole();
            if ($other['title'] === 'Future peer') {
                $this->assertSame($other, $current);
            } else {
                $this->assertSame('inactive', $current['status']);
                $this->assertSame((int) $other['content_revision'] + 1, $current['content_revision']);
            }
        }
        $this->evidence['eligible'] = Notice::currentlyEligible()->orderBy('id')->get()->toArray();
        config(['goldeneye.phase_iv_notices' => true]);
        $public = $this->get('/')->assertOk();
        $this->evidence['public_strip'] = str_contains($public->getContent(), 'id="siteNoticeStrip"');
        $this->evidence['public_target'] = str_contains($public->getContent(), 'New target announcement');
        $this->evidence['public_peer'] = str_contains($public->getContent(), 'Existing peer announcement');
        $this->evidence['public_html_sha256'] = hash('sha256', $public->getContent());
        $public->assertSee(in_array($mode, ['target-expires', 'target-future'], true) ? 'Existing peer announcement' : 'New target announcement');
        $target = DB::table('notices')->where('id', $result['id'])->sole();
        $this->assertLessThan($this->evidence['peer_released_at'], $target->updated_at);
    }

    public function test_eligible_target_after_target_row_wait_still_publishes(): void
    {
        $live = $this->seedPeer(['title' => 'Existing eligible peer']);
        $target = Notice::factory()->create(['status' => 'inactive', 'display_type' => 'bar']);
        $pdo = $this->open();
        $pdo->beginTransaction();
        try {
            $pdo->query('SELECT id FROM notices WHERE id='.(int) $target->id.' FOR UPDATE')->fetchAll();
            $receipt = (string) Str::uuid();
            $worker = $this->start(['id' => $target->id, 'receipt' => $receipt, 'attributes' => ['status' => 'active', 'expires_at' => gmdate('Y-m-d H:i:s', time() + 60)]]);
            $this->observeWait($pdo, 'SELECT * FROM notices WHERE id=');
            usleep(200000);
            $pdo->commit();
        } finally {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
        $result = $this->finish($worker)['result'];
        $this->assertCoherentPublication($result, $receipt);
        $this->assertSame('inactive', DB::table('notices')->where('id', $live['id'])->value('status'));
        $this->assertTrue(Notice::currentlyEligible()->whereKey($target->id)->exists());
    }

    /** @return iterable<string, array{bool}> */
    public static function editModes(): iterable
    {
        yield 'activation opposite surface' => [false];
        yield 'ordinary same-surface edit' => [true];
    }

    #[DataProvider('editModes')]
    public function test_unrelated_locked_peer_does_not_expand_publication_lock_scope(bool $ordinaryEdit): void
    {
        $held = $this->seedPeer(['title' => 'Untouched locked peer', 'display_type' => $ordinaryEdit ? 'bar' : 'popup']);
        $target = $ordinaryEdit ? $this->seedPeer(['title' => 'Routine edit target']) : null;
        $pdo = $this->open();
        $pdo->beginTransaction();
        try {
            $pdo->query('SELECT id FROM notices WHERE id='.(int) $held['id'].' FOR UPDATE')->fetchAll();
            $worker = $this->start(['id' => $target['id'] ?? null, 'attributes' => $ordinaryEdit ? ['subtitle' => 'Routine edit'] : ['title' => 'Independent bar', 'display_type' => 'bar']]);
            $this->assertSame(0, $worker->wait(), $worker->getErrorOutput());
            $outcome = json_decode($worker->getOutput(), true, flags: JSON_THROW_ON_ERROR);
            $this->evidence['completed_while_unrelated_row_held'] = $outcome;
            $this->assertSame('Committed', $outcome['result']['state']);
            $this->assertSame($held, (array) DB::table('notices')->where('id', $held['id'])->sole());
        } finally {
            $pdo->rollBack();
        }
    }

    public function test_supported_competing_deactivation_commits_before_waiting_publisher_decides(): void
    {
        $live = $this->seedPeer(['title' => 'Competing status peer']);
        $pdo = $this->open();
        $caller = CourseCallerContext::enroll($pdo, $this->profile);
        $caller->begin();
        try {
            $caller->saveNotice($this->mutation, (string) Str::uuid(), 'peer-correction', $live['id'], ['status' => 'inactive']);
            $committed = $pdo->query('SELECT * FROM notices WHERE id='.(int) $live['id'])->fetch(PDO::FETCH_ASSOC);
            $worker = $this->start(['id' => null, 'attributes' => ['title' => 'After competing status', 'display_type' => 'bar']]);
            $this->observeWait($pdo, 'ON DUPLICATE KEY UPDATE');
            $caller->commit();
        } finally {
            if ($pdo->inTransaction()) {
                $caller->rollBack();
            }
            $caller->releaseAfterDisposition();
        }
        $this->finish($worker);
        $this->assertSame($committed, (array) DB::table('notices')->where('id', $live['id'])->sole());
    }
}
