<?php

namespace App\Support;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Database\Events\TransactionRolledBack;
use PDO;
use ReflectionProperty;
use RuntimeException;
use Throwable;

/** Pre-start uncertainty precedes the private native witness for fallible begin listeners. */
final class UploadTransactionAttempt implements Dispatcher
{
    public ?DatabaseTransactionRecord $root = null;

    public ?Throwable $failure = null;

    public bool $observed = false;

    private ?DatabaseTransactionRecord $record = null;

    private ?DatabaseTransactionsManager $manager = null;

    private ?PDO $pdo = null;

    private ?int $nativeGeneration = null;

    private ?PDO $beginPdo = null;

    private ?int $beginGeneration = null;

    private bool $beginRecordObserved = false;

    private bool $nativeRollbackProven = false;

    private bool $rollbackCompensationAuthorized = false;

    /** @var list<DatabaseTransactionRecord> */
    private array $recordsBeforeRollbackMarker = [];

    private bool $guardingCommit = false;

    private bool $expectsRootCommit = false;

    private bool $commitBoundaryPassed = false;

    private bool $nativeGuardActive = false;

    private bool $commitCompleted = false;

    private bool $originalRootDurable = false;

    private ?Dispatcher $commitEvents = null;

    private bool $retainedBefore = true;

    private bool $markerCreated = false;

    private bool $beginningUncertain = true;

    private bool $dispatchingBeginning = false;

    private bool $beginningListenersRan = false;

    private int $prestartDepth = 0;

    private bool $helperOwned = false;

    private bool $beginAuthorized = false;

    private bool $rollbackCallbacksRan = false;

    private bool $descendantCallbacksRan = false;

    private bool $commitOwnershipLost = false;

    private bool $retiringPending = false;

    private ?Dispatcher $rollbackEvents = null;

    /** @var list<array{event: mixed, payload: mixed, halt: mixed}> */
    private array $delayedRollbackEvents = [];

    private ?bool $rollbackCallbackStateChanged = null;

    private readonly int $startingLevel;

    private readonly ?DatabaseTransactionRecord $parent;

    private readonly bool $hasUnprotectedBeginning;

    private string $marker;

    private readonly ?Dispatcher $events;

    public function __construct(private readonly Connection $connection, private readonly UploadTransactionSafety $safety)
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        $this->startingLevel = $connection->transactionLevel();
        $this->parent = $this->startingLevel > 0
            ? app('db.transactions')->getPendingTransactions()
                ->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $connection->getName())
            : null;
        // Laravel exposes registration only; read the installed callback list without changing it.
        $callbacks = new ReflectionProperty(Connection::class, 'beforeStartingTransaction');
        $this->hasUnprotectedBeginning = $callbacks->getValue($connection) !== []
            || ! $connection->getRawPdo() instanceof PDO;
        if ($connection->transactionLevel() > 0) {
            $this->root = $safety->root($connection);
            if ($this->hasUnprotectedBeginning) {
                $safety->uncertain($this->root);
            }
        }
        $this->marker = 'ge_upload_'.bin2hex(random_bytes(16));
        $this->events = $connection->getEventDispatcher();
        $connection->setEventDispatcher($this);
    }

    /** Observe callback transactions without granting authority over their work. */
    public function begin(): void
    {
        $property = new ReflectionProperty(Connection::class, 'beforeStartingTransaction');
        $originals = [];
        $callbacks = $property->getValue($this->connection);
        foreach ($callbacks as $key => $callback) {
            $wrapper = function (Connection $connection) use ($callback): void {
                $this->prestartDepth++;
                try {
                    $callback($connection);
                } finally {
                    $this->prestartDepth--;
                }
            };
            $originals[] = [$wrapper, $callback];
            $callbacks[$key] = $wrapper;
        }
        $boundary = function (): void {
            if ($this->prestartDepth === 0) {
                $this->beginRecordObserved = false;
                $this->beginAuthorized = $this->connection->transactionLevel() === $this->startingLevel
                    && app('db.transactions')->getPendingTransactions()
                        ->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName()) === $this->parent;
                $pdo = $this->connection->getRawPdo();
                $this->beginPdo = $pdo instanceof PDO ? $pdo : null;
                $this->beginGeneration = $pdo instanceof TracksUploadTransactionContinuity ? $pdo->nativeTransactionGeneration() : null;
            }
        };
        $callbacks[] = $boundary;
        $property->setValue($this->connection, $callbacks);
        try {
            $this->connection->beginTransaction();
        } finally {
            $registered = $property->getValue($this->connection);
            foreach ($registered as $key => $callback) {
                if ($callback === $boundary) {
                    unset($registered[$key]);

                    continue;
                }
                foreach ($originals as [$wrapper, $original]) {
                    if ($callback === $wrapper) {
                        $registered[$key] = $original;
                        break;
                    }
                }
            }
            $property->setValue($this->connection, array_values($registered));
        }
    }

    /** A retired nested helper cannot authorize rollback of a later caller-owned sibling. */
    public function mayRollbackConnection(): bool
    {
        if ($this->originalRootDurable || $this->commitOwnershipLost || $this->descendantCallbacksRan) {
            return false;
        }
        if (! $this->helperOwned) {
            return $this->beginAuthorized && ! $this->beginRecordObserved && $this->startingLevel === 0
                && $this->connection->getRawPdo() === $this->beginPdo
                && $this->beginPdo instanceof TracksUploadTransactionContinuity
                && $this->beginGeneration !== null
                && $this->beginPdo->nativeTransactionGeneration() === $this->beginGeneration + 1;
        }
        if (! $this->ownsNativeRollbackTarget()) {
            return false;
        }
        if (! $this->usesOriginalManager()
            || $this->record?->parent !== $this->parent || $this->record?->level !== $this->startingLevel + 1
            || $this->connection->transactionLevel() < $this->record->level) {
            return false;
        }
        $pending = app('db.transactions')->getPendingTransactions();
        if (! $pending->contains(fn (DatabaseTransactionRecord $record): bool => $record === $this->record)) {
            return false;
        }
        $current = $pending->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName());
        for ($ancestor = $current; $ancestor !== null; $ancestor = $ancestor->parent) {
            if ($ancestor === $this->record) {
                return true;
            }
        }

        return false;
    }

    /** Closed native work permits record retirement, never rollback of a replacement root. */
    private function ownsNativeRollbackTarget(bool $allowWitness = false): bool
    {
        if ($this->originalRootDurable || $this->connection->getRawPdo() !== $this->pdo || $this->pdo === null) {
            return false;
        }

        return ! $this->pdo->inTransaction() || ($this->nativeGeneration === null && ($allowWitness || $this->nativeRollbackProven))
            || ($this->pdo instanceof TracksUploadTransactionContinuity
                && $this->pdo->nativeTransactionGeneration() === $this->nativeGeneration);
    }

    private function usesOriginalManager(): bool
    {
        $installed = (new ReflectionProperty(Connection::class, 'transactionsManager'))->getValue($this->connection);
        if ($installed instanceof UploadRollbackTransactionsManager) {
            $installed = $installed->underlyingManager();
        }

        return $this->manager !== null && $installed === $this->manager && app('db.transactions') === $this->manager;
    }

    /** Superseded witnesses expire with their root: releasing an ancestor could discard the helper's later savepoint. */
    public function dispatch(mixed $event, mixed $payload = [], mixed $halt = false): mixed
    {
        if ($this->guardingCommit) {
            $ownsBoundary = $this->expectsRootCommit && ! $this->commitBoundaryPassed
                && $event instanceof TransactionCommitting && $event->connection === $this->connection;
            $competingBoundary = $this->nativeGuardActive && $this->commitBoundaryPassed
                && $event instanceof TransactionCommitting && $event->connection === $this->connection;
            try {
                $result = $this->commitEvents?->dispatch($event, $payload, $halt);
            } catch (Throwable $primary) {
                if ($ownsBoundary || $competingBoundary) {
                    try {
                        $this->protectFailedCommit();
                    } catch (Throwable) {
                        // Mark lost ownership without replacing the listener's original exception.
                    }
                }
                throw $primary;
            }
            if ($competingBoundary) {
                $this->rejectCommit('Reentrant upload transaction commit ownership is uncertain.');
            }
            if ($ownsBoundary) {
                $this->confirmCommitOwnership();
                if (! $this->connection instanceof GuardsUploadTransactionCommit) {
                    $this->rejectCommit('Upload transaction native continuity is unavailable.');
                }
                $this->connection->protectNativeCommit($this);
                $this->pdo->protectNativeCommit($this);
                $this->nativeGuardActive = true;
                $this->commitBoundaryPassed = true;
            }

            return $result;
        }
        if ($this->retiringPending) {
            if ($event instanceof TransactionRolledBack && $event->connection === $this->connection) {
                $this->delayedRollbackEvents[] = compact('event', 'payload', 'halt');

                return null;
            }

            return $this->rollbackEvents?->dispatch($event, $payload, $halt);
        }
        if (! $this->dispatchingBeginning && $event instanceof TransactionBeginning && $event->connection === $this->connection) {
            if ($this->prestartDepth === 0) {
                $this->beginRecordObserved = true;
            }
            $this->observed = true;
            $this->helperOwned = false;
            $this->record = null;
            $this->pdo = null;
            $this->markerCreated = false;
            $this->beginningUncertain = true;
            $this->retainedBefore = true;
            $this->failure = null;
            try {
                $this->manager = app('db.transactions');
                $this->record = $this->manager->getPendingTransactions()
                    ->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName());
                $this->helperOwned = $this->prestartDepth === 0
                    && $this->record?->level === $this->startingLevel + 1
                    && $this->record?->parent === $this->parent;
                $this->root = $this->safety->root($this->connection);
                $this->retainedBefore = $this->hasUnprotectedBeginning || $this->safety->mustRetain($this->root);
                $this->safety->uncertain($this->root);
                $pdo = $this->connection->getRawPdo();
                if (! $pdo instanceof PDO || ! $pdo->inTransaction() || ! $this->connection->getQueryGrammar()->supportsSavepoints()) {
                    throw new RuntimeException('Native upload transaction continuity is unavailable.');
                }
                $this->pdo = $pdo;
                $this->nativeGeneration = $pdo instanceof TracksUploadTransactionContinuity ? $pdo->nativeTransactionGeneration() : null;
                $this->marker = 'ge_upload_'.bin2hex(random_bytes(16));
                $this->createMarker();
                $this->beginningUncertain = $this->hasUnprotectedBeginning;
            } catch (Throwable $exception) {
                $this->failure = $exception;
            }

            $this->beginningListenersRan = $this->beginningListenersRan || ($this->events?->hasListeners(TransactionBeginning::class) ?? false);
            $this->dispatchingBeginning = true;
            try {
                return $this->events?->dispatch($event, $payload, $halt);
            } finally {
                $this->dispatchingBeginning = false;
            }
        }

        return $this->events?->dispatch($event, $payload, $halt);
    }

    /** Select the final non-listener begin only after its exact record and native witness survive return. */
    public function completedBeginning(): void
    {
        if (! $this->helperOwned || ! $this->markerCreated || $this->record === null
            || $this->connection->getRawPdo() !== $this->pdo
            || $this->record->level !== $this->startingLevel + 1
            || $this->record->parent !== $this->parent
            || $this->connection->transactionLevel() !== $this->record->level
            || app('db.transactions')->getPendingTransactions()
                ->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName()) !== $this->record) {
            throw new RuntimeException('Upload transaction begin outcome is uncertain.', previous: $this->failure);
        }

        if ($this->descendantCallbacksRan) {
            $this->marker = 'ge_upload_'.bin2hex(random_bytes(16));
        } else {
            $this->execute('RELEASE SAVEPOINT '.$this->marker);
        }
        $this->markerCreated = false;
        $this->recordsBeforeRollbackMarker = array_merge(
            $this->manager->getPendingTransactions()->all(),
            $this->manager->getCommittedTransactions()->all(),
        );
        $this->createMarker();
        $this->restoreBeginningSafety();
    }

    /** Only rollback to our still-existing native witness proves the same work reverted. */
    public function rollbackOriginal(): bool
    {
        try {
            if ($this->commitOwnershipLost || $this->descendantCallbacksRan || ! $this->helperOwned || ! $this->usesOriginalManager() || ! $this->markerCreated || ! $this->ownsNativeRollbackTarget(allowWitness: true) || ! $this->pdo->inTransaction()) {
                return false;
            }
            $manager = app('db.transactions');
            $pending = $manager->getPendingTransactions();
            $staged = $manager->getCommittedTransactions();
            $isPending = $pending->contains(fn (DatabaseTransactionRecord $record): bool => $record === $this->record);
            $isStaged = $staged->contains(fn (DatabaseTransactionRecord $record): bool => $record === $this->record);
            if (! $isPending && (! $isStaged
                || $this->connection->transactionLevel() !== $this->startingLevel
                || $pending->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName()) !== $this->parent)) {
                return false;
            }
            if ($isStaged) {
                $afterHelper = false;
                foreach ($staged as $record) {
                    if ($record === $this->record) {
                        $afterHelper = true;
                    } elseif ($afterHelper && $record->connection === $this->record->connection) {
                        $ancestor = $record->parent;
                        while ($ancestor !== null && $ancestor !== $this->record) {
                            $ancestor = $ancestor->parent;
                        }
                        if ($ancestor === null) {
                            return false;
                        }
                    }
                }
            }
            $this->execute('ROLLBACK TO SAVEPOINT '.$this->marker);
            $this->nativeRollbackProven = true;
            $this->rollbackCompensationAuthorized = true;
            if ($isStaged) {
                if ($this->beginningListenersRan) {
                    $this->beginningUncertain = true;
                    $this->safety->uncertain($this->root);
                }
                $reverted = $staged->filter(function (DatabaseTransactionRecord $record): bool {
                    if ($record->connection !== $this->record->connection) {
                        return false;
                    }
                    for ($ancestor = $record; $ancestor !== null; $ancestor = $ancestor->parent) {
                        if ($ancestor === $this->record) {
                            return true;
                        }
                    }

                    return false;
                });
                // The public collection is live; remove exact records before invoking fallible rollback callbacks.
                foreach ($reverted->keys() as $key) {
                    $staged->forget($key);
                }
                try {
                    $this->executeRollbackCallbacks($reverted->sortByDesc(fn (DatabaseTransactionRecord $record): int => $record->level)
                        ->flatMap(fn (DatabaseTransactionRecord $record): array => $record->getCallbacksForRollback())->all(), $reverted->all(), true);
                } catch (Throwable $exception) {
                    $this->failure = $exception;
                }
            }
            if ($this->mayCompensateAfterRollback()) {
                $this->execute('RELEASE SAVEPOINT '.$this->marker);
                $this->markerCreated = false;
            }

            return true;
        } catch (Throwable $exception) {
            $this->failure = $exception;

            return false;
        }
    }

    public function restoreBeginningSafety(): void
    {
        if ($this->mayCompensateAfterRollback() && $this->root !== null && ! $this->retainedBefore) {
            $this->safety->confirmedRollback($this->root);
        }
    }

    /** Equal bookkeeping cannot exclude direct SQL or native savepoints created by callbacks. */
    public function mayCompensateAfterRollback(): bool
    {
        return ! $this->commitOwnershipLost && ! $this->rollbackCallbacksRan && ! $this->descendantCallbacksRan;
    }

    /** The exact retired record must still own this native root, including after helper completion. */
    public function proveRetiringRollback(DatabaseTransactionRecord $record, int $toLevel): bool
    {
        if ($record !== $this->record || $this->originalRootDurable || $this->commitOwnershipLost
            || $this->descendantCallbacksRan || ! $this->helperOwned || ! $this->usesOriginalManager()
            || $this->connection->getRawPdo() !== $this->pdo || ! $this->pdo instanceof TracksUploadTransactionContinuity
            || ! $this->pdo->inTransaction() || $this->nativeGeneration === null
            || $this->pdo->nativeTransactionGeneration() !== $this->nativeGeneration) {
            return false;
        }

        return true;
    }

    public function authorizeRollbackCompensation(): void
    {
        $this->rollbackCompensationAuthorized = true;
    }

    /** @param list<DatabaseTransactionRecord> $records */
    private function authorizeDetachedRollbackCompensation(array $records, self $owner, bool $privateMarkerOnly): void
    {
        if (in_array($this->record, $records, true) && $this->pdo === $owner->pdo
            && $this->root === $owner->root && $this->manager === $owner->manager
            && (! $privateMarkerOnly || $this->record === $owner->record || ! in_array($this->record, $owner->recordsBeforeRollbackMarker, true))) {
            $this->rollbackCompensationAuthorized = true;
        }
    }

    public function consumeRollbackCompensationAuthorization(): bool
    {
        $authorized = $this->rollbackCompensationAuthorized;
        $this->rollbackCompensationAuthorized = false;

        return $authorized;
    }

    public function arbitraryRollbackCode(): void
    {
        $this->rollbackCallbacksRan = true;
    }

    public function commitOwnershipWasLost(): bool
    {
        return $this->commitOwnershipLost;
    }

    public function hasRollbackListeners(): bool
    {
        return $this->safety->hasRollbackListeners($this->events);
    }

    public function descendantRollbackCallbacks(): void
    {
        $this->descendantCallbacksRan = true;
        if ($this->root !== null) {
            $this->safety->uncertain($this->root);
        }
    }

    /** Reentrant persistence callbacks must not make an ancestor commit their pending child. */
    public function confirmCommitOwnership(): void
    {
        $this->confirmFrameworkOwnership();
        if (! $this->pdo instanceof TracksUploadTransactionContinuity || $this->nativeGeneration === null) {
            $this->rejectCommit('Upload transaction native continuity is unavailable.');
        }
        if ($this->connection->getRawPdo() !== $this->pdo || ! $this->pdo->inTransaction()
            || $this->pdo->nativeTransactionGeneration() !== $this->nativeGeneration) {
            $this->rejectCommit('Upload transaction native continuity is uncertain.');
        }
    }

    private function confirmFrameworkOwnership(): void
    {
        if (! $this->usesOriginalManager()
            || ! $this->helperOwned || $this->record === null || $this->record->parent !== $this->parent
            || $this->record->level !== $this->startingLevel + 1
            || $this->record->connection !== $this->connection->getName()
            || $this->connection->transactionLevel() !== $this->record->level
            || app('db.transactions')->getPendingTransactions()
                ->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName()) !== $this->record) {
            $this->rejectCommit('Reentrant upload transaction commit ownership is uncertain.');
        }
    }

    /** Preserve prior throw-path retirement of an exact record when no native work remains. */
    private function protectFailedCommit(): void
    {
        $this->confirmFrameworkOwnership();
        if ($this->connection->getRawPdo() !== $this->pdo || $this->pdo?->inTransaction()) {
            $this->confirmCommitOwnership();
        } elseif ($this->root !== null) {
            $this->safety->uncertain($this->root);
        }
    }

    /** Gate the real dispatcher return immediately before Laravel's irreversible root commit. */
    public function commit(): void
    {
        $this->confirmCommitOwnership();
        $delegate = $this->connection->getEventDispatcher();
        $this->commitEvents = $delegate;
        $this->guardingCommit = true;
        $this->expectsRootCommit = $this->record->level === 1;
        $this->commitBoundaryPassed = false;
        $this->connection->setEventDispatcher($this);
        try {
            $this->connection->commit();
            $this->commitCompleted = true;
        } catch (Throwable $primary) {
            if ($this->nativeGuardActive) {
                try {
                    $this->protectFailedCommit();
                } catch (Throwable) {
                    // A late return-value destructor must not replace the original failure.
                }
            }
            throw $primary;
        } finally {
            if ($this->connection instanceof GuardsUploadTransactionCommit) {
                $this->connection->retireNativeCommit($this);
            }
            if ($this->pdo instanceof TracksUploadTransactionContinuity) {
                $this->pdo->retireNativeCommit($this);
            }
            $this->nativeGuardActive = false;
            $this->guardingCommit = false;
            $this->expectsRootCommit = false;
            $this->commitBoundaryPassed = false;
            $this->commitEvents = null;
            if ($this->connection->getEventDispatcher() === $this) {
                if ($delegate === null) {
                    $this->connection->unsetEventDispatcher();
                } else {
                    $this->connection->setEventDispatcher($delegate);
                }
            }
        }
    }

    /** The connector's atomic failed COMMIT cannot start a replacement root by itself. */
    public function failedNativeCommit(): void
    {
        try {
            if ($this->nativeGuardActive && $this->connection->getRawPdo() === $this->pdo
                && $this->pdo->inTransaction() && $this->pdo->nativeTransactionGeneration() === $this->nativeGeneration + 1) {
                $this->confirmFrameworkOwnership();
                $this->nativeGeneration = $this->pdo->nativeTransactionGeneration();
            }
        } catch (Throwable) {
            // Preserve the driver's original failure while marking any ownership loss.
        }
    }

    /** The installed manager reaches this checkpoint after native commit, before application callbacks. */
    public function completedNativeCommit(Connection $connection, int $levelBeingCommitted, int $newLevel): void
    {
        if ($this->nativeGuardActive && $connection === $this->connection && $levelBeingCommitted === 1 && $newLevel === 0
            && $this->connection->getRawPdo() === $this->pdo && ! $this->pdo->inTransaction()
            && $this->pdo->nativeTransactionGeneration() === $this->nativeGeneration + 1
            && app('db.transactions') === $this->manager
            && $this->manager->getPendingTransactions()->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $connection->getName()) === $this->record) {
            $this->originalRootDurable = true;
            $this->pdo->retireNativeCommit($this);
            $this->connection->retireNativeCommit($this);
            $this->nativeGuardActive = false;
        }
    }

    private function rejectCommit(string $message): never
    {
        $this->commitOwnershipLost = true;
        if ($this->root !== null) {
            $this->safety->uncertain($this->root);
        }
        throw new RuntimeException($message);
    }

    /** Retire the actual framework records before callbacks may create replacement transactions. */
    public function rollbackPending(): void
    {
        $manager = app('db.transactions');
        $current = $manager->getPendingTransactions()
            ->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName());
        $staged = $manager->getCommittedTransactions()
            ->filter(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName());
        $records = [];
        if ($this->startingLevel === 0) {
            $records = $staged->all();
            for ($record = $current; $record !== null; $record = $record->parent) {
                $records[] = $record;
            }
            $records = collect($records)->sortByDesc(fn (DatabaseTransactionRecord $record): int => $record->level)->values()->all();
        } else {
            $descendants = function (DatabaseTransactionRecord $parent) use (&$descendants, &$records, $staged): void {
                $children = $staged->filter(fn (DatabaseTransactionRecord $record): bool => $record->parent === $parent);
                foreach ($children as $child) {
                    $descendants($child);
                }
                foreach ($children as $child) {
                    $records[] = $child;
                }
            };
            for ($record = $current; $record !== null && $record->level > $this->startingLevel; $record = $record->parent) {
                $descendants($record);
                $records[] = $record;
            }
        }
        $property = new ReflectionProperty(DatabaseTransactionRecord::class, 'callbacksForRollback');
        $detached = [];
        $callbacks = [];
        foreach ($records as $record) {
            $registered = $record->getCallbacksForRollback();
            $detached[] = [$record, $registered];
            array_push($callbacks, ...$registered);
            $property->setValue($record, []);
        }
        $delegate = $this->connection->getEventDispatcher();
        $this->rollbackEvents = $delegate;
        $this->retiringPending = true;
        $this->delayedRollbackEvents = [];
        $this->connection->setEventDispatcher($this);
        $rollbackManager = (new ReflectionProperty(Connection::class, 'transactionsManager'))->getValue($this->connection);
        $rollbackSequence = $rollbackManager instanceof UploadRollbackTransactionsManager ? $rollbackManager->nativeRollbackSequence() : null;
        try {
            $this->connection->rollBack($this->startingLevel);
        } catch (Throwable $exception) {
            foreach ($detached as [$record, $registered]) {
                if ($manager->getPendingTransactions()->contains(fn (DatabaseTransactionRecord $tracked): bool => $tracked === $record)
                    || $manager->getCommittedTransactions()->contains(fn (DatabaseTransactionRecord $tracked): bool => $tracked === $record)) {
                    $property->setValue($record, $registered);
                }
            }
            throw $exception;
        } finally {
            $this->retiringPending = false;
            if ($this->connection->getEventDispatcher() === $this) {
                if ($delegate === null) {
                    $this->connection->unsetEventDispatcher();
                } else {
                    $this->connection->setEventDispatcher($delegate);
                }
            }
            $this->rollbackEvents = null;
        }
        $events = $this->delayedRollbackEvents;
        $this->delayedRollbackEvents = [];
        $completeIntervalProven = $rollbackSequence !== null
            && (new ReflectionProperty(Connection::class, 'transactionsManager'))->getValue($this->connection) === $rollbackManager
            && $rollbackManager->nativeRollbackSequence() === $rollbackSequence + 1;
        $this->executeRollbackCallbacks($callbacks, $records, ! $completeIntervalProven);
        foreach ($events as $event) {
            $delegate?->dispatch($event['event'], $event['payload'], $event['halt']);
        }
    }

    /**
     * Mark the entire batch before even an earlier internal compensation callback runs.
     *
     * @param  list<callable>  $callbacks
     * @param  list<DatabaseTransactionRecord>  $records
     */
    private function executeRollbackCallbacks(array $callbacks, array $records, bool $privateMarkerOnly = true): void
    {
        if ($privateMarkerOnly && $this->beginningListenersRan) {
            $this->beginningUncertain = true;
            $this->safety->uncertain($this->root);
        }
        if ($this->nativeRollbackProven) {
            foreach ($callbacks as $callback) {
                $this->safety->compensationAttempt($callback)?->authorizeDetachedRollbackCompensation($records, $this, $privateMarkerOnly);
            }
        }
        if ($this->root !== null) {
            $this->safety->protectRollback($this->connection, $this->root, $callbacks, $this);
        }
        if ($callbacks === []) {
            return;
        }
        foreach ($callbacks as $callback) {
            if (! $this->safety->isCompensationCallback($callback)) {
                $this->rollbackCallbacksRan = true;
                $this->safety->uncertain($this->root);
                $this->safety->rollbackCallbacks($this->connection, $this);
                break;
            }
        }
        $before = $this->rollbackCallbackState();
        try {
            foreach ($callbacks as $callback) {
                $callback();
            }
        } catch (Throwable $exception) {
            $this->failure = $exception;
            throw $exception;
        } finally {
            $this->rollbackCallbackStateChanged = $before !== $this->rollbackCallbackState();
        }
    }

    public function rollbackCallbacksChangedTransactionState(): ?bool
    {
        return $this->rollbackCallbackStateChanged;
    }

    /**
     * @return array{level: int, pdo: mixed, native: bool, helper_pending: bool, helper_staged: bool,
     *     pending: list<array{record: DatabaseTransactionRecord, parent: ?DatabaseTransactionRecord, level: int}>,
     *     staged: list<array{record: DatabaseTransactionRecord, parent: ?DatabaseTransactionRecord, level: int}>}
     */
    private function rollbackCallbackState(): array
    {
        $manager = app('db.transactions');
        $pending = $manager->getPendingTransactions()->filter(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName());
        $staged = $manager->getCommittedTransactions()->filter(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName());
        $identity = static fn (DatabaseTransactionRecord $record): array => ['record' => $record, 'parent' => $record->parent, 'level' => $record->level];
        $pdo = $this->connection->getRawPdo();

        return [
            'level' => $this->connection->transactionLevel(), 'pdo' => $pdo, 'native' => $pdo instanceof PDO && $pdo->inTransaction(),
            'helper_pending' => $pending->contains(fn (DatabaseTransactionRecord $record): bool => $record === $this->record),
            'helper_staged' => $staged->contains(fn (DatabaseTransactionRecord $record): bool => $record === $this->record),
            'pending' => $pending->map($identity)->values()->all(), 'staged' => $staged->map($identity)->values()->all(),
        ];
    }

    /** A later savepoint cannot prove rollback of earlier pre-start effects. */
    public function requiresBeginningRetention(): bool
    {
        return $this->beginningUncertain || ! $this->mayCompensateAfterRollback();
    }

    /** Cleanup an untracked replacement at a helper-owned root; this proves nothing about prior work. */
    public function rollbackUntrackedReplacement(): void
    {
        if ($this->mayRollbackConnection() && $this->pdo !== null && $this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    public function restoreDispatcher(): void
    {
        if ($this->connection->getEventDispatcher() === $this) {
            if ($this->events === null) {
                $this->connection->unsetEventDispatcher();
            } else {
                $this->connection->setEventDispatcher($this->events);
            }
        }
    }

    /** A remaining private marker has no work to undo and expires with its native root. */
    public function release(): void
    {
        try {
            if ($this->originalRootDurable || $this->commitCompleted || ! $this->usesOriginalManager() || ! $this->ownsNativeRollbackTarget() || ! $this->mayCompensateAfterRollback() || (! $this->mayRollbackConnection() && $this->connection->transactionLevel() > $this->startingLevel)) {
                return;
            }
            if ($this->markerCreated && $this->connection->getRawPdo() === $this->pdo && $this->pdo->inTransaction()) {
                $this->execute('RELEASE SAVEPOINT '.$this->marker);
            }
        } catch (Throwable) {
            // An absent/failed marker must never displace the persistence outcome.
        } finally {
            $this->safety->finishAttempt($this->connection, $this);
        }
    }

    private function createMarker(): void
    {
        $this->execute($this->connection->getQueryGrammar()->compileSavepoint($this->marker));
        $this->markerCreated = true;
    }

    private function execute(string $statement): void
    {
        if ($this->pdo->exec($statement) === false) {
            throw new RuntimeException('Upload transaction witness operation failed.');
        }
    }

    public function listen(mixed $events, mixed $listener = null): void
    {
        $this->events?->listen($events, $listener);
    }

    public function hasListeners(mixed $eventName): bool
    {
        return $this->events?->hasListeners($eventName) ?? false;
    }

    public function subscribe(mixed $subscriber): mixed
    {
        return $this->events?->subscribe($subscriber);
    }

    public function until(mixed $event, mixed $payload = []): mixed
    {
        return $this->dispatch($event, $payload, true);
    }

    public function push(mixed $event, mixed $payload = []): void
    {
        $this->events?->push($event, $payload);
    }

    public function flush(mixed $event): void
    {
        $this->events?->flush($event);
    }

    public function forget(mixed $event): void
    {
        $this->events?->forget($event);
    }

    public function forgetPushed(): void
    {
        $this->events?->forgetPushed();
    }
}
