<?php

namespace App\Support;

use App\Concerns\ProvesUploadRollback;
use Illuminate\Database\SQLiteConnection;

/** Validate the actual write-handle selection after event return values retire. */
final class UploadTransactionSqliteConnection extends SQLiteConnection implements GuardsUploadTransactionCommit
{
    use ProvesUploadRollback;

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

    /** Preserve Laravel 13's commit ordering, gating only the irreversible root operation. */
    public function commit(): void
    {
        if ($this->transactionLevel() === 1) {
            $this->fireConnectionEvent('committing');
            $pdo = $this->getPdo();
            foreach ($this->commitGuards as $attempt) {
                $attempt->confirmCommitOwnership();
            }
            $pdo->commit();
        }

        [$levelBeingCommitted, $this->transactions] = [
            $this->transactions,
            max(0, $this->transactions - 1),
        ];
        $this->transactionsManager?->commit($this->getName(), $levelBeingCommitted, $this->transactions);
        $this->fireConnectionEvent('committed');
    }
}
