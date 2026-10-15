<?php

namespace App\Support;

use Illuminate\Foundation\Bootstrap\HandleExceptions;

final class SharedHostingHandleExceptions extends HandleExceptions
{
    public function handleShutdown(): void
    {
        if (NativeMutationBoundary::active()) {
            self::$reservedMemory = null;

            return;
        }

        parent::handleShutdown();
    }
}
