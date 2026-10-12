<?php

namespace Tests\Feature;

use App\Support\QueueConsumptionCoverage;
use App\Support\QueueWorkerSafety;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Queue\Console\WorkCommand;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresEnvironmentVariable;
use ReflectionMethod;
use ReflectionProperty;
use RuntimeException;
use Symfony\Component\Console\Input\ArgvInput;
use Tests\TestCase;

#[RequiresEnvironmentVariable('QUEUE_QUALIFICATION_DATABASE')]
class QueueEffectiveNameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'queue.worker_strategy' => 'cron',
            'queue.connections.leaf' => config('queue.connections.database'),
            'queue.connections.alias' => config('queue.connections.database'),
            'queue.connections.subject' => ['driver' => 'failover', 'connections' => ['leaf', 'alias']],
            'queue.connections.nested' => ['driver' => 'failover', 'connections' => ['subject', 'leaf']],
        ]);
        $safety = Mockery::mock(QueueWorkerSafety::class)->makePartial();
        $safety->shouldReceive('supportsTimeouts')->andReturnTrue();
        $this->app->instance(QueueWorkerSafety::class, $safety);
    }

    #[DataProvider('configuredQueues')]
    public function test_real_configuration_dispatch_and_worker_semantics(string $connection, mixed $queue, bool $supported): void
    {
        config(['queue.default' => $connection, 'queue.connections.leaf.queue' => $queue, 'queue.connections.alias.queue' => $queue]);
        $service = app(QueueConsumptionCoverage::class);
        $coverage = $service->classify($connection);
        $this->assertSame($supported, $coverage['status'] === 'proven');
        if (is_string($queue) && $queue !== '' && ! str_contains($queue, ',')) {
            $selection = $service->resolveWorkerQueue($connection, $queue);
            $actual = $this->frameworkQueue($connection, $queue);
            $this->assertSame($actual, $selection['effective']);
            $this->assertSame($queue, $selection['parsed']);
            $id = app('queue')->connection($connection)->pushRaw('{}');
            $this->assertSame($queue, DB::table('jobs')->find($id)->queue);
            if ($supported) {
                $job = app('queue')->connection($connection)->pop($actual);
                $this->assertNotNull($job);
                $this->assertSame($id, (int) $job->getJobId());
                $job->delete();
            } else {
                $this->assertNull(app('queue')->connection($connection)->pop($actual));
                $this->assertSame(0, DB::table('jobs')->find($id)->attempts);
                $this->assertNull(DB::table('jobs')->find($id)->reserved_at);
            }
        }

        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        foreach (['Queue processing', 'Scheduler readiness'] as $check) {
            $this->assertMatchesRegularExpression('/'.($supported ? 'PASS' : 'FAIL').'\s+\| '.preg_quote($check, '/').'/', $output);
        }
        $event = collect(app(Schedule::class)->events())->first(fn ($event): bool => str_contains((string) $event->command, 'queue:work'));
        if ($supported) {
            $this->assertTrue($event->filtersPass($this->app));
            $this->assertStringEndsWith($service->command($connection), $event->command);
        } else {
            $this->expectException(RuntimeException::class);
            $event->filtersPass($this->app);
        }
    }

    /** @return array<string, array{string, mixed, bool}> */
    public static function configuredQueues(): array
    {
        $cases = [];
        foreach (['leaf', 'alias', 'subject', 'nested'] as $connection) {
            foreach ([null, '', '0', 0, false, 'default', '00', '01', 'emails', ' ', ' false ', '123', 'emails,default'] as $index => $queue) {
                $supported = is_string($queue) && $queue !== '' && ! str_contains($queue, ',')
                    && ($queue !== '0' || in_array($connection, ['leaf', 'alias'], true));
                $cases[$connection.' value '.$index] = [$connection, $queue, $supported];
            }
        }

        return $cases;
    }

    public function test_composite_zero_is_supported_only_when_actual_outer_fallback_matches(): void
    {
        config(['queue.default' => 'subject', 'queue.connections.leaf.queue' => '0', 'queue.connections.alias.queue' => '0', 'queue.connections.subject.queue' => '0']);
        $selection = app(QueueConsumptionCoverage::class)->resolveWorkerQueue('subject', '0');
        $this->assertSame('0', $selection['parsed']);
        $this->assertSame('0', $selection['effective']);
        $this->assertSame('proven', app(QueueConsumptionCoverage::class)->classify('subject')['status']);
        $id = app('queue')->connection('subject')->pushRaw('{}');
        $job = app('queue')->connection('subject')->pop($this->frameworkQueue('subject', '0'));
        $this->assertSame($id, (int) $job->getJobId());
    }

    public function test_present_malformed_outer_zero_fallback_is_not_coerced_to_a_certificate(): void
    {
        config(['queue.connections.leaf.queue' => '0', 'queue.connections.alias.queue' => '0']);
        foreach ([null, '', 0, false] as $outerQueue) {
            config(['queue.connections.subject.queue' => $outerQueue]);
            $this->assertSame($outerQueue, app(QueueConsumptionCoverage::class)->resolveWorkerQueue('subject', '0')['effective']);
            $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('subject')['status']);
        }
    }

    public function test_missing_leaf_queue_is_not_replaced_with_worker_default(): void
    {
        $leaf = config('queue.connections.leaf');
        unset($leaf['queue']);
        config(['queue.connections.leaf' => $leaf]);
        $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('leaf')['status']);
        $this->expectException(\ErrorException::class);
        app('queue')->connection('leaf')->pushRaw('{}');
    }

    public function test_explicit_zero_dispatch_uses_database_fallback_and_scope_is_truthful(): void
    {
        config(['queue.connections.leaf.queue' => 'default']);
        $connection = app('queue')->connection('leaf');
        $zero = $connection->pushRaw('{}', '0');
        $emails = $connection->pushRaw('{}', 'emails');
        $this->assertSame('default', DB::table('jobs')->find($zero)->queue);
        $this->assertSame('emails', DB::table('jobs')->find($emails)->queue);
        $this->assertStringContainsString('overrides require separate consumers', app(QueueConsumptionCoverage::class)->classify('leaf')['detail']);
    }

    public function test_falsey_connection_names_cannot_certify_a_different_runtime_store(): void
    {
        config(['queue.connections.0' => config('queue.connections.leaf'), 'database.connections.0' => config('database.connections.sqlite')]);
        $service = app(QueueConsumptionCoverage::class);
        $this->assertSame('unsupported', $service->classify('0')['status']);
        config(['queue.connections.subject.connections' => ['leaf', '0']]);
        $this->assertSame('unsupported', $service->classify('subject')['status']);
        config(['queue.connections.leaf.connection' => '0']);
        $this->assertSame('unsupported', $service->classify('leaf')['status']);
    }

    private function frameworkQueue(string $connection, string $queue): mixed
    {
        $command = app(WorkCommand::class);
        $command->setLaravel($this->app);
        $input = new ArgvInput(['queue:work', '--queue='.$queue], $command->getDefinition());
        (new ReflectionProperty($command, 'input'))->setValue($command, $input);

        return (new ReflectionMethod(WorkCommand::class, 'getQueue'))->invoke($command, $connection);
    }
}
