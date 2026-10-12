<?php

namespace Tests\Feature;

use App\Support\QueueWorkerSafety;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresEnvironmentVariable;
use RuntimeException;
use Tests\TestCase;

class QueueFailoverSafetyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'queue.connections.database_alias' => config('queue.connections.database'),
            'queue.connections.sync_alias' => ['driver' => 'sync'],
            'queue.connections.qualified_failover' => ['driver' => 'failover', 'connections' => ['database', 'database_alias']],
            'queue.connections.nested' => ['driver' => 'failover', 'connections' => ['qualified_failover', 'database']],
        ]);
    }

    #[DataProvider('qualifiedConnections')]
    public function test_real_connection_graph_is_qualified_only_with_capability(string $connection): void
    {
        $safety = $this->capability(true);
        $result = $safety->classify($connection, 60);
        $this->assertSame('qualified', $result['status']);
        $this->assertStringContainsString(':database', implode(',', $result['transports']));
        $safety->assertCanWork($connection, 60);

        $this->assertSame('unsafe', $this->capability(false)->classify($connection, 60)['status']);
    }

    /** @return array<string, array{string}> */
    public static function qualifiedConnections(): array
    {
        return ['direct' => ['database'], 'alias' => ['database_alias'], 'failover' => ['qualified_failover'], 'nested diamond' => ['nested']];
    }

    #[DataProvider('unsupportedGraphs')]
    public function test_unqualified_configuration_fails_closed(array $configuration, string $diagnostic): void
    {
        config(['queue.connections.subject' => $configuration]);
        $safety = $this->capability(true);
        $result = $safety->classify('subject', 60);
        $this->assertSame('unsupported', $result['status']);
        $this->assertStringContainsString($diagnostic, $result['detail']);
        $this->expectException(RuntimeException::class);
        $safety->assertCanWork('subject', 60);
    }

    /** @return array<string, array{array<string, mixed>, string}> */
    public static function unsupportedGraphs(): array
    {
        return [
            'unknown driver' => [['driver' => 'unqualified'], 'unsupported transport'],
            'missing driver' => [[], 'missing or malformed'],
            'database then sync' => [['driver' => 'failover', 'connections' => ['database', 'sync']], 'mixed or composite sync'],
            'sync then database' => [['driver' => 'failover', 'connections' => ['sync', 'database']], 'mixed or composite sync'],
            'deferred fallback' => [['driver' => 'failover', 'connections' => ['database', 'deferred']], 'unsupported transport deferred'],
            'unknown primary' => [['driver' => 'failover', 'connections' => ['not_configured', 'database']], 'missing or malformed'],
            'empty children' => [['driver' => 'failover', 'connections' => []], 'nonempty ordered list'],
            'string children' => [['driver' => 'failover', 'connections' => 'database'], 'nonempty ordered list'],
            'associative children' => [['driver' => 'failover', 'connections' => ['primary' => 'database']], 'nonempty ordered list'],
            'integer child' => [['driver' => 'failover', 'connections' => ['database', 1]], 'malformed failover child'],
            'empty child' => [['driver' => 'failover', 'connections' => ['database', '']], 'malformed failover child'],
            'self cycle' => [['driver' => 'failover', 'connections' => ['subject']], 'cyclic failover'],
        ];
    }

    public function test_indirect_cycle_is_refused_and_unknown_child_is_not_certified(): void
    {
        config([
            'queue.connections.a' => ['driver' => 'failover', 'connections' => ['database', 'b']],
            'queue.connections.b' => ['driver' => 'failover', 'connections' => ['a']],
            'queue.connections.unknown' => ['driver' => 'unknown'],
            'queue.connections.bad_primary' => ['driver' => 'failover', 'connections' => ['unknown', 'database']],
        ]);
        $safety = $this->capability(true);
        $this->assertSame('unsupported', $safety->classify('a', 60)['status']);
        $this->assertStringContainsString('a -> b -> a', $safety->classify('a', 60)['detail']);
        $this->assertSame('unsupported', $safety->classify('bad_primary', 60)['status']);
    }

    public function test_every_database_child_retry_contract_is_checked(): void
    {
        $safety = $this->capability(true);
        foreach ([60, 0, -1, '90garbage', null] as $retryAfter) {
            config(['queue.connections.database_alias.retry_after' => $retryAfter]);
            $result = $safety->classify('qualified_failover', 60);
            $this->assertSame('unsafe', $result['status']);
            $this->assertStringContainsString('database_alias: timeout', $result['detail']);
        }
    }

    public function test_valid_retry_after_from_an_environment_string_remains_qualified(): void
    {
        config(['queue.connections.database_alias.retry_after' => '90']);
        $this->assertSame('qualified', $this->capability(true)->classify('qualified_failover', 60)['status']);
    }

    #[DataProvider('refusedCommands')]
    public function test_failover_command_refuses_before_any_reservation(string $command, array $options): void
    {
        $this->capability(false);
        $id = DB::table('jobs')->insertGetId([
            'queue' => 'default', 'payload' => '{}', 'attempts' => 0,
            'reserved_at' => null, 'available_at' => time(), 'created_at' => time(),
        ]);

        try {
            Artisan::call($command, $options);
            $this->fail('Failover worker bypassed safety.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Worker refused', $exception->getMessage());
        }

        $job = DB::table('jobs')->find($id);
        $this->assertNotNull($job);
        $this->assertSame(0, $job->attempts);
        $this->assertNull($job->reserved_at);
        $this->assertDatabaseCount('failed_jobs', 0);
    }

    /** @return array<string, array{string, array<string, mixed>}> */
    public static function refusedCommands(): array
    {
        return [
            'stock failover' => ['queue:work', ['connection' => 'failover', '--stop-when-empty' => true]],
            'all database' => ['queue:work', ['connection' => 'qualified_failover', '--stop-when-empty' => true]],
            'once' => ['queue:work', ['connection' => 'failover', '--once' => true]],
            'listen' => ['queue:listen', ['connection' => 'failover']],
        ];
    }

    public function test_failover_once_and_listen_are_refused_with_capability(): void
    {
        $safety = $this->capability(true);
        $result = $safety->classify('qualified_failover', 60, true);
        $this->assertSame('unsafe', $result['status']);
        $this->assertStringContainsString('do not enforce', $result['detail']);
    }

    #[DataProvider('readinessCases')]
    public function test_readiness_only_passes_explicit_positive_proof(string $connection, bool $capable, string $expectedStatus, string $diagnostic): void
    {
        config(['queue.default' => $connection, 'queue.worker_strategy' => 'cron', 'queue.connections.unknown' => ['driver' => 'unknown']]);
        $this->capability($capable);
        $exit = Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        $this->assertMatchesRegularExpression('/'.$expectedStatus.'\s+\| Queue timeout capability/', $output);
        $this->assertStringContainsString($diagnostic, $output);
        if ($expectedStatus === 'FAIL') {
            $this->assertSame(1, $exit);
            $this->assertStringNotContainsString('PASS | Queue timeout capability', $output);
            $this->assertStringContainsString('no qualified active queue processing strategy', $output);
        }
    }

    /** @return array<string, array{string, bool, string, string}> */
    public static function readinessCases(): array
    {
        return [
            'direct absent' => ['database', false, 'FAIL', 'requires PCNTL'],
            'direct present' => ['database', true, 'PASS', 'qualified;'],
            'alias present' => ['database_alias', true, 'PASS', 'database_alias:database'],
            'failover absent' => ['failover', false, 'FAIL', 'requires PCNTL'],
            'failover unsupported present' => ['failover', true, 'FAIL', 'unsupported transport deferred'],
            'qualified failover' => ['qualified_failover', true, 'PASS', 'database_alias:database'],
            'unknown' => ['unknown', true, 'FAIL', 'unsupported transport unknown'],
            'sync' => ['sync', false, 'WARN', 'native daemon timeout enforcement is not applicable'],
            'sync alias' => ['sync_alias', false, 'WARN', 'Synchronous dispatch'],
        ];
    }

    #[DataProvider('scheduledConnections')]
    #[RequiresEnvironmentVariable('QUEUE_QUALIFICATION_DATABASE')]
    public function test_cron_uses_effective_transport_safety_and_keeps_overlap_lock(string $connection): void
    {
        config(['queue.default' => $connection, 'queue.worker_strategy' => 'cron']);
        $this->capability(true);
        $event = collect(app(Schedule::class)->events())->first(fn ($event): bool => str_contains((string) $event->command, 'queue:work'));
        $this->assertNotNull($event);
        $this->assertTrue($event->filtersPass($this->app));
        $this->assertTrue($event->withoutOverlapping);
        $this->assertSame(10, $event->expiresAt);
        $this->capability(false);
        try {
            $event->filtersPass($this->app);
            $this->fail('Unsafe cron drain was silently admitted.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('requires PCNTL', $exception->getMessage());
        }

        $this->expectException(RuntimeException::class);
        $event->run($this->app);
    }

    /** @return array<string, array{string}> */
    public static function scheduledConnections(): array
    {
        return ['database' => ['database'], 'alias' => ['database_alias'], 'failover' => ['qualified_failover']];
    }

    public function test_sync_dispatch_and_scheduler_are_unaffected_without_pcntl(): void
    {
        config(['queue.default' => 'sync_alias', 'queue.worker_strategy' => 'cron']);
        $safety = $this->capability(false);
        $safety->assertCanWork('sync_alias', 0, true);
        $this->assertSame('synchronous', $safety->classify('sync_alias', 0, true)['status']);
        app('queue')->connection('sync_alias')->push(static function (): void {
            cache()->put('g10-sync-executed', true);
        });
        $this->assertTrue(cache()->get('g10-sync-executed'));
        $event = collect(app(Schedule::class)->events())->first(fn ($event): bool => str_contains((string) $event->command, 'queue:work'));
        $this->assertFalse($event->filtersPass($this->app));
    }

    public function test_unsupported_cron_is_refused_and_persistent_mode_does_not_schedule_a_drain(): void
    {
        config(['queue.default' => 'qualified_failover', 'queue.worker_strategy' => 'persistent']);
        $this->capability(true);
        $event = collect(app(Schedule::class)->events())->first(fn ($event): bool => str_contains((string) $event->command, 'queue:work'));
        $this->assertFalse($event->filtersPass($this->app));
        config(['queue.default' => 'failover', 'queue.worker_strategy' => 'cron']);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('unsupported transport deferred');
        $event->filtersPass($this->app);
    }

    private function capability(bool $capable): QueueWorkerSafety
    {
        $safety = Mockery::mock(QueueWorkerSafety::class)->makePartial();
        $safety->shouldReceive('supportsTimeouts')->andReturn($capable);
        $this->app->instance(QueueWorkerSafety::class, $safety);

        return $safety;
    }
}
