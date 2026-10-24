<?php

use App\Http\Middleware\CaptureBrandingResponse;
use App\Http\Middleware\CheckImageSize;
use App\Http\Middleware\EnforceReleaseContainment;
use App\Http\Middleware\SecurityHeaders;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingHandleExceptions;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\HandleExceptions;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

$application = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);
        $middleware->web(append: [CaptureBrandingResponse::class]);
        $middleware->prependToPriorityList(SubstituteBindings::class, RoleMiddleware::class);
        $middleware->prependToPriorityList(SubstituteBindings::class, EnforceReleaseContainment::class);

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'image.limit' => CheckImageSize::class,
            'release.containment' => EnforceReleaseContainment::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['otp']);
    })->create();

class_exists(NativeMutationBoundary::class);
$application->singleton(HandleExceptions::class, SharedHostingHandleExceptions::class);

return $application;
