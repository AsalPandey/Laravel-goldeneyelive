<?php

namespace Tests\Feature;

use App\Support\QueueConsumptionCoverage;
use App\Support\QueueWorkerSafety;
use Illuminate\Console\Scheduling\Event;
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
class QueueConsumptionCoverageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'queue.default' => 'subject', 'queue.worker_strategy' => 'cron',
            'queue.connections.primary' => [...config('queue.connections.database'), 'queue' => 'emails'],
            'queue.connections.alias' => [...config('queue.connections.database'), 'queue' => 'emails'],
            'queue.connections.subject' => ['driver' => 'failover', 'connections' => ['primary', 'alias']],
        ]);
        $this->capability(true);
    }

    #[DataProvider('supportedConnections')]
    public function test_null_dispatch_and_explicit_scheduler_queue_agree(string $connection): void
    {
        config(['queue.default' => $connection]);
        $coverage = app(QueueConsumptionCoverage::class)->classify($connection);
        $this->assertSame('proven', $coverage['status']);
        $id = app('queue')->connection($connection)->pushRaw('{}');
        $this->assertSame('emails', DB::table('jobs')->find($id)->queue);
        $event = $this->event();
        $this->assertTrue($event->filtersPass($this->app));
        $this->assertStringContainsString('--queue=', $event->command);
        $this->assertStringContainsString('emails', $event->command);
        $this->assertStringContainsString($connection, $event->command);
        $this->assertTrue($event->filtersPass($this->app));
        $this->assertSame('* * * * *', $event->expression);
        $this->assertTrue($event->withoutOverlapping);
        $this->assertSame(10, $event->expiresAt);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        foreach (['Queue timeout capability', 'Queue processing', 'Scheduler readiness'] as $check) {
            $this->assertMatchesRegularExpression('/PASS\s+\| '.preg_quote($check, '/').'/', $output);
        }
    }

    /** @return list<array{string}> */
    public static function supportedConnections(): array
    {
        return [['primary'], ['alias'], ['subject']];
    }

    #[DataProvider('incompatibleSelections')]
    public function test_timeout_qualification_does_not_certify_incomplete_coverage(string $key, mixed $value): void
    {
        config([$key => $value]);
        $this->assertSame('qualified', app(QueueWorkerSafety::class)->classify('subject', 60)['status']);
        $this->assertNotSame('proven', app(QueueConsumptionCoverage::class)->classify('subject')['status']);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        $this->assertMatchesRegularExpression('/PASS\s+\| Queue timeout capability/', $output);
        foreach (['Queue processing', 'Scheduler readiness'] as $check) {
            $this->assertMatchesRegularExpression('/FAIL\s+\| '.preg_quote($check, '/').'/', $output);
        }
        $this->assertStringContainsString('informational only', $output);
        $this->expectException(RuntimeException::class);
        $this->event()->filtersPass($this->app);
    }

    /** @return list<array{string, mixed}> */
    public static function incompatibleSelections(): array
    {
        return [
            ['queue.connections.alias.queue', 'default'],
            ['queue.connections.alias.table', 'other_jobs'],
            ['queue.connections.alias.connection', 'sqlite'],
            ['queue.connections.alias.queue', null],
            ['queue.connections.alias.queue', 'emails,default'],
            ['queue.connections.alias.queue', ''],
            ['queue.connections.alias.queue', ['emails']],
        ];
    }

    public function test_missing_leaf_queue_is_refused_instead_of_inventing_connector_default(): void
    {
        $configuration = config('queue.connections.primary');
        unset($configuration['queue']);
        config(['queue.connections.primary' => $configuration, 'queue.default' => 'primary']);
        $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('primary')['status']);
        $this->expectException(\ErrorException::class);
        app('queue')->connection('primary')->pushRaw('{}');
    }

    public function test_configured_framework_default_and_explicit_override_have_distinct_scope(): void
    {
        config(['queue.default' => 'primary', 'queue.connections.primary.queue' => 'default']);
        $queue = app('queue')->connection('primary');
        $default = $queue->pushRaw('{}');
        $override = $queue->pushRaw('{}', 'priority');
        $this->assertSame('default', DB::table('jobs')->find($default)->queue);
        $this->assertSame('priority', DB::table('jobs')->find($override)->queue);
        $coverage = app(QueueConsumptionCoverage::class)->classify('primary');
        $this->assertSame('default', $coverage['store']['queue']);
        $this->assertStringContainsString('overrides require separate consumers', $coverage['detail']);
    }

    public function test_configuration_drift_after_filter_refuses_before_launch(): void
    {
        $event = $this->event();
        $event->filtersPass($this->app);
        config(['queue.connections.primary.table' => 'other_jobs', 'queue.connections.alias.table' => 'other_jobs']);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('selection changed');
        $event->run($this->app);
    }

    public function test_pcntl_absence_does_not_invalidate_queue_proof_but_refuses_processing(): void
    {
        $this->capability(false);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        $this->assertMatchesRegularExpression('/PASS\s+\| Queue consumption coverage/', $output);
        $this->assertMatchesRegularExpression('/FAIL\s+\| Queue processing/', $output);
        $this->assertMatchesRegularExpression('/FAIL\s+\| Scheduler readiness/', $output);
    }

    public function test_pending_count_is_scoped_to_proven_queue_and_cannot_override_missing_worker(): void
    {
        app('queue')->connection('subject')->pushRaw('{}', 'priority');
        config(['queue.worker_strategy' => 'persistent']);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        $this->assertStringContainsString('0 in the proven store/queue; informational only', $output);
        $this->assertMatchesRegularExpression('/FAIL\s+\| Queue processing/', $output);
    }

    public function test_stock_cycles_malformed_and_forwarded_queues_fail_closed(): void
    {
        $service = app(QueueConsumptionCoverage::class);
        $this->assertSame('unsupported', $service->classify('failover')['status']);
        config(['queue.connections.subject.connections' => ['subject']]);
        $this->assertSame('unsupported', $service->classify('subject')['status']);
        config(['queue.connections.subject.connections' => ['primary' => 'alias']]);
        $this->assertSame('unsupported', $service->classify('subject')['status']);
        app('queue.routes')->forward('emails', 'forwarded');
        $this->assertSame('unsupported', $service->classify('primary')['status']);
    }

    public function test_connection_options_and_control_characters_cannot_become_worker_arguments(): void
    {
        foreach (['', '--once', "primary\n"] as $connection) {
            $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify($connection)['status']);
        }
    }

    public function test_valid_selection_changed_before_filter_is_recompiled_for_current_dispatch(): void
    {
        $event = $this->event();
        config(['queue.connections.primary.queue' => 'priority', 'queue.connections.alias.queue' => 'priority']);
        $this->assertTrue($event->filtersPass($this->app));
        $this->assertStringContainsString('priority', $event->command);
        $this->assertStringNotContainsString('emails', $event->command);
    }

    public function test_unavailable_selected_store_does_not_certify_processing(): void
    {
        config(['queue.default' => 'primary', 'queue.connections.primary.table' => 'missing_jobs']);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        $this->assertMatchesRegularExpression('/PASS\s+\| Queue consumption coverage/', $output);
        $this->assertMatchesRegularExpression('/FAIL\s+\| Queue processing/', $output);
        $this->assertMatchesRegularExpression('/FAIL\s+\| Scheduler readiness/', $output);
    }

    private function event(): Event
    {
        return collect(app(Schedule::class)->events())->first(fn ($event): bool => str_contains((string) $event->command, 'queue:work'));
    }

    private function capability(bool $capable): void
    {
        $safety = Mockery::mock(QueueWorkerSafety::class)->makePartial();
        $safety->shouldReceive('supportsTimeouts')->andReturn($capable);
        $this->app->instance(QueueWorkerSafety::class, $safety);
    }
}
