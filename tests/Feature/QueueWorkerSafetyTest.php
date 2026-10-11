<?php

namespace Tests\Feature;

use App\Support\QueueWorkerSafety;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class QueueWorkerSafetyTest extends TestCase
{
    use RefreshDatabase;

    public function test_native_capability_requires_extension_and_all_worker_functions(): void
    {
        $this->assertSame(
            extension_loaded('pcntl') && function_exists('pcntl_async_signals')
                && function_exists('pcntl_signal') && function_exists('pcntl_alarm'),
            app(QueueWorkerSafety::class)->supportsTimeouts(),
        );
    }

    #[DataProvider('databaseWorkerCommands')]
    public function test_unsafe_worker_is_refused_before_reserving_a_job(string $command, array $options, string $diagnostic): void
    {
        config(['queue.default' => 'database', 'queue.connections.alias' => config('queue.connections.database')]);
        $this->mockCapability(false);
        $jobId = DB::table('jobs')->insertGetId([
            'queue' => 'default', 'payload' => '{}', 'attempts' => 0,
            'reserved_at' => null, 'available_at' => time(), 'created_at' => time(),
        ]);

        try {
            Artisan::call($command, $options);
            $this->fail('Unsafe worker was allowed to start.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString($diagnostic, $exception->getMessage());
        }

        $job = DB::table('jobs')->find($jobId);
        $this->assertNotNull($job);
        $this->assertSame(0, $job->attempts);
        $this->assertNull($job->reserved_at);
        $this->assertDatabaseCount('failed_jobs', 0);
    }

    /** @return array<string, array{string, array<string, mixed>, string}> */
    public static function databaseWorkerCommands(): array
    {
        return [
            'default' => ['queue:work', ['--stop-when-empty' => true], 'requires PCNTL'],
            'explicit alias' => ['queue:work', ['connection' => 'alias', '--stop-when-empty' => true], 'requires PCNTL'],
            'once' => ['queue:work', ['--once' => true], 'do not enforce'],
            'listen' => ['queue:listen', [], 'do not enforce'],
        ];
    }

    public function test_capable_worker_accepts_the_configured_sixty_ninety_contract(): void
    {
        $this->mockCapability(true)->assertCanWork('database', 60);
        $this->assertSame(90, config('queue.connections.database.retry_after'));
    }

    #[DataProvider('unsafeTimeouts')]
    public function test_unsafe_timeout_relationship_is_refused(int $timeout, int $retryAfter): void
    {
        config(['queue.connections.database.retry_after' => $retryAfter]);
        $safety = $this->mockCapability(true);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('strictly less than retry_after');
        $safety->assertCanWork('database', $timeout);
    }

    /** @return array<string, array{int, int}> */
    public static function unsafeTimeouts(): array
    {
        return ['disabled' => [0, 90], 'negative' => [-1, 90], 'equal' => [60, 60], 'longer' => [91, 90]];
    }

    public function test_sync_does_not_require_worker_capability(): void
    {
        $safety = $this->mockCapability(false);
        $safety->assertCanWork('sync', 0, true);
        $this->assertSame('sync', config('queue.default'));
    }

    public function test_once_remains_refused_even_when_pcntl_is_present(): void
    {
        $safety = $this->mockCapability(true);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('do not enforce');
        $safety->assertCanWork('database', 60, true);
    }

    public function test_scheduled_drain_keeps_overlap_lock_and_refuses_missing_capability(): void
    {
        config(['queue.default' => 'database', 'queue.worker_strategy' => 'cron']);
        $this->mockCapability(false);
        $event = collect(app(Schedule::class)->events())->first(fn ($event): bool => str_contains((string) $event->command, 'queue:work'));
        $this->assertNotNull($event);
        $this->assertStringContainsString('--timeout=60', $event->command);
        $this->assertTrue($event->withoutOverlapping);
        $this->assertSame(10, $event->expiresAt);
        try {
            $event->filtersPass($this->app);
            $this->fail('Unsafe scheduled worker passed its capability filter.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('requires PCNTL', $exception->getMessage());
        }
        try {
            $event->run($this->app);
            $this->fail('Unsafe scheduled worker was allowed to start.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('requires PCNTL', $exception->getMessage());
        }
        $this->assertFalse($event->mutex->exists($event));
    }

    public function test_readiness_reports_missing_capability_as_failure(): void
    {
        config(['queue.default' => 'database', 'queue.worker_strategy' => 'cron']);
        $this->mockCapability(false);
        $this->assertSame(1, Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]));
        $output = Artisan::output();
        $this->assertStringContainsString('Queue timeout capability', $output);
        $this->assertStringContainsString('requires PCNTL', $output);
    }

    private function mockCapability(bool $capable): QueueWorkerSafety
    {
        $safety = Mockery::mock(QueueWorkerSafety::class)->makePartial();
        $safety->shouldReceive('supportsTimeouts')->andReturn($capable);
        $this->app->instance(QueueWorkerSafety::class, $safety);

        return $safety;
    }
}
