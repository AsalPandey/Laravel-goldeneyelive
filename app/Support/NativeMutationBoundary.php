<?php

namespace App\Support;

use LogicException;

final class NativeMutationBoundary
{
    private static int $sequence = 0;

    private static ?int $interval = null;

    private static int $callerRootCount = 0;

    /** @var array<int, true> */
    private static array $callerRoots = [];

    public static function active(): bool
    {
        return self::$interval !== null || self::$callerRootCount !== 0;
    }

    /** Acquire before caller begin; release only after the whole native root is disposed. */
    public static function acquireCallerRoot(): int
    {
        self::$callerRootCount++;
        $identity = ++self::$sequence;
        self::$callerRoots[$identity] = true;

        return $identity;
    }

    public static function releaseCallerRoot(int $identity): void
    {
        if (! isset(self::$callerRoots[$identity])) {
            throw new LogicException('The caller root lease is absent or already released.');
        }

        unset(self::$callerRoots[$identity]);
        self::$callerRootCount--;
    }

    /** @return array{identity: int, gc: bool, reporting: int} */
    public static function enter(): array
    {
        if (self::$interval !== null) {
            throw new LogicException('Native mutation intervals cannot be reentered.');
        }

        self::$interval = ++self::$sequence;
        $gcEnabled = \gc_enabled();
        \gc_disable();

        if (\gc_status()['running'] || \Fiber::getCurrent() !== null) {
            if ($gcEnabled) {
                \gc_enable();
            }
            self::$interval = null;

            throw new LogicException('Mutation cannot enter a collector or Fiber origin.');
        }

        \set_error_handler(null);
        $reporting = \error_reporting(0);

        return ['identity' => self::$interval, 'gc' => $gcEnabled, 'reporting' => $reporting];
    }

    /**
     * Native statements, PDO and required receipt observation must already be disposed.
     *
     * @param  array{identity: int, gc: bool, reporting: int}  $state
     */
    public static function leave(array $state): void
    {
        if (self::$interval !== $state['identity']) {
            throw new LogicException('Native mutation interval identity does not match.');
        }

        \restore_error_handler();
        \error_reporting($state['reporting']);
        if ($state['gc']) {
            \gc_enable();
        }
        self::$interval = null;
    }
}
