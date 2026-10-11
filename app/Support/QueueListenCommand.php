<?php

namespace App\Support;

use Illuminate\Queue\Console\ListenCommand;

class QueueListenCommand extends ListenCommand
{
    public function handle(): int
    {
        app(QueueWorkerSafety::class)->assertCanWork(
            (string) ($this->argument('connection') ?: config('queue.default')),
            (int) $this->option('timeout'),
            true,
        );

        return (int) parent::handle();
    }
}
