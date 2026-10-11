<?php

namespace App\Support;

use Illuminate\Queue\Console\WorkCommand;

class QueueWorkCommand extends WorkCommand
{
    public function handle(): int
    {
        app(QueueWorkerSafety::class)->assertCanWork(
            $this->argument('connection'),
            (int) $this->option('timeout'),
            (bool) $this->option('once'),
        );

        return (int) parent::handle();
    }
}
