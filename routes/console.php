<?php

use App\Support\QueueWorkerSafety;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('queue:work --stop-when-empty --tries=3 --timeout=60')
    ->everyMinute()
    ->when(function (): bool {
        if (config('queue.worker_strategy') !== 'cron') {
            return false;
        }

        $safety = app(QueueWorkerSafety::class);
        $qualification = $safety->classify((string) config('queue.default'), 60);

        if ($qualification['status'] === 'synchronous') {
            return false;
        }

        $safety->assertCanWork((string) config('queue.default'), 60);

        return true;
    })
    ->before(fn () => app(QueueWorkerSafety::class)->assertCanWork((string) config('queue.default'), 60))
    ->withoutOverlapping(10);

Schedule::command('queue:prune-failed --hours=720')->daily();
