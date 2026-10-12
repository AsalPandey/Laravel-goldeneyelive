<?php

namespace Tests\Feature;

use App\Support\QueueConnectionResolution;
use App\Support\QueueConsumptionCoverage;
use App\Support\QueueWorkerSafety;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Queue\Console\WorkCommand;
use Illuminate\Queue\DatabaseQueue;
use Illuminate\Queue\NullQueue;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresEnvironmentVariable;
use RuntimeException;
use Symfony\Component\Console\Input\ArgvInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Tests\TestCase;

#[RequiresEnvironmentVariable('QUEUE_QUALIFICATION_DATABASE')]
class QueueConnectionResolutionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $connections = config('queue.connections');
        foreach (['alias', 'null', '0', '', '00', '01', ' '] as $name) {
            $connections[$name] = $connections['database'];
        }
        $connections['discard'] = ['driver' => 'null'];
        $connections['foo.bar'] = $connections['database'];
        config(['queue.connections' => $connections, 'queue.worker_strategy' => 'cron']);
        $safety = Mockery::mock(QueueWorkerSafety::class)->makePartial();
        $safety->shouldReceive('supportsTimeouts')->andReturnTrue();
        $this->app->instance(QueueWorkerSafety::class, $safety);
    }

    #[DataProvider('references')]
    public function test_reference_matches_real_command_and_manager_semantics(mixed $default, mixed $requested, bool $supported, ?string $implementation): void
    {
        config(['queue.default' => $default]);
        $selection = app(QueueConnectionResolution::class)->resolve($requested);
        $this->assertSame($supported, $selection['supported']);
        $command = new G13SelectingCommand(app('queue.worker'), app('cache.store'));
        $command->setLaravel($this->app);
        $arguments = ['queue:work'];
        if ($requested !== null) {
            $arguments[] = (string) $requested;
        }
        $arguments[] = '--json';
        $command->run(new ArgvInput($arguments), new BufferedOutput);
        $this->assertSame($selection['command'], $command->selected);
        $manager = app('queue');
        if ($implementation === null) {
            try {
                $manager->connection($command->selected);
                $this->fail('Unknown reference resolved.');
            } catch (\InvalidArgumentException $exception) {
                $this->assertStringContainsString('not been configured', $exception->getMessage());
            }
        } else {
            $resolved = $manager->connection($command->selected);
            $this->assertSame($implementation, $resolved::class);
            $this->assertSame($selection['manager'], $resolved->getConnectionName());
            $dispatch = $manager->connection($requested);
            $this->assertSame($implementation, $dispatch::class);
            $id = $dispatch->pushRaw('{}');
            if ($implementation === NullQueue::class) {
                $this->assertNull($id);
                $this->assertSame(0, DB::table('jobs')->count());
            } else {
                $this->assertNotNull(DB::table('jobs')->find($id));
            }
        }

        $this->assertSame($supported ? 'qualified' : 'unsupported', app(QueueWorkerSafety::class)->classify($requested, 60)['status']);
        $this->assertSame($supported ? 'proven' : 'unsupported', app(QueueConsumptionCoverage::class)->classify($requested)['status']);
    }

    /** @return array<string, array{mixed, mixed, bool, ?string}> */
    public static function references(): array
    {
        return [
            'PHP null uses default' => ['database', null, true, DatabaseQueue::class],
            'ordinary database' => ['database', 'database', true, DatabaseQueue::class],
            'ordinary alias' => ['alias', 'alias', true, DatabaseQueue::class],
            'reserved explicit null' => ['database', 'null', false, NullQueue::class],
            'reserved default null' => ['null', null, false, NullQueue::class],
            'null driver alias' => ['discard', 'discard', false, NullQueue::class],
            'string zero explicit' => ['database', '0', false, DatabaseQueue::class],
            'integer zero explicit' => ['database', 0, false, DatabaseQueue::class],
            'false explicit' => ['database', false, false, DatabaseQueue::class],
            'empty explicit' => ['database', '', false, DatabaseQueue::class],
            'string zero default' => ['0', null, false, DatabaseQueue::class],
            'integer zero default' => [0, null, false, DatabaseQueue::class],
            'false default' => [false, null, false, DatabaseQueue::class],
            'empty default' => ['', null, false, DatabaseQueue::class],
            'PHP null default' => [null, null, false, NullQueue::class],
            'double zero' => ['00', '00', true, DatabaseQueue::class],
            'zero one' => ['01', '01', true, DatabaseQueue::class],
            'space' => [' ', ' ', true, DatabaseQueue::class],
            'literal dotted key is unreachable' => ['foo.bar', 'foo.bar', false, null],
            'unknown' => ['unknown', 'unknown', false, null],
        ];
    }

    #[DataProvider('defaultReferences')]
    public function test_readiness_and_scheduler_use_shared_default_resolution(mixed $default, bool $supported): void
    {
        config(['queue.default' => $default]);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        foreach (['Queue timeout capability', 'Queue consumption coverage', 'Queue processing', 'Scheduler readiness'] as $check) {
            $this->assertMatchesRegularExpression('/'.($supported ? 'PASS' : 'FAIL').'\s+\| '.preg_quote($check, '/').'/', $output);
        }
        $event = collect(app(Schedule::class)->events())->first(fn ($event): bool => str_contains((string) $event->command, 'queue:work'));
        if ($supported) {
            $this->assertTrue($event->filtersPass($this->app));
            $this->assertStringEndsWith(app(QueueConsumptionCoverage::class)->command($default), $event->command);
        } else {
            $this->expectException(RuntimeException::class);
            $event->filtersPass($this->app);
        }
    }

    /** @return array<string, array{mixed, bool}> */
    public static function defaultReferences(): array
    {
        return ['database' => ['database', true], 'alias' => ['alias', true], 'reserved' => ['null', false], 'discard' => ['discard', false], 'zero' => ['0', false], 'integer' => [0, false], 'empty' => ['', false], 'false' => [false, false], 'PHP null' => [null, false], '00' => ['00', true], '01' => ['01', true], 'space' => [' ', true], 'unknown' => ['unknown', false]];
    }

    public function test_reserved_child_cannot_claim_real_fallback_store_or_dispatch_persistence(): void
    {
        config(['queue.default' => 'subject', 'queue.connections.subject' => ['driver' => 'failover', 'connections' => ['null', 'alias']]]);
        $this->assertInstanceOf(NullQueue::class, app('queue')->connection('null'));
        $this->assertNull(app('queue')->connection('subject')->pushRaw('{}'));
        $this->assertSame(0, DB::table('jobs')->count());
        $this->assertSame('unsupported', app(QueueWorkerSafety::class)->classify('subject', 60)['status']);
        $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('subject')['status']);
        config(['queue.connections.outer' => ['driver' => 'failover', 'connections' => ['alias', 'subject']]]);
        $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('outer')['status']);
    }

    public function test_nested_dot_lookup_is_a_real_database_but_is_deliberately_uncertified(): void
    {
        config(['queue.connections.foo.bar' => config('queue.connections.database')]);
        $this->assertInstanceOf(DatabaseQueue::class, app('queue')->connection('foo.bar'));
        $reference = app(QueueConnectionResolution::class)->resolve('foo.bar');
        $this->assertSame('database', $reference['driver']);
        $this->assertFalse($reference['supported']);
    }

    public function test_cached_runtime_cannot_be_certified_from_changed_configuration(): void
    {
        config(['queue.connections.alias' => ['driver' => 'null']]);
        $this->assertInstanceOf(NullQueue::class, app('queue')->connection('alias'));
        config(['queue.connections.alias' => config('queue.connections.database')]);
        $this->assertFalse(app(QueueConnectionResolution::class)->resolve('alias')['supported']);
        $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('alias')['status']);
        $this->assertSame('unsupported', app(QueueWorkerSafety::class)->classify('alias', 60)['status']);
    }

    public function test_falsey_children_and_malformed_defaults_cannot_invent_a_reference(): void
    {
        foreach (['0', '', false, 0, null] as $child) {
            config(['queue.connections.subject' => ['driver' => 'failover', 'connections' => ['database', $child]]]);
            $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('subject')['status']);
            $this->assertSame('unsupported', app(QueueWorkerSafety::class)->classify('subject', 60)['status']);
        }
        foreach ([[], ['database'], new \stdClass] as $default) {
            config(['queue.default' => $default]);
            $this->assertFalse(app(QueueConnectionResolution::class)->resolve()['supported']);
        }
    }
}

class G13SelectingCommand extends WorkCommand
{
    public mixed $selected = null;

    protected function runWorker(mixed $connection, mixed $queue): int
    {
        $this->selected = $connection;

        return 0;
    }
}
