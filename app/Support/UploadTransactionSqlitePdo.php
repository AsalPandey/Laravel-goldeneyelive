<?php

namespace App\Support;

use Illuminate\Database\Connection;
use PDO;
use Pdo\Sqlite;
use PDOStatement;
use RuntimeException;
use Throwable;

/** Native SQLite handle, with a non-destructive per-handle boundary witness. */
final class UploadTransactionSqlitePdo extends Sqlite implements TracksUploadTransactionContinuity
{
    private int $generation = 0;

    /** @var array<int, UploadTransactionAttempt> */
    private array $commitGuards = [];

    public function __construct(string $dsn, ?string $username = null, #[\SensitiveParameter] ?string $password = null, ?array $options = null)
    {
        $this->observeNativeBoundary();
        parent::__construct($dsn, $username, $password, $options);
    }

    public function nativeTransactionGeneration(): int
    {
        return $this->generation;
    }

    /** Failed/ambiguous boundary attempts also revoke the current proof. */
    public function observeNativeBoundary(): void
    {
        $this->generation++;
    }

    public function beginTransaction(): bool
    {
        $this->observeNativeBoundary();

        return parent::beginTransaction();
    }

    public function commit(): bool
    {
        $guards = $this->commitGuards;
        foreach ($guards as $attempt) {
            $attempt->confirmCommitOwnership();
        }
        $this->observeNativeBoundary();
        try {
            $committed = parent::commit();
        } catch (Throwable $primary) {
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

    public function rollBack(): bool
    {
        $this->observeNativeBoundary();

        return parent::rollBack();
    }

    public function exec(string $statement): int|false
    {
        if ($this->changesNativeBoundary($statement, multiple: true)) {
            $this->observeNativeBoundary();
        }

        return parent::exec($statement);
    }

    public function query(string $query, ?int $fetchMode = null, mixed ...$fetchModeArgs): PDOStatement|false
    {
        if (! $this->changesNativeBoundary($query, preparing: true)) {
            return parent::query($query, $fetchMode, ...$fetchModeArgs);
        }
        $this->observeStatementBoundary($query);
        $original = $this->getAttribute(PDO::ATTR_STATEMENT_CLASS);
        $this->setAttribute(PDO::ATTR_STATEMENT_CLASS, [UploadTransactionStatement::class, [$this]]);
        try {
            return parent::query($query, $fetchMode, ...$fetchModeArgs);
        } finally {
            $this->setAttribute(PDO::ATTR_STATEMENT_CLASS, $original);
        }
    }

    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        if (! $this->changesNativeBoundary($query, preparing: true)) {
            return parent::prepare($query, $options);
        }

        $original = $this->getAttribute(PDO::ATTR_STATEMENT_CLASS);
        $this->setAttribute(PDO::ATTR_STATEMENT_CLASS, [UploadTransactionStatement::class, [$this]]);
        try {
            return parent::prepare($query, $options);
        } finally {
            $this->setAttribute(PDO::ATTR_STATEMENT_CLASS, $original);
        }
    }

    /** A retained SAVEPOINT statement may start a root after an implicit SQLite rollback. */
    public function observeStatementBoundary(string $sql): void
    {
        if ($this->changesNativeBoundary($sql)) {
            $this->observeNativeBoundary();
        }
    }

    /** SQLite exec runs batches; query/execute run only the first complete statement. */
    private function changesNativeBoundary(string $sql, bool $preparing = false, bool $multiple = false): bool
    {
        $sql = str_replace("\xEF\xBB\xBF", ' ', $sql);
        $tokens = preg_split('/(\'(?:\'\'|[^\'])*\'|"(?:""|[^"])*"|`(?:``|[^`])*`|\[[^\]]*\]|--[^\r\n]*(?:\r?\n|$)|\/\*[\s\S]*?\*\/|;)/', $sql, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($tokens === false) {
            return true;
        }
        $statement = '';
        $trigger = false;
        foreach ($tokens as $token) {
            if ($token === ';') {
                if (trim($statement) === '') {
                    continue;
                }
                if (! $trigger && preg_match('/^\s*(?:EXPLAIN\s+(?:QUERY\s+PLAN\s+)?)?CREATE\s+(?:(?:TEMP|TEMPORARY)\s+)?TRIGGER\b/i', $statement) === 1) {
                    $trigger = true;
                    $statement = '';

                    continue;
                }
                if ($trigger) {
                    // Trigger body commands end with semicolons; only its closing END completes the DDL.
                    $complete = preg_match('/^\s*END\b/i', $statement);
                    if ($complete === false) {
                        return true;
                    }
                    $statement = '';
                    if ($complete === 0) {
                        continue;
                    }
                    $trigger = false;
                    if (! $multiple) {
                        return false;
                    }

                    continue;
                }
                if ($this->isRootBoundary($statement, $preparing)) {
                    return true;
                }
                if (! $multiple) {
                    return false;
                }
                $statement = '';
            } elseif (str_starts_with($token, '--') || str_starts_with($token, '/*')) {
                $statement .= ' ';
            } elseif (in_array($token[0] ?? '', ["'", '"', '`', '['], true)) {
                $statement .= ' quoted ';
            } else {
                $statement .= $token;
            }
        }

        return ! $trigger && $this->isRootBoundary($statement, $preparing);
    }

    private function isRootBoundary(string $statement, bool $preparing): bool
    {
        return preg_match('/^\s*(?:BEGIN\b|COMMIT\b|END\b|ROLLBACK\b(?!\s+(?:TRANSACTION\s+)?TO\b)) /ix', $statement) !== 0
            || (($preparing || ! $this->inTransaction()) && preg_match('/^\s*(?:SAVEPOINT|RELEASE)\b/i', $statement) !== 0);
    }
}
