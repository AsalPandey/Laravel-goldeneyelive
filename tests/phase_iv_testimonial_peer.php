<?php

use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseMutationRejected;
use Illuminate\Contracts\Console\Kernel;

require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['goldeneye.phase_iv_courses' => false, 'goldeneye.phase_iv_blog' => false, 'goldeneye.phase_iv_testimonials' => true]);
$command = json_decode(file_get_contents($argv[1].'.json'), true, flags: JSON_THROW_ON_ERROR);
file_put_contents($argv[1].'.ready', 'ready');
$deadline = microtime(true) + 20;
while (! is_file($argv[1]) && microtime(true) < $deadline) {
    usleep(20000);
}
if (! is_file($argv[1])) {
    throw new RuntimeException('Testimonial peer gate timed out.');
}
try {
    $mutation = app(CourseMutation::class);
    $result = match ($command['operation']) {
        'rename' => $mutation->saveTestimonial($command['receipt'], 'peer', $command['id'], $command['attributes']),
        'toggle' => $mutation->toggleTestimonial($command['receipt'], 'peer', $command['id']),
        'snapshot' => app(ManagedCourseMedia::class)->snapshot($command['id'], 'public', 'testimonial'),
        'delete' => $mutation->deleteTestimonial($command['receipt'], 'peer', $command['id']),
        'assign' => $mutation->save($command['receipt'], 'peer', $command['id'], $command['attributes'], null),
    };
    echo json_encode(['result' => $result], JSON_THROW_ON_ERROR);
} catch (CourseMutationRejected $error) {
    echo json_encode(['rejected' => $error->field, 'message' => $error->getMessage()], JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    fwrite(STDERR, $error::class.': '.$error->getMessage());
    exit(1);
}
