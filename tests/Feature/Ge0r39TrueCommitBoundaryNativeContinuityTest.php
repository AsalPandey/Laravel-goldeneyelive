<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadRollbackTransactionsManager;
use App\Support\UploadTransactionSafety;
use App\Support\UploadTransactionSqliteConnection;
use App\Support\UploadTransactionSqlitePdo;
use Closure;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionCommitted;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use LogicException;
use PDO;
use Pdo\Sqlite;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionProperty;
use RuntimeException;
use Tests\TestCase;
use Throwable;

final class Ge0r39TrueCommitBoundaryNativeContinuityTest extends TestCase
{
    use RefreshDatabase;

    private string $fixture;

    private string $bytes;

    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function beforeRefreshingDatabase(): void
    {
        RefreshDatabaseState::$migrated = false;
    }

    protected function afterRefreshingDatabase(): void
    {
        $manager = new DatabaseTransactionsManager;
        $this->app->instance('db.transactions', $manager);
        DB::connection()->setTransactionManager($manager);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->withoutExceptionHandling();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->fixture = storage_path('framework/testing/ge0r39-').bin2hex(random_bytes(8));
        File::makeDirectory($this->fixture.'/site/img', 0755, true);
        $this->app->usePublicPath($this->fixture);
        $this->bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    protected function tearDown(): void
    {
        foreach (DB::getConnections() as $connection) {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack(0);
            }
        }
        File::deleteDirectory($this->fixture);
        RefreshDatabaseState::$migrated = false;
        parent::tearDown();
    }

    private function notice(): Notice
    {
        return Notice::factory()->create(['title' => 'Original', 'subtitle' => 'Original content', 'image' => null, 'display_version' => 50]);
    }

    private function image(): UploadedFile
    {
        $source = $this->fixture.'/source-'.bin2hex(random_bytes(8)).'.png';
        File::put($source, $this->bytes);

        return new UploadedFile($source, 'boundary.png', 'image/png', null, true);
    }

    private function update(Notice $notice): void
    {
        $this->put(route('admin.notices.update', $notice), ['title' => 'Replacement', 'subtitle' => 'Replacement content', 'status' => 'active', 'image' => $this->image()])->assertRedirect();
    }

    private function current(): ?DatabaseTransactionRecord
    {
        return app('db.transactions')->getPendingTransactions()->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === DB::connection()->getName());
    }

    private function caught(callable $operation): ?Throwable
    {
        try {
            $operation();
        } catch (Throwable $exception) {
            return $exception;
        }

        return null;
    }

    private function idle(): void
    {
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $safety = app(UploadTransactionSafety::class);
        $this->assertCount(0, (new ReflectionProperty($safety, 'attempts'))->getValue($safety));
        foreach ([DB::connection(), DB::connection()->getPdo()] as $guarded) {
            $this->assertCount(0, (new ReflectionProperty($guarded, 'commitGuards'))->getValue($guarded));
        }
    }

    public static function lateCommitCases(): array
    {
        return ['pending-child' => ['child'], 'native-replacement' => ['native'], 'replacement-throw' => ['throw'], 'plain-pdo-replacement' => ['pdo'], 'sql-only' => ['sql'], 'savepoint-only' => ['savepoint']];
    }

    #[DataProvider('lateCommitCases')]
    public function test_listener_return_destructor_cannot_cross_the_actual_commit_boundary(string $mode): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $this->assertInstanceOf(UploadTransactionSqliteConnection::class, $connection);
        $pdo = $connection->getPdo();
        $manager = app('db.transactions');
        $primary = new LogicException('Late native replacement primary');
        $helper = $child = $path = $foreign = null;
        $committing = $committed = $after = $destructed = 0;
        Notice::updated(function (Notice $updated) use (&$helper, &$path, &$after): void {
            $helper = $this->current();
            $path = $updated->image;
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        app('events')->listen(TransactionCommitting::class, function () use ($mode, $notice, $connection, $pdo, $primary, &$child, &$foreign, &$committing, &$destructed): ?object {
            $committing++;
            if ($committing !== 1) {
                return null;
            }
            $effect = function () use ($mode, $notice, $connection, $pdo, $primary, &$child, &$foreign, &$destructed): void {
                $destructed++;
                if ($mode === 'child') {
                    DB::beginTransaction();
                    $child = $this->current();
                } elseif (in_array($mode, ['native', 'throw', 'pdo'], true)) {
                    $pdo->commit();
                    if ($mode === 'pdo') {
                        $foreign = new PDO('sqlite::memory:');
                        $foreign->exec('CREATE TABLE foreign_work (value TEXT)');
                        $foreign->beginTransaction();
                        $foreign->exec("SAVEPOINT late_foreign; INSERT INTO foreign_work VALUES ('Foreign')");
                        $connection->setPdo($foreign);
                    } else {
                        $pdo->beginTransaction();
                        $pdo->exec('SAVEPOINT late_foreign');
                    }
                } elseif ($mode === 'savepoint') {
                    $pdo->exec('SAVEPOINT late_legitimate');
                }
                if ($mode !== 'pdo') {
                    $pdo->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['Late SQL', $notice->id]);
                }
                if ($mode === 'throw') {
                    throw $primary;
                }
            };

            return new class($effect)
            {
                public function __construct(private readonly Closure $effect) {}

                public function __destruct()
                {
                    ($this->effect)();
                }
            };
        });
        $exception = $this->caught(fn () => $this->update($notice));
        $this->assertSame(1, $committing);
        $this->assertSame(1, $destructed);
        $safe = in_array($mode, ['sql', 'savepoint'], true);
        $this->assertSame($safe ? 1 : 0, $committed);
        $this->assertSame($safe ? 1 : 0, $after);
        if ($safe) {
            $this->assertNull($exception);
            $this->assertSame('Late SQL', $notice->fresh()->badge);
        } else {
            if ($mode === 'throw') {
                $this->assertSame($primary, $exception);
            } else {
                $this->assertInstanceOf(RuntimeException::class, $exception);
                $this->assertSame(in_array($mode, ['child', 'pdo'], true) ? 'Reentrant upload transaction commit ownership is uncertain.' : 'Upload transaction native continuity is uncertain.', $exception->getMessage());
            }
            $this->assertNull($helper->parent);
            $this->assertSame($mode === 'child' ? [$helper, $child] : [$helper], $manager->getPendingTransactions()->values()->all());
            $this->assertCount(0, $manager->getCommittedTransactions());
            $this->assertSame($mode === 'child' ? 2 : ($mode === 'pdo' ? 0 : 1), DB::transactionLevel());
            if ($mode === 'pdo') {
                $this->assertSame($foreign, $connection->getRawPdo());
                $this->assertTrue($foreign->inTransaction());
                $this->assertSame('Foreign', $foreign->query('SELECT value FROM foreign_work')->fetchColumn());
                $foreign->exec('ROLLBACK TO SAVEPOINT late_foreign');
                $this->assertSame(0, (int) $foreign->query('SELECT COUNT(*) FROM foreign_work')->fetchColumn());
                $foreign->rollBack();
                $connection->setPdo($pdo);
                $manager->rollback($connection->getName(), 0);
            } else {
                $this->assertTrue($pdo->inTransaction());
                $this->assertSame('Late SQL', $notice->fresh()->badge);
                if ($mode === 'child') {
                    $this->assertSame($helper, $child->parent);
                    DB::rollBack();
                } else {
                    $pdo->exec('ROLLBACK TO SAVEPOINT late_foreign');
                    $this->assertNull($notice->fresh()->badge);
                    $pdo->rollBack();
                }
            }
            DB::rollBack(0);
        }
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $adapter = (new ReflectionProperty($connection, 'transactionsManager'))->getValue($connection);
        $this->assertInstanceOf(UploadRollbackTransactionsManager::class, $adapter);
        $this->assertSame($manager, $adapter->underlyingManager());
        $this->idle();
    }

    public static function failedCommitCases(): array
    {
        return ['exception-mode' => [PDO::ERRMODE_EXCEPTION], 'silent-mode' => [PDO::ERRMODE_SILENT]];
    }

    #[DataProvider('failedCommitCases')]
    public function test_actual_native_commit_failure_rolls_back_only_the_proven_original_root(int $errorMode): void
    {
        $notice = $this->notice();
        $pdo = DB::connection()->getPdo();
        $pdo->exec('CREATE TEMP TABLE commit_parent (id INTEGER PRIMARY KEY)');
        $pdo->exec('CREATE TEMP TABLE commit_child (id INTEGER REFERENCES commit_parent(id) DEFERRABLE INITIALLY DEFERRED)');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, $errorMode);
        $path = null;
        $committing = $committed = $after = 0;
        Notice::updated(function (Notice $updated) use (&$path, &$after): void {
            $path = $updated->image;
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
        });
        app('events')->listen(TransactionCommitting::class, function () use ($pdo, &$committing): void {
            $committing++;
            $pdo->exec('INSERT INTO commit_child VALUES (999)');
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        $exception = $this->caught(fn () => $this->update($notice));
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->assertInstanceOf($errorMode === PDO::ERRMODE_EXCEPTION ? PDOException::class : RuntimeException::class, $exception);
        if ($errorMode === PDO::ERRMODE_EXCEPTION) {
            $this->assertStringContainsString('FOREIGN KEY constraint failed', $exception->getMessage());
        } else {
            $this->assertSame('Upload transaction native commit failed.', $exception->getMessage());
        }
        $this->assertSame(1, $committing);
        $this->assertSame(0, $committed);
        $this->assertSame(0, $after);
        $this->assertSame('Original', $notice->fresh()->title);
        $this->assertNull($notice->fresh()->image);
        $this->assertFileDoesNotExist(public_path($path));
        $this->assertSame(0, (int) $pdo->query('SELECT COUNT(*) FROM commit_child')->fetchColumn());
        $this->idle();
        $pdo->setAttribute(PDO::ATTR_ERRMODE, $errorMode);
        $pdo->beginTransaction();
        $pdo->exec('INSERT INTO commit_child VALUES (999)');
        if ($errorMode === PDO::ERRMODE_SILENT) {
            $this->assertFalse($pdo->commit());
        } else {
            $this->assertInstanceOf(PDOException::class, $this->caught(fn () => $pdo->commit()));
        }
        $this->assertTrue($pdo->inTransaction());
        $pdo->rollBack();
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public static function committingCases(): array
    {
        return ['pending' => ['pending'], 'child-commit' => ['commit'], 'child-rollback' => ['rollback'], 'sql' => ['sql'], 'wildcard-pending' => ['wildcard'], 'multiple-pending' => ['multiple'], 'pending-throw' => ['throw'], 'sql-throw' => ['sql-throw']];
    }

    #[DataProvider('committingCases')]
    public function test_real_committing_listener_owns_its_child(string $mode): void
    {
        $notice = $this->notice();
        $helper = $child = $path = null;
        $order = [];
        $committed = $afterCommit = 0;
        $primary = new LogicException('Committing application primary');
        Notice::updated(function (Notice $updated) use (&$helper, &$path, &$afterCommit): void {
            $helper = $this->current();
            $path = $updated->image;
            DB::afterCommit(function () use (&$afterCommit): void {
                $afterCommit++;
            });
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        if ($mode === 'multiple') {
            app('events')->listen(TransactionCommitting::class, function () use (&$order): void {
                $order[] = 'A';
            });
        }
        app('events')->listen($mode === 'wildcard' ? 'Illuminate\\Database\\Events\\TransactionCommitt*' : TransactionCommitting::class, function ($event) use ($notice, $mode, $primary, &$helper, &$child, &$order): void {
            if ($mode === 'wildcard' && $event !== TransactionCommitting::class) {
                return;
            }
            $order[] = 'B';
            $this->assertSame($helper, $this->current());
            $this->assertSame(1, DB::transactionLevel());
            if (! in_array($mode, ['sql', 'sql-throw'], true)) {
                DB::beginTransaction();
                $child = $this->current();
                $this->assertSame($helper, $child->parent);
            }
            DB::connection()->getPdo()->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['Committing SQL', $notice->id]);
            if ($mode === 'commit') {
                DB::commit();
            } elseif ($mode === 'rollback') {
                DB::rollBack();
            }
            if (in_array($mode, ['throw', 'sql-throw'], true)) {
                throw $primary;
            }
        });
        if ($mode === 'multiple') {
            app('events')->listen(TransactionCommitting::class, function () use (&$order): void {
                $order[] = 'C';
            });
        }
        $exception = $this->caught(fn () => $this->update($notice));
        $pending = in_array($mode, ['pending', 'wildcard', 'multiple', 'throw'], true);
        $this->assertSame($mode === 'multiple' ? ['A', 'B', 'C'] : ['B'], $order);
        if ($pending) {
            if ($mode === 'throw') {
                $this->assertSame($primary, $exception);
            } else {
                $this->assertInstanceOf(RuntimeException::class, $exception);
                $this->assertSame('Reentrant upload transaction commit ownership is uncertain.', $exception->getMessage());
            }
            $this->assertSame(2, DB::transactionLevel());
            $this->assertTrue(DB::connection()->getPdo()->inTransaction());
            $this->assertSame($child, $this->current());
            $this->assertSame([$helper, $child], app('db.transactions')->getPendingTransactions()->values()->all());
            $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
            $this->assertSame(0, $committed);
            $this->assertSame(0, $afterCommit);
            $this->assertSame('Committing SQL', $notice->fresh()->badge);
            $this->assertSame($this->bytes, File::get(public_path($path)));
            DB::rollBack(0);
            $this->assertSame('Original', $notice->fresh()->title);
            $this->assertNull($notice->fresh()->image);
            $this->assertSame($this->bytes, File::get(public_path($path)));
        } elseif ($mode === 'sql-throw') {
            $this->assertSame($primary, $exception);
            $this->assertSame(0, $committed);
            $this->assertSame(0, $afterCommit);
            $this->assertSame('Original', $notice->fresh()->title);
            $this->assertFileDoesNotExist(public_path($path));
        } else {
            $this->assertNull($exception);
            $this->assertSame($mode === 'commit' ? 2 : 1, $committed);
            $this->assertSame(1, $afterCommit);
            $this->assertSame('Replacement', $notice->fresh()->title);
            $this->assertSame(51, $notice->fresh()->display_version);
            $this->assertSame($mode === 'rollback' ? null : 'Committing SQL', $notice->fresh()->badge);
            $this->assertSame($this->bytes, File::get(public_path($path)));
        }
        $this->idle();
    }

    public function test_caller_root_nested_commit_does_not_dispatch_committing_event(): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $caller = $this->current();
        $helper = null;
        $events = $committed = $afterCommit = 0;
        Notice::updated(function () use (&$helper, &$afterCommit): void {
            $helper = $this->current();
            DB::afterCommit(function () use (&$afterCommit): void {
                $afterCommit++;
            });
        });
        app('events')->listen(TransactionCommitting::class, function () use (&$events): void {
            $events++;
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        $this->update($notice);
        $this->assertSame(0, $events);
        $this->assertSame(1, $committed);
        $this->assertSame(0, $afterCommit);
        $this->assertSame($caller, $helper->parent);
        $this->assertSame($caller, $this->current());
        $this->assertSame([$helper], app('db.transactions')->getCommittedTransactions()->values()->all());
        $this->assertSame(1, DB::transactionLevel());
        $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        DB::commit();
        $this->assertSame(1, $events);
        $this->assertSame(2, $committed);
        $this->assertSame(1, $afterCommit);
        $this->assertSame($this->bytes, File::get(public_path($notice->fresh()->image)));
        $this->idle();
    }

    public static function nativeCases(): array
    {
        $cases = [];
        foreach (['persist-root', 'persist-caller', 'committing-root'] as $stage) {
            foreach (['commit-begin', 'rollback-begin', 'commit-only', 'rollback-only', 'commit-begin-no-sql', 'commit-begin-savepoint', 'sql', 'savepoint', 'child-replacement'] as $mode) {
                $cases[$stage.'-'.$mode] = [$stage, $mode];
            }
        }

        return $cases;
    }

    #[DataProvider('nativeCases')]
    public function test_real_native_continuity_is_required(string $stage, string $mode): void
    {
        $notice = $this->notice();
        $callerOwned = $stage === 'persist-caller';
        if ($callerOwned) {
            DB::beginTransaction();
        }
        $caller = $this->current();
        $helper = $child = $path = null;
        $events = $committed = $afterCommit = 0;
        $pdo = DB::connection()->getPdo();
        Notice::updated(function (Notice $updated) use (&$helper, &$path, &$afterCommit): void {
            $helper = $this->current();
            $path = $updated->image;
            DB::afterCommit(function () use (&$afterCommit): void {
                $afterCommit++;
            });
        });
        app('events')->listen(TransactionCommitting::class, function () use (&$events): void {
            $events++;
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        $effect = function () use ($notice, $pdo, $mode, &$child): void {
            if ($mode === 'child-replacement') {
                DB::beginTransaction();
                $child = $this->current();
            }
            if (! in_array($mode, ['sql', 'savepoint'], true)) {
                str_starts_with($mode, 'rollback') ? $pdo->rollBack() : $pdo->commit();
                if (! str_ends_with($mode, 'only')) {
                    $pdo->beginTransaction();
                }
            }
            if (in_array($mode, ['commit-begin-savepoint', 'child-replacement', 'savepoint'], true)) {
                $pdo->exec('SAVEPOINT review_foreign_root');
            }
            if (! in_array($mode, ['commit-only', 'rollback-only', 'commit-begin-no-sql'], true)) {
                $pdo->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['Foreign native SQL', $notice->id]);
            }
        };
        if ($stage === 'committing-root') {
            app('events')->listen(TransactionCommitting::class, $effect);
        } else {
            Notice::updated($effect);
        }
        $exception = $this->caught(fn () => $this->update($notice));
        $lost = ! in_array($mode, ['sql', 'savepoint'], true);
        $this->assertSame($pdo, DB::connection()->getPdo());
        $this->assertSame($caller, $helper->parent);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        if ($lost) {
            $this->assertInstanceOf(RuntimeException::class, $exception);
            $this->assertSame($child === null ? 'Upload transaction native continuity is uncertain.' : 'Reentrant upload transaction commit ownership is uncertain.', $exception->getMessage());
            $this->assertSame(($callerOwned ? 2 : 1) + ($child === null ? 0 : 1), DB::transactionLevel());
            $this->assertSame($child ?? $helper, $this->current());
            $expected = $callerOwned ? [$caller, $helper] : [$helper];
            if ($child !== null) {
                $expected[] = $child;
            }
            $this->assertSame($expected, app('db.transactions')->getPendingTransactions()->values()->all());
            $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
            $this->assertSame(! str_ends_with($mode, 'only'), $pdo->inTransaction());
            $this->assertSame($stage === 'committing-root' ? 1 : 0, $events);
            $this->assertSame(0, $committed);
            $this->assertSame(0, $afterCommit);
            $this->assertSame(str_starts_with($mode, 'rollback') ? 'Original' : 'Replacement', $notice->fresh()->title);
            $this->assertSame(str_starts_with($mode, 'rollback') ? null : $path, $notice->fresh()->image);
            if (in_array($mode, ['commit-begin-savepoint', 'child-replacement'], true)) {
                $this->assertSame('Foreign native SQL', $notice->fresh()->badge);
                $pdo->exec('ROLLBACK TO SAVEPOINT review_foreign_root');
                $this->assertNull($notice->fresh()->badge);
            }
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            DB::rollBack(0);
            $this->assertSame($this->bytes, File::get(public_path($path)));
            $this->assertSame(0, $afterCommit);
        } else {
            $this->assertNull($exception);
            if ($callerOwned) {
                $this->assertSame($caller, $this->current());
                $this->assertSame(0, $events);
                if ($mode === 'savepoint') {
                    $pdo->exec('ROLLBACK TO SAVEPOINT review_foreign_root');
                    $this->assertNull($notice->fresh()->badge);
                }
                DB::commit();
            }
            $this->assertSame(1, $events);
            $this->assertSame($callerOwned ? 2 : 1, $committed);
            $this->assertSame(1, $afterCommit);
            $this->assertSame('Replacement', $notice->fresh()->title);
            $this->assertSame(51, $notice->fresh()->display_version);
            $this->assertSame($path, $notice->fresh()->image);
        }
        $this->idle();
        $new = $this->notice();
        $primary = new LogicException('Fresh ordinary compensation');
        Notice::updating(function (Notice $updated) use ($new, $primary): void {
            if ($updated->id === $new->id) {
                throw $primary;
            }
        });
        $known = count(File::allFiles(public_path('site/img')));
        $freshException = $this->caught(fn () => $this->update($new));
        $this->assertSame($primary, $freshException, $freshException === null ? 'No exception' : $freshException::class.': '.$freshException->getMessage());
        $this->assertCount($known, File::allFiles(public_path('site/img')));
        $this->idle();
    }

    public static function sqlBoundaryCases(): array
    {
        return [
            'exec-comment-end' => ['exec', '/* application */ END TRANSACTION'],
            'query-comment-commit' => ['query', "-- application\n COMMIT"],
            'prepared-comment-rollback' => ['prepare', '/* application */ ROLLBACK TRANSACTION'],
            'retained-prepared-commit' => ['retained', 'COMMIT'],
            'retained-query-commit' => ['retained-query', 'COMMIT'],
            'exec-batch' => ['batch', "SELECT '; COMMIT'; /* ; */ END; BEGIN; SAVEPOINT sql_foreign_root"],
            'exec-bom' => ['exec', "\xEF\xBB\xBF COMMIT"],
        ];
    }

    #[DataProvider('sqlBoundaryCases')]
    public function test_native_sql_boundaries_cannot_bypass_the_real_route_guard(string $method, string $sql): void
    {
        $notice = $this->notice();
        $pdo = DB::connection()->getPdo();
        $originalStatementClass = $pdo->getAttribute(PDO::ATTR_STATEMENT_CLASS);
        $retained = $method === 'retained' ? $pdo->prepare($sql) : null;
        if ($method === 'retained-query') {
            $pdo->beginTransaction();
            $retained = $pdo->query($sql);
        }
        $helper = $path = null;
        $committed = $after = $committing = 0;
        app('events')->listen(TransactionCommitting::class, function () use (&$committing): void {
            $committing++;
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        Notice::updated(function (Notice $updated) use ($pdo, $method, $sql, $retained, &$helper, &$path, &$after): void {
            $helper = $this->current();
            $path = $updated->image;
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
            if (in_array($method, ['retained', 'retained-query'], true)) {
                $retained->execute();
            } elseif ($method === 'prepare') {
                $pdo->prepare($sql)->execute();
            } elseif ($method === 'query') {
                $pdo->query($sql);
            } else {
                $pdo->exec($sql);
            }
            if ($method !== 'batch') {
                $pdo->beginTransaction();
                $pdo->exec('SAVEPOINT sql_foreign_root');
            }
            $pdo->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['SQL foreign work', $updated->id]);
        });
        $exception = $this->caught(fn () => $this->update($notice));
        $this->assertInstanceOf(RuntimeException::class, $exception);
        $this->assertSame('Upload transaction native continuity is uncertain.', $exception->getMessage());
        $this->assertSame($originalStatementClass, $pdo->getAttribute(PDO::ATTR_STATEMENT_CLASS));
        $this->assertSame($pdo, DB::connection()->getPdo());
        $this->assertSame(1, DB::transactionLevel());
        $this->assertSame($helper, $this->current());
        $this->assertNull($helper->parent);
        $this->assertSame([$helper], app('db.transactions')->getPendingTransactions()->values()->all());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertSame(0, $committing);
        $this->assertSame(0, $committed);
        $this->assertSame(0, $after);
        $this->assertSame('SQL foreign work', $notice->fresh()->badge);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $pdo->exec('ROLLBACK TO SAVEPOINT sql_foreign_root');
        $this->assertNull($notice->fresh()->badge);
        $pdo->exec('ROLLBACK');
        DB::rollBack(0);
        $this->assertSame(0, $after);
        $this->idle();
    }

    public function test_sql_literals_comments_and_descendant_rollback_do_not_revoke_continuity(): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $caller = $this->current();
        $pdo = DB::connection()->getPdo();
        $generation = $pdo->nativeTransactionGeneration();
        $retained = $pdo->prepare('SAVEPOINT legitimate_boundary');
        Notice::updated(function () use ($pdo, $retained): void {
            $this->assertSame('; BEGIN; COMMIT; ROLLBACK', $pdo->query("SELECT '; BEGIN; COMMIT; ROLLBACK' /* END */ -- COMMIT\n")->fetchColumn());
            $retained->execute();
            $pdo->exec('ROLLBACK TRANSACTION TO SAVEPOINT legitimate_boundary');
            $pdo->prepare('SELECT "COMMIT" AS "END"')->execute();
        });
        $this->update($notice);
        $this->assertSame($caller, $this->current());
        $this->assertSame($generation, $pdo->nativeTransactionGeneration());
        $pdo->exec('ROLLBACK TO SAVEPOINT legitimate_boundary');
        $this->assertSame('Replacement', $notice->fresh()->title);
        DB::commit();
        $this->assertSame($this->bytes, File::get(public_path($notice->fresh()->image)));
        $this->idle();
    }

    public function test_native_instrumentation_preserves_constraints_statement_attributes_and_connection_isolation(): void
    {
        $pdo = DB::connection()->getPdo();
        $this->assertInstanceOf(Sqlite::class, $pdo);
        $other = new UploadTransactionSqlitePdo('sqlite::memory:');
        $pdo->beginTransaction();
        $generation = $pdo->nativeTransactionGeneration();
        $other->beginTransaction();
        $other->commit();
        $this->assertSame($generation, $pdo->nativeTransactionGeneration());
        $attributes = $pdo->getAttribute(PDO::ATTR_STATEMENT_CLASS);
        $pdo->prepare('COMMIT');
        $this->assertSame($attributes, $pdo->getAttribute(PDO::ATTR_STATEMENT_CLASS));
        $this->assertSame('sqlite', $pdo->getAttribute(PDO::ATTR_DRIVER_NAME));
        $pdo->exec('CREATE TEMP TABLE continuity_unique (id INTEGER UNIQUE)');
        $pdo->exec('INSERT INTO continuity_unique VALUES (1)');
        $failure = $this->caught(fn () => $pdo->exec('INSERT INTO continuity_unique VALUES (1)'));
        $this->assertInstanceOf(PDOException::class, $failure);
        $this->assertSame('23000', $failure->getCode());
        $this->assertSame($generation, $pdo->nativeTransactionGeneration());
        $this->assertTrue($pdo->inTransaction());
        $this->assertSame(1, $pdo->query('SELECT COUNT(*) FROM continuity_unique')->fetchColumn());
        $pdo->rollBack();
        $this->idle();
    }

    public function test_unobserved_native_handle_is_conservatively_rejected(): void
    {
        $connection = new SQLiteConnection(new PDO('sqlite::memory:'), ':memory:', '', ['name' => 'unsupported']);
        $connection->setTransactionManager(app('db.transactions'));
        $connection->setEventDispatcher(app('events'));
        $attempt = app(UploadTransactionSafety::class)->beginAttempt($connection);
        $attempt->begin();
        $attempt->restoreDispatcher();
        $attempt->completedBeginning();
        $record = app('db.transactions')->getPendingTransactions()->last();
        $exception = $this->caught(fn () => $attempt->commit());
        $this->assertSame('Upload transaction native continuity is unavailable.', $exception?->getMessage());
        $this->assertSame(1, $connection->transactionLevel());
        $this->assertTrue($connection->getPdo()->inTransaction());
        $this->assertSame([$record], app('db.transactions')->getPendingTransactions()->values()->all());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertFalse($attempt->mayRollbackConnection());
        $attempt->release();
        $connection->rollBack();
        $this->idle();
    }

    public static function reentrantDepths(): array
    {
        return ['two' => [false], 'three' => [true]];
    }

    #[DataProvider('reentrantDepths')]
    public function test_committing_listener_reentrant_helpers_keep_exact_parents_and_event_order(bool $three): void
    {
        $notice = $this->notice();
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id, 'photo' => 'site/img/prior-course.png']);
        $records = [];
        $order = [];
        $committing = 0;
        $delegate = DB::connection()->getEventDispatcher();
        $capture = function (string $name) use (&$records, &$order): void {
            $records[$name] = $this->current();
            DB::afterCommit(function () use ($name, &$order): void {
                $this->assertFalse(DB::connection()->getPdo()->inTransaction());
                $order[] = 'after-'.$name;
            });
        };
        Notice::updated(fn () => $capture('A'));
        Course::updated(fn () => $capture('C'));
        Testimonial::updated(function () use ($capture, $three, $course): void {
            $capture('B');
            if ($three) {
                $payload = $course->getAttributes();
                $payload['photo'] = $this->image();
                $this->put(route('admin.courses.update', $course), $payload)->assertRedirect();
            }
        });
        app('events')->listen(TransactionCommitting::class, function (TransactionCommitting $event) use ($testimonial, &$committing, &$records, &$order): void {
            $committing++;
            $order[] = 'committing';
            $this->assertSame(DB::connection(), $event->connection);
            $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Commit B', 'content' => 'Commit B content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
            $this->assertSame($records['A'], $this->current());
        });
        app('events')->listen(TransactionCommitted::class, function (TransactionCommitted $event) use (&$order): void {
            $this->assertSame(DB::connection(), $event->connection);
            $level = $event->connection->transactionLevel();
            $this->assertSame($level > 0, $event->connection->getPdo()->inTransaction());
            $order[] = 'committed-'.$level;
        });
        $this->update($notice);
        $this->assertSame(1, $committing);
        $this->assertNull($records['A']->parent);
        $this->assertSame($records['A'], $records['B']->parent);
        if ($three) {
            $this->assertSame($records['B'], $records['C']->parent);
        }
        $this->assertSame($three ? ['committing', 'committed-2', 'committed-1', 'after-C', 'after-B', 'after-A', 'committed-0'] : ['committing', 'committed-1', 'after-B', 'after-A', 'committed-0'], $order);
        $this->assertSame($delegate, DB::connection()->getEventDispatcher());
        foreach ([$notice->fresh()->image, $testimonial->fresh()->photo, ...($three ? [$course->fresh()->photo] : [])] as $path) {
            $this->assertSame($this->bytes, File::get(public_path($path)));
        }
        $this->idle();
    }

    public function test_course_true_commit_listener_cannot_commit_its_pending_child(): void
    {
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id, 'photo' => 'site/img/prior-course.png']);
        $helper = $child = $path = null;
        $committing = $committed = $after = 0;
        Course::updated(function (Course $updated) use (&$helper, &$path, &$after): void {
            $helper = $this->current();
            $path = $updated->photo;
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        app('events')->listen(TransactionCommitting::class, function () use ($course, &$child, &$committing): void {
            $committing++;
            DB::beginTransaction();
            $child = $this->current();
            DB::connection()->getPdo()->prepare('UPDATE courses SET badge_text=? WHERE id=?')->execute(['Foreign Course SQL', $course->id]);
        });
        $payload = $course->getAttributes();
        $payload['photo'] = $this->image();
        $exception = $this->caught(fn () => $this->put(route('admin.courses.update', $course), $payload));
        $this->assertSame('Reentrant upload transaction commit ownership is uncertain.', $exception?->getMessage());
        $this->assertSame($helper, $child->parent);
        $this->assertSame($child, $this->current());
        $this->assertSame([$helper, $child], app('db.transactions')->getPendingTransactions()->values()->all());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertSame(2, DB::transactionLevel());
        $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        $this->assertSame(1, $committing);
        $this->assertSame(0, $committed);
        $this->assertSame(0, $after);
        $this->assertSame('Foreign Course SQL', $course->fresh()->badge_text);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        DB::rollBack(0);
        $this->assertSame('site/img/prior-course.png', $course->fresh()->photo);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->idle();
    }

    public function test_testimonial_native_replacement_preserves_foreign_savepoint_and_durable_photo(): void
    {
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        $helper = $path = null;
        $after = $committed = $committing = 0;
        $pdo = DB::connection()->getPdo();
        app('events')->listen(TransactionCommitting::class, function () use (&$committing): void {
            $committing++;
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        Testimonial::updated(function (Testimonial $updated) use ($pdo, &$helper, &$path, &$after): void {
            $helper = $this->current();
            $path = $updated->photo;
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
            $pdo->commit();
            $pdo->beginTransaction();
            $pdo->exec('SAVEPOINT testimonial_foreign');
            $pdo->prepare('UPDATE testimonials SET content=? WHERE id=?')->execute(['Foreign Testimonial SQL', $updated->id]);
        });
        $exception = $this->caught(fn () => $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Durable Testimonial', 'content' => 'Durable content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()]));
        $this->assertSame('Upload transaction native continuity is uncertain.', $exception?->getMessage());
        $this->assertSame($helper, $this->current());
        $this->assertNull($helper->parent);
        $this->assertSame([$helper], app('db.transactions')->getPendingTransactions()->values()->all());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertSame(1, DB::transactionLevel());
        $this->assertTrue($pdo->inTransaction());
        $this->assertSame(0, $committing);
        $this->assertSame(0, $committed);
        $this->assertSame(0, $after);
        $this->assertSame('Foreign Testimonial SQL', $testimonial->fresh()->content);
        $pdo->exec('ROLLBACK TO SAVEPOINT testimonial_foreign');
        $this->assertSame('Durable content', $testimonial->fresh()->content);
        $pdo->rollBack();
        DB::rollBack(0);
        $this->assertSame('Durable Testimonial', $testimonial->fresh()->student_name);
        $this->assertSame($path, $testimonial->fresh()->photo);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->idle();
    }

    public function test_branding_committing_rejection_preserves_the_listener_native_boundary(): void
    {
        $helper = $child = $path = null;
        $committing = $committed = $after = 0;
        $pdo = DB::connection()->getPdo();
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        app('events')->listen(TransactionCommitting::class, function () use ($pdo, &$helper, &$child, &$path, &$committing, &$after): void {
            $committing++;
            $helper = $this->current();
            $path = DB::table('site_settings')->where('key', 'about_image')->value('value');
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
            $pdo->exec('SAVEPOINT branding_listener_boundary');
            DB::beginTransaction();
            $child = $this->current();
            $pdo->prepare('UPDATE site_settings SET value=? WHERE key=?')->execute(['Foreign Branding SQL', 'site_name']);
        });
        $exception = $this->caught(fn () => $this->post(route('admin.branding.update'), ['site_name' => 'Branding root', 'about_image' => $this->image()]));
        $this->assertSame('Reentrant upload transaction commit ownership is uncertain.', $exception?->getMessage());
        $this->assertSame($helper, $child->parent);
        $this->assertSame($child, $this->current());
        $this->assertSame([$helper, $child], app('db.transactions')->getPendingTransactions()->values()->all());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertSame(2, DB::transactionLevel());
        $this->assertTrue($pdo->inTransaction());
        $this->assertSame(1, $committing);
        $this->assertSame(0, $committed);
        $this->assertSame(0, $after);
        $this->assertSame('Foreign Branding SQL', DB::table('site_settings')->where('key', 'site_name')->value('value'));
        DB::rollBack();
        $pdo->exec('ROLLBACK TO SAVEPOINT branding_listener_boundary');
        $this->assertSame('Branding root', DB::table('site_settings')->where('key', 'site_name')->value('value'));
        $this->assertSame($this->bytes, File::get(public_path($path)));
        DB::rollBack();
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->idle();
    }

    public static function throwingNativeCases(): array
    {
        return ['commit-replacement' => [false, true], 'rollback-replacement' => [true, true], 'commit-only' => [false, false], 'rollback-only' => [true, false]];
    }

    public static function postCommitRoots(): array
    {
        return ['ordinary-root' => [false], 'upload-helper-root' => [true]];
    }

    public function test_committing_manager_replacement_cannot_disown_the_selected_framework_record(): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $original = (new ReflectionProperty($connection, 'transactionsManager'))->getValue($connection);
        $foreign = new DatabaseTransactionsManager;
        $helper = $path = null;
        $committing = $committed = $after = 0;
        Notice::updated(function (Notice $updated) use (&$helper, &$path, &$after): void {
            $helper = $this->current();
            $path = $updated->image;
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        app('events')->listen(TransactionCommitting::class, function () use ($notice, $connection, $foreign, &$committing): void {
            $committing++;
            $connection->setTransactionManager($foreign);
            $connection->getPdo()->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['Manager listener SQL', $notice->id]);
        });
        try {
            $exception = $this->caught(fn () => $this->update($notice));
            $this->assertSame('Reentrant upload transaction commit ownership is uncertain.', $exception?->getMessage());
            $this->assertSame($foreign, (new ReflectionProperty($connection, 'transactionsManager'))->getValue($connection));
            $this->assertSame($helper, $this->current());
            $this->assertNull($helper->parent);
            $this->assertSame([$helper], app('db.transactions')->getPendingTransactions()->values()->all());
            $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
            $this->assertCount(0, $foreign->getPendingTransactions());
            $this->assertCount(0, $foreign->getCommittedTransactions());
            $this->assertSame(1, DB::transactionLevel());
            $this->assertTrue($connection->getPdo()->inTransaction());
            $this->assertSame(1, $committing);
            $this->assertSame(0, $committed);
            $this->assertSame(0, $after);
            $this->assertSame('Manager listener SQL', $notice->fresh()->badge);
            $this->assertSame($this->bytes, File::get(public_path($path)));
        } finally {
            $connection->setTransactionManager($original);
        }
        DB::rollBack();
        $this->assertSame('Original', $notice->fresh()->title);
        $this->assertNull($notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->idle();
    }

    #[DataProvider('postCommitRoots')]
    public function test_after_commit_can_complete_a_new_root_with_its_own_exact_record(bool $upload): void
    {
        $notice = $this->notice();
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        $helper = $replacement = null;
        $firstAfter = $secondAfter = $committing = $committed = 0;
        $dispatcher = DB::connection()->getEventDispatcher();
        app('events')->listen(TransactionCommitting::class, function () use (&$committing): void {
            $committing++;
        });
        app('events')->listen(TransactionCommitted::class, function (TransactionCommitted $event) use (&$committed): void {
            $committed++;
            $this->assertSame(DB::connection(), $event->connection);
            $this->assertSame(0, $event->connection->transactionLevel());
            $this->assertFalse($event->connection->getPdo()->inTransaction());
        });
        Testimonial::updated(function () use (&$replacement, &$secondAfter): void {
            $replacement = $this->current();
            DB::afterCommit(function () use (&$secondAfter): void {
                $secondAfter++;
            });
        });
        Notice::updated(function () use ($upload, $notice, $testimonial, &$helper, &$replacement, &$firstAfter, &$secondAfter): void {
            $helper = $this->current();
            DB::afterCommit(function () use ($upload, $notice, $testimonial, &$replacement, &$firstAfter, &$secondAfter): void {
                $firstAfter++;
                $this->assertNull($this->current());
                $this->assertFalse(DB::connection()->getPdo()->inTransaction());
                if ($upload) {
                    $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'After commit helper', 'content' => 'After commit content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
                } else {
                    DB::transaction(function () use ($notice, &$replacement, &$secondAfter): void {
                        $replacement = $this->current();
                        DB::table('notices')->where('id', $notice->id)->update(['badge' => 'After commit root']);
                        DB::afterCommit(function () use (&$secondAfter): void {
                            $secondAfter++;
                        });
                    });
                }
            });
        });
        $this->update($notice);
        $this->assertNotSame($helper, $replacement);
        $this->assertNull($helper->parent);
        $this->assertNull($replacement->parent);
        $this->assertSame(1, $firstAfter);
        $this->assertSame(1, $secondAfter);
        $this->assertSame(2, $committing);
        $this->assertSame(2, $committed);
        $this->assertSame($dispatcher, DB::connection()->getEventDispatcher());
        $this->assertSame($this->bytes, File::get(public_path($notice->fresh()->image)));
        if ($upload) {
            $this->assertSame($this->bytes, File::get(public_path($testimonial->fresh()->photo)));
        } else {
            $this->assertSame('After commit root', $notice->fresh()->badge);
        }
        $this->idle();
    }

    public function test_nested_committed_listener_can_commit_the_exact_caller_root(): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $caller = $this->current();
        $helper = null;
        $after = $committing = $committed = 0;
        $resolved = false;
        Notice::updated(function () use (&$helper, &$after): void {
            $helper = $this->current();
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
        });
        app('events')->listen(TransactionCommitting::class, function () use (&$committing): void {
            $committing++;
        });
        app('events')->listen(TransactionCommitted::class, function () use ($caller, &$committed, &$resolved): void {
            $committed++;
            if (! $resolved && DB::transactionLevel() === 1) {
                $this->assertSame($caller, $this->current());
                $resolved = true;
                DB::commit();
            }
        });
        $this->update($notice);
        $this->assertTrue($resolved);
        $this->assertSame($caller, $helper->parent);
        $this->assertSame(1, $after);
        $this->assertSame(1, $committing);
        $this->assertSame(2, $committed);
        $this->assertSame($this->bytes, File::get(public_path($notice->fresh()->image)));
        $this->idle();
    }

    public function test_sql_parser_failure_revokes_continuity_before_native_execution(): void
    {
        $notice = $this->notice();
        $pdo = DB::connection()->getPdo();
        $helper = $path = null;
        $committing = $committed = $after = 0;
        app('events')->listen(TransactionCommitting::class, function () use (&$committing): void {
            $committing++;
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        Notice::updated(function (Notice $updated) use ($pdo, &$helper, &$path, &$after): void {
            $helper = $this->current();
            $path = $updated->image;
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
            $originalLimit = ini_set('pcre.backtrack_limit', '0');
            try {
                @$pdo->exec("SELECT 'warmup'; END; BEGIN; SAVEPOINT parser_foreign_root");
            } finally {
                ini_set('pcre.backtrack_limit', $originalLimit);
            }
            $pdo->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['Parser foreign SQL', $updated->id]);
        });
        $exception = $this->caught(fn () => $this->update($notice));
        $this->assertSame('Upload transaction native continuity is uncertain.', $exception?->getMessage());
        $this->assertSame($helper, $this->current());
        $this->assertNull($helper->parent);
        $this->assertSame([$helper], app('db.transactions')->getPendingTransactions()->values()->all());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertSame(1, DB::transactionLevel());
        $this->assertTrue($pdo->inTransaction());
        $this->assertSame(0, $committing);
        $this->assertSame(0, $committed);
        $this->assertSame(0, $after);
        $this->assertSame('Parser foreign SQL', $notice->fresh()->badge);
        $pdo->exec('ROLLBACK TO SAVEPOINT parser_foreign_root');
        $this->assertNull($notice->fresh()->badge);
        $pdo->exec('ROLLBACK');
        DB::rollBack(0);
        $this->assertSame('Replacement', $notice->fresh()->title);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->idle();
    }

    public static function implicitRollbackCases(): array
    {
        return ['prepare' => [false], 'retained-query' => [true]];
    }

    #[DataProvider('implicitRollbackCases')]
    public function test_implicit_native_rollback_and_retained_savepoint_cannot_replace_the_owned_root(bool $query): void
    {
        $notice = $this->notice();
        $pdo = DB::connection()->getPdo();
        $pdo->exec('CREATE TEMP TABLE implicit_continuity (id INTEGER UNIQUE)');
        $pdo->exec('INSERT INTO implicit_continuity VALUES (1)');
        DB::beginTransaction();
        $caller = $this->current();
        $retained = $query ? $pdo->query('SAVEPOINT implicit_foreign') : $pdo->prepare('SAVEPOINT implicit_foreign');
        $helper = $path = null;
        $committing = $committed = $after = 0;
        app('events')->listen(TransactionCommitting::class, function () use (&$committing): void {
            $committing++;
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        Notice::updated(function (Notice $updated) use ($pdo, $retained, &$helper, &$path, &$after): void {
            $helper = $this->current();
            $path = $updated->image;
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
            $implicit = $pdo->prepare('INSERT OR ROLLBACK INTO implicit_continuity VALUES (1)');
            $this->assertInstanceOf(PDOException::class, $this->caught(fn () => $implicit->execute()));
            $this->assertFalse($pdo->inTransaction());
            $retained->execute();
            $pdo->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['Implicit foreign SQL', $updated->id]);
        });
        $exception = $this->caught(fn () => $this->update($notice));
        $this->assertSame('Upload transaction native continuity is uncertain.', $exception?->getMessage());
        $this->assertSame($caller, $helper->parent);
        $this->assertSame($helper, $this->current());
        $this->assertSame([$caller, $helper], app('db.transactions')->getPendingTransactions()->values()->all());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertSame(2, DB::transactionLevel());
        $this->assertTrue($pdo->inTransaction());
        $this->assertSame(0, $committing);
        $this->assertSame(0, $committed);
        $this->assertSame(0, $after);
        $this->assertSame('Original', $notice->fresh()->title);
        $this->assertNull($notice->fresh()->image);
        $this->assertSame('Implicit foreign SQL', $notice->fresh()->badge);
        $pdo->exec('ROLLBACK TO SAVEPOINT implicit_foreign');
        $this->assertNull($notice->fresh()->badge);
        $pdo->exec('ROLLBACK');
        DB::rollBack(0);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->idle();
    }

    #[DataProvider('throwingNativeCases')]
    public function test_committing_native_failure_preserves_primary_exception_and_only_retires_closed_work(bool $rollback, bool $replacement): void
    {
        $notice = $this->notice();
        $pdo = DB::connection()->getPdo();
        $primary = new LogicException('Native committing primary');
        $helper = $path = null;
        $committing = $committed = $after = 0;
        Notice::updated(function (Notice $updated) use (&$helper, &$path, &$after): void {
            $helper = $this->current();
            $path = $updated->image;
            DB::afterCommit(function () use (&$after): void {
                $after++;
            });
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$committed): void {
            $committed++;
        });
        app('events')->listen(TransactionCommitting::class, function () use ($pdo, $primary, $rollback, $replacement, $notice, &$committing): void {
            $committing++;
            $rollback ? $pdo->rollBack() : $pdo->commit();
            if ($replacement) {
                $pdo->beginTransaction();
                $pdo->exec('SAVEPOINT throwing_foreign_root');
                $pdo->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['Throwing foreign work', $notice->id]);
            }
            throw $primary;
        });
        $exception = $this->caught(fn () => $this->update($notice));
        $this->assertSame($primary, $exception, $exception === null ? 'No exception' : $exception::class.': '.$exception->getMessage());
        $this->assertSame(1, $committing);
        $this->assertSame(0, $committed);
        $this->assertSame(0, $after);
        $this->assertSame($pdo, DB::connection()->getPdo());
        $this->assertSame($replacement, $pdo->inTransaction());
        $this->assertSame($replacement ? 1 : 0, DB::transactionLevel());
        $this->assertSame($replacement ? [$helper] : [], app('db.transactions')->getPendingTransactions()->values()->all());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertSame($rollback ? 'Original' : 'Replacement', $notice->fresh()->title);
        $this->assertSame($rollback ? null : $path, $notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        if ($replacement) {
            $this->assertSame('Throwing foreign work', $notice->fresh()->badge);
            $pdo->exec('ROLLBACK TO SAVEPOINT throwing_foreign_root');
            $this->assertNull($notice->fresh()->badge);
            $pdo->rollBack();
            DB::rollBack(0);
        }
        $this->idle();
        $this->assertSame(0, $after);
    }
}
