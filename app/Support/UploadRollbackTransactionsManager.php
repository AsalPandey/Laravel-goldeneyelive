<?php

namespace App\Support;

use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Support\Collection;
use ReflectionProperty;

/** Retire only the original root batch before callbacks can open a replacement root. */
final class UploadRollbackTransactionsManager extends DatabaseTransactionsManager
{
    public function __construct(private readonly DatabaseTransactionsManager $manager, private readonly Connection $connection) {}

    public function underlyingManager(): DatabaseTransactionsManager
    {
        return $this->manager;
    }

    public function begin(mixed $connection, mixed $level): void
    {
        $this->manager->begin($connection, $level);
    }

    public function commit(mixed $connection, mixed $levelBeingCommitted, mixed $newTransactionLevel): mixed
    {
        $pdo = $this->connection->getRawPdo();
        if ($connection === $this->connection->getName() && $pdo instanceof TracksUploadTransactionContinuity) {
            $pdo->completedNativeCommit($this->connection, (int) $levelBeingCommitted, (int) $newTransactionLevel);
        }

        return $this->manager->commit($connection, $levelBeingCommitted, $newTransactionLevel);
    }

    public function stageTransactions(mixed $connection, mixed $levelBeingCommitted): void
    {
        $this->manager->stageTransactions($connection, $levelBeingCommitted);
    }

    public function rollback(mixed $connection, mixed $newTransactionLevel): void
    {
        if ($newTransactionLevel !== 0) {
            $this->manager->rollback($connection, $newTransactionLevel);

            return;
        }
        $currentProperty = new ReflectionProperty(DatabaseTransactionsManager::class, 'currentTransaction');
        $current = $currentProperty->getValue($this->manager);
        $records = $this->manager->getCommittedTransactions()->filter(fn (DatabaseTransactionRecord $record): bool => $record->connection === $connection);
        for ($record = $current[$connection] ?? null; $record !== null; $record = $record->parent) {
            $records->push($record);
        }
        $records = $records->sortByDesc(fn (DatabaseTransactionRecord $record): int => $record->level);
        $safety = app(UploadTransactionSafety::class);
        $callbacks = $records->flatMap(fn (DatabaseTransactionRecord $record): array => $record->getCallbacksForRollback())->all();
        $protectedRoots = new \WeakMap;
        foreach ($records as $record) {
            $root = $record;
            while ($root->parent !== null) {
                $root = $root->parent;
            }
            if (! isset($protectedRoots[$root])) {
                $safety->protectRollback($this->connection, $root, $callbacks);
                $protectedRoots[$root] = true;
            }
        }
        $current[$connection] = null;
        $currentProperty->setValue($this->manager, $current);
        foreach (['pendingTransactions', 'committedTransactions'] as $propertyName) {
            $property = new ReflectionProperty(DatabaseTransactionsManager::class, $propertyName);
            $property->setValue($this->manager, $property->getValue($this->manager)
                ->reject(fn (DatabaseTransactionRecord $record): bool => $record->connection === $connection)->values());
        }
        foreach ($records as $record) {
            $record->executeCallbacksForRollback();
        }
    }

    public function addCallback(mixed $callback): void
    {
        if ($record = $this->callbackApplicableTransactions()->last()) {
            $record->addCallback($callback);
        } else {
            $callback();
        }
    }

    public function addCallbackForRollback(mixed $callback): void
    {
        $this->callbackApplicableTransactions()->last()?->addCallbackForRollback($callback);
    }

    public function callbackApplicableTransactions(): Collection
    {
        return $this->manager->callbackApplicableTransactions()
            ->filter(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName());
    }

    public function afterCommitCallbacksShouldBeExecuted(mixed $level): bool
    {
        return $this->manager->afterCommitCallbacksShouldBeExecuted($level);
    }

    public function getPendingTransactions(): Collection
    {
        return $this->manager->getPendingTransactions();
    }

    public function getCommittedTransactions(): Collection
    {
        return $this->manager->getCommittedTransactions();
    }
}
