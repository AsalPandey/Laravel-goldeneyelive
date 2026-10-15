<?php

namespace Tests\Unit;

use App\Support\NativeMutationBoundary;
use LogicException;
use PHPUnit\Framework\TestCase;

final class NativeMutationBoundaryTest extends TestCase
{
    public function test_child_restores_global_state_without_releasing_caller_roots(): void
    {
        $gcEnabled = gc_enabled();
        $reporting = error_reporting();
        $warnings = 0;
        $handler = static function () use (&$warnings): bool {
            $warnings++;

            return true;
        };
        set_error_handler($handler, E_USER_WARNING);
        $firstRoot = NativeMutationBoundary::acquireCallerRoot();
        $secondRoot = NativeMutationBoundary::acquireCallerRoot();

        try {
            $state = NativeMutationBoundary::enter();
            try {
                $this->assertFalse(gc_enabled());
                $this->assertTrue(NativeMutationBoundary::active());
                trigger_error('Suppressed native-interval warning.', E_USER_WARNING);
                $this->assertSame(0, $warnings);
            } finally {
                NativeMutationBoundary::leave($state);
            }
            $this->assertSame($gcEnabled, gc_enabled());
            $this->assertSame($reporting, error_reporting());
            $this->assertSame($handler, get_error_handler());
            NativeMutationBoundary::releaseCallerRoot($firstRoot);
            $this->assertTrue(NativeMutationBoundary::active());
            NativeMutationBoundary::releaseCallerRoot($secondRoot);
            $this->assertFalse(NativeMutationBoundary::active());
        } finally {
            restore_error_handler();
        }
    }

    public function test_initially_disabled_gc_stays_disabled(): void
    {
        $gcEnabled = gc_enabled();
        gc_disable();
        try {
            $state = NativeMutationBoundary::enter();
            NativeMutationBoundary::leave($state);
            $this->assertFalse(gc_enabled());
        } finally {
            if ($gcEnabled) {
                gc_enable();
            }
        }
    }

    public function test_reentry_cannot_clear_the_existing_interval(): void
    {
        $state = NativeMutationBoundary::enter();
        try {
            try {
                NativeMutationBoundary::enter();
                $this->fail('Reentry must reject.');
            } catch (LogicException) {
                $this->assertTrue(NativeMutationBoundary::active());
                $this->assertFalse(gc_enabled());
            }
        } finally {
            NativeMutationBoundary::leave($state);
        }
        $this->assertFalse(NativeMutationBoundary::active());
    }

    public function test_releasing_a_lease_twice_does_not_release_another_root(): void
    {
        $first = NativeMutationBoundary::acquireCallerRoot();
        $second = NativeMutationBoundary::acquireCallerRoot();
        NativeMutationBoundary::releaseCallerRoot($first);
        try {
            try {
                NativeMutationBoundary::releaseCallerRoot($first);
                $this->fail('Double release must reject.');
            } catch (LogicException) {
                $this->assertTrue(NativeMutationBoundary::active());
            }
        } finally {
            NativeMutationBoundary::releaseCallerRoot($second);
        }
    }

    public function test_fiber_origin_rejects_without_changing_global_state(): void
    {
        $gc = gc_enabled();
        $mask = error_reporting();
        $handler = get_error_handler();
        $rejected = false;
        $fiber = new \Fiber(static function () use (&$rejected): void {
            try {
                NativeMutationBoundary::enter();
            } catch (LogicException) {
                $rejected = true;
            }
        });
        $fiber->start();
        $this->assertTrue($rejected);
        $this->assertFalse(NativeMutationBoundary::active());
        $this->assertSame($gc, gc_enabled());
        $this->assertSame($mask, error_reporting());
        $this->assertSame($handler, get_error_handler());
    }

    public function test_automatic_gc_pressure_cannot_finalize_cycles_inside_the_interval(): void
    {
        $gc = gc_enabled();
        gc_enable();
        gc_collect_cycles();
        $runs = gc_status()['runs'];
        $finalized = 0;
        $state = NativeMutationBoundary::enter();
        try {
            for ($index = 0; $index < 25000; $index++) {
                $cycle = new class($finalized)
                {
                    public mixed $self;

                    public function __construct(private int &$finalized)
                    {
                        $this->self = $this;
                    }

                    public function __destruct()
                    {
                        $this->finalized++;
                    }
                };
                unset($cycle);
            }
            $this->assertSame(0, $finalized);
            $this->assertSame($runs, gc_status()['runs']);
        } finally {
            NativeMutationBoundary::leave($state);
        }
        $this->assertSame(0, $finalized, 'Leaving restores the flag without explicitly collecting.');
        gc_collect_cycles();
        $this->assertSame(25000, $finalized);
        if (! $gc) {
            gc_disable();
        }
    }

    public function test_collector_origin_rejects_before_a_native_interval_can_be_entered(): void
    {
        $rejected = false;
        $cycle = new class($rejected)
        {
            public mixed $self;

            public function __construct(private bool &$rejected)
            {
                $this->self = $this;
            }

            public function __destruct()
            {
                try {
                    NativeMutationBoundary::enter();
                } catch (LogicException) {
                    $this->rejected = true;
                }
            }
        };
        unset($cycle);
        gc_collect_cycles();
        $this->assertTrue($rejected);
        $this->assertFalse(NativeMutationBoundary::active());
    }
}
