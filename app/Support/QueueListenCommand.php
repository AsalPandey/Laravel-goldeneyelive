<?php

namespace App\Support;

use Illuminate\Queue\Console\ListenCommand;

class QueueListenCommand extends ListenCommand
{
    public function handle(): int
    {
        app(QueueWorkerSafety::class)->assertCanWork(
            $this->argument('connection'),
            (int) $this->option('timeout'),
            true,
        );

        return (int) parent::handle();
    }
}
