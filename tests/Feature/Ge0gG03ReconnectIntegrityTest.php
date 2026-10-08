<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadTransactionAttempt;
use App\Support\UploadTransactionSafety;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Query\Grammars\Grammar;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use LogicException;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use Throwable;

final class Ge0gG03ReconnectIntegrityTest extends TestCase
{
    use DatabaseTruncation;

    private string $directory;

    private string $ownerName;

    private Connection $owner;

    private PDO $observer;

    private string $bytes;

    protected function beforeTruncatingDatabase(): void
    {
        self::$allTables = [];
        $this->directory = storage_path('framework/testing/g03-').bin2hex(random_bytes(8));
        mkdir($this->directory.'/site/img', 0755, true);
        if (($_SERVER['GE0G_RUNTIME'] ?? getenv('GE0G_RUNTIME')) === '1') {
            $this->assertSame('ge0g_owner', config('database.connections.mysql.database'));
            $this->assertSame('127.0.0.1', config('database.connections.mysql.host'));
            $this->assertSame('33067', (string) config('database.connections.mysql.port'));
            $this->ownerName = 'mysql';
        } else {
            $this->assertSame('sqlite', config('database.default'));
            touch($this->directory.'/database.sqlite');
            config(['database.connections.g03_sqlite' => array_replace(config('database.connections.sqlite'), ['database' => $this->directory.'/database.sqlite', 'url' => null])]);
            $this->ownerName = 'g03_sqlite';
            RefreshDatabaseState::$migrated = false;
        }
        DB::setDefaultConnection($this->ownerName);
    }

    protected function connectionsToTruncate(): array
    {
        return [$this->ownerName];
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = DB::connection($this->ownerName);
        $this->observer = $this->rawObserver();
        $this->app->usePublicPath($this->directory);
        $this->withoutVite();
        $this->withoutExceptionHandling();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    private function rawObserver(): PDO
    {
        if ($this->ownerName === 'mysql') {
            return new PDO('mysql:host=127.0.0.1;port=33067;dbname=ge0g_owner;charset=utf8mb4', 'ge0g_user', getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        }

        return new PDO('sqlite:'.$this->directory.'/database.sqlite', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }

    protected function tearDown(): void
    {
        if (isset($this->owner)) {
            Testimonial::flushEventListeners();
            foreach (DB::getConnections() as $connection) {
                $pdo = $connection->getRawPdo();
                if ($pdo instanceof PDO && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
            }
            DB::purge($this->ownerName);
            unset($this->observer, $this->owner);
            $this->app['files']->deleteDirectory($this->directory);
            if ($this->ownerName !== 'mysql') {
                RefreshDatabaseState::$migrated = false;
            }
        }
        parent::tearDown();
    }

    private function upload(string $name): void
    {
        $source = $this->directory.'/source-'.bin2hex(random_bytes(8)).'.png';
        file_put_contents($source, $this->bytes);
        $image = new UploadedFile($source, 'g03.png', 'image/png', null, true);
        $this->post(route('admin.testimonials.store'), ['student_name' => $name, 'content' => 'G03', 'rating' => 5, 'status' => 'active', 'photo' => $image])->assertRedirect();
    }

    private function durablePath(int $id): string|false
    {
        $statement = $this->observer->prepare('SELECT photo FROM testimonials WHERE id=?');
        $statement->execute([$id]);

        return $statement->fetchColumn();
    }

    private function assertBytes(string $path): void
    {
        $this->assertFileExists(public_path($path));
        $this->assertSame(hash('sha256', $this->bytes), hash_file('sha256', public_path($path)));
    }

    public function test_exact_native_commit_reconnect_preserves_independently_durable_bytes_and_foreign_root(): void
    {
        $original = $this->owner->getPdo();
        $record = null;
        $trace = [];
        Testimonial::created(function (Testimonial $created) use ($original, &$record, &$trace): void {
            $record = $created;
            $trace[] = ['phase' => 'before-native-commit', 'level' => $this->owner->transactionLevel(), 'connection' => spl_object_id($this->owner), 'pdo' => spl_object_id($original), 'generation' => $original->nativeTransactionGeneration(), 'pending_records' => app('db.transactions')->getPendingTransactions()->count(), 'native_active' => $original->inTransaction()];
            $original->commit();
            $this->assertSame($created->photo, $this->durablePath($created->id));
            $this->assertBytes($created->photo);
            $trace[] = ['phase' => 'durable-before-reconnect', 'generation' => $original->nativeTransactionGeneration(), 'native_active' => $original->inTransaction(), 'sha256' => hash_file('sha256', public_path($created->photo))];
            DB::reconnect($this->ownerName);
            $trace[] = ['phase' => 'after-reconnect', 'level' => $this->owner->transactionLevel(), 'connection' => spl_object_id($this->owner), 'pdo' => spl_object_id($this->owner->getPdo()), 'pending_records' => app('db.transactions')->getPendingTransactions()->count(), 'bytes' => is_file(public_path($created->photo)), 'durable_reference' => $this->durablePath($created->id)];
            $this->assertSame($created->photo, $this->durablePath($created->id));
            $this->assertBytes($created->photo);
            $this->owner->beginTransaction();
            $this->owner->table('site_settings')->insert(['key' => 'foreign-g03', 'value' => 'pending']);
        });
        try {
            $this->upload('Exact G03');
            $this->fail('Stale helper must reject replaced ownership.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('uncertain', $exception->getMessage());
        }
        $this->assertNotSame($original, $this->owner->getPdo());
        $this->assertTrue($this->owner->getPdo()->inTransaction());
        $this->assertSame('pending', $this->owner->table('site_settings')->where('key', 'foreign-g03')->value('value'));
        $this->assertSame($record->photo, $this->durablePath($record->id));
        $this->owner->rollBack();
        $this->assertSame($record->photo, $this->durablePath($record->id));
        $root = storage_path('app/ge0g-evidence/g03');
        if (! is_dir($root)) {
            mkdir($root, 0755, true);
        }
        file_put_contents($root.'/exact-trace-'.$this->owner->getDriverName().'.json', json_encode($trace, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        $this->assertBytes($record->photo);
        $this->assertTrue($trace[2]['bytes']);
        $this->assertSame(0, $trace[2]['pending_records']);
    }

    public function test_ordinary_owned_root_and_child_rollbacks_remove_unreferenced_operation_bytes(): void
    {
        foreach ([0, 1] as $target) {
            $this->owner->beginTransaction();
            if ($target === 1) {
                $this->owner->beginTransaction();
            }
            $this->upload('Owned rollback '.$target);
            $record = Testimonial::where('student_name', 'Owned rollback '.$target)->sole();
            $this->assertBytes($record->photo);
            $this->owner->rollBack($target);
            $this->assertFileDoesNotExist(public_path($record->photo));
            if ($target === 1) {
                $this->owner->commit();
            }
            $this->assertFalse($this->durablePath($record->id));
        }
    }

    public function test_ordinary_commit_has_independently_durable_reference_and_bytes(): void
    {
        $this->upload('Normal commit');
        $record = Testimonial::where('student_name', 'Normal commit')->sole();
        $this->assertSame($record->photo, $this->durablePath($record->id));
        $this->assertBytes($record->photo);
    }

    public static function nativeTransitions(): array
    {
        return [
            'commit' => ['commit', 'none'],
            'rollback' => ['rollback', 'none'],
            'commit-disconnect' => ['commit', 'disconnect'],
            'rollback-disconnect' => ['rollback', 'disconnect'],
            'active-disconnect' => ['active', 'disconnect'],
            'commit-reconnect-foreign' => ['commit', 'reconnect'],
            'rollback-reconnect-foreign' => ['rollback', 'reconnect'],
            'active-reconnect-foreign' => ['active', 'reconnect'],
            'commit-same-pdo-fresh' => ['commit', 'fresh'],
            'rollback-same-pdo-fresh' => ['rollback', 'fresh'],
            'commit-replaced-pdo' => ['commit', 'replace'],
            'rollback-replaced-pdo' => ['rollback', 'replace'],
        ];
    }

    #[DataProvider('nativeTransitions')]
    public function test_native_transitions_preserve_bytes_and_the_primary_throwable(string $boundary, string $replacement): void
    {
        $original = $this->owner->getPdo();
        $record = null;
        $primary = new LogicException('Original G03 application Throwable');
        Testimonial::created(function (Testimonial $created) use ($original, $boundary, $replacement, $primary, &$record): void {
            $record = $created;
            if ($boundary === 'commit') {
                $original->commit();
                $this->assertSame($created->photo, $this->durablePath($created->id));
            } elseif ($boundary === 'rollback') {
                $original->rollBack();
                $this->assertFalse($this->durablePath($created->id));
            }
            $this->assertBytes($created->photo);
            if ($replacement === 'disconnect') {
                DB::disconnect($this->ownerName);
            } elseif ($replacement === 'reconnect') {
                DB::reconnect($this->ownerName);
            } elseif ($replacement === 'replace') {
                config(['database.connections.g03_replacement' => config('database.connections.'.$this->ownerName)]);
                $this->owner->setPdo(DB::connection('g03_replacement')->getPdo());
            }
            $this->assertBytes($created->photo);
            if ($boundary === 'active' && $replacement === 'reconnect') {
                $original->rollBack();
            }
            if (in_array($replacement, ['fresh', 'reconnect', 'replace'], true)) {
                if ($replacement === 'fresh') {
                    $original->beginTransaction();
                } else {
                    $this->owner->beginTransaction();
                }
                $this->owner->table('site_settings')->insert(['key' => 'g03-sentinel', 'value' => 'pending']);
            }
            throw $primary;
        });
        try {
            $this->upload('Transition');
            $this->fail('Original Throwable must propagate.');
        } catch (Throwable $caught) {
            $this->assertSame($primary, $caught, $caught::class.': '.$caught->getMessage());
        }
        $this->assertBytes($record->photo);
        if (in_array($replacement, ['fresh', 'reconnect', 'replace'], true)) {
            $fresh = $this->owner->getPdo();
            $this->assertTrue($fresh->inTransaction());
            $this->assertSame('pending', $this->owner->table('site_settings')->where('key', 'g03-sentinel')->value('value'));
            $fresh->rollBack();
        } elseif ($replacement === 'disconnect') {
            $this->assertNull($this->owner->getRawPdo());
        }
        if ($original->inTransaction()) {
            $original->rollBack();
        }
        $this->assertSame($boundary === 'commit' ? $record->photo : false, $this->durablePath($record->id));
        $this->assertBytes($record->photo);
    }

    public function test_disconnect_retirement_throw_preserves_durable_bytes_and_exception_identity(): void
    {
        $primary = new LogicException('Disconnect rollback callback');
        $record = null;
        $called = 0;
        Testimonial::created(function (Testimonial $created) use ($primary, &$record, &$called): void {
            $record = $created;
            $this->owner->getPdo()->commit();
            $this->owner->afterRollBack(function () use ($primary, &$called): void {
                $called++;
                throw $primary;
            });
            DB::disconnect($this->ownerName);
        });
        try {
            $this->upload('Throwing disconnect');
            $this->fail('Callback Throwable must propagate.');
        } catch (Throwable $caught) {
            $this->assertSame($primary, $caught);
        }
        $this->assertSame(1, $called);
        $this->assertSame($record->photo, $this->durablePath($record->id));
        $this->assertBytes($record->photo);
    }

    public function test_complete_nested_retirement_batch_retains_later_reference_before_callback_throw(): void
    {
        $this->owner->beginTransaction();
        $this->owner->beginTransaction();
        $this->upload('First batch asset');
        $first = Testimonial::where('student_name', 'First batch asset')->sole();
        $this->upload('Last batch asset');
        $last = Testimonial::where('student_name', 'Last batch asset')->sole();
        $primary = new LogicException('Retiring batch callback');
        $called = 0;
        $this->owner->afterRollBack(function () use ($first, $primary, &$called): void {
            $called++;
            $this->owner->table('site_settings')->insert(['key' => 'g03-later-reference', 'value' => $first->photo]);
            throw $primary;
        });
        try {
            $this->owner->rollBack(1);
            $this->fail('Retirement callback must throw.');
        } catch (Throwable $caught) {
            $this->assertSame($primary, $caught);
        }
        $this->assertSame(1, $called);
        $this->assertTrue($this->owner->getPdo()->inTransaction());
        $this->owner->commit();
        $this->assertSame($first->photo, $this->owner->table('site_settings')->where('key', 'g03-later-reference')->value('value'));
        $this->assertBytes($first->photo);
        $this->assertBytes($last->photo);
    }

    public function test_missing_original_scope_retains_bytes_when_public_savepoint_was_recreated(): void
    {
        $this->owner->beginTransaction();
        $this->owner->beginTransaction();
        $this->upload('Released scope');
        $record = Testimonial::where('student_name', 'Released scope')->sole();
        $scopes = (new \ReflectionProperty($this->owner, 'uploadRollbackScopes'))->getValue($this->owner);
        $this->owner->getPdo()->exec('RELEASE SAVEPOINT '.$scopes[1]['marker']);
        $this->owner->getPdo()->exec('SAVEPOINT trans2');
        $this->owner->rollBack(1);
        $this->assertBytes($record->photo);
        $this->owner->commit();
        $this->assertSame($record->photo, $this->durablePath($record->id));
        $this->assertBytes($record->photo);
    }

    public function test_intact_original_scope_rolls_back_owned_work_despite_public_name_reuse(): void
    {
        $this->owner->beginTransaction();
        $this->owner->beginTransaction();
        $this->upload('Reused public name');
        $record = Testimonial::where('student_name', 'Reused public name')->sole();
        $this->owner->getPdo()->exec('SAVEPOINT trans2');
        $this->owner->rollBack(1);
        $this->owner->commit();
        $this->assertFalse($this->durablePath($record->id));
        $this->assertFileDoesNotExist(public_path($record->photo));
    }

    public function test_detached_batch_cannot_authorize_copied_surviving_sibling_compensation(): void
    {
        $this->owner->beginTransaction();
        $this->upload('Surviving sibling');
        $survivor = Testimonial::where('student_name', 'Surviving sibling')->sole();
        $record = app('db.transactions')->getCommittedTransactions()->last();
        $copied = $record->getCallbacksForRollback()[0];
        $primary = new LogicException('Detached sibling replay');
        Testimonial::created(function () use ($copied, $primary): void {
            $this->owner->afterRollBack($copied);
            $this->owner->commit();
            throw $primary;
        });
        try {
            $this->upload('Failing sibling');
            $this->fail('Primary Throwable must propagate.');
        } catch (Throwable $caught) {
            $this->assertSame($primary, $caught);
        }
        $this->assertBytes($survivor->photo);
        $this->assertTrue($this->owner->getPdo()->inTransaction());
        $this->owner->commit();
        $this->assertSame($survivor->photo, $this->durablePath($survivor->id));
        $this->assertBytes($survivor->photo);
    }

    public static function parentCompletion(): array
    {
        return ['staged-private-interval' => [true], 'pending-original-interval' => [false]];
    }

    #[DataProvider('parentCompletion')]
    public function test_begin_listener_child_before_refreshed_parent_marker_keeps_durable_bytes(bool $staged): void
    {
        $this->owner->beginTransaction();
        $entered = false;
        $this->owner->getEventDispatcher()->listen(TransactionBeginning::class, function ($event) use (&$entered): void {
            if ($event->connection === $this->owner && ! $entered) {
                $entered = true;
                $this->upload('Earlier begin child');
            }
        });
        $primary = new LogicException('Parent fails after logical completion');
        $child = null;
        Testimonial::created(function (Testimonial $created) use ($primary, $staged, &$child): void {
            if ($created->student_name === 'Earlier begin child') {
                $child = $created;
            }
            if ($created->student_name === 'Later parent') {
                if ($staged) {
                    $this->owner->commit();
                }
                throw $primary;
            }
        });
        try {
            $this->upload('Later parent');
            $this->fail('Parent Throwable must propagate.');
        } catch (Throwable $caught) {
            $this->assertSame($primary, $caught);
        }
        $this->owner->commit();
        if ($staged) {
            $this->assertSame($child->photo, $this->durablePath($child->id));
            $this->assertBytes($child->photo);
        } else {
            $this->assertFalse($this->durablePath($child->id));
            $this->assertFileDoesNotExist(public_path($child->photo));
        }
    }

    #[DataProvider('peerReferences')]
    public function test_begin_listener_owner_reference_before_private_marker_retains_bytes(bool $richText): void
    {
        $this->owner->beginTransaction();
        $path = null;
        $this->owner->getEventDispatcher()->listen(TransactionBeginning::class, function ($event) use (&$path, $richText): void {
            if ($event->connection === $this->owner && $path === null) {
                $file = glob(public_path('site/img/testimonials/*.png'))[0];
                $path = 'site/img/testimonials/'.basename($file);
                $this->owner->table('site_settings')->insert(['key' => 'begin-owned-reference', 'value' => $richText ? '<img src="/'.$path.'">' : $path]);
            }
        });
        $primary = new LogicException('Parent fails after staged completion');
        Testimonial::created(function () use ($primary): void {
            $this->owner->commit();
            throw $primary;
        });
        try {
            $this->upload('Owner earlier reference');
            $this->fail('Primary Throwable must propagate.');
        } catch (Throwable $caught) {
            $this->assertSame($primary, $caught);
        }
        $this->owner->commit();
        $reference = $this->observer->query("SELECT value FROM site_settings WHERE `key`='begin-owned-reference'")->fetchColumn();
        $this->assertStringContainsString($path, $reference);
        $this->assertBytes($path);
    }

    public function test_mysql_public_fallback_with_recreated_markers_retains_uncertain_bytes(): void
    {
        if ($this->ownerName !== 'mysql') {
            $this->markTestSkipped('MySQL independent savepoint release semantics.');
        }
        $this->owner->beginTransaction();
        $path = null;
        $this->owner->getEventDispatcher()->listen(TransactionBeginning::class, static function (): void {});
        $primary = new LogicException('Public fallback leaves earlier SQL');
        Testimonial::created(function (Testimonial $created) use ($primary, &$path): void {
            $path = $created->photo;
            $this->owner->table('site_settings')->insert(['key' => 'fallback-earlier-reference', 'value' => $path]);
            $scopes = (new \ReflectionProperty($this->owner, 'uploadRollbackScopes'))->getValue($this->owner);
            $this->owner->getPdo()->exec('SAVEPOINT trans2');
            $this->owner->getPdo()->exec('RELEASE SAVEPOINT '.$scopes[1]['marker']);
            $record = app('db.transactions')->getPendingTransactions()->last();
            $attempt = app(UploadTransactionSafety::class)->compensationAttempt($record->getCallbacksForRollback()[0]);
            $marker = (new \ReflectionProperty(UploadTransactionAttempt::class, 'marker'))->getValue($attempt);
            $this->owner->getPdo()->exec('SAVEPOINT '.$marker);
            throw $primary;
        });
        try {
            $this->upload('Fallback earlier reference');
            $this->fail('Primary Throwable must propagate.');
        } catch (Throwable $caught) {
            $this->assertSame($primary, $caught, $caught::class.': '.$caught->getMessage());
        }
        $this->owner->commit();
        $this->assertFalse($this->observer->query("SELECT value FROM site_settings WHERE `key`='fallback-earlier-reference'")->fetchColumn());
        $this->assertBytes($path);
    }

    public function test_original_scope_throwable_is_not_swallowed_by_public_fallback(): void
    {
        $this->owner->beginTransaction();
        $this->owner->beginTransaction();
        $this->upload('Native error identity');
        $record = Testimonial::where('student_name', 'Native error identity')->sole();
        $primary = new LogicException('First native rollback boundary error');
        $grammar = new class($primary) extends Grammar
        {
            public function __construct(private readonly Throwable $primary) {}

            public function compileSavepointRollBack($name): string
            {
                if (str_starts_with($name, 'ge_rollback_')) {
                    throw $this->primary;
                }

                return parent::compileSavepointRollBack($name);
            }
        };
        $originalGrammar = $this->owner->getQueryGrammar();
        $this->owner->setQueryGrammar($grammar);
        try {
            $this->owner->rollBack(1);
            $this->fail('First rollback Throwable must propagate.');
        } catch (Throwable $caught) {
            $this->assertSame($primary, $caught);
        } finally {
            $this->owner->setQueryGrammar($originalGrammar);
        }
        $this->assertTrue($this->owner->getPdo()->inTransaction());
        $this->owner->commit();
        $this->owner->commit();
        $this->assertSame($record->photo, $this->durablePath($record->id));
        $this->assertBytes($record->photo);
    }

    public function test_failed_missing_scope_fallback_preserves_the_first_native_error(): void
    {
        $this->owner->beginTransaction();
        $this->owner->beginTransaction();
        $this->upload('Missing native boundaries');
        $record = Testimonial::where('student_name', 'Missing native boundaries')->sole();
        $scopes = (new \ReflectionProperty($this->owner, 'uploadRollbackScopes'))->getValue($this->owner);
        $marker = $scopes[1]['marker'];
        $this->owner->getPdo()->exec('RELEASE SAVEPOINT '.$marker);
        $this->owner->getPdo()->exec('RELEASE SAVEPOINT trans2');
        try {
            $this->owner->rollBack(1);
            $this->fail('Missing native boundaries must reject rollback.');
        } catch (\PDOException $caught) {
            $this->assertStringContainsString($marker, $caught->getMessage());
        }
        $this->owner->commit();
        $this->owner->commit();
        $this->assertSame($record->photo, $this->durablePath($record->id));
        $this->assertBytes($record->photo);
    }

    public static function peerReferences(): array
    {
        return ['direct-reference' => [false], 'rich-text-reference' => [true]];
    }

    #[DataProvider('peerReferences')]
    public function test_independent_peer_reference_vetoes_proven_owned_rollback(bool $richText): void
    {
        $configuration = config('database.connections.'.$this->ownerName);
        $configuration['database'] = $this->ownerName === 'mysql' ? 'ge0g_peer' : $this->directory.'/peer.sqlite';
        if ($this->ownerName !== 'mysql') {
            touch($configuration['database']);
        }
        config(['database.connections.g03_peer' => $configuration]);
        $this->artisan('migrate:fresh', ['--database' => 'g03_peer', '--force' => true])->assertSuccessful();
        $peer = DB::connection('g03_peer');
        $this->assertNotSame($peer->getPdo(), $this->owner->getPdo());
        $record = null;
        $primary = new LogicException('Peer retains original upload');
        Testimonial::created(function (Testimonial $created) use ($peer, $primary, $richText, &$record): void {
            $record = $created;
            $peer->table('site_settings')->insert(['key' => 'g03-peer-reference', 'value' => $richText ? '<p><img src="/'.$created->photo.'"></p>' : $created->photo]);
            throw $primary;
        });
        try {
            $this->upload('Peer veto');
            $this->fail('Original failure must propagate.');
        } catch (Throwable $caught) {
            $this->assertSame($primary, $caught);
        }
        $this->assertFalse($this->durablePath($record->id));
        $this->assertBytes($record->photo);
        $this->assertStringContainsString($record->photo, $peer->table('site_settings')->where('key', 'g03-peer-reference')->value('value'));
        DB::purge('g03_peer');
    }
}
