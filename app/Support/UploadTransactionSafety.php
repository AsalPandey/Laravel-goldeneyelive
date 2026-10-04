<?php

namespace App\Support;

use Illuminate\Container\Attributes\Scoped;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use WeakMap;

#[Scoped]
final class UploadTransactionSafety
{
    /** @var WeakMap<DatabaseTransactionRecord, bool> */
    private WeakMap $roots;

    public function __construct()
    {
        $this->roots = new WeakMap;
    }

    public function beginAttempt(Connection $connection): UploadTransactionAttempt
    {
        return new UploadTransactionAttempt($connection, $this);
    }

    public function uncertain(DatabaseTransactionRecord $root): void
    {
        $this->roots[$root] = true;
    }

    public function root(Connection $connection): DatabaseTransactionRecord
    {
        $root = app('db.transactions')->getPendingTransactions()
            ->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $connection->getName());
        while ($root->parent !== null) {
            $root = $root->parent;
        }
        if (! isset($this->roots[$root])) {
            $this->roots[$root] = false;
        }

        return $root;
    }

    /** Record the attempt before native commit or user committing listeners run. */
    public function committing(Connection $connection): void
    {
        if ($connection->transactionLevel() !== 1) {
            return;
        }
        $root = app('db.transactions')->getPendingTransactions()
            ->first(fn (DatabaseTransactionRecord $record): bool => $record->connection === $connection->getName() && $record->level === 1);
        if ($root !== null && isset($this->roots[$root])) {
            $this->roots[$root] = true;
        }
    }

    /** Clear uncertainty only after positive rollback evidence for the original work. */
    public function confirmedRollback(DatabaseTransactionRecord $root): void
    {
        $this->roots[$root] = false;
    }

    public function mustRetain(DatabaseTransactionRecord $root): bool
    {
        return $this->roots[$root] ?? true;
    }
}
