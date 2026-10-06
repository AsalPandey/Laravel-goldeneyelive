<?php

namespace App\Support;

use Closure;
use Illuminate\Container\Attributes\Scoped;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use WeakMap;

#[Scoped]
final class UploadTransactionSafety
{
    /** @var WeakMap<DatabaseTransactionRecord, bool> */
    private WeakMap $roots;

    /** @var WeakMap<Connection, list<UploadTransactionAttempt>> */
    private WeakMap $attempts;

    /** @var WeakMap<Closure, true> */
    private WeakMap $compensationCallbacks;

    public function __construct()
    {
        $this->roots = new WeakMap;
        $this->attempts = new WeakMap;
        $this->compensationCallbacks = new WeakMap;
    }

    public function beginAttempt(Connection $connection): UploadTransactionAttempt
    {
        $attempt = new UploadTransactionAttempt($connection, $this);
        $this->attempts[$connection] = [...($this->attempts[$connection] ?? []), $attempt];

        return $attempt;
    }

    public function compensationCallback(Closure $callback): Closure
    {
        $this->compensationCallbacks[$callback] = true;

        return $callback;
    }

    public function isCompensationCallback(callable $callback): bool
    {
        return $callback instanceof Closure && isset($this->compensationCallbacks[$callback]);
    }

    /** Arbitrary descendant callbacks invalidate older ancestor rollback and release boundaries. */
    public function rollbackCallbacks(Connection $connection, UploadTransactionAttempt $attempt): void
    {
        foreach ($this->attempts[$connection] ?? [] as $ancestor) {
            if ($ancestor === $attempt) {
                break;
            }
            $ancestor->descendantRollbackCallbacks();
        }
    }

    public function finishAttempt(Connection $connection, UploadTransactionAttempt $attempt): void
    {
        $remaining = array_values(array_filter($this->attempts[$connection] ?? [],
            static fn (UploadTransactionAttempt $active): bool => $active !== $attempt));
        if ($remaining === []) {
            unset($this->attempts[$connection]);
        } else {
            $this->attempts[$connection] = $remaining;
        }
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
