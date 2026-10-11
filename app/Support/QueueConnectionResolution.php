<?php

namespace App\Support;

use Illuminate\Queue\DatabaseQueue;
use Illuminate\Queue\FailoverQueue;
use Illuminate\Queue\NullQueue;
use Illuminate\Queue\SyncQueue;

class QueueConnectionResolution
{
    /** @return array{requested: mixed, command: mixed, manager: mixed, driver: ?string, implementation: ?string, configuration: ?array<string, mixed>, supported: bool, detail: string} */
    public function resolve(mixed $connection = null, bool $worker = true): array
    {
        $default = config('queue.default');
        $command = $worker ? ($connection ?: $default) : $connection;
        $manager = $command ?: $default;
        $result = ['requested' => $connection, 'command' => $command, 'manager' => $manager, 'driver' => null, 'implementation' => null, 'configuration' => null, 'supported' => false, 'detail' => 'Requested '.json_encode($connection).'; WorkCommand selection '.json_encode($command).'; QueueManager selection '.json_encode($manager).'. '];

        if ((! is_string($connection) && $connection !== null) || (! is_string($manager) && $manager !== null)) {
            $result['detail'] .= 'Connection reference must be a string or an absent PHP null argument; malformed typed defaults are unsupported.';

            return $result;
        }

        $configuration = $manager === null || $manager === 'null' ? ['driver' => 'null'] : config("queue.connections.{$manager}");
        if (! is_array($configuration) || ! is_string($configuration['driver'] ?? null)) {
            $result['detail'] .= 'missing or malformed queue connection configuration.';

            return $result;
        }

        $result['configuration'] = $configuration;
        $result['driver'] = $configuration['driver'];
        $result['implementation'] = match ($configuration['driver']) {
            'database' => DatabaseQueue::class,
            'failover' => FailoverQueue::class,
            'sync' => SyncQueue::class,
            'null' => NullQueue::class,
            default => null,
        };
        if ($configuration['driver'] === 'null') {
            $result['detail'] .= 'Laravel resolves NullQueue, which discards dispatch and cannot provide persistent asynchronous processing.';

            return $result;
        }

        foreach ([$connection, $manager] as $name) {
            if ($name !== null && (! $name || str_contains($name, '.') || str_starts_with($name, '-') || preg_match('/[\x00-\x1F\x7F]/', $name))) {
                $result['detail'] .= 'Falsey, dotted or unsafe connection references cannot be certified as explicit worker selections.';

                return $result;
            }
        }

        if ($result['implementation'] === null) {
            $result['detail'] .= "unsupported transport {$configuration['driver']}; runtime implementation is unqualified.";

            return $result;
        }

        $queueManager = app('queue');
        if ($queueManager->connected($manager)) {
            $resolved = $queueManager->connection($manager);
            if ($resolved::class !== $result['implementation'] || $resolved->getConfig() !== $configuration) {
                $result['detail'] .= 'Already resolved queue implementation/configuration differs from the current selection; restart and requalify.';

                return $result;
            }
        }

        $result['supported'] = true;
        $result['detail'] .= "Installed connector resolves {$result['implementation']}; configured transport {$result['driver']}.";

        return $result;
    }
}
