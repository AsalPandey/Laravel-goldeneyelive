<?php

namespace App\Services {
    /** Exact UTC boundary control is confined to this isolated test process. */
    function gmdate(string $format, ?int $timestamp = null): string
    {
        if ($format === 'Y-m-d H:i:s' && $timestamp === null && isset($GLOBALS['noticeCorrectionClock'])) {
            $clock = $GLOBALS['noticeCorrectionClock'];
            $value = empty($GLOBALS['noticeCorrectionClockReads']) ? $clock['metadata'] : $clock['publication'];
            $GLOBALS['noticeCorrectionClockReads'][] = $value;

            return $value;
        }

        return \gmdate($format, $timestamp);
    }
}

namespace {
    use App\Services\CourseMutation;
    use Illuminate\Contracts\Console\Kernel;

    require dirname(__DIR__).'/vendor/autoload.php';
    $app = require dirname(__DIR__).'/bootstrap/app.php';
    $app->make(Kernel::class)->bootstrap();
    config(['goldeneye.phase_iv_notices' => true, 'goldeneye.phase_iv_courses' => false]);
    $command = json_decode(file_get_contents($argv[1]), true, flags: JSON_THROW_ON_ERROR);
    if (isset($command['clock'])) {
        $GLOBALS['noticeCorrectionClock'] = $command['clock'];
    }
    file_put_contents($argv[1].'.started', json_encode(['pid' => getmypid(), 'utc' => gmdate('Y-m-d H:i:s')], JSON_THROW_ON_ERROR));
    $mutation = app(CourseMutation::class);
    try {
        $result = $mutation->saveNotice($command['receipt'], 'correction-peer', $command['id'], $command['attributes']);
        echo json_encode(['result' => $result, 'outcome' => $mutation->lastOutcome, 'clock_reads' => $GLOBALS['noticeCorrectionClockReads'] ?? []], JSON_THROW_ON_ERROR);
    } catch (Throwable $error) {
        fwrite(STDERR, $error::class.': '.$error->getMessage());
        exit(1);
    }
}
