<?php

namespace App\Support;

use Illuminate\Support\ProcessUtils;
use RuntimeException;

class QueueConsumptionCoverage
{
    /** @return array{status: string, detail: string, store: ?array{database: string, table: string, queue: string}} */
    public function classify(string $connection): array
    {
        if ($connection === '' || str_starts_with($connection, '-') || preg_match('/[\x00-\x1F\x7F]/', $connection)) {
            return ['status' => 'unsupported', 'detail' => 'Connection name cannot be represented safely as a worker argument.', 'store' => null];
        }
        $stores = [];
        $problems = [];
        $this->resolve($connection, [], $stores, $problems);
        if ($problems !== [] || $stores === []) {
            return ['status' => 'unsupported', 'detail' => implode('; ', $problems), 'store' => null];
        }
        $store = $stores[0];
        foreach ($stores as $candidate) {
            if ($candidate !== $store) {
                return ['status' => 'incompatible', 'detail' => 'Reachable leaves differ in database connection, jobs table or logical queue; failover pop covers only the first child.', 'store' => null];
            }
        }

        return ['status' => 'proven', 'detail' => "Null/default dispatch coverage: {$store['database']}.{$store['table']}, queue {$store['queue']}; all leaves share this configured store. Explicit queue/connection overrides require separate consumers. Store availability and running persistent workers are not certified.", 'store' => $store];
    }

    public function command(string $connection): string
    {
        $coverage = $this->classify($connection);
        if ($coverage['status'] !== 'proven') {
            throw new RuntimeException('Cron worker refused: '.$coverage['detail']);
        }

        return 'queue:work '.ProcessUtils::escapeArgument($connection).' --queue='.ProcessUtils::escapeArgument($coverage['store']['queue']).' --stop-when-empty --tries=3 --timeout=60';
    }

    /** @param array{status: string, detail: string, store: ?array{database: string, table: string, queue: string}} $planned */
    public function assertScheduled(string $command, array $planned): void
    {
        app(QueueWorkerSafety::class)->assertCanWork((string) config('queue.default'), 60);
        $current = $this->classify((string) config('queue.default'));
        if ($command !== $this->command((string) config('queue.default')) || $current !== $planned) {
            throw new RuntimeException('Cron worker refused: consumption selection changed after schedule registration.');
        }
    }

    /**
     * @param  list<string>  $ancestors
     * @param  list<array{database: string, table: string, queue: string}>  $stores
     * @param  list<string>  $problems
     */
    private function resolve(string $connection, array $ancestors, array &$stores, array &$problems): void
    {
        $configuration = config('queue.connections')[$connection] ?? null;
        if (in_array($connection, $ancestors, true) || ! is_array($configuration)) {
            $problems[] = "{$connection}: cyclic or missing queue connection";

            return;
        }
        if (($configuration['driver'] ?? null) === 'failover') {
            $children = $configuration['connections'] ?? null;
            if (! is_array($children) || ! array_is_list($children) || $children === []) {
                $problems[] = "{$connection}: malformed failover children";

                return;
            }
            foreach ($children as $child) {
                if (! is_string($child) || $child === '') {
                    $problems[] = "{$connection}: malformed failover child";
                } else {
                    $this->resolve($child, [...$ancestors, $connection], $stores, $problems);
                }
            }

            return;
        }
        if (($configuration['driver'] ?? null) !== 'database') {
            $problems[] = "{$connection}: cron consumption requires database leaves";

            return;
        }
        $database = $configuration['connection'] ?? config('database.default');
        $table = $configuration['table'] ?? null;
        $queue = $configuration['queue'] ?? null;
        if (! is_string($database) || $database === '' || ! is_array(config('database.connections')[$database] ?? null)
            || ! is_string($table) || $table === '' || ! is_string($queue) || $queue === ''
            || str_contains($queue, ',') || preg_match('/[\x00-\x1F\x7F]/', $queue)) {
            $problems[] = "{$connection}: missing or ambiguous database/table/queue selection; DatabaseConnector requires explicit table and queue keys";

            return;
        }
        if (app('queue.routes')->forwardedQueue($queue, $connection) !== $queue) {
            $problems[] = "{$connection}: forwarded queue requires separate consumption proof";

            return;
        }
        $stores[] = ['database' => $database, 'table' => $table, 'queue' => $queue];
    }
}
