<?php

namespace Tests\Feature;

use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingFatalProcessTest extends TestCase
{
    /** @return iterable<string, array{string, bool}> */
    public static function fatalPhases(): iterable
    {
        yield 'before native begin' => ['before_begin', true];
        yield 'active native interval' => ['interval', true];
        yield 'after interval while caller lives' => ['caller', true];
        yield 'memory exhaustion in interval' => ['memory', true];
        yield 'ordinary inactive fatal reports' => ['inactive', false];
        yield 'after caller disposition reports' => ['terminal', false];
    }

    #[DataProvider('fatalPhases')]
    public function test_actual_early_bootstrap_fatal_boundary(string $phase, bool $protected): void
    {
        $directory = sys_get_temp_dir().'/ge-fatal-'.bin2hex(random_bytes(8));
        mkdir($directory, 0700);
        $database = $directory.'/caller.sqlite';
        $marker = $directory.'/callbacks';
        $fatal = $directory.'/fatal.php';
        $script = $directory.'/child.php';
        file_put_contents($fatal, '<?php function phase_iv_fatal(): void {} function phase_iv_fatal(): void {}');
        file_put_contents($script, <<<'PHP'
<?php
require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
[$script, $database, $marker, $fatal, $phase] = $argv;
register_shutdown_function(static function () use ($marker): void {
    $error = error_get_last();
    file_put_contents($marker.'.fatal', json_encode(['type' => $error['type'] ?? null, 'message' => $error['message'] ?? null]));
});
$caller = new PDO('sqlite:'.$database, options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$caller->exec('CREATE TABLE sentinels (value TEXT NOT NULL)');
$app->bind(Illuminate\Contracts\Debug\ExceptionHandler::class, static function () use ($caller, $marker): Illuminate\Contracts\Debug\ExceptionHandler {
    file_put_contents($marker, "resolve\n", FILE_APPEND);
    if ($caller->inTransaction()) {
        $caller->commit();
    }
    return new class($marker) implements Illuminate\Contracts\Debug\ExceptionHandler {
        public function __construct(private string $marker) {}
        public function report(Throwable $exception): void { file_put_contents($this->marker, "report\n", FILE_APPEND); }
        public function shouldReport(Throwable $exception): bool { return true; }
        public function render(mixed $request, Throwable $exception): Symfony\Component\HttpFoundation\Response { throw new LogicException('Unexpected HTTP fatal rendering.'); }
        public function renderForConsole(mixed $output, Throwable $exception): void { file_put_contents($this->marker, "render\n", FILE_APPEND); }
    };
});
if ($phase !== 'inactive') {
    $lease = App\Support\NativeMutationBoundary::acquireCallerRoot();
}
if ($phase !== 'before_begin') {
    $caller->beginTransaction();
    $caller->exec("INSERT INTO sentinels (value) VALUES ('pending')");
}
if ($phase === 'interval' || $phase === 'memory' || $phase === 'caller') {
    $state = App\Support\NativeMutationBoundary::enter();
    if ($phase === 'caller') {
        App\Support\NativeMutationBoundary::leave($state);
    }
}
if ($phase === 'terminal') {
    $caller->rollBack();
    App\Support\NativeMutationBoundary::releaseCallerRoot($lease);
}
if ($phase === 'memory') {
    ini_set('memory_limit', '96M');
    $pressure = [];
    while (true) {
        $pressure[] = str_repeat('x', 1048576);
    }
}
require $fatal;
PHP);
        try {
            $process = new Process([PHP_BINARY, '-d', 'display_errors=0', '-d', 'log_errors=1', '-d', 'zend.exception_ignore_args=1', $script, $database, $marker, $fatal, $phase], base_path());
            $process->setTimeout(30);
            $process->run();
            $this->assertNotSame(0, $process->getExitCode(), $process->getErrorOutput());
            $fatalError = json_decode(file_get_contents($marker.'.fatal'), true, flags: JSON_THROW_ON_ERROR);
            $this->assertContains($fatalError['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR]);
            $this->assertStringContainsString($phase === 'memory' ? 'Allowed memory size' : 'Cannot redeclare', $fatalError['message']);
            $observer = new PDO('sqlite:'.$database);
            $count = (int) $observer->query('SELECT COUNT(*) FROM sentinels')->fetchColumn();
            $observer = null;
            if ($protected) {
                $this->assertFileDoesNotExist($marker);
                $this->assertSame(0, $count, 'No fatal callback may commit the caller sentinel.');
            } else {
                $this->assertSame(['resolve', 'report', 'resolve', 'render'], explode("\n", trim(file_get_contents($marker))));
                $this->assertSame($phase === 'inactive' ? 1 : 0, $count);
            }
        } finally {
            $this->app['files']->deleteDirectory($directory);
        }
    }
}
