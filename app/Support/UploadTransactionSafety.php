<?php

namespace App\Support;

use Closure;
use Illuminate\Container\Attributes\Scoped;
use Illuminate\Contracts\Events\Dispatcher as EventDispatcher;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionRolledBack;
use Illuminate\Events\Dispatcher;
use ReflectionProperty;
use Throwable;
use WeakMap;

#[Scoped]
final class UploadTransactionSafety
{
    /** @var WeakMap<DatabaseTransactionRecord, bool> */
    private WeakMap $roots;

    /** @var WeakMap<Connection, list<UploadTransactionAttempt>> */
    private WeakMap $attempts;

    /** @var WeakMap<Closure, UploadTransactionAttempt> */
    private WeakMap $compensationCallbacks;

    public function __construct()
    {
        $this->roots = new WeakMap;
        $this->attempts = new WeakMap;
        $this->compensationCallbacks = new WeakMap;
    }

    public function beginAttempt(Connection $connection): UploadTransactionAttempt
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        $this->bindCallbacksToConnection($connection);
        $attempt = new UploadTransactionAttempt($connection, $this);
        $this->attempts[$connection] = [...($this->attempts[$connection] ?? []), $attempt];

        return $attempt;
    }

    /** Laravel's callback manager is global, even for ordinary non-upload transactions. */
    public function bindCallbacksToConnection(Connection $connection): void
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        $manager = (new ReflectionProperty(Connection::class, 'transactionsManager'))->getValue($connection);
        if ($manager instanceof DatabaseTransactionsManager && ! $manager instanceof UploadRollbackTransactionsManager) {
            $connection->setTransactionManager(new UploadRollbackTransactionsManager($manager, $connection));
        }
    }

    public function compensationCallback(Closure $callback, UploadTransactionAttempt $attempt): Closure
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        $guarded = function () use ($callback, $attempt): void {
            app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
            if (! $attempt->consumeRollbackCompensationAuthorization() && $attempt->root !== null) {
                $this->uncertain($attempt->root);
            }
            $callback();
        };
        $this->compensationCallbacks[$guarded] = $attempt;

        return $guarded;
    }

    public function compensationAttempt(callable $callback): ?UploadTransactionAttempt
    {
        return $callback instanceof Closure ? ($this->compensationCallbacks[$callback] ?? null) : null;
    }

    public function isCompensationCallback(callable $callback): bool
    {
        return $callback instanceof Closure && isset($this->compensationCallbacks[$callback]);
    }

    /**
     * Inspect the whole original root before an earlier internal callback can delete bytes.
     * Detached helper batches supply their callbacks because framework retirement removes records.
     *
     * @param  list<callable>  $callbacks
     */
    public function protectRollback(Connection $connection, DatabaseTransactionRecord $root, array $callbacks = [], ?UploadTransactionAttempt $attempt = null): bool
    {
        try {
            $manager = (new ReflectionProperty(Connection::class, 'transactionsManager'))->getValue($connection);
            if ($manager instanceof UploadRollbackTransactionsManager) {
                $manager = $manager->underlyingManager();
            }
            if (! $manager instanceof DatabaseTransactionsManager || $manager !== app('db.transactions')) {
                throw new \RuntimeException('Upload rollback manager continuity is unavailable.');
            }
            foreach ($manager->getPendingTransactions()->merge($manager->getCommittedTransactions()) as $record) {
                if ($record->connection !== $root->connection) {
                    continue;
                }
                for ($ancestor = $record; $ancestor !== null && $ancestor !== $root; $ancestor = $ancestor->parent) {
                    // Exact root identity excludes later independent transactions on this connection.
                }
                if ($ancestor === $root) {
                    array_push($callbacks, ...$record->getCallbacksForRollback());
                }
            }
            $arbitrary = $this->hasRollbackListeners($connection->getEventDispatcher());
            foreach ($callbacks as $callback) {
                $arbitrary = $arbitrary || ! $this->isCompensationCallback($callback);
            }
        } catch (Throwable) {
            $arbitrary = true;
        }
        if (! $arbitrary) {
            return false;
        }
        $this->uncertain($root);
        if ($attempt !== null) {
            $attempt->arbitraryRollbackCode();
            $this->rollbackCallbacks($connection, $attempt);
        } else {
            foreach ($this->attempts[$connection] ?? [] as $active) {
                $active->descendantRollbackCallbacks();
            }
        }

        return true;
    }

    /** Dispatcher proxies must expose their delegate; interface and wildcard listeners count too. */
    public function hasRollbackListeners(?EventDispatcher $dispatcher): bool
    {
        if ($dispatcher === null) {
            return false;
        }
        if ($dispatcher instanceof UploadTransactionAttempt) {
            return $dispatcher->hasRollbackListeners();
        }
        if ($dispatcher instanceof Dispatcher) {
            return $dispatcher->getListeners(TransactionRolledBack::class) !== [];
        }

        return true;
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
