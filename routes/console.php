<?php

use App\Support\QueueConsumptionCoverage;
use App\Support\QueueWorkerSafety;
use Illuminate\Console\Application;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$coverage = app(QueueConsumptionCoverage::class);
$connection = config('queue.default');
$planned = $coverage->classify($connection);
$workerCommand = $planned['status'] === 'proven'
    ? $coverage->command($connection)
    : 'queue:work --stop-when-empty --tries=3 --timeout=60';

$queueEvent = Schedule::command($workerCommand)
    ->everyMinute()
    ->when(function () use (&$queueEvent, &$workerCommand, &$planned): bool {
        if (config('queue.worker_strategy') !== 'cron') {
            return false;
        }

        $safety = app(QueueWorkerSafety::class);
        $qualification = $safety->classify(config('queue.default'), 60);

        if ($qualification['status'] === 'synchronous') {
            return false;
        }

        $safety->assertCanWork(config('queue.default'), 60);
        $coverage = app(QueueConsumptionCoverage::class);
        $workerCommand = $coverage->command(config('queue.default'));
        $planned = $coverage->classify(config('queue.default'));
        $queueEvent->command = Application::formatCommandString($workerCommand);

        return true;
    })
    ->before(function () use (&$workerCommand, &$planned): void {
        app(QueueConsumptionCoverage::class)->assertScheduled($workerCommand, $planned);
    })
    ->withoutOverlapping(10);

Schedule::command('queue:prune-failed --hours=720')->daily();

Schedule::command('courses:recover --limit=25')->everyMinute()
    ->when(static fn (): bool => config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_blog') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true || config('goldeneye.phase_iv_notices') === true || config('goldeneye.phase_iv_branding') === true || config('goldeneye.phase_iv_media_vault') === true)
    ->withoutOverlapping(10);
