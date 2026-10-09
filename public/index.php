<?php

use App\Support\CaptureHttpRequest;
use Illuminate\Foundation\Application;
use Symfony\Component\HttpFoundation\Response;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$request = CaptureHttpRequest::capture();

if ($request instanceof Response) {
    $request->send();

    return;
}

$app->handleRequest($request);
