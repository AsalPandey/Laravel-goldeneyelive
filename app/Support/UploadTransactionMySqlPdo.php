<?php

namespace App\Support;

use Illuminate\Database\Connection;
use PDO;
use Pdo\Mysql;
use PDOStatement;
use RuntimeException;
use Throwable;

/** Exact native roots come from the server's session/transaction event, not SQL parsing. */
final class UploadTransactionMySqlPdo extends Mysql implements TracksUploadTransactionContinuity
{
    private int $generation = 1;

    /** @var array{thread: string, event: string}|null */
    private ?array $nativeRoot = null;

    /** @var array<int, UploadTransactionAttempt> */
    private array $commitGuards = [];

    public function __construct(string $dsn, ?string $username = null, #[\SensitiveParameter] ?string $password = null, ?array $options = null)
    {
        if ($options[PDO::ATTR_PERSISTENT] ?? false) {
            throw new RuntimeException('Persistent MySQL upload transaction sessions are not qualified.');
        }
        parent::__construct($dsn, $username, $password, $options);
    }

    public function nativeTransactionGeneration(): int
    {
        try {
            $current = $this->readNativeRoot();
        } catch (Throwable $exception) {
            $this->generation++;
            throw new RuntimeException('MySQL upload transaction native continuity witness is unavailable.', previous: $exception);
        }
        if ($current !== $this->nativeRoot) {
            $this->generation++;
            $this->nativeRoot = $current;
        }

        return $this->generation;
    }

    /**
     * @return array{thread: string, event: string}|null
     */
    private function readNativeRoot(): ?array
    {
        $original = parent::getAttribute(PDO::ATTR_STATEMENT_CLASS);
        parent::setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
        try {
            $statement = parent::query(<<<'SQL'
            SELECT t.THREAD_ID, t.INSTRUMENTED, e.EVENT_ID, e.STATE, e.END_EVENT_ID,
                i.ENABLED AS transaction_enabled,
                (SELECT COUNT(*) FROM performance_schema.setup_consumers
                 WHERE NAME IN ('global_instrumentation','thread_instrumentation','events_transactions_current')
                   AND ENABLED='YES') AS enabled_consumers
            FROM performance_schema.threads t
            LEFT JOIN performance_schema.events_transactions_current e ON e.THREAD_ID=t.THREAD_ID
            LEFT JOIN performance_schema.setup_instruments i ON i.NAME='transaction'
            WHERE t.PROCESSLIST_ID=CONNECTION_ID()
            SQL);
            $witness = $statement === false ? false : $statement->fetch(PDO::FETCH_ASSOC);
            if ($statement instanceof PDOStatement) {
                $statement->closeCursor();
            }
            unset($statement);
        } finally {
            parent::setAttribute(PDO::ATTR_STATEMENT_CLASS, $original);
        }
        if ($witness === false || $witness['INSTRUMENTED'] !== 'YES'
            || $witness['transaction_enabled'] !== 'YES' || (int) $witness['enabled_consumers'] !== 3) {
            throw new RuntimeException('Enabled readable MySQL transaction instrumentation is required.');
        }
        if (! parent::inTransaction()) {
            if ($witness['STATE'] === 'ACTIVE' && $witness['END_EVENT_ID'] === null) {
                throw new RuntimeException('MySQL native session and transaction witness disagree.');
            }

            return null;
        }
        if ($witness['STATE'] !== 'ACTIVE' || $witness['END_EVENT_ID'] !== null || $witness['EVENT_ID'] === null) {
            throw new RuntimeException('An exact active MySQL transaction event is required.');
        }

        return ['thread' => (string) $witness['THREAD_ID'], 'event' => (string) $witness['EVENT_ID']];
    }

    public function beginTransaction(): bool
    {
        $this->nativeTransactionGeneration();
        $this->generation++;
        try {
            $started = parent::beginTransaction();
        } catch (Throwable $primary) {
            $this->refreshAfterFailure();
            throw $primary;
        }
        $this->nativeRoot = $this->readNativeRoot();

        return $started;
    }

    public function commit(): bool
    {
        $guards = $this->commitGuards;
        foreach ($guards as $attempt) {
            $attempt->confirmCommitOwnership();
        }
        $this->generation++;
        try {
            $committed = parent::commit();
            $this->nativeRoot = $this->readNativeRoot();
        } catch (Throwable $primary) {
            try {
                $this->nativeRoot = $this->readNativeRoot();
            } catch (Throwable) {
                $this->generation++;
            }
            foreach ($guards as $attempt) {
                $attempt->failedNativeCommit();
            }
            throw $primary;
        }
        if (! $committed && $guards !== []) {
            foreach ($guards as $attempt) {
                $attempt->failedNativeCommit();
            }
            throw new RuntimeException('Upload transaction native commit failed.');
        }

        return $committed;
    }

    public function rollBack(): bool
    {
        $this->generation++;
        try {
            $rolledBack = parent::rollBack();
        } catch (Throwable $primary) {
            $this->refreshAfterFailure();
            throw $primary;
        }
        $this->nativeRoot = $this->readNativeRoot();

        return $rolledBack;
    }

    private function refreshAfterFailure(): void
    {
        try {
            $this->nativeRoot = $this->readNativeRoot();
        } catch (Throwable) {
            $this->generation++;
        }
    }

    public function protectNativeCommit(UploadTransactionAttempt $attempt): void
    {
        $this->commitGuards[spl_object_id($attempt)] = $attempt;
    }

    public function retireNativeCommit(UploadTransactionAttempt $attempt): void
    {
        unset($this->commitGuards[spl_object_id($attempt)]);
    }

    public function completedNativeCommit(Connection $connection, int $levelBeingCommitted, int $newLevel): void
    {
        foreach ($this->commitGuards as $attempt) {
            $attempt->completedNativeCommit($connection, $levelBeingCommitted, $newLevel);
        }
    }
}
