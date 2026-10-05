<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\NoticeController;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Closure;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use ReflectionProperty;
use Tests\TestCase;
use Throwable;

#[Group('ge0r35')]
class Ge0r35TransactionOwnershipReconciliationTest extends TestCase
{
    use RefreshDatabase;

    private string $fixtureRoot;

    private NoticeController $controller;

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
        $this->fixtureRoot = storage_path('framework/testing/ge0r35-').bin2hex(random_bytes(8));
        File::makeDirectory($this->fixtureRoot.'/site/img', 0755, true);
        $this->app->usePublicPath($this->fixtureRoot);
        $this->controller = new NoticeController;
        $this->app->instance(NoticeController::class, $this->controller);
        $this->bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    protected function tearDown(): void
    {
        foreach (['sqlite', 'r35_other'] as $name) {
            if (config('database.connections.'.$name) !== null && DB::connection($name)->transactionLevel() > 0) {
                DB::connection($name)->rollBack(0);
            }
        }
        File::deleteDirectory($this->fixtureRoot);
        RefreshDatabaseState::$migrated = false;
        parent::tearDown();
    }

    private function image(): UploadedFile
    {
        $source = $this->fixtureRoot.'/source-'.bin2hex(random_bytes(8)).'.png';
        File::put($source, $this->bytes);

        return new UploadedFile($source, 'ownership.png', 'image/png', null, true);
    }

    private function uploadedPath(): string
    {
        $files = File::allFiles(public_path('site/img'));
        $this->assertCount(1, $files);

        return str_replace('\\', '/', substr($files[0]->getPathname(), strlen(public_path()) + 1));
    }

    private function notice(): Notice
    {
        return Notice::factory()->create(['title' => 'Before', 'subtitle' => 'Before content', 'image' => null, 'display_version' => 5]);
    }

    private function updateNotice(Notice $notice): void
    {
        $this->put(route('admin.notices.update', $notice), ['title' => 'Route final', 'subtitle' => 'Route content', 'status' => 'active', 'image' => $this->image()])->assertRedirect(route('admin.notices.index'));
    }

    private function caught(Closure $operation): ?Throwable
    {
        try {
            $operation();
        } catch (Throwable $error) {
            return $error;
        }

        return null;
    }

    private function record(): DatabaseTransactionRecord
    {
        return app('db.transactions')->getPendingTransactions()->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === DB::connection()->getName());
    }

    private function assertRetired(mixed $dispatcher): void
    {
        $this->assertSame($dispatcher, DB::connection()->getEventDispatcher());
        $this->assertSame([], (new ReflectionProperty(NoticeController::class, 'ownedUploads'))->getValue($this->controller));
    }

    private function assertIdle(): void
    {
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
    }

    /** @return array<string,array{bool,int,int}> */
    public static function callbackOutcomes(): array
    {
        return ['commit' => [true, 1, 1], 'caller-rollback' => [false, 1, 1], 'no-aftercommit' => [true, 1, 0], 'multiple-aftercommit' => [true, 1, 3], 'two-callback-transactions' => [true, 2, 2]];
    }

    #[DataProvider('callbackOutcomes')]
    public function test_rv08_callback_owned_commits_survive_helper_begin_failure(bool $commit, int $transactions, int $callbacks): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $connection->beginTransaction();
        $caller = $this->record();
        $primary = new LogicException('Exact RV08');
        $armed = true;
        $path = null;
        $callbackCounts = array_fill(0, $transactions, 0);
        $records = [];
        $mainRan = false;
        $callerCount = 0;
        DB::afterCommit(function () use (&$callerCount): void {
            $callerCount++;
        });
        $callback = function (Connection $connection) use ($notice, $primary, &$armed, &$path, &$callbackCounts, &$records, $transactions, $callbacks): void {
            if (! $armed) {
                return;
            } $armed = false;
            $path = $this->uploadedPath();
            for ($index = 0; $index < $transactions; $index++) {
                $connection->transaction(function () use ($notice, $path, &$callbackCounts, &$records, $callbacks, $index): void {
                    $records[] = $this->record();
                    DB::table('notices')->where('id', $notice->id)->update(['title' => 'Callback '.($index + 1), 'subtitle' => 'Callback content', 'image' => $path, 'display_version' => DB::raw('display_version + 1')]);
                    for ($number = 0; $number < $callbacks; $number++) {
                        DB::afterCommit(function () use (&$callbackCounts, $index): void {
                            $callbackCounts[$index]++;
                        });
                    }
                });
            }
            $this->assertSame(1, $connection->transactionLevel());
            throw $primary;
        };
        $connection->beforeStartingTransaction($callback);
        $registered = (new ReflectionProperty(Connection::class, 'beforeStartingTransaction'))->getValue($connection);
        Notice::updating(function (Notice $updating) use (&$mainRan): void {
            if ($updating->title === 'Route final') {
                $mainRan = true;
            }
        });
        $dispatcher = $connection->getEventDispatcher();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertFalse($mainRan);
        $this->assertSame(1, $connection->transactionLevel());
        $this->assertSame($caller, $this->record());
        $this->assertSame($registered, (new ReflectionProperty(Connection::class, 'beforeStartingTransaction'))->getValue($connection));
        foreach ($records as $record) {
            $this->assertSame($caller, $record->parent);
            $this->assertTrue(app('db.transactions')->getCommittedTransactions()->contains($record));
        }
        $this->assertSame('Callback '.$transactions, $notice->fresh()->title);
        if ($commit) {
            $connection->commit();
        } else {
            $connection->rollBack();
        }
        $this->assertSame($commit ? 'Callback '.$transactions : 'Before', $notice->fresh()->title);
        $this->assertSame($commit ? 'Callback content' : 'Before content', $notice->fresh()->subtitle);
        $this->assertSame($commit ? 5 + $transactions : 5, $notice->fresh()->display_version);
        $this->assertSame($commit ? $path : null, $notice->fresh()->image);
        $this->assertSame(array_fill(0, $transactions, $commit ? $callbacks : 0), $callbackCounts);
        $this->assertSame($commit ? 1 : 0, $callerCount);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertRetired($dispatcher);
        $this->assertIdle();
    }

    /** @return array<string,array{int,bool,bool,bool,bool}> */
    public static function helperOutcomes(): array
    {
        return ['primary' => [1, false, false, false, false], 'multiple-callbacks' => [3, false, false, false, false], 'descendant' => [2, true, false, false, false], 'sibling' => [1, false, true, false, false], 'other-connection' => [1, true, true, true, false], 'rollback-callback-throws' => [1, true, true, false, true]];
    }

    #[DataProvider('helperOutcomes')]
    public function test_rv09_reverted_helper_callbacks_are_cancelled_without_touching_caller(int $callbackTotal, bool $descendant, bool $sibling, bool $otherConnection, bool $rollbackThrows): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $connection->beginTransaction();
        $caller = $this->record();
        $counts = ['caller' => 0, 'callerRollback' => 0, 'sibling' => 0, 'helper' => 0, 'descendant' => 0, 'other' => 0];
        $rollbackCounts = ['helper' => 0, 'descendant' => 0];
        $path = null;
        $helper = null;
        $child = null;
        DB::afterCommit(function () use (&$counts): void {
            $counts['caller']++;
        });
        $connection->afterRollBack(function () use (&$counts): void {
            $counts['callerRollback']++;
        });
        if ($sibling) {
            $connection->transaction(function () use ($notice, &$counts): void {
                DB::table('notices')->where('id', $notice->id)->update(['subtitle' => 'Valid sibling']);
                DB::afterCommit(function () use (&$counts): void {
                    $counts['sibling']++;
                });
            });
        }
        $other = null;
        if ($otherConnection) {
            config(['database.connections.r35_other' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
            $other = DB::connection('r35_other');
            $other->unprepared('CREATE TABLE evidence(value TEXT)');
            $other->beginTransaction();
            $other->statement("INSERT INTO evidence VALUES ('valid other')");
            $other->afterCommit(function () use (&$counts): void {
                $counts['other']++;
            });
        }
        $primary = new LogicException('Exact RV09');
        $armed = true;
        $dispatcher = $connection->getEventDispatcher();
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $primary, &$armed, &$path, &$helper, &$child, &$counts, &$rollbackCounts, $callbackTotal, $descendant, $rollbackThrows): void {
            if (! $armed) {
                return;
            } $armed = false;
            $path = $this->uploadedPath();
            $helper = $this->record();
            DB::table('notices')->where('id', $notice->id)->update(['title' => 'Reverted helper', 'image' => $path, 'display_version' => 6]);
            for ($index = 0; $index < $callbackTotal; $index++) {
                DB::afterCommit(function () use (&$counts): void {
                    $counts['helper']++;
                });
            }
            DB::connection()->afterRollBack(function () use (&$rollbackCounts): void {
                $rollbackCounts['helper']++;
            });
            if ($descendant) {
                DB::transaction(function () use (&$child, &$counts, &$rollbackCounts, $rollbackThrows): void {
                    $child = $this->record();
                    DB::afterCommit(function () use (&$counts): void {
                        $counts['descendant']++;
                    });
                    DB::connection()->afterRollBack(function () use (&$rollbackCounts, $rollbackThrows): void {
                        $rollbackCounts['descendant']++;
                        if ($rollbackThrows) {
                            throw new LogicException('Rollback callback failure');
                        }
                    });
                });
            }
            DB::commit();
            throw $primary;
        });
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertSame(1, $connection->transactionLevel());
        $this->assertSame($caller, $this->record());
        $this->assertSame($caller, $helper->parent);
        if ($descendant) {
            $this->assertSame($helper, $child->parent);
        }
        $this->assertFalse(app('db.transactions')->getCommittedTransactions()->contains($helper));
        $this->assertSame('Before', $notice->fresh()->title);
        $this->assertNull($notice->fresh()->image);
        $this->assertSame(5, $notice->fresh()->display_version);
        if (! $rollbackThrows) {
            $this->assertFileDoesNotExist(public_path($path));
        } else {
            $this->assertSame($this->bytes, File::get(public_path($path)));
        }
        $this->assertSame(0, $counts['callerRollback']);
        $this->assertRetired($dispatcher);
        if ($other !== null) {
            $other->commit();
            $this->assertSame('valid other', $other->scalar('SELECT value FROM evidence'));
        }
        $connection->commit();
        $this->assertSame(['caller' => 1, 'callerRollback' => 0, 'sibling' => $sibling ? 1 : 0, 'helper' => 0, 'descendant' => 0, 'other' => $otherConnection ? 1 : 0], $counts);
        $this->assertSame($sibling ? 'Valid sibling' : 'Before content', $notice->fresh()->subtitle);
        $this->assertSame($descendant ? 1 : 0, $rollbackCounts['descendant']);
        $this->assertSame($rollbackThrows ? 0 : 1, $rollbackCounts['helper']);
        $this->assertIdle();
    }

    /** @return array<string,array{bool,bool}> */
    public static function laterSiblingOutcomes(): array
    {
        return ['commit' => [true, false], 'rollback' => [false, false], 'already-committed' => [true, true]];
    }

    #[DataProvider('laterSiblingOutcomes')]
    public function test_rv09_does_not_revert_a_later_caller_owned_sibling(bool $commit, bool $alreadyCommitted): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $connection->beginTransaction();
        $counts = ['caller' => 0, 'helper' => 0, 'sibling' => 0];
        DB::afterCommit(function () use (&$counts): void {
            $counts['caller']++;
        });
        $armed = true;
        $path = null;
        $helper = null;
        $sibling = null;
        $primary = new LogicException('Retired helper and later sibling');
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $primary, $alreadyCommitted, &$armed, &$path, &$helper, &$sibling, &$counts): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $helper = $this->record();
            $path = $this->uploadedPath();
            DB::table('notices')->where('id', $notice->id)->update(['title' => 'Committed helper', 'image' => $path, 'display_version' => 6]);
            DB::afterCommit(function () use (&$counts): void {
                $counts['helper']++;
            });
            DB::commit();
            DB::beginTransaction();
            $sibling = $this->record();
            DB::table('notices')->where('id', $notice->id)->update(['subtitle' => 'Caller sibling']);
            DB::afterCommit(function () use (&$counts): void {
                $counts['sibling']++;
            });
            if ($alreadyCommitted) {
                DB::commit();
            }
            throw $primary;
        });
        $dispatcher = $connection->getEventDispatcher();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertSame($alreadyCommitted ? 1 : 2, $connection->transactionLevel());
        $this->assertSame($helper->parent, $sibling->parent);
        $this->assertSame($alreadyCommitted ? $helper->parent : $sibling, $this->record());
        $this->assertSame('Caller sibling', $notice->fresh()->subtitle);
        if ($alreadyCommitted) {
            $this->assertTrue(app('db.transactions')->getCommittedTransactions()->contains($sibling));
        } elseif ($commit) {
            $connection->commit();
        } else {
            $connection->rollBack();
        }
        $connection->commit();
        $this->assertSame(['caller' => 1, 'helper' => 1, 'sibling' => $commit ? 1 : 0], $counts);
        $this->assertSame('Committed helper', $notice->fresh()->title);
        $this->assertSame($commit ? 'Caller sibling' : 'Before content', $notice->fresh()->subtitle);
        $this->assertSame(6, $notice->fresh()->display_version);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertRetired($dispatcher);
        $this->assertIdle();
    }

    public function test_rv09_preserves_a_committed_prestart_callback_transaction(): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $connection->beginTransaction();
        $callerCount = 0;
        $prestartCount = 0;
        $helperCount = 0;
        $path = null;
        $armed = true;
        $completed = false;
        $prestartRecord = null;
        $helperRecord = null;
        $primary = new LogicException('Helper fails after valid prestart commit');
        DB::afterCommit(function () use (&$callerCount): void {
            $callerCount++;
        });
        $connection->beforeStartingTransaction(function (Connection $connection) use ($notice, &$armed, &$completed, &$path, &$prestartCount, &$prestartRecord): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->uploadedPath();
            $connection->transaction(function () use ($notice, &$path, &$prestartCount, &$prestartRecord): void {
                $prestartRecord = $this->record();
                DB::table('notices')->where('id', $notice->id)->update(['subtitle' => 'Valid prestart', 'image' => $path, 'display_version' => 6]);
                DB::afterCommit(function () use (&$prestartCount): void {
                    $prestartCount++;
                });
            });
            $completed = true;
        });
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $primary, &$completed, &$helperCount, &$helperRecord): void {
            if (! $completed) {
                return;
            }
            $helperRecord = $this->record();
            DB::table('notices')->where('id', $notice->id)->update(['title' => 'Reverted helper', 'display_version' => 7]);
            DB::afterCommit(function () use (&$helperCount): void {
                $helperCount++;
            });
            DB::commit();
            throw $primary;
        });
        $dispatcher = $connection->getEventDispatcher();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertNotSame($prestartRecord, $helperRecord);
        $this->assertTrue(app('db.transactions')->getCommittedTransactions()->contains($prestartRecord));
        $this->assertFalse(app('db.transactions')->getCommittedTransactions()->contains($helperRecord));
        $this->assertSame(1, $connection->transactionLevel());
        $connection->commit();
        $this->assertSame([1, 1, 0], [$callerCount, $prestartCount, $helperCount]);
        $this->assertSame('Before', $notice->fresh()->title);
        $this->assertSame('Valid prestart', $notice->fresh()->subtitle);
        $this->assertSame(6, $notice->fresh()->display_version);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertRetired($dispatcher);
        $this->assertIdle();
    }

    /** @return array<string,array{bool}> */
    public static function provisionalOutcomes(): array
    {
        return ['throws' => [true], 'returns-pending' => [false]];
    }

    #[DataProvider('provisionalOutcomes')]
    public function test_pending_provisional_work_remains_under_caller_authority(bool $throw): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $primary = new LogicException('Pending provisional');
        $armed = true;
        $path = null;
        $callbackRecord = null;
        $count = 0;
        DB::connection()->beforeStartingTransaction(function (Connection $connection) use ($notice, $primary, $throw, &$armed, &$path, &$callbackRecord, &$count): void {
            if (! $armed) {
                return;
            } $armed = false;
            $path = $this->uploadedPath();
            $connection->beginTransaction();
            $callbackRecord = $this->record();
            DB::table('notices')->where('id', $notice->id)->update(['title' => 'Pending callback', 'image' => $path, 'display_version' => 6]);
            DB::afterCommit(function () use (&$count): void {
                $count++;
            });
            if ($throw) {
                throw $primary;
            }
        });
        $error = $this->caught(fn () => $this->updateNotice($notice));
        if ($throw) {
            $this->assertSame($primary, $error);
        } else {
            $this->assertInstanceOf(\RuntimeException::class, $error);
        }
        $this->assertSame($throw ? 2 : 3, DB::transactionLevel());
        $this->assertTrue(app('db.transactions')->getPendingTransactions()->contains($callbackRecord));
        $this->assertSame('Pending callback', $notice->fresh()->title);
        while (DB::transactionLevel() > 0) {
            DB::commit();
        }
        $this->assertSame(1, $count);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertIdle();
    }

    public function test_nested_record_creation_failure_preserves_caller_and_prestart_callbacks(): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $primary = new LogicException('Nested helper record creation failure');
        $manager = new class($primary) extends DatabaseTransactionsManager
        {
            private int $beginnings = 0;

            public function __construct(private readonly Throwable $primary)
            {
                parent::__construct();
            }

            public function begin(mixed $connection, mixed $level): void
            {
                if (++$this->beginnings === 3) {
                    throw $this->primary;
                }
                parent::begin($connection, $level);
            }
        };
        $this->app->instance('db.transactions', $manager);
        $connection->setTransactionManager($manager);
        $connection->beginTransaction();
        $caller = $this->record();
        $counts = ['caller' => 0, 'callerRollback' => 0, 'prestart' => 0];
        DB::afterCommit(function () use (&$counts): void {
            $counts['caller']++;
        });
        $connection->afterRollBack(function () use (&$counts): void {
            $counts['callerRollback']++;
        });
        $armed = true;
        $path = null;
        $connection->beforeStartingTransaction(function (Connection $connection) use ($notice, &$armed, &$path, &$counts): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->uploadedPath();
            $connection->transaction(function () use ($notice, &$path, &$counts): void {
                DB::table('notices')->where('id', $notice->id)->update(['title' => 'Valid prestart SQL', 'image' => $path, 'display_version' => 6]);
                DB::afterCommit(function () use (&$counts): void {
                    $counts['prestart']++;
                });
            });
        });
        $dispatcher = $connection->getEventDispatcher();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertSame($caller, $this->record());
        $this->assertSame(2, $connection->transactionLevel());
        $this->assertSame('Valid prestart SQL', $notice->fresh()->title);
        $this->assertSame(0, $counts['callerRollback']);
        while ($connection->transactionLevel() > 0) {
            $connection->commit();
        }
        $this->assertSame(['caller' => 1, 'callerRollback' => 0, 'prestart' => 1], $counts);
        $this->assertSame('Valid prestart SQL', $notice->fresh()->title);
        $this->assertSame(6, $notice->fresh()->display_version);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertRetired($dispatcher);
        $this->assertIdle();
    }

    public function test_pending_provisional_descendant_keeps_its_native_savepoint(): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $connection->beginTransaction();
        $callbackArmed = true;
        $listenerArmed = true;
        $path = null;
        $provisional = null;
        $descendant = null;
        $counts = ['provisional' => 0, 'descendant' => 0];
        $primary = new LogicException('Pending provisional descendant');
        $connection->beforeStartingTransaction(function (Connection $connection) use ($primary, &$callbackArmed, &$path): void {
            if (! $callbackArmed) {
                return;
            }
            $callbackArmed = false;
            $path = $this->uploadedPath();
            $connection->beginTransaction();
            throw $primary;
        });
        app('events')->listen(TransactionBeginning::class, function () use ($notice, &$listenerArmed, &$path, &$provisional, &$descendant, &$counts): void {
            if (! $listenerArmed) {
                return;
            }
            $listenerArmed = false;
            $provisional = $this->record();
            DB::table('notices')->where('id', $notice->id)->update(['title' => 'Provisional SQL', 'image' => $path, 'display_version' => 6]);
            DB::afterCommit(function () use (&$counts): void {
                $counts['provisional']++;
            });
            DB::beginTransaction();
            $descendant = $this->record();
            DB::table('notices')->where('id', $notice->id)->update(['subtitle' => 'Descendant SQL']);
            DB::afterCommit(function () use (&$counts): void {
                $counts['descendant']++;
            });
        });
        $dispatcher = $connection->getEventDispatcher();
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice)));
        $this->assertSame(3, $connection->transactionLevel());
        $this->assertSame($provisional, $descendant->parent);
        $connection->rollBack();
        $this->assertSame('Before content', $notice->fresh()->subtitle);
        $this->assertSame('Provisional SQL', $notice->fresh()->title);
        $connection->commit();
        $connection->commit();
        $this->assertSame(['provisional' => 1, 'descendant' => 0], $counts);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame(6, $notice->fresh()->display_version);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertRetired($dispatcher);
        $this->assertIdle();
    }

    public function test_callback_registrations_added_during_begin_survive_wrapper_restoration(): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $runs = 0;
        $added = function () use (&$runs): void {
            $runs++;
        };
        $first = function (Connection $connection) use ($added): void {
            $connection->beforeStartingTransaction($added);
        };
        $connection->beforeStartingTransaction($first);
        $this->updateNotice($notice);
        $registered = (new ReflectionProperty(Connection::class, 'beforeStartingTransaction'))->getValue($connection);
        $this->assertSame([$first, $added], $registered);
        $this->assertSame(0, $runs);
        $this->updateNotice($notice);
        $this->assertSame(1, $runs);
        $this->assertIdle();
    }

    /** @return array<string,array{string,bool}> */
    public static function routeOutcomes(): array
    {
        return ['course-success' => ['course', false], 'course-rollback' => ['course', true], 'testimonial-success' => ['testimonial', false], 'testimonial-rollback' => ['testimonial', true], 'branding-success' => ['branding', false], 'branding-rollback' => ['branding', true]];
    }

    #[DataProvider('routeOutcomes')]
    public function test_authenticated_callers_preserve_caller_callbacks(string $route, bool $fail): void
    {
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id, 'photo' => 'site/img/old-course.png']);
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '']);
        DB::beginTransaction();
        $caller = $this->record();
        $callerCount = 0;
        $helperCount = 0;
        $path = null;
        $armed = true;
        $primary = new LogicException('Cross caller');
        DB::afterCommit(function () use (&$callerCount): void {
            $callerCount++;
        });
        app('events')->listen(TransactionBeginning::class, function () use (&$armed, &$helperCount, &$path, $fail, $primary): void {
            if (! $armed) {
                return;
            } $armed = false;
            $path = $this->uploadedPath();
            DB::afterCommit(function () use (&$helperCount): void {
                $helperCount++;
            });
            if ($fail) {
                throw $primary;
            }
        });
        $operation = function () use ($route, $course, $testimonial): void {
            if ($route === 'course') {
                $payload = $course->getAttributes();
                $payload['name'] = 'Route course';
                $payload['photo'] = $this->image();
                $this->put(route('admin.courses.update', $course), $payload)->assertRedirect();
            } elseif ($route === 'testimonial') {
                $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Route testimonial', 'content' => 'Changed content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
            } else {
                $this->post(route('admin.branding.update'), ['about_image' => $this->image(), 'site_name' => 'Route branding'])->assertRedirect();
            }
        };
        $error = $this->caught($operation);
        $this->assertTrue($error === ($fail ? $primary : null), $error === null ? 'Expected the exact primary failure.' : $error::class.': '.$error->getMessage());
        $this->assertSame(1, DB::transactionLevel());
        $this->assertSame($caller, $this->record());
        DB::commit();
        $this->assertSame(1, $callerCount);
        $this->assertSame($fail ? 0 : 1, $helperCount);
        $actual = match ($route) {
            'course' => $course->fresh()->photo, 'testimonial' => $testimonial->fresh()->photo, default => SiteSetting::where('key', 'about_image')->value('value')
        };
        $before = match ($route) {
            'course' => 'site/img/old-course.png',
            'branding' => '',
            default => null,
        };
        $this->assertSame($fail ? $before : $path, $actual);
        if ($fail) {
            $this->assertFileDoesNotExist(public_path($path));
        } else {
            $this->assertSame($this->bytes, File::get(public_path($path)));
        }
        $this->assertIdle();
    }
}
