<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadTransactionSafety;
use App\Support\UploadTransactionSqlitePdo;
use Closure;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionCommitted;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Database\Events\TransactionRolledBack;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use LogicException;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;
use Throwable;

final class Ge0r310ConsolidatedArchitectureTest extends TestCase
{
    use DatabaseMigrations;

    private string $directory;

    private string $bytes;

    public function runDatabaseMigrations(): void
    {
        $this->refreshTestDatabase();
        $this->beforeApplicationDestroyed(function (): void {
            RefreshDatabaseState::$migrated = false;
        });
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->directory = storage_path('framework/testing/ge0r310/').bin2hex(random_bytes(12));
        mkdir($this->directory.'/site/img', 0777, true);
        $this->app->usePublicPath($this->directory);
        $this->withoutVite();
        $this->withoutExceptionHandling();
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin');
        $this->actingAs($user);
        $this->bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    protected function tearDown(): void
    {
        if (isset($this->directory)) {
            foreach (DB::getConnections() as $connection) {
                try {
                    $pdo = $connection->getRawPdo();
                    if ($pdo instanceof PDO && $pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    $connection->rollBack(0);
                } catch (Throwable) {
                }
            }
            Notice::flushEventListeners();
            Testimonial::flushEventListeners();
            Teacher::flushEventListeners();
            BlogPost::flushEventListeners();
            $this->app['files']->deleteDirectory($this->directory);
        }
        parent::tearDown();
    }

    private function peer(bool $schema = false): Connection
    {
        config(['database.connections.remediation_peer' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
        $peer = DB::connection('remediation_peer');
        if ($schema) {
            foreach (DB::select("SELECT sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'") as $table) {
                $peer->getPdo()->exec($table->sql);
            }
            foreach (['users', 'roles', 'permissions', 'model_has_roles', 'role_has_permissions'] as $table) {
                foreach (DB::table($table)->get() as $row) {
                    $peer->table($table)->insert((array) $row);
                }
            }
        } else {
            $peer->getPdo()->exec('CREATE TABLE application_work (value TEXT)');
        }

        return $peer;
    }

    private function assertRetired(Connection $connection): void
    {
        $this->assertSame([], (new \ReflectionProperty($connection, 'commitGuards'))->getValue($connection));
        $this->assertSame([], (new \ReflectionProperty($connection->getPdo(), 'commitGuards'))->getValue($connection->getPdo()));
        $attempts = (new \ReflectionProperty(UploadTransactionSafety::class, 'attempts'))->getValue(app(UploadTransactionSafety::class));
        $this->assertSame([], $attempts[$connection] ?? []);
    }

    private function assertBytes(string $path): void
    {
        $this->assertFileExists(public_path($path));
        $this->assertSame(hash('sha256', $this->bytes), hash_file('sha256', public_path($path)));
    }

    private function image(): UploadedFile
    {
        $source = $this->directory.'/'.bin2hex(random_bytes(12)).'.png';
        file_put_contents($source, $this->bytes);

        return new UploadedFile($source, 'gauntlet.png', 'image/png', null, true);
    }

    private function updateNotice(Notice $notice): void
    {
        $this->put(route('admin.notices.update', $notice), [
            'title' => 'Gauntlet change', 'subtitle' => 'State model independent probe',
            'status' => 'active', 'image' => $this->image(),
        ])->assertRedirect();
    }

    private function capture(callable $operation): ?Throwable
    {
        try {
            $operation();

            return null;
        } catch (Throwable $exception) {
            return $exception;
        }
    }

    private function record(): ?DatabaseTransactionRecord
    {
        $name = DB::connection()->getName();

        return app('db.transactions')->getPendingTransactions()->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $name);
    }

    /** @return array<string, array{string, bool}> */
    public static function postDurableCases(): array
    {
        return ['after-return' => ['after', false], 'after-throw' => ['after', true],
            'event-return' => ['event', false], 'event-throw' => ['event', true]];
    }

    #[DataProvider('postDurableCases')]
    public function test_new_root_after_durability_is_never_rolled_back_by_old_helper(string $stage, bool $throw): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $primary = new LogicException('post-durable application failure');
        $newRecord = null;
        $ran = 0;
        $effect = function () use ($notice, $primary, $throw, &$newRecord, &$ran): void {
            if (++$ran !== 1) {
                return;
            }
            DB::beginTransaction();
            $newRecord = $this->record();
            DB::table('notices')->where('id', $notice->id)->update(['badge' => 'new root work']);
            if ($throw) {
                throw $primary;
            }
        };
        if ($stage === 'after') {
            Notice::updated(function () use ($effect): void {
                DB::afterCommit($effect);
            });
        } else {
            app('events')->listen(TransactionCommitted::class, $effect);
        }
        $exception = $this->capture(fn () => $this->updateNotice($notice));
        $durablePath = $notice->fresh()->image;
        $state = ['level' => DB::transactionLevel(), 'native' => DB::connection()->getPdo()->inTransaction(),
            'badge' => $notice->fresh()->badge, 'pending' => app('db.transactions')->getPendingTransactions()->count(),
            'path' => $durablePath, 'file' => is_file(public_path($durablePath)), 'primary' => $exception === $primary];
        $this->assertSame($throw ? $primary : null, $exception);
        $this->assertNull($newRecord->parent);
        $this->assertBytes($durablePath);
        $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        $this->assertCount(1, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertRetired(DB::connection());
        $this->assertSame(1, DB::transactionLevel(), 'Old helper rolled back a fresh callback-owned root');
        $this->assertSame($newRecord, $this->record());
        $this->assertSame('new root work', $notice->fresh()->badge);
        DB::commit();
        $this->assertSame('new root work', $notice->fresh()->badge);
    }

    /** @return array<string, array{bool, bool}> */
    public static function persistenceReplacementCases(): array
    {
        return ['root-commit' => [false, false], 'root-rollback' => [false, true],
            'caller-commit' => [true, false], 'caller-rollback' => [true, true]];
    }

    #[DataProvider('persistenceReplacementCases')]
    public function test_throw_after_native_replacement_preserves_foreign_transaction(bool $caller, bool $rollback): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        if ($caller) {
            DB::beginTransaction();
        }
        $pdo = DB::connection()->getPdo();
        $primary = new LogicException('persistence native replacement failure');
        $uploaded = null;
        $original = $generation = null;
        Notice::updated(function (Notice $model) use ($pdo, $primary, $rollback, &$uploaded, &$original, &$generation): void {
            $uploaded = $model->image;
            $original = $this->record();
            $rollback ? $pdo->rollBack() : $pdo->commit();
            $pdo->beginTransaction();
            $generation = $pdo->nativeTransactionGeneration();
            $pdo->exec('SAVEPOINT application_owned');
            $pdo->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['foreign replacement work', $model->id]);
            throw $primary;
        });
        $exception = $this->capture(fn () => $this->updateNotice($notice));
        $state = ['level' => DB::transactionLevel(), 'native' => $pdo->inTransaction(),
            'badge' => $notice->fresh()->badge, 'path' => $notice->fresh()->image,
            'bytes' => is_file(public_path($uploaded)), 'primary' => $exception === $primary];
        $this->assertSame($primary, $exception);
        $this->assertBytes($uploaded);
        $this->assertSame($original, $this->record());
        $this->assertSame($caller ? 2 : 1, DB::transactionLevel());
        $this->assertSame($generation, $pdo->nativeTransactionGeneration());
        $this->assertSame($rollback ? null : $uploaded, $notice->fresh()->image);
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertRetired(DB::connection());
        $this->assertTrue($pdo->inTransaction(), 'Foreign replacement transaction was rolled back');
        $this->assertSame('foreign replacement work', $notice->fresh()->badge);
        $pdo->exec('ROLLBACK TO application_owned');
        $this->assertNull($notice->fresh()->badge);
    }

    public function test_two_connections_cannot_run_asset_cleanup_before_owning_root_finishes(): void
    {
        $old = 'site/img/1730000000_ABCDE.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        config(['database.connections.gauntlet_peer' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
        $peer = DB::connection('gauntlet_peer');
        $peer->getPdo()->exec('CREATE TABLE application_work (value TEXT)');
        DB::beginTransaction();
        Notice::updated(function () use ($peer): void {
            $peer->beginTransaction();
            $peer->table('application_work')->insert(['value' => 'peer work']);
        });
        $this->updateNotice($notice);
        $new = $notice->fresh()->image;
        $peer->commit();
        DB::rollBack();
        $this->assertSame($old, $notice->fresh()->image);
        $this->assertBytes($old);
        $this->assertFileDoesNotExist(public_path($new));
        $this->assertSame(0, DB::transactionLevel());
        $this->assertSame(0, $peer->transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertFalse($peer->getPdo()->inTransaction());
        $this->assertRetired(DB::connection());
    }

    public function test_ordinary_trigger_ddl_does_not_revoke_native_continuity(): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $pdo = DB::connection()->getPdo();
        $before = $after = null;
        Notice::updated(function () use ($pdo, &$before, &$after): void {
            $before = $pdo->nativeTransactionGeneration();
            $pdo->exec('CREATE TEMP TRIGGER gauntlet_audit AFTER UPDATE OF badge ON notices BEGIN SELECT 1; END');
            $after = $pdo->nativeTransactionGeneration();
        });
        $exception = $this->capture(fn () => $this->updateNotice($notice));
        $this->assertNull($exception, 'Valid trigger DDL was falsely treated as transaction control');
        $this->assertSame($before, $after);
        $this->assertSame($before + 1, $pdo->nativeTransactionGeneration());
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse($pdo->inTransaction());
        $this->assertBytes($notice->fresh()->image);
        $this->assertRetired(DB::connection());
    }

    /** @return array<string, array{string, string}> */
    public static function balancedCases(): array
    {
        $cases = [];
        foreach (['begin', 'updating', 'updated', 'committing', 'destructor'] as $stage) {
            foreach (['commit', 'rollback', 'savepoint'] as $operation) {
                $cases["$stage-$operation"] = [$stage, $operation];
            }
        }

        return $cases;
    }

    #[DataProvider('balancedCases')]
    public function test_balanced_application_work_preserves_exact_upload_owner(string $stage, string $operation): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $ran = false;
        $effect = function () use ($operation, &$ran): void {
            if ($ran) {
                return;
            }
            $ran = true;
            if ($operation === 'savepoint') {
                $pdo = DB::connection()->getPdo();
                $pdo->exec('SAVEPOINT arbitrary_descendant');
                $pdo->exec('ROLLBACK TRANSACTION TO arbitrary_descendant');
                $pdo->exec('RELEASE arbitrary_descendant');
            } else {
                $selected = $this->record();
                DB::beginTransaction();
                $this->assertSame($selected, $this->record()->parent);
                $operation === 'commit' ? DB::commit() : DB::rollBack();
                $this->assertSame($selected, $this->record());
            }
        };
        if ($stage === 'updating') {
            Notice::updating($effect);
        } elseif ($stage === 'updated') {
            Notice::updated($effect);
        } elseif ($stage === 'destructor') {
            app('events')->listen(TransactionCommitting::class, fn () => new class($effect)
            {
                public function __construct(private Closure $effect) {}

                public function __destruct()
                {
                    ($this->effect)();
                }
            });
        } else {
            app('events')->listen($stage === 'begin' ? TransactionBeginning::class : TransactionCommitting::class, $effect);
        }
        $this->updateNotice($notice);
        $this->assertTrue($ran);
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertBytes($notice->fresh()->image);
        $this->assertRetired(DB::connection());
    }

    /** @return array<string, array{string, string}> */
    public static function boundaryCases(): array
    {
        return ['exec-mixed' => ['exec', ' /* boundary */ cOmMiT TRANSACTION; BEGIN TRANSACTION'],
            'query-end' => ['query', "-- boundary\nEND"],
            'retained-rollback' => ['prepare', 'ROLLBACK TRANSACTION'],
            'retained-bom' => ['prepare', "\xEF\xBB\xBF COMMIT"],
            'exec-leading' => ['exec', '; ; COMMIT; BEGIN'],
            'query-batch' => ['query', 'COMMIT; BEGIN']];
    }

    #[DataProvider('boundaryCases')]
    public function test_boundary_entry_points_reject_replacement_before_helper_commit(string $method, string $sql): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $pdo = DB::connection()->getPdo();
        $statement = $method === 'prepare' ? $pdo->prepare($sql) : null;
        $path = null;
        Notice::updated(function (Notice $model) use ($pdo, $method, $sql, $statement, &$path): void {
            $path = $model->image;
            if ($statement) {
                $statement->execute();
            } elseif ($method === 'exec') {
                $pdo->exec($sql);
            } else {
                $pdo->query($sql);
            }
            if (! $pdo->inTransaction()) {
                $pdo->beginTransaction();
            }
            $pdo->exec('SAVEPOINT replacement_scope');
        });
        $error = $this->capture(fn () => $this->updateNotice($notice));
        $this->assertInstanceOf(RuntimeException::class, $error);
        $this->assertStringContainsString('native continuity is uncertain', $error->getMessage());
        $this->assertTrue($pdo->inTransaction());
        $this->assertFileExists(public_path($path));
        $pdo->exec('ROLLBACK TO replacement_scope');
    }

    /** @return array<string, array{mixed, list<string>}> */
    public static function listenerCases(): array
    {
        return ['null' => [null, ['a', 'b', 'c']], 'false' => [false, ['a', 'b']],
            'zero' => [0, ['a', 'b', 'c']], 'string' => ['legal', ['a', 'b', 'c']]];
    }

    #[DataProvider('listenerCases')]
    public function test_committing_listener_values_preserve_dispatcher_order(mixed $value, array $expected): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $seen = [];
        app('events')->listen(TransactionCommitting::class, function () use (&$seen): void {
            $seen[] = 'a';
        });
        app('events')->listen(TransactionCommitting::class, function () use (&$seen, $value): mixed {
            $seen[] = 'b';

            return $value;
        });
        app('events')->listen(TransactionCommitting::class, function () use (&$seen): void {
            $seen[] = 'c';
        });
        $this->updateNotice($notice);
        $this->assertSame($expected, $seen);
        $this->assertFileExists(public_path($notice->fresh()->image));
    }

    public function test_three_reentrant_helpers_stage_exact_records_and_caller_rollback_compensates(): void
    {
        $peer = $this->peer();
        $notice = Notice::factory()->create(['image' => null]);
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        DB::beginTransaction();
        $caller = $this->record();
        $records = [];
        Notice::updated(function () use ($testimonial, &$records): void {
            $records[] = $this->record();
            $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Reentrant B',
                'content' => 'Independent descendant', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
        });
        Testimonial::updated(function () use ($peer, &$records): void {
            $records[] = $this->record();
            $peer->beginTransaction();
            $this->post(route('admin.branding.update'), ['site_name' => 'Reentrant C', 'about_image' => $this->image()])->assertRedirect();
        });
        app('events')->listen(TransactionCommitted::class, function () use (&$records): void {
            foreach (app('db.transactions')->getCommittedTransactions() as $record) {
                if (! in_array($record, $records, true)) {
                    $records[] = $record;
                }
            }
        });
        $this->updateNotice($notice);
        $this->assertSame($caller, $this->record());
        $this->assertSame($caller, $records[0]->parent);
        $this->assertSame($records[0], $records[1]->parent);
        $this->assertCount(3, app('db.transactions')->getCommittedTransactions());
        $paths = [$notice->fresh()->image, $testimonial->fresh()->photo, SiteSetting::where('key', 'about_image')->value('value')];
        $peer->commit();
        foreach ($paths as $path) {
            $this->assertBytes($path);
        }
        DB::rollBack();
        foreach ($paths as $path) {
            $this->assertFileDoesNotExist(public_path($path));
        }
        $this->assertNull($notice->fresh()->image);
        $this->assertNull($testimonial->fresh()->photo);
    }

    public function test_rollback_sources_keep_reference_bytes_and_next_root_compensates(): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $reference = Notice::factory()->create(['image' => null]);
        $path = null;
        $ran = [];
        $primary = new LogicException('combined rollback primary');
        DB::beginTransaction();
        DB::afterRollBack(function () use (&$ran): void {
            $ran[] = 'root';
        });
        Notice::updated(function (Notice $model) use (&$path, &$ran, $primary): void {
            $path = $model->image;
            DB::afterRollBack(function () use (&$ran): void {
                $ran[] = 'record';
            });
            throw $primary;
        });
        $armed = true;
        app('events')->listen(TransactionRolledBack::class, function () use ($reference, &$path, &$ran, &$armed): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $ran[] = 'event';
            DB::table('notices')->where('id', $reference->id)->update(['image' => $path]);
            DB::connection()->getPdo()->exec('SAVEPOINT callback_native');
        });
        $this->assertSame($primary, $this->capture(fn () => $this->updateNotice($notice)));
        DB::commit();
        $this->assertSame($path, $reference->fresh()->image);
        $this->assertFileExists(public_path($path));
        $this->assertSame(['record', 'event'], $ran);
        Notice::flushEventListeners();
        app('events')->forget(TransactionRolledBack::class);
        $new = Notice::factory()->create(['image' => null]);
        $before = glob(public_path('site/img/notices/*'));
        Notice::updating(function () use ($primary): void {
            throw $primary;
        });
        $this->assertSame($primary, $this->capture(fn () => $this->updateNotice($new)));
        $this->assertSame($before, glob(public_path('site/img/notices/*')));
        $this->assertSame(0, DB::transactionLevel());
    }

    public function test_media_vault_shared_replacement_follows_caller_rollback(): void
    {
        $old = 'site/img/1730000000_QWERT.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        $testimonial = Testimonial::factory()->create(['photo' => $old]);
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => $old]);
        DB::beginTransaction();
        $this->post(route('admin.branding.asset.store'), ['image' => $this->image(), 'replace_path' => $old])->assertRedirect();
        $new = $notice->fresh()->image;
        $this->assertNotSame($old, $new);
        $this->assertSame($new, $testimonial->fresh()->photo);
        DB::rollBack();
        $this->assertSame($old, $notice->fresh()->image);
        $this->assertSame($old, $testimonial->fresh()->photo);
        $this->assertFileExists(public_path($old));
        $this->assertFileDoesNotExist(public_path($new));
    }

    /** @return array<string, array{bool|null, bool}> */
    public static function peerOutcomes(): array
    {
        return ['peer-commit-owner-rollback' => [true, false], 'peer-rollback-owner-commit' => [false, true],
            'both-commit' => [true, true], 'peer-pending-owner-commit' => [null, true], 'peer-pending-owner-rollback' => [null, false]];
    }

    #[DataProvider('peerOutcomes')]
    public function test_replacement_cleanup_follows_exact_owner_outcome(?bool $peerCommit, bool $ownerCommit): void
    {
        $peer = $this->peer();
        $owner = DB::connection();
        $old = 'site/img/1730000000_OWNER.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        $owner->beginTransaction();
        $root = $this->record();
        $helper = $peerRoot = null;
        Notice::updated(function () use ($peer, &$helper, &$peerRoot): void {
            $helper = $this->record();
            $peer->beginTransaction();
            $peerRoot = app('db.transactions')->getPendingTransactions()->last();
        });
        $this->updateNotice($notice);
        $new = $notice->fresh()->image;
        $this->assertSame($root, $helper->parent);
        $this->assertSame($owner->getName(), $helper->connection);
        $this->assertCount(2, $helper->getCallbacks());
        $this->assertCount(1, $helper->getCallbacksForRollback());
        $this->assertSame([], $peerRoot->getCallbacks());
        $this->assertSame([], $peerRoot->getCallbacksForRollback());
        if ($peerCommit !== null) {
            $peerCommit ? $peer->commit() : $peer->rollBack();
        }
        $this->assertBytes($old);
        $this->assertBytes($new);
        $ownerCommit ? $owner->commit() : $owner->rollBack();
        $this->assertSame($ownerCommit ? $new : $old, $notice->fresh()->image);
        $this->assertBytes($ownerCommit ? $new : $old);
        $this->assertFileDoesNotExist(public_path($ownerCommit ? $old : $new));
        $this->assertSame(0, $owner->transactionLevel());
        $this->assertFalse($owner->getPdo()->inTransaction());
        $this->assertSame($peerCommit === null ? 1 : 0, $peer->transactionLevel());
        $this->assertRetired($owner);
        if ($peerCommit === null) {
            $peer->rollBack();
        }
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
    }

    /** @return array<string, array{bool, bool}> */
    public static function simultaneousOutcomes(): array
    {
        return ['a-commit-b-rollback' => [true, false], 'b-commit-a-rollback' => [false, true]];
    }

    #[DataProvider('simultaneousOutcomes')]
    public function test_simultaneous_replacements_keep_callbacks_and_reference_queries_on_owner(bool $aCommit, bool $bFirst): void
    {
        $a = DB::connection();
        $b = $this->peer(true);
        $oldA = 'site/img/1730000000_AAAAA.png';
        $oldB = 'site/img/1730000000_BBBBB.png';
        foreach ([$oldA, $oldB] as $old) {
            file_put_contents(public_path($old), $this->bytes);
        }
        $noticeA = Notice::factory()->create(['image' => $oldA]);
        $noticeB = DB::usingConnection($b->getName(), fn () => Notice::factory()->create(['image' => $oldB]));
        $a->beginTransaction();
        $b->beginTransaction();
        $this->updateNotice($noticeA);
        DB::usingConnection($b->getName(), fn () => $this->updateNotice($noticeB));
        $newA = $noticeA->fresh()->image;
        $newB = DB::usingConnection($b->getName(), fn () => $noticeB->fresh()->image);
        $finishA = fn () => $aCommit ? $a->commit() : $a->rollBack();
        $finishB = fn () => $aCommit ? $b->rollBack() : $b->commit();
        // Deliberately expose the peer as the default while the other's callback executes.
        if ($bFirst) {
            $finishB();
            DB::usingConnection($b->getName(), $finishA);
        } else {
            DB::usingConnection($b->getName(), $finishA);
            $finishB();
        }
        $this->assertSame($aCommit ? $newA : $oldA, $noticeA->fresh()->image);
        $this->assertSame($aCommit ? $oldB : $newB, DB::usingConnection($b->getName(), fn () => $noticeB->fresh()->image));
        $this->assertBytes($aCommit ? $newA : $oldA);
        $this->assertBytes($aCommit ? $oldB : $newB);
        if ($aCommit) {
            $this->assertBytes($oldA);
            $this->assertFileDoesNotExist(public_path($newB));
        } else {
            $this->assertFileDoesNotExist(public_path($newA));
            $this->assertBytes($oldB);
        }
        foreach ([$a, $b] as $connection) {
            $this->assertSame(0, $connection->transactionLevel());
            $this->assertFalse($connection->getPdo()->inTransaction());
            $this->assertRetired($connection);
        }
    }

    /** @return array<string, array{string, string}> */
    public static function sqlApiCases(): array
    {
        $cases = [];
        foreach (['exec', 'query', 'prepare'] as $api) {
            foreach (['', 'TEMP ', 'TEMPORARY '] as $temporary) {
                $cases[$api.'-'.$temporary] = [$api, $temporary];
            }
        }

        return $cases;
    }

    #[DataProvider('sqlApiCases')]
    public function test_compound_trigger_and_api_specific_trailing_sql(string $api, string $temporary): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $pdo = DB::connection()->getPdo();
        $sql = "/* prelude */ ; cReAtE {$temporary}TrIgGeR \"END\" AFTER UPDATE OF badge ON notices BEGIN SELECT CASE WHEN 1 THEN 'COMMIT; ROLLBACK; END' ELSE 'BEGIN' END; -- inside\n SELECT 2; /* end body */ END; COMMIT; BEGIN";
        $statement = $api === 'prepare' ? $pdo->prepare($sql) : null;
        $before = $after = null;
        $path = null;
        Notice::updated(function (Notice $model) use ($pdo, $sql, $api, $statement, &$before, &$after, &$path): void {
            $path = $model->image;
            $before = $pdo->nativeTransactionGeneration();
            if ($api === 'exec') {
                $pdo->exec($sql);
            } elseif ($statement !== null) {
                $statement->execute();
            } else {
                $pdo->query($sql);
            }
            $after = $pdo->nativeTransactionGeneration();
        });
        $error = $this->capture(fn () => $this->updateNotice($notice));
        if ($api === 'exec') {
            $this->assertInstanceOf(RuntimeException::class, $error);
            $this->assertGreaterThan($before, $after);
            $this->assertTrue($pdo->inTransaction());
            $this->assertSame(1, DB::transactionLevel());
        } else {
            $this->assertNull($error);
            $this->assertSame($before, $after);
            $this->assertSame(0, DB::transactionLevel());
            $this->assertFalse($pdo->inTransaction());
        }
        $this->assertBytes($path);
        $this->assertRetired(DB::connection());
    }

    /** @return array<string, array{bool}> */
    public static function closedNativeCases(): array
    {
        return ['commit' => [false], 'rollback' => [true]];
    }

    #[DataProvider('closedNativeCases')]
    public function test_closed_native_work_retires_logical_record_without_touching_new_work(bool $rollback): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $pdo = DB::connection()->getPdo();
        $primary = new LogicException('closed native persistence failure');
        $path = null;
        Notice::updated(function (Notice $model) use ($pdo, $primary, $rollback, &$path): void {
            $path = $model->image;
            $rollback ? $pdo->rollBack() : $pdo->commit();
            throw $primary;
        });
        $this->assertSame($primary, $this->capture(fn () => $this->updateNotice($notice)));
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse($pdo->inTransaction());
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $this->assertSame($rollback ? null : $path, $notice->fresh()->image);
        $this->assertBytes($path);
        $this->assertRetired(DB::connection());
    }

    public function test_safe_direct_sql_exception_still_compensates_exact_original_work(): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $pdo = DB::connection()->getPdo();
        $primary = new LogicException('ordinary persistence failure');
        $path = null;
        Notice::updated(function (Notice $model) use ($pdo, $primary, &$path): void {
            $path = $model->image;
            $pdo->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['ordinary work', $model->id]);
            throw $primary;
        });
        $this->assertSame($primary, $this->capture(fn () => $this->updateNotice($notice)));
        $this->assertNull($notice->fresh()->image);
        $this->assertNull($notice->fresh()->badge);
        $this->assertFileDoesNotExist(public_path($path));
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse($pdo->inTransaction());
        $this->assertRetired(DB::connection());
    }

    public function test_late_trigger_and_balanced_child_rollback_preserve_listener_order(): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $seen = [];
        app('events')->listen(TransactionCommitting::class, function () use (&$seen): void {
            $seen[] = 'a';
        });
        app('events')->listen(TransactionCommitting::class, function () use (&$seen): object {
            return new class($seen)
            {
                public function __construct(private array &$seen) {}

                public function __destruct()
                {
                    $this->seen[] = 'destructor';
                    $pdo = DB::connection()->getPdo();
                    $generation = $pdo->nativeTransactionGeneration();
                    $pdo->exec('CREATE TEMP TRIGGER late_audit AFTER UPDATE OF badge ON notices BEGIN SELECT 1; SELECT 2; END');
                    if ($generation !== $pdo->nativeTransactionGeneration()) {
                        throw new LogicException('Safe late DDL revoked continuity');
                    }
                    DB::beginTransaction();
                    DB::rollBack();
                }
            };
        });
        app('events')->listen(TransactionCommitting::class, function () use (&$seen): void {
            $seen[] = 'c';
        });
        $this->updateNotice($notice);
        $this->assertSame(['a', 'c', 'destructor'], $seen);
        $this->assertBytes($notice->fresh()->image);
        $this->assertSame(0, DB::transactionLevel());
        $this->assertRetired(DB::connection());
    }

    public function test_durable_owner_fresh_upload_helper_and_pending_root_survive_throw_and_peer_commit(): void
    {
        $peer = $this->peer();
        $notice = Notice::factory()->create(['image' => null]);
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        $primary = new LogicException('fresh helper post-durable failure');
        $freshRoot = null;
        $ran = 0;
        Notice::updated(function () use ($peer, $testimonial, $primary, &$freshRoot, &$ran): void {
            $peer->beginTransaction();
            DB::afterCommit(function () use ($testimonial, $primary, &$freshRoot, &$ran): void {
                $ran++;
                DB::beginTransaction();
                $freshRoot = $this->record();
                $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Fresh helper',
                    'content' => 'New lifecycle', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
                DB::table('notices')->where('id', Notice::first()->id)->update(['badge' => 'fresh root']);
                throw $primary;
            });
        });
        $this->assertSame($primary, $this->capture(fn () => $this->updateNotice($notice)));
        $noticePath = $notice->fresh()->image;
        $freshPath = $testimonial->fresh()->photo;
        $this->assertNull($freshRoot->parent);
        $this->assertSame($freshRoot, $this->record());
        $peer->commit();
        $this->assertSame($freshRoot, $this->record());
        $this->assertSame(1, DB::transactionLevel());
        $this->assertSame('fresh root', $notice->fresh()->badge);
        $this->assertSame(1, $ran);
        $this->assertBytes($noticePath);
        $this->assertBytes($freshPath);
        $this->assertRetired(DB::connection());
        DB::rollBack();
        $this->assertSame($noticePath, $notice->fresh()->image);
        $this->assertNull($notice->fresh()->badge);
        $this->assertNull($testimonial->fresh()->photo);
        $this->assertBytes($noticePath);
        $this->assertFileDoesNotExist(public_path($freshPath));
    }

    public function test_native_replacement_failure_with_peer_active_preserves_both_owners(): void
    {
        $peer = $this->peer();
        $notice = Notice::factory()->create(['image' => null]);
        $pdo = DB::connection()->getPdo();
        $record = $path = null;
        $primary = new LogicException('native and peer ownership');
        Notice::updated(function (Notice $model) use ($peer, $pdo, $primary, &$record, &$path): void {
            $record = $this->record();
            $path = $model->image;
            $peer->beginTransaction();
            $peer->table('application_work')->insert(['value' => 'peer']);
            $pdo->commit();
            $pdo->beginTransaction();
            $pdo->exec('SAVEPOINT application_owned');
            $pdo->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['replacement', $model->id]);
            throw $primary;
        });
        $this->assertSame($primary, $this->capture(fn () => $this->updateNotice($notice)));
        $peerRoot = app('db.transactions')->getPendingTransactions()->last();
        $this->assertSame([], $peerRoot->getCallbacks());
        $this->assertSame([], $peerRoot->getCallbacksForRollback());
        $peer->commit();
        $this->assertSame($record, $this->record());
        $this->assertTrue($pdo->inTransaction());
        $this->assertSame('replacement', $notice->fresh()->badge);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertBytes($path);
        $pdo->exec('ROLLBACK TO application_owned');
        $this->assertNull($notice->fresh()->badge);
        $this->assertSame('peer', $peer->table('application_work')->value('value'));
        $this->assertRetired(DB::connection());
    }

    /** @return array<string, array{string, bool}> */
    public static function vaultCases(): array
    {
        $cases = [];
        foreach (['unreferenced', 'referenced', 'shared', 'protected'] as $kind) {
            foreach ([true, false] as $commit) {
                $cases[$kind.'-'.($commit ? 'commit' : 'rollback')] = [$kind, $commit];
            }
        }

        return $cases;
    }

    #[DataProvider('vaultCases')]
    public function test_media_vault_cleanup_obeys_owner_with_peer_pending(string $kind, bool $commit): void
    {
        $peer = $this->peer();
        $old = $kind === 'protected' ? 'site/img/carousel-1.png' : 'site/img/1730000000_VAULT.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = $kind === 'unreferenced' ? null : Notice::factory()->create(['image' => $old]);
        $testimonial = $kind === 'shared' ? Testimonial::factory()->create(['photo' => $old]) : null;
        DB::beginTransaction();
        $peer->beginTransaction();
        $this->post(route('admin.branding.asset.store'), ['image' => $this->image(), 'replace_path' => $old])->assertRedirect();
        $files = glob(public_path('site/img/*.*'));
        $new = $notice !== null ? $notice->fresh()->image : 'site/img/'.basename(array_values(array_filter($files, fn (string $file): bool => $file !== public_path($old)))[0]);
        $this->assertBytes($old);
        $this->assertBytes($new);
        $peer->commit();
        $this->assertBytes($old);
        $commit ? DB::commit() : DB::rollBack();
        if ($notice !== null) {
            $this->assertSame($commit ? $new : $old, $notice->fresh()->image);
            $this->assertBytes($notice->fresh()->image);
        }
        if ($testimonial !== null) {
            $this->assertSame($commit ? $new : $old, $testimonial->fresh()->photo);
            $this->assertBytes($testimonial->fresh()->photo);
        }
        if ($kind === 'unreferenced' && $commit) {
            $this->assertFileDoesNotExist(public_path($old));
        } else {
            $this->assertBytes($old);
        }
        if ($commit) {
            $this->assertBytes($new);
        } else {
            $this->assertFileDoesNotExist(public_path($new));
        }
        $this->assertRetired(DB::connection());
        $this->assertSame(0, $peer->transactionLevel());
    }

    public function test_reused_boundary_statements_and_handles_keep_generation_local(): void
    {
        $pdo = new UploadTransactionSqlitePdo('sqlite::memory:');
        $other = new UploadTransactionSqlitePdo('sqlite::memory:');
        $otherGeneration = $other->nativeTransactionGeneration();
        $statement = $pdo->prepare(' /* retained */ COMMIT; BEGIN');
        $safe = $pdo->prepare("SELECT 'END; COMMIT' AS \"ROLLBACK\"; COMMIT");
        for ($root = 0; $root < 3; $root++) {
            $pdo->beginTransaction();
            $generation = $pdo->nativeTransactionGeneration();
            $safe->execute();
            $this->assertSame($generation, $pdo->nativeTransactionGeneration());
            $this->assertTrue($pdo->inTransaction());
            $safe->closeCursor();
            $statement->execute();
            $this->assertSame($generation + 1, $pdo->nativeTransactionGeneration());
            $this->assertFalse($pdo->inTransaction());
            $statement->closeCursor();
        }
        $this->assertSame($otherGeneration, $other->nativeTransactionGeneration());
        $before = $pdo->nativeTransactionGeneration();
        $this->assertInstanceOf(\PDOException::class, $this->capture(fn () => $pdo->exec('COMMIT')));
        $this->assertSame($before + 1, $pdo->nativeTransactionGeneration());
    }

    public function test_parser_failure_revokes_proof_conservatively(): void
    {
        $pdo = new UploadTransactionSqlitePdo('sqlite::memory:');
        $pdo->beginTransaction();
        $generation = $pdo->nativeTransactionGeneration();
        $limit = ini_get('pcre.backtrack_limit');
        try {
            ini_set('pcre.backtrack_limit', '0');
            $pdo->exec("SELECT 'ordinary sql'");
        } finally {
            ini_set('pcre.backtrack_limit', $limit);
        }
        $this->assertGreaterThan($generation, $pdo->nativeTransactionGeneration());
        $this->assertTrue($pdo->inTransaction());
        $pdo->rollBack();
    }

    /** @return array<string, array{string, bool}> */
    public static function productionCallers(): array
    {
        $cases = [];
        foreach (['course-store', 'course-update', 'testimonial-store', 'testimonial-update', 'branding', 'vault', 'notice'] as $caller) {
            foreach ([true, false] as $commit) {
                $cases[$caller.'-'.($commit ? 'commit' : 'rollback')] = [$caller, $commit];
            }
        }

        return $cases;
    }

    #[DataProvider('productionCallers')]
    public function test_seven_production_callers_keep_uploads_under_owner_with_peer_latest(string $caller, bool $commit): void
    {
        $peer = $this->peer();
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->create(['category_id' => $category->id, 'photo' => 'site/img/carousel-1.png']);
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        $notice = Notice::factory()->create(['image' => null]);
        DB::beginTransaction();
        $root = $this->record();
        $helper = null;
        $armed = true;
        app('events')->listen(TransactionBeginning::class, function (TransactionBeginning $event) use ($peer, &$helper, &$armed): void {
            if (! $armed || $event->connection === $peer) {
                return;
            }
            $armed = false;
            $helper = $this->record();
            $peer->beginTransaction();
        });
        if (str_starts_with($caller, 'course')) {
            $payload = $course->getAttributes();
            unset($payload['id']);
            $payload['slug'] = $caller === 'course-store' ? 'created-course' : $course->slug;
            $payload['photo'] = $this->image();
            if ($caller === 'course-store') {
                $this->post(route('admin.courses.store'), $payload)->assertRedirect();
            } else {
                $this->put(route('admin.courses.update', $course), $payload)->assertRedirect();
            }
            $path = Course::where('slug', $payload['slug'])->value('photo');
        } elseif (str_starts_with($caller, 'testimonial')) {
            $payload = ['student_name' => 'Production owner', 'content' => 'Ownership test', 'rating' => 5,
                'status' => 'active', 'photo' => $this->image()];
            if ($caller === 'testimonial-store') {
                $this->post(route('admin.testimonials.store'), $payload)->assertRedirect();
            } else {
                $this->put(route('admin.testimonials.update', $testimonial), $payload)->assertRedirect();
            }
            $path = Testimonial::where('student_name', 'Production owner')->value('photo');
        } elseif ($caller === 'branding') {
            $this->post(route('admin.branding.update'), ['site_name' => 'Owner branding', 'about_image' => $this->image()])->assertRedirect();
            $path = SiteSetting::where('key', 'about_image')->value('value');
        } elseif ($caller === 'vault') {
            $old = 'site/img/1730000000_CALLR.png';
            file_put_contents(public_path($old), $this->bytes);
            $this->post(route('admin.branding.asset.store'), ['image' => $this->image(), 'replace_path' => $old])->assertRedirect();
            $path = 'site/img/'.basename(array_values(array_filter(glob(public_path('site/img/*.*')), fn (string $file): bool => $file !== public_path($old)))[0]);
        } else {
            $this->updateNotice($notice);
            $path = $notice->fresh()->image;
        }
        $this->assertSame($root, $helper->parent);
        $peerRoot = app('db.transactions')->getPendingTransactions()->last();
        $this->assertSame($peer->getName(), $peerRoot->connection);
        $this->assertSame([], $peerRoot->getCallbacks());
        $this->assertSame([], $peerRoot->getCallbacksForRollback());
        $this->assertCount(1, $helper->getCallbacksForRollback());
        $this->assertBytes($path);
        $peer->commit();
        $this->assertBytes($path);
        $commit ? DB::commit() : DB::rollBack();
        if ($commit) {
            $this->assertBytes($path);
        } else {
            $this->assertFileDoesNotExist(public_path($path));
        }
        $this->assertSame(0, DB::transactionLevel());
        $this->assertSame(0, $peer->transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertRetired(DB::connection());
    }

    #[DataProvider('closedNativeCases')]
    public function test_owner_callbacks_execute_once_on_exact_record(bool $rollback): void
    {
        $peer = $this->peer();
        $notice = Notice::factory()->create(['image' => null]);
        $helper = null;
        $commits = $rollbacks = 0;
        $commitCallback = function () use (&$commits): void {
            $commits++;
        };
        $rollbackCallback = function () use (&$rollbacks): void {
            $rollbacks++;
        };
        Notice::updated(function () use ($peer, $commitCallback, $rollbackCallback, &$helper): void {
            $helper = $this->record();
            $peer->beginTransaction();
            DB::afterCommit($commitCallback);
            DB::afterRollBack($rollbackCallback);
        });
        DB::beginTransaction();
        $root = $this->record();
        $this->updateNotice($notice);
        $path = $notice->fresh()->image;
        $this->assertSame($root, $helper->parent);
        $this->assertContains($commitCallback, $helper->getCallbacks());
        $this->assertContains($rollbackCallback, $helper->getCallbacksForRollback());
        $peerRoot = app('db.transactions')->getPendingTransactions()->last();
        $this->assertSame([], $peerRoot->getCallbacks());
        $this->assertSame([], $peerRoot->getCallbacksForRollback());
        $peer->commit();
        $this->assertSame([0, 0], [$commits, $rollbacks]);
        $rollback ? DB::rollBack() : DB::commit();
        $this->assertSame($rollback ? [0, 1] : [1, 0], [$commits, $rollbacks]);
        $this->assertBytes($path);
        $this->assertSame($rollback ? null : $path, $notice->fresh()->image);
        DB::beginTransaction();
        DB::commit();
        $this->assertSame($rollback ? [0, 1] : [1, 0], [$commits, $rollbacks]);
        $this->assertRetired(DB::connection());
    }

    public function test_durable_peer_reference_to_shared_old_bytes_survives_owner_commit(): void
    {
        $peer = $this->peer(true);
        $old = 'site/img/1730000000_SHARE.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        $reference = DB::usingConnection($peer->getName(), fn () => Notice::factory()->create(['image' => $old]));
        DB::beginTransaction();
        $peer->beginTransaction();
        $this->updateNotice($notice);
        $new = $notice->fresh()->image;
        $peer->commit();
        DB::commit();
        $this->assertSame($old, DB::usingConnection($peer->getName(), fn () => $reference->fresh()->image));
        $this->assertSame($new, $notice->fresh()->image);
        $this->assertBytes($old);
        $this->assertBytes($new);
    }

    public function test_peer_durable_reference_to_new_upload_vetoes_owner_rollback_compensation(): void
    {
        $peer = $this->peer(true);
        $notice = Notice::factory()->create(['image' => null]);
        $reference = DB::usingConnection($peer->getName(), fn () => Notice::factory()->create(['image' => null]));
        DB::beginTransaction();
        $this->updateNotice($notice);
        $path = $notice->fresh()->image;
        $peer->beginTransaction();
        $peer->table('notices')->where('id', $reference->id)->update(['image' => $path]);
        $peer->commit();
        DB::rollBack();
        $this->assertNull($notice->fresh()->image);
        $this->assertSame($path, DB::usingConnection($peer->getName(), fn () => $reference->fresh()->image));
        $this->assertBytes($path);
        $this->assertSame(0, DB::transactionLevel());
        $this->assertSame(0, $peer->transactionLevel());
        $this->assertRetired(DB::connection());
    }

    public function test_after_commit_can_commit_fresh_root_once_without_old_authority(): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $original = $fresh = null;
        $ran = 0;
        Notice::updated(function () use ($notice, &$original, &$fresh, &$ran): void {
            $original = $this->record();
            DB::afterCommit(function () use ($notice, &$fresh, &$ran): void {
                $ran++;
                DB::beginTransaction();
                $fresh = $this->record();
                DB::table('notices')->where('id', $notice->id)->update(['badge' => 'fresh durable']);
                DB::commit();
            });
        });
        $this->updateNotice($notice);
        $this->assertNotSame($original, $fresh);
        $this->assertNull($fresh->parent);
        $this->assertSame(1, $ran);
        $this->assertSame('fresh durable', $notice->fresh()->badge);
        $this->assertBytes($notice->fresh()->image);
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertRetired(DB::connection());
    }

    public function test_cleanup_retains_bytes_without_opening_unresolved_peer_handle(): void
    {
        config(['database.connections.unresolved_peer' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
        $peer = DB::connection('unresolved_peer');
        $opened = 0;
        $peer->setPdo(function () use (&$opened): PDO {
            $opened++;

            return new UploadTransactionSqlitePdo('sqlite::memory:');
        });
        $old = 'site/img/1730000000_OPAQU.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        $this->updateNotice($notice);
        $this->assertSame(0, $opened);
        $this->assertInstanceOf(Closure::class, $peer->getRawPdo());
        $this->assertBytes($old);
        $this->assertBytes($notice->fresh()->image);
        $this->assertSame(0, DB::transactionLevel());
        $this->assertRetired(DB::connection());
    }

    /** @return array<string, array{string}> */
    public static function otherDeferredAssetCallers(): array
    {
        return ['teacher' => ['teacher'], 'blog' => ['blog']];
    }

    #[DataProvider('otherDeferredAssetCallers')]
    public function test_other_deferred_filesystem_callbacks_bind_owner_without_upload_helper(string $kind): void
    {
        $peer = $this->peer();
        $old = 'site/img/1730000000_EXTRA.png';
        file_put_contents(public_path($old), $this->bytes);
        $model = $kind === 'teacher' ? Teacher::factory()->create(['photo' => $old]) : BlogPost::factory()->create(['image' => $old]);
        $helper = null;
        $class = $kind === 'teacher' ? Teacher::class : BlogPost::class;
        $class::updated(function () use ($peer, &$helper): void {
            $helper = $this->record();
            $peer->beginTransaction();
        });
        DB::beginTransaction();
        $root = $this->record();
        $payload = $model->getAttributes();
        $field = $kind === 'teacher' ? 'photo' : 'image';
        $payload[$field] = $this->image();
        if ($kind === 'blog') {
            $payload['published_at'] = now()->format('Y-m-d\TH:i');
        }
        $this->put(route($kind === 'teacher' ? 'admin.teachers.update' : 'admin.blog.update', $model), $payload)->assertRedirect();
        $new = $model->fresh()->{$field};
        $peer->commit();
        DB::rollBack();
        $this->assertSame($old, $model->fresh()->{$field});
        $this->assertBytes($old);
        $this->assertBytes($new);
        $this->assertSame($root, $helper->parent);
        $this->assertCount(1, $helper->getCallbacks());
        $this->assertSame(0, DB::transactionLevel());
        $this->assertSame(0, $peer->transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
    }
}
