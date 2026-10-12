<?php

namespace Tests\Feature;

use App\Support\QueueConsumptionCoverage;
use App\Support\QueueWorkerSafety;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class Ge0rR3DatabaseEngineQualificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.connections.queue_sqlite' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'transaction_mode' => 'DEFERRED'],
            'queue.default' => 'database',
            'queue.worker_strategy' => 'cron',
            'queue.connections.database.connection' => 'queue_sqlite',
        ]);
        $safety = Mockery::mock(QueueWorkerSafety::class)->makePartial();
        $safety->shouldReceive('supportsTimeouts')->andReturnTrue();
        $this->app->instance(QueueWorkerSafety::class, $safety);
    }

    #[DataProvider('sqliteSelections')]
    public function test_sqlite_cannot_receive_processing_certification_or_cron_reservation(string $selection): void
    {
        config([
            'queue.default' => $selection,
            'queue.connections.alias' => config('queue.connections.database'),
            'queue.connections.subject' => ['driver' => 'failover', 'connections' => ['database', 'alias']],
            'queue.connections.nested' => ['driver' => 'failover', 'connections' => ['subject', 'alias']],
            'queue.connections.00' => config('queue.connections.database'),
            'queue.connections.01' => config('queue.connections.database'),
            'queue.connections. ' => config('queue.connections.database'),
        ]);
        Schema::connection('queue_sqlite')->create('jobs', function ($table): void {
            $table->id();
            $table->string('queue');
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });
        $id = app('queue')->connection($selection)->pushRaw('{}');
        $this->assertSame('qualified', app(QueueWorkerSafety::class)->classify($selection, 60)['status']);
        $coverage = app(QueueConsumptionCoverage::class)->classify($selection);
        $this->assertSame('unsupported', $coverage['status']);
        $this->assertNull($coverage['store']);
        $this->assertStringContainsString('engine "sqlite" is not qualified for concurrent persistent consumption', $coverage['detail']);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        foreach (['Queue consumption coverage', 'Queue processing', 'Scheduler readiness'] as $check) {
            $this->assertMatchesRegularExpression('/FAIL\s+\| '.preg_quote($check, '/').'/', $output);
        }
        $event = $this->queueEvent();
        try {
            $event->filtersPass($this->app);
            $this->fail('SQLite cron consumption was admitted.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Cron worker refused', $exception->getMessage());
        }
        $row = DB::connection('queue_sqlite')->table('jobs')->find($id);
        $this->assertSame(0, $row->attempts);
        $this->assertNull($row->reserved_at);
    }

    /** @return list<array{string}> */
    public static function sqliteSelections(): array
    {
        return [['database'], ['alias'], ['subject'], ['nested'], ['00'], ['01'], [' ']];
    }

    #[DataProvider('unqualifiedDrivers')]
    public function test_unqualified_or_malformed_driver_fails_closed(mixed $driver): void
    {
        config(['database.connections.queue_sqlite.driver' => $driver]);
        $coverage = app(QueueConsumptionCoverage::class)->classify('database');
        $this->assertSame('unsupported', $coverage['status']);
        $this->assertStringContainsString('not qualified for concurrent persistent consumption', $coverage['detail']);
        $this->expectException(RuntimeException::class);
        app(QueueConsumptionCoverage::class)->command('database');
    }

    /** @return list<array{mixed}> */
    public static function unqualifiedDrivers(): array
    {
        return [['sqlite'], ['pgsql'], ['sqlsrv'], ['other'], [null], [false], [0], [['mysql']], [' mysql ']];
    }

    #[DataProvider('malformedDatabaseConnections')]
    public function test_missing_or_ambiguous_database_connection_fails_closed(mixed $connection): void
    {
        config(['queue.connections.database.connection' => $connection]);
        $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('database')['status']);
    }

    /** @return list<array{mixed}> */
    public static function malformedDatabaseConnections(): array
    {
        return [['unknown'], [''], ['0'], [0], [false], [[]], ['mysql::read'], ['dotted.name']];
    }

    public function test_url_driver_overrides_configured_driver_without_certification(): void
    {
        config(['database.connections.queue_sqlite.driver' => 'mysql', 'database.connections.queue_sqlite.url' => 'sqlite:///:memory:']);
        $coverage = app(QueueConsumptionCoverage::class)->classify('database');
        $this->assertSame('unsupported', $coverage['status']);
        $this->assertStringContainsString('engine "sqlite"', $coverage['detail']);
    }

    public function test_mysql_application_default_cannot_certify_an_explicit_sqlite_queue(): void
    {
        $default = config('database.default');
        config(['database.default' => 'mysql']);
        $this->assertSame('unsupported', app(QueueConsumptionCoverage::class)->classify('database')['status']);
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $output = Artisan::output();
        $this->assertMatchesRegularExpression('/FAIL\s+\| Queue processing/', $output);
        $this->assertStringContainsString('engine "sqlite"', $output);
        config(['database.default' => $default]);
    }

    public function test_each_composite_leaf_requires_a_qualified_engine(): void
    {
        config([
            'queue.connections.alias' => [...config('queue.connections.database'), 'connection' => 'mysql'],
            'queue.connections.subject' => ['driver' => 'failover', 'connections' => ['alias', 'database']],
            'queue.connections.nested' => ['driver' => 'failover', 'connections' => ['alias', 'subject']],
        ]);
        foreach (['subject', 'nested'] as $selection) {
            $coverage = app(QueueConsumptionCoverage::class)->classify($selection);
            $this->assertSame('unsupported', $coverage['status']);
            $this->assertStringContainsString('database: selected database queue_sqlite engine "sqlite"', $coverage['detail']);
        }
    }

    public function test_cached_database_driver_cannot_be_relabelled_as_mysql(): void
    {
        DB::connection('queue_sqlite');
        config(['database.connections.queue_sqlite.driver' => 'mysql']);
        $coverage = app(QueueConsumptionCoverage::class)->classify('database');
        $this->assertSame('unsupported', $coverage['status']);
        $this->assertStringContainsString('resolved queue/database engine differs', $coverage['detail']);
    }

    public function test_cached_mysql_store_configuration_drift_is_not_certified(): void
    {
        $this->requireMysql();
        config(['queue.connections.database.connection' => 'mysql']);
        $this->assertSame('proven', app(QueueConsumptionCoverage::class)->classify('database')['status']);
        config(['database.connections.mysql.database' => 'different_store']);
        $coverage = app(QueueConsumptionCoverage::class)->classify('database');
        $this->assertSame('unsupported', $coverage['status']);
        $this->assertStringContainsString('resolved queue/database engine differs', $coverage['detail']);
    }

    public function test_cached_queue_cannot_retain_a_database_object_after_purge(): void
    {
        $this->requireMysql();
        config(['database.connections.queue_mysql' => config('database.connections.mysql'), 'queue.connections.database.connection' => 'queue_mysql']);
        app('queue')->connection('database');
        DB::purge('queue_mysql');
        $coverage = app(QueueConsumptionCoverage::class)->classify('database');
        $this->assertSame('unsupported', $coverage['status']);
        $this->assertStringContainsString('resolved queue/database engine differs', $coverage['detail']);
    }

    public function test_qualified_mysql_and_null_fallback_use_the_actual_queue_store(): void
    {
        $this->requireMysql();
        foreach (['mysql', null] as $connection) {
            config(['queue.connections.database.connection' => $connection]);
            $coverage = app(QueueConsumptionCoverage::class)->classify('database');
            $this->assertSame('proven', $coverage['status']);
            $this->assertSame('mysql', $coverage['store']['database']);
        }
        config(['database.default' => 'queue_sqlite', 'queue.connections.database.connection' => 'mysql']);
        $this->assertSame('proven', app(QueueConsumptionCoverage::class)->classify('database')['status']);
        $this->app['env'] = 'production';
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $this->assertMatchesRegularExpression('/FAIL\s+\| Database connection/', Artisan::output());
        config(['database.default' => 'mysql']);
        $this->app['env'] = 'testing';
    }

    public function test_scheduler_rechecks_mysql_to_sqlite_engine_drift_before_reservation(): void
    {
        $this->requireMysql();
        config(['queue.connections.database.connection' => 'mysql']);
        $id = app('queue')->connection('database')->pushRaw('{}');
        Artisan::call('app:production-readiness', ['--skip-dependency-audits' => true]);
        $this->assertMatchesRegularExpression('/PASS\s+\| Queue processing/', Artisan::output());
        $event = $this->queueEvent();
        config(['database.connections.mysql.driver' => 'sqlite']);
        try {
            $event->filtersPass($this->app);
            $this->fail('Drifted queue engine was admitted.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('engine "sqlite" is not qualified', $exception->getMessage());
        }
        $row = DB::connection('mysql')->table('jobs')->find($id);
        $this->assertSame(0, $row->attempts);
        $this->assertNull($row->reserved_at);
    }

    private function queueEvent(): Event
    {
        return collect(app(Schedule::class)->events())->first(fn ($event): bool => str_contains((string) $event->command, 'queue:work'));
    }

    private function requireMysql(): void
    {
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Positive concurrent queue qualification requires an isolated native MySQL database.');
        }
    }
}
