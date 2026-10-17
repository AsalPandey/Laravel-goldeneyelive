<?php

use App\Models\Course;
use Illuminate\Contracts\Console\Kernel;

require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['goldeneye.phase_iv_courses' => false, 'goldeneye.phase_iv_blog' => true]);
$command = json_decode(file_get_contents($argv[1].'.json'), true, 512, JSON_THROW_ON_ERROR);
file_put_contents($argv[1].'.ready', 'ready');
$deadline = microtime(true) + 20;
while (! is_file($argv[1]) && microtime(true) < $deadline) {
    usleep(20000);
}
if (! is_file($argv[1])) {
    throw new RuntimeException('Blog correction peer gate timed out.');
}
try {
    $course = Course::findOrFail($command['course']);
    $result = $command['or_fail']
        ? $course->blogs()->syncOrFail($command['blogs'])
        : $course->blogs()->sync($command['blogs']);
    echo json_encode($result, JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    fwrite(STDERR, $error::class.': '.$error->getMessage());
    exit(1);
}
