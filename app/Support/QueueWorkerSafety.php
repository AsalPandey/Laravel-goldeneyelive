<?php

namespace App\Support;

class QueueWorkerSafety
{
    public function supportsTimeouts(): bool
    {
        return extension_loaded('pcntl')
            && function_exists('pcntl_async_signals')
            && function_exists('pcntl_signal')
            && function_exists('pcntl_alarm');
    }

    public function assertCanWork(mixed $connection, int $timeout, bool $once = false): void
    {
        $qualification = $this->classify($connection, $timeout, $once);

        if (! in_array($qualification['status'], ['qualified', 'synchronous'], true)) {
            throw new \RuntimeException($qualification['detail']);
        }
    }

    /** @return array{status: string, transports: list<string>, detail: string} */
    public function classify(mixed $connection, int $timeout, bool $once = false): array
    {
        $reference = app(QueueConnectionResolution::class)->resolve($connection);
        if (! $reference['supported']) {
            return ['status' => 'unsupported', 'transports' => [], 'detail' => 'Worker refused: '.$reference['detail']];
        }
        $connection = $reference['manager'];
        $transports = [];
        $problems = [];
        $this->resolve($connection, [], $transports, $problems);
        $databaseTransports = array_filter($transports, fn (array $transport): bool => $transport['driver'] === 'database');
        $syncTransports = array_filter($transports, fn (array $transport): bool => $transport['driver'] === 'sync');
        $status = 'qualified';

        if ($databaseTransports !== []) {
            $problemCount = count($problems);

            if ($once) {
                $problems[] = 'queue:work --once and queue:listen do not enforce the qualified native job timeout; use daemon queue:work';
            }

            if (! $this->supportsTimeouts()) {
                $problems[] = 'PHP CLI requires PCNTL with pcntl_async_signals, pcntl_signal and pcntl_alarm to enforce job timeouts';
            }

            foreach ($databaseTransports as $transport) {
                $configuredRetryAfter = $transport['retry_after'];
                $retryAfter = is_int($configuredRetryAfter) || is_string($configuredRetryAfter)
                    ? filter_var($configuredRetryAfter, FILTER_VALIDATE_INT)
                    : false;

                if ($timeout <= 0 || $retryAfter === false || $retryAfter <= $timeout) {
                    $problems[] = "{$transport['connection']}: timeout must be positive and strictly less than retry_after (a positive integer)";
                }
            }

            if (count($problems) > $problemCount) {
                $status = 'unsafe';
            }
        }

        if ($syncTransports !== [] && ($databaseTransports !== [] || count($transports) !== 1)) {
            $problems[] = 'mixed or composite sync processing is unqualified for asynchronous worker timeout safety';
        }

        $effectiveTransports = array_map(fn (array $transport): string => $transport['connection'].':'.$transport['driver'], $transports);
        $prefix = "Queue connection {$connection}; effective transports: ".($effectiveTransports === [] ? 'unresolved' : implode(', ', $effectiveTransports)).'. ';

        if ($problems !== []) {
            return ['status' => $status === 'unsafe' ? 'unsafe' : 'unsupported', 'transports' => $effectiveTransports, 'detail' => $prefix.'Worker refused: '.implode('; ', array_unique($problems)).'. Qualify the configured transports and CLI runtime before asynchronous processing.'];
        }

        if ($syncTransports !== []) {
            return ['status' => 'synchronous', 'transports' => $effectiveTransports, 'detail' => $prefix.'Synchronous dispatch; native daemon timeout enforcement is not applicable.'];
        }

        return ['status' => 'qualified', 'transports' => $effectiveTransports, 'detail' => $prefix.'All configured transports satisfy the native daemon worker timeout contract; job-specific timeouts must also remain below retry_after.'];
    }

    /**
     * @param  list<string>  $ancestors
     * @param  list<array{connection: string, driver: string, retry_after: mixed}>  $transports
     * @param  list<string>  $problems
     */
    private function resolve(string $connection, array $ancestors, array &$transports, array &$problems): void
    {
        if (in_array($connection, $ancestors, true)) {
            $problems[] = 'cyclic failover reference: '.implode(' -> ', [...$ancestors, $connection]);

            return;
        }

        $reference = app(QueueConnectionResolution::class)->resolve($connection, false);
        if (! $reference['supported']) {
            $problems[] = "{$connection}: ".$reference['detail'];

            return;
        }

        $configuration = $reference['configuration'];
        $driver = $configuration['driver'];

        if ($driver === 'failover') {
            $children = $configuration['connections'] ?? null;

            if (! is_array($children) || ! array_is_list($children) || $children === []) {
                $problems[] = "{$connection}: failover requires a nonempty ordered list of connection names";

                return;
            }

            foreach ($children as $child) {
                if (! is_string($child) || $child === '') {
                    $problems[] = "{$connection}: malformed failover child name";

                    continue;
                }

                $this->resolve($child, [...$ancestors, $connection], $transports, $problems);
            }

            return;
        }

        $transports[] = ['connection' => $connection, 'driver' => $driver, 'retry_after' => $configuration['retry_after'] ?? null];

        if (! in_array($driver, ['database', 'sync'], true)) {
            $problems[] = "{$connection}: unsupported transport {$driver}; native worker timeout safety has not been qualified";
        }
    }
}
