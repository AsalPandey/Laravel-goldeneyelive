<?php

namespace Tests\Feature;

use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingHandleExceptions;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Bootstrap\HandleExceptions;
use Tests\TestCase;

final class SharedHostingFatalBootstrapTest extends TestCase
{
    public function test_actual_bootstrap_selects_the_application_shutdown_handler(): void
    {
        $this->assertInstanceOf(SharedHostingHandleExceptions::class, $this->app->make(HandleExceptions::class));
    }

    public function test_sensitive_shutdown_does_not_resolve_the_exception_handler(): void
    {
        $resolved = 0;
        $this->app->beforeResolving(ExceptionHandler::class, static function () use (&$resolved): void {
            $resolved++;
        });
        $lease = NativeMutationBoundary::acquireCallerRoot();
        try {
            $this->app->make(HandleExceptions::class)->handleShutdown();
            $this->assertSame(0, $resolved);
        } finally {
            NativeMutationBoundary::releaseCallerRoot($lease);
        }
    }

    public function test_reviewed_framework_shutdown_source_and_early_registration_have_not_drifted(): void
    {
        $this->assertSame('11c99b2e76848f25b0424738ada27356d66aa85291ce0d7ab4496adc8cae03fa', hash_file('sha256', base_path('vendor/laravel/framework/src/Illuminate/Foundation/Bootstrap/HandleExceptions.php')));
        $source = file_get_contents(base_path('bootstrap/app.php'));
        $binding = '$application->singleton(HandleExceptions::class, SharedHostingHandleExceptions::class);';
        $this->assertSame(1, substr_count($source, $binding));
        $this->assertLessThan(strpos($source, $binding), strpos($source, 'class_exists(NativeMutationBoundary::class)'));
        $this->assertLessThan(strpos($source, 'return $application'), strpos($source, $binding));
    }
}
