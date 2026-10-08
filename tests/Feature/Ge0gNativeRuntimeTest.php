<?php

namespace Tests\Feature;

use App\Support\UploadTransactionMySqlPdo;
use PDO;
use PDOException;
use PDOStatement;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class Ge0gNativeRuntimeTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        if (($_SERVER['GE0G_RUNTIME'] ?? getenv('GE0G_RUNTIME')) !== '1') {
            $this->markTestSkipped('Requires the isolated GE-0G MySQL runtime.');
        }
        $this->assertSame('ge0g_owner', $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE'));
        $this->assertSame('127.0.0.1', $_SERVER['DB_HOST'] ?? getenv('DB_HOST'));
        $this->assertSame('33067', $_SERVER['DB_PORT'] ?? getenv('DB_PORT'));
        $this->pdo = new PDO('mysql:host=127.0.0.1;port=33067;dbname=ge0g_owner;charset=utf8mb4',
            'ge0g_user', getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]);
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS ge0g_native (id INT PRIMARY KEY, value VARCHAR(255)) ENGINE=InnoDB');
        $this->pdo->exec('DELETE FROM ge0g_native');
    }

    protected function tearDown(): void
    {
        if (isset($this->pdo) && $this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    private function witness(): array
    {
        return $this->pdo->query('SELECT t.THREAD_ID, e.EVENT_ID, e.STATE, e.END_EVENT_ID FROM performance_schema.threads t LEFT JOIN performance_schema.events_transactions_current e ON e.THREAD_ID=t.THREAD_ID WHERE t.PROCESSLIST_ID=CONNECTION_ID()')->fetch(PDO::FETCH_ASSOC);
    }

    public function test_native_session_event_identifies_exact_root_and_preserves_savepoints(): void
    {
        $this->pdo->beginTransaction();
        $root = $this->witness();
        $this->assertSame('ACTIVE', $root['STATE']);
        $this->assertNull($root['END_EVENT_ID']);
        $this->pdo->exec("INSERT INTO ge0g_native VALUES (1, 'root')");
        $this->pdo->exec('SAVEPOINT child');
        $this->pdo->exec("INSERT INTO ge0g_native VALUES (2, 'child')");
        $this->pdo->exec('ROLLBACK TO SAVEPOINT child');
        $this->pdo->exec('RELEASE SAVEPOINT child');
        $this->assertSame($root['EVENT_ID'], $this->witness()['EVENT_ID']);
        $this->pdo->commit();
        $committed = $this->witness();
        $this->assertSame($root['EVENT_ID'], $committed['EVENT_ID']);
        $this->assertSame('COMMITTED', $committed['STATE']);
        $this->assertSame('1', (string) $this->pdo->query('SELECT COUNT(*) FROM ge0g_native')->fetchColumn());
        $this->pdo->beginTransaction();
        $next = $this->witness();
        $this->assertSame($root['THREAD_ID'], $next['THREAD_ID']);
        $this->assertNotSame($root['EVENT_ID'], $next['EVENT_ID']);
        $this->pdo->rollBack();
        $this->assertSame('ROLLED BACK', $this->witness()['STATE']);
    }

    public static function implicitBoundaries(): array
    {
        return [
            'create-table' => ['CREATE TABLE ge0g_ddl (id INT)', 'DROP TABLE IF EXISTS ge0g_ddl'],
            'alter-table' => ['ALTER TABLE ge0g_native ADD COLUMN added INT NULL', 'ALTER TABLE ge0g_native DROP COLUMN added'],
            'drop-table' => ['DROP TABLE ge0g_native', null],
            'truncate' => ['TRUNCATE TABLE ge0g_native', null],
            'create-index' => ['CREATE INDEX ge0g_value ON ge0g_native(value)', 'DROP INDEX ge0g_value ON ge0g_native'],
            'drop-index' => ['DROP INDEX ge0g_value ON ge0g_native', null],
            'lock-unlock' => ['LOCK TABLES ge0g_native WRITE', 'UNLOCK TABLES'],
            'autocommit-on' => ['SET autocommit=1', null],
        ];
    }

    #[DataProvider('implicitBoundaries')]
    public function test_real_implicit_boundaries_retire_original_event(string $sql, ?string $cleanup): void
    {
        if (str_starts_with($sql, 'DROP INDEX')) {
            $this->pdo->exec('CREATE INDEX ge0g_value ON ge0g_native(value)');
        }
        if ($sql === 'SET autocommit=1') {
            $this->pdo->exec('SET autocommit=0');
        }
        $this->pdo->beginTransaction();
        $this->pdo->exec("INSERT INTO ge0g_native VALUES (1, 'implicit')");
        $before = $this->witness();
        $this->pdo->exec($sql);
        $this->assertFalse($this->pdo->inTransaction(), $sql);
        if ($sql === 'LOCK TABLES ge0g_native WRITE') {
            $this->pdo->exec('UNLOCK TABLES');
            $cleanup = null;
        }
        $after = $this->witness();
        $this->assertTrue($before['EVENT_ID'] !== $after['EVENT_ID'] || $after['STATE'] !== 'ACTIVE');
        if ($cleanup !== null) {
            $this->pdo->exec($cleanup);
        }
        $this->pdo->exec('SET autocommit=1');
    }

    public function test_manual_prepared_transaction_replacement_has_new_native_event(): void
    {
        $this->pdo->beginTransaction();
        $before = $this->witness();
        $this->pdo->prepare('COMMIT')->execute();
        $this->pdo->prepare('START TRANSACTION')->execute();
        $this->assertTrue($this->pdo->inTransaction());
        $this->assertSame($before['THREAD_ID'], $this->witness()['THREAD_ID']);
        $this->assertNotSame($before['EVENT_ID'], $this->witness()['EVENT_ID']);
    }

    private function instrumented(): UploadTransactionMySqlPdo
    {
        return new UploadTransactionMySqlPdo('mysql:host=127.0.0.1;port=33067;dbname=ge0g_owner;charset=utf8mb4',
            'ge0g_user', getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }

    public function test_persistent_native_sessions_are_refused_before_connecting(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Persistent MySQL upload transaction sessions are not qualified.');
        new UploadTransactionMySqlPdo('mysql:host=127.0.0.1;port=33067;dbname=ge0g_owner', 'ge0g_user', getenv('DB_PASSWORD'), [PDO::ATTR_PERSISTENT => true]);
    }

    public function test_private_witness_cannot_use_or_retain_application_statement_subclasses(): void
    {
        $pdo = $this->instrumented();
        $pdo->beginTransaction();
        $before = $pdo->nativeTransactionGeneration();
        Ge0gSpoofingStatement::$reads = 0;
        $pdo->setAttribute(PDO::ATTR_STATEMENT_CLASS, [Ge0gSpoofingStatement::class]);
        $pdo->exec('COMMIT');
        $pdo->exec('START TRANSACTION');
        $this->assertNotSame($before, $pdo->nativeTransactionGeneration());
        $this->assertSame(0, Ge0gSpoofingStatement::$reads);
        $this->assertSame([Ge0gSpoofingStatement::class], $pdo->getAttribute(PDO::ATTR_STATEMENT_CLASS));
        $pdo->rollBack();
    }

    public function test_unavailable_native_instrumentation_revokes_proof_and_preserves_primary_pdo_error(): void
    {
        if (! getenv('MYSQL_ROOT_PASSWORD')) {
            $this->markTestSkipped('Requires isolated runtime administrator controls.');
        }
        $admin = new PDO('mysql:host=127.0.0.1;port=33067;dbname=ge0g_owner', 'ge0g_admin', getenv('MYSQL_ROOT_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo = $this->instrumented();
        $pdo->beginTransaction();
        $before = $pdo->nativeTransactionGeneration();
        try {
            $admin->exec("UPDATE performance_schema.setup_consumers SET ENABLED='NO' WHERE NAME='events_transactions_current'");
            $rejected = false;
            try {
                $pdo->nativeTransactionGeneration();
            } catch (\RuntimeException $exception) {
                $rejected = true;
                $this->assertStringContainsString('unavailable', $exception->getMessage());
            }
            $this->assertTrue($rejected);
            $pdo->exec('ROLLBACK');
            try {
                $pdo->rollBack();
                $this->fail('A nonexistent native transaction must reject rollback.');
            } catch (PDOException $exception) {
                $this->assertStringContainsString('no active transaction', $exception->getMessage());
            }
        } finally {
            $admin->exec("UPDATE performance_schema.setup_consumers SET ENABLED='YES' WHERE NAME='events_transactions_current'");
            if ($pdo->inTransaction()) {
                $pdo->exec('ROLLBACK');
            }
        }
        $this->assertNotSame($before, $pdo->nativeTransactionGeneration());
        $pdo->beginTransaction();
        $pdo->rollBack();
    }
}

final class Ge0gSpoofingStatement extends PDOStatement
{
    public static int $reads = 0;

    public function fetch(int $mode = PDO::FETCH_DEFAULT, int $cursorOrientation = PDO::FETCH_ORI_NEXT, int $cursorOffset = 0): mixed
    {
        self::$reads++;

        return ['THREAD_ID' => 1, 'INSTRUMENTED' => 'YES', 'EVENT_ID' => 1, 'STATE' => 'ACTIVE', 'END_EVENT_ID' => null, 'transaction_enabled' => 'YES', 'enabled_consumers' => 3];
    }
}
