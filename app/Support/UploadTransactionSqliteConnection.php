<?php

namespace App\Support;

use Illuminate\Database\SQLiteConnection;

/** Validate the actual write-handle selection after event return values retire. */
final class UploadTransactionSqliteConnection extends SQLiteConnection
{
    /** @var array<int, UploadTransactionAttempt> */
    private array $commitGuards = [];

    public function protectNativeCommit(UploadTransactionAttempt $attempt): void
    {
        $this->commitGuards[spl_object_id($attempt)] = $attempt;
    }

    public function retireNativeCommit(UploadTransactionAttempt $attempt): void
    {
        unset($this->commitGuards[spl_object_id($attempt)]);
    }

    public function getPdo(): mixed
    {
        foreach ($this->commitGuards as $attempt) {
            $attempt->confirmCommitOwnership();
        }

        return parent::getPdo();
    }
}
