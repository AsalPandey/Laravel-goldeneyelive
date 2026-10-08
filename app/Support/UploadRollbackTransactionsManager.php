<?php

namespace App\Support;

use Closure;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Support\Collection;
use ReflectionProperty;
use Throwable;

/** Protect and retire the complete original batch before fallible rollback callbacks. */
final class UploadRollbackTransactionsManager extends DatabaseTransactionsManager
{
    /** @var list<array{callback: Closure, record: DatabaseTransactionRecord}> */
    private array $rollbackAuthorization = [];

    private ?int $rollbackTarget = null;

    private int $nativeRollbackSequence = 0;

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

    /** @return array{Collection, ?DatabaseTransactionRecord} */
    private function retiringRecords(mixed $connection, int $newTransactionLevel): array
    {
        $currentProperty = new ReflectionProperty(DatabaseTransactionsManager::class, 'currentTransaction');
        $current = $currentProperty->getValue($this->manager);
        $staged = $this->manager->getCommittedTransactions()->filter(fn (DatabaseTransactionRecord $record): bool => $record->connection === $connection);
        $records = new Collection;
        $survivor = $current[$connection] ?? null;
        if ($newTransactionLevel === 0) {
            $records = $staged;
            for ($record = $survivor; $record !== null; $record = $record->parent) {
                $records->push($record);
            }
            $records = $records->sortByDesc(fn (DatabaseTransactionRecord $record): int => $record->level);
            $survivor = null;
        } else {
            $descendants = function (DatabaseTransactionRecord $parent) use (&$descendants, $records, $staged): void {
                $children = $staged->filter(fn (DatabaseTransactionRecord $record): bool => $record->parent === $parent);
                foreach ($children as $child) {
                    $descendants($child);
                }
                foreach ($children as $child) {
                    $records->push($child);
                }
            };
            while ($survivor !== null && $survivor->level > $newTransactionLevel) {
                $descendants($survivor);
                $records->push($survivor);
                $survivor = $survivor->parent;
            }
        }

        return [$records, $survivor];
    }

    public function discardRollbackAuthorization(): void
    {
        $this->rollbackAuthorization = [];
        $this->rollbackTarget = null;
    }

    /**
     * Select exact retiring operations whose original native owner still matches.
     *
     * @return list<array{callback: Closure, record: DatabaseTransactionRecord}>
     */
    public function prepareNativeRollback(int $toLevel): array
    {
        [$records] = $this->retiringRecords($this->connection->getName(), $toLevel);
        $safety = app(UploadTransactionSafety::class);
        $candidates = [];
        foreach ($records as $record) {
            foreach ($record->getCallbacksForRollback() as $callback) {
                if ($attempt = $safety->compensationAttempt($callback)) {
                    $candidates[] = ['callback' => $callback, 'record' => $record, 'attempt' => $attempt];
                }
            }
        }
        $authorized = [];
        foreach ($candidates as $candidate) {
            try {
                if ($candidate['attempt']->proveRetiringRollback($candidate['record'], $toLevel)) {
                    $authorized[] = ['callback' => $candidate['callback'], 'record' => $candidate['record']];
                }
            } catch (Throwable) {
                // Missing or unavailable private evidence retains this operation's bytes.
            }
        }

        return $authorized;
    }

    /** @param list<array{callback: Closure, record: DatabaseTransactionRecord}> $callbacks */
    public function authorizeNativeRollback(int $toLevel, array $callbacks): void
    {
        $this->nativeRollbackSequence++;
        $this->rollbackTarget = $toLevel;
        $this->rollbackAuthorization = $callbacks;
    }

    public function nativeRollbackSequence(): int
    {
        return $this->nativeRollbackSequence;
    }

    public function rollback(mixed $connection, mixed $newTransactionLevel): void
    {
        $authorization = $connection === $this->connection->getName() && $this->rollbackTarget === (int) $newTransactionLevel
            ? $this->rollbackAuthorization : [];
        $this->discardRollbackAuthorization();
        [$records, $survivor] = $this->retiringRecords($connection, (int) $newTransactionLevel);
        $currentProperty = new ReflectionProperty(DatabaseTransactionsManager::class, 'currentTransaction');
        $current = $currentProperty->getValue($this->manager);
        $safety = app(UploadTransactionSafety::class);
        foreach ($records as $record) {
            foreach ($record->getCallbacksForRollback() as $callback) {
                if ($attempt = $safety->compensationAttempt($callback)) {
                    $authorized = false;
                    foreach ($authorization as $proof) {
                        $authorized = $authorized || ($proof['callback'] === $callback && $proof['record'] === $record);
                    }
                    if ($authorized) {
                        $attempt->authorizeRollbackCompensation();
                    } else {
                        $root = $record;
                        while ($root->parent !== null) {
                            $root = $root->parent;
                        }
                        $safety->uncertain($root);
                    }
                }
            }
        }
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
        $current[$connection] = $survivor;
        $currentProperty->setValue($this->manager, $current);
        foreach (['pendingTransactions', 'committedTransactions'] as $propertyName) {
            $property = new ReflectionProperty(DatabaseTransactionsManager::class, $propertyName);
            $property->setValue($this->manager, $property->getValue($this->manager)
                ->reject(fn (DatabaseTransactionRecord $record): bool => $records->containsStrict($record))->values());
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
