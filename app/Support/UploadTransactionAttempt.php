<?php

namespace App\Support;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\Events\TransactionBeginning;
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

    private ?PDO $pdo = null;

    private bool $retainedBefore = true;

    private bool $markerCreated = false;

    private bool $beginningUncertain = true;

    private bool $dispatchingBeginning = false;

    private readonly int $startingLevel;

    private readonly ?DatabaseTransactionRecord $parent;

    private readonly bool $hasUnprotectedBeginning;

    private string $marker;

    private readonly ?Dispatcher $events;

    public function __construct(private readonly Connection $connection, private readonly UploadTransactionSafety $safety)
    {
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

    /** Superseded witnesses expire with their root: releasing an ancestor could discard the helper's later savepoint. */
    public function dispatch(mixed $event, mixed $payload = [], mixed $halt = false): mixed
    {
        if (! $this->dispatchingBeginning && $event instanceof TransactionBeginning && $event->connection === $this->connection) {
            $this->observed = true;
            $this->record = null;
            $this->pdo = null;
            $this->markerCreated = false;
            $this->beginningUncertain = true;
            $this->retainedBefore = true;
            $this->failure = null;
            try {
                $this->record = app('db.transactions')->getPendingTransactions()
                    ->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName());
                $this->root = $this->safety->root($this->connection);
                $this->retainedBefore = $this->hasUnprotectedBeginning || $this->safety->mustRetain($this->root);
                $this->safety->uncertain($this->root);
                $pdo = $this->connection->getRawPdo();
                if (! $pdo instanceof PDO || ! $pdo->inTransaction() || ! $this->connection->getQueryGrammar()->supportsSavepoints()) {
                    throw new RuntimeException('Native upload transaction continuity is unavailable.');
                }
                $this->pdo = $pdo;
                $this->marker = 'ge_upload_'.bin2hex(random_bytes(16));
                $this->createMarker();
                $this->beginningUncertain = $this->hasUnprotectedBeginning;
            } catch (Throwable $exception) {
                $this->failure = $exception;
            }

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
        if (! $this->markerCreated || $this->record === null
            || $this->connection->getRawPdo() !== $this->pdo
            || $this->record->level !== $this->startingLevel + 1
            || $this->record->parent !== $this->parent
            || $this->connection->transactionLevel() !== $this->record->level
            || app('db.transactions')->getPendingTransactions()
                ->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $this->connection->getName()) !== $this->record) {
            throw new RuntimeException('Upload transaction begin outcome is uncertain.', previous: $this->failure);
        }

        $this->execute('RELEASE SAVEPOINT '.$this->marker);
        $this->markerCreated = false;
        $this->createMarker();
        $this->restoreBeginningSafety();
    }

    /** Only rollback to our still-existing native witness proves the same work reverted. */
    public function rollbackOriginal(): bool
    {
        try {
            if (! $this->markerCreated || $this->connection->getRawPdo() !== $this->pdo || ! $this->pdo->inTransaction()) {
                return false;
            }
            $this->execute('ROLLBACK TO SAVEPOINT '.$this->marker);
            $this->execute('RELEASE SAVEPOINT '.$this->marker);
            $this->markerCreated = false;

            return true;
        } catch (Throwable $exception) {
            $this->failure = $exception;

            return false;
        }
    }

    public function restoreBeginningSafety(): void
    {
        if ($this->root !== null && ! $this->retainedBefore) {
            $this->safety->confirmedRollback($this->root);
        }
    }

    /** A later savepoint cannot prove rollback of earlier pre-start effects. */
    public function requiresBeginningRetention(): bool
    {
        return $this->beginningUncertain;
    }

    /** Cleanup an untracked replacement at a helper-owned root; this proves nothing about prior work. */
    public function rollbackUntrackedReplacement(): void
    {
        if ($this->pdo !== null && $this->connection->getRawPdo() === $this->pdo && $this->pdo->inTransaction()) {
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
            if ($this->markerCreated && $this->connection->getRawPdo() === $this->pdo && $this->pdo->inTransaction()) {
                $this->execute('RELEASE SAVEPOINT '.$this->marker);
            }
        } catch (Throwable) {
            // An absent/failed marker must never displace the persistence outcome.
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
