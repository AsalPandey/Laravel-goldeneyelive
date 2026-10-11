<?php

namespace App\Support;

use Illuminate\Queue\Console\WorkCommand;
use Illuminate\Support\ProcessUtils;
use RuntimeException;
use Symfony\Component\Console\Input\ArgvInput;

class QueueConsumptionCoverage
{
    /** @return array{status: string, detail: string, store: ?array{database: string, table: string, queue: string}} */
    public function classify(mixed $connection): array
    {
        $reference = app(QueueConnectionResolution::class)->resolve($connection);
        if (! $reference['supported']) {
            return ['status' => 'unsupported', 'detail' => $reference['detail'], 'store' => null];
        }
        $connection = $reference['command'];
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

        $selection = $this->resolveWorkerQueue($connection, $store['queue']);
        if (! $selection['supported']) {
            return ['status' => 'unsupported', 'detail' => $selection['detail'], 'store' => null];
        }

        return ['status' => 'proven', 'detail' => "Null/default dispatch coverage: {$store['database']}.{$store['table']}, queue {$store['queue']}; all leaves share this configured store. {$selection['detail']} Explicit queue/connection overrides require separate consumers. Store availability and running persistent workers are not certified.", 'store' => $store];
    }

    /** @return array{configured: mixed, argument: string, parsed: mixed, effective: mixed, supported: bool, detail: string} */
    public function resolveWorkerQueue(string $connection, string $queue): array
    {
        $input = new ArgvInput(['queue:work', '--queue='.$queue], app(WorkCommand::class)->getDefinition());
        $parsed = $input->getOption('queue');
        $configured = config("queue.connections.{$connection}.queue", 'default');
        $effective = $parsed ?: $configured;
        $supported = is_string($effective) && $effective === $queue;
        $detail = 'Dispatch/CLI queue '.json_encode($queue).'; Symfony parsed '.json_encode($parsed).'; configured outer queue '.json_encode($configured).'; effective Laravel worker queue '.json_encode($effective).'.';
        if (! $supported) {
            $detail .= ' Configured dispatch queue cannot be faithfully represented by this Laravel worker invocation.';
        }

        return ['configured' => $configured, 'argument' => $queue, 'parsed' => $parsed, 'effective' => $effective, 'supported' => $supported, 'detail' => $detail];
    }

    public function command(mixed $connection): string
    {
        $coverage = $this->classify($connection);
        if ($coverage['status'] !== 'proven') {
            throw new RuntimeException('Cron worker refused: '.$coverage['detail']);
        }

        $selected = app(QueueConnectionResolution::class)->resolve($connection)['command'];

        return 'queue:work '.ProcessUtils::escapeArgument($selected).' --queue='.ProcessUtils::escapeArgument($coverage['store']['queue']).' --stop-when-empty --tries=3 --timeout=60';
    }

    /** @param array{status: string, detail: string, store: ?array{database: string, table: string, queue: string}} $planned */
    public function assertScheduled(string $command, array $planned): void
    {
        app(QueueWorkerSafety::class)->assertCanWork(config('queue.default'), 60);
        $current = $this->classify(config('queue.default'));
        if ($command !== $this->command(config('queue.default')) || $current !== $planned) {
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
        $reference = app(QueueConnectionResolution::class)->resolve($connection, false);
        if (! $reference['supported']) {
            $problems[] = "{$connection}: ".$reference['detail'];

            return;
        }
        $configuration = $reference['configuration'];
        if (in_array($connection, $ancestors, true)) {
            $problems[] = "{$connection}: falsey, cyclic or missing queue connection";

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
        if (! is_string($database) || ! $database || str_contains($database, '.') || ! is_array(config("database.connections.{$database}"))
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
