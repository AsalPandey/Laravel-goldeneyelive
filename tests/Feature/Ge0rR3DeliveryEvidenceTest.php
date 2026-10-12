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

#[RequiresEnvironmentVariable('QUEUE_QUALIFICATION_DATABASE')]
class Ge0rR3DeliveryEvidenceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['queue.default' => 'database', 'queue.worker_strategy' => 'cron', 'mail.default' => 'array']);
        $safety = Mockery::mock(QueueWorkerSafety::class)->makePartial();
        $safety->shouldReceive('supportsTimeouts')->andReturnTrue();
        $this->app->instance(QueueWorkerSafety::class, $safety);
    }

    #[DataProvider('pendingStates')]
    public function test_pending_evidence_preserves_unknown_zero_and_positive_without_certifying_external_workers(?int $pending, string $strategy, string $processing): void
    {
        config(['queue.worker_strategy' => $strategy]);
        if ($pending === null) {
            config(['queue.connections.database.table' => 'unavailable_jobs']);
        } else {
            for ($index = 0; $index < $pending; $index++) {
                DB::table('jobs')->insert(['queue' => 'default', 'payload' => '{}', 'attempts' => 0, 'reserved_at' => null, 'available_at' => time(), 'created_at' => time()]);
            }
        }

        $exit = Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        $this->assertMatchesRegularExpression('/'.$processing.'\s+\| Queue processing/', $output);
        $this->assertMatchesRegularExpression('/'.$processing.'\s+\| Scheduler readiness/', $output);
        $this->assertMatchesRegularExpression('/'.($pending === null ? 'WARN' : 'PASS').'\s+\| Pending jobs/', $output);
        $this->assertStringContainsString($pending === null ? 'no generalized fallback count' : $pending.' in the proven store/queue', $output);
        $this->assertMatchesRegularExpression('/WARN\s+\| Mail delivery/', $output);
        if ($processing === 'FAIL') {
            $this->assertSame(1, $exit);
        }
    }

    /** @return list<array{?int, string, string}> */
    public static function pendingStates(): array
    {
        return [[null, 'cron', 'FAIL'], [0, 'cron', 'PASS'], [2, 'cron', 'PASS'], [0, 'persistent', 'FAIL'], [2, 'persistent', 'FAIL']];
    }

    public function test_unavailable_failed_table_is_reported_separately_from_processing(): void
    {
        config(['queue.failed.table' => 'unavailable_failed_jobs']);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        $this->assertMatchesRegularExpression('/PASS\s+\| Queue processing/', $output);
        $this->assertMatchesRegularExpression('/WARN\s+\| Failed jobs/', $output);
        $this->assertStringContainsString('failed-job table unavailable', $output);
    }

    public function test_readiness_evidence_cannot_admit_scheduler_after_configuration_drift(): void
    {
        config([
            'queue.default' => 'subject',
            'queue.connections.alias' => config('queue.connections.database'),
            'queue.connections.subject' => ['driver' => 'failover', 'connections' => ['database', 'alias']],
        ]);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $this->assertMatchesRegularExpression('/PASS\s+\| Queue processing/', Artisan::output());
        $event = collect(app(Schedule::class)->events())->first(fn ($event): bool => str_contains((string) $event->command, 'queue:work'));
        $quote = PHP_OS_FAMILY === 'Windows' ? '"' : "'";
        $this->assertStringContainsString("queue:work {$quote}subject{$quote} --queue={$quote}default{$quote} --stop-when-empty --tries=3 --timeout=60", $event->command);
        config(['queue.connections.alias.queue' => 'incompatible']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Cron worker refused');
        $event->filtersPass($this->app);
    }
}
