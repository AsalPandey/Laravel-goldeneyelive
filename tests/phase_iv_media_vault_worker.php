<?php

use App\Services\CourseMutation;
use App\Support\BrandingFieldCatalogue;
use App\Support\CourseMutationRejected;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require $argv[1].'/vendor/autoload.php';
$input = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
$app = require $argv[1].'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['database.default' => 'mysql', 'database.connections.mysql' => $input['configuration'], 'goldeneye.phase_iv_media_vault' => true, 'goldeneye.phase_iv_branding' => true]);
DB::purge();
$session = DB::selectOne('SELECT CONNECTION_ID() AS id')->id;
if ($input['delay'] ?? false) {
    usleep(200000);
}
$writer = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration($input['configuration']));
try {
    $result = $input['operation'] === 'branding'
        ? $writer->saveBranding($input['receipt'], 'test', ['hero_image' => ['value' => '', 'expected' => BrandingFieldCatalogue::version(null), 'asset' => $input['input']['asset']]])
        : $writer->vault($input['receipt'], 'test', $input['operation'], $input['input']);
    echo json_encode(['state' => 'Committed', 'session' => $session, 'result' => $result], JSON_THROW_ON_ERROR);
} catch (CourseMutationRejected $error) {
    echo json_encode(['state' => 'Rejected', 'session' => $session, 'field' => $error->field, 'message' => $error->getMessage()], JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    echo json_encode(['state' => 'Failed', 'session' => $session, 'class' => $error::class, 'code' => $error->getCode(), 'driver_code' => $error instanceof PDOException ? ($error->errorInfo[1] ?? null) : null], JSON_THROW_ON_ERROR);
}
