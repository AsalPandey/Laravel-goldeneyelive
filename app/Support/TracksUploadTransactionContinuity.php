<?php

namespace App\Support;

use Illuminate\Database\Connection;

interface TracksUploadTransactionContinuity
{
    public function nativeTransactionGeneration(): int;

    public function protectNativeCommit(UploadTransactionAttempt $attempt): void;

    public function retireNativeCommit(UploadTransactionAttempt $attempt): void;

    public function completedNativeCommit(Connection $connection, int $levelBeingCommitted, int $newLevel): void;
}
