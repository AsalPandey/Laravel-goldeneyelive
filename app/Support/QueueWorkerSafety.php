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

    public function assertCanWork(string $connection, int $timeout, bool $once = false): void
    {
        if (config("queue.connections.{$connection}.driver") !== 'database') {
            return;
        }

        if ($once) {
            throw new \RuntimeException('Database queue worker refused: queue:work --once and queue:listen do not enforce the qualified native job timeout. Use queue:work with a qualified PCNTL-capable CLI runtime.');
        }

        if (! $this->supportsTimeouts()) {
            throw new \RuntimeException('Database queue worker refused: PHP CLI requires PCNTL with pcntl_async_signals, pcntl_signal and pcntl_alarm to enforce job timeouts. Qualify the worker runtime before enabling asynchronous processing; production queue strategy remains an owner decision.');
        }

        $retryAfter = (int) config("queue.connections.{$connection}.retry_after");

        if ($timeout <= 0 || $retryAfter <= $timeout) {
            throw new \RuntimeException('Database queue worker refused: timeout must be positive and strictly less than retry_after. Job-specific timeouts must also remain below retry_after.');
        }
    }
}
