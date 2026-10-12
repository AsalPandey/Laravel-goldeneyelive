<?php

namespace Tests\Feature;

use App\Support\QueueConsumptionCoverage;
use App\Support\QueueWorkerSafety;
use Mockery;
use PHPUnit\Framework\Attributes\RequiresEnvironmentVariable;
use Tests\TestCase;

#[RequiresEnvironmentVariable('QUEUE_QUALIFICATION_DATABASE')]
class Ge0rR3QueueTopologyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'queue.connections.alias' => config('queue.connections.database'),
            'queue.connections.subject' => ['driver' => 'failover', 'connections' => ['database', 'alias', 'database']],
            'queue.connections.nested' => ['driver' => 'failover', 'connections' => ['subject', 'alias']],
        ]);
        $safety = Mockery::mock(QueueWorkerSafety::class)->makePartial();
        $safety->shouldReceive('supportsTimeouts')->andReturnTrue();
        $this->app->instance(QueueWorkerSafety::class, $safety);
    }

    public function test_ordered_repeated_leaves_remain_distinct_and_consumable(): void
    {
        $result = app(QueueWorkerSafety::class)->classify('nested', 60);
        $this->assertSame('qualified', $result['status']);
        $this->assertSame(['database:database', 'alias:database', 'database:database', 'alias:database'], $result['transports']);
        $coverage = app(QueueConsumptionCoverage::class)->classify('nested');
        $this->assertSame('proven', $coverage['status']);
        $this->assertSame(['database' => config('database.default'), 'table' => 'jobs', 'queue' => 'default'], $coverage['store']);
    }

    public function test_malformed_siblings_retain_each_policy_diagnostic_and_valid_leaf_order(): void
    {
        config(['queue.connections.subject.connections' => ['database', false, 'alias', null, '']]);
        $worker = app(QueueWorkerSafety::class)->classify('subject', 60);
        $this->assertSame('unsupported', $worker['status']);
        $this->assertSame(['database:database', 'alias:database'], $worker['transports']);
        $this->assertStringContainsString('subject: malformed failover child name', $worker['detail']);
        $coverage = app(QueueConsumptionCoverage::class)->classify('subject');
        $this->assertSame(['status' => 'unsupported', 'detail' => implode('; ', array_fill(0, 3, 'subject: malformed failover child')), 'store' => null], $coverage);
    }

    public function test_path_cycle_and_noncyclic_repeat_keep_independent_diagnostics(): void
    {
        config(['queue.connections.alias' => ['driver' => 'failover', 'connections' => ['subject']]]);
        $worker = app(QueueWorkerSafety::class)->classify('subject', 60);
        $this->assertSame('unsupported', $worker['status']);
        $this->assertSame(['database:database', 'database:database'], $worker['transports']);
        $this->assertStringContainsString('cyclic failover reference: subject -> alias -> subject', $worker['detail']);
        $this->assertSame(['status' => 'unsupported', 'detail' => 'subject: falsey, cyclic or missing queue connection', 'store' => null], app(QueueConsumptionCoverage::class)->classify('subject'));
    }

    public function test_timeout_and_consumption_remain_separate_and_reclassify_config_changes(): void
    {
        config(['queue.connections.alias.retry_after' => 60]);
        $this->assertSame('unsafe', app(QueueWorkerSafety::class)->classify('subject', 60)['status']);
        $this->assertSame('proven', app(QueueConsumptionCoverage::class)->classify('subject')['status']);
        config(['queue.connections.alias.retry_after' => 90, 'queue.connections.alias.queue' => 'other']);
        $this->assertSame('qualified', app(QueueWorkerSafety::class)->classify('subject', 60)['status']);
        $this->assertSame('incompatible', app(QueueConsumptionCoverage::class)->classify('subject')['status']);
        $this->assertSame('synchronous', app(QueueWorkerSafety::class)->classify('sync', 0, true)['status']);
        $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('sync')['status']);
    }
}
