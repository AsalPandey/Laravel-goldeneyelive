<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadTransactionSqlitePdo;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use LogicException;
use PDO;
use Pdo\Sqlite;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionFunction;
use Tests\TestCase;
use Throwable;

final class Ge0r311MutationOwnerExplainTest extends TestCase
{
    use DatabaseMigrations;

    private string $directory;

    private string $bytes;

    private Connection $owner;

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
        $this->directory = storage_path('framework/testing/ge0r311/').bin2hex(random_bytes(10));
        mkdir($this->directory.'/site/img', 0777, true);
        $this->app->usePublicPath($this->directory);
        $this->withoutVite();
        $this->withoutExceptionHandling();
        $this->owner = DB::connection();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    protected function tearDown(): void
    {
        if (isset($this->owner)) {
            DB::setDefaultConnection($this->owner->getName());
            Notice::flushEventListeners();
            Teacher::flushEventListeners();
            BlogPost::flushEventListeners();
            Testimonial::flushEventListeners();
            Course::flushEventListeners();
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
            $this->app['files']->deleteDirectory($this->directory);
        }
        parent::tearDown();
    }

    private function peer(): Connection
    {
        config(['database.connections.review_peer' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
        $peer = DB::connection('review_peer');
        foreach ($this->owner->select("SELECT sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'") as $table) {
            $peer->getPdo()->exec($table->sql);
        }

        return $peer;
    }

    private function image(): UploadedFile
    {
        $source = $this->directory.'/'.bin2hex(random_bytes(10)).'.png';
        file_put_contents($source, $this->bytes);

        return new UploadedFile($source, 'review.png', 'image/png', null, true);
    }

    private function record(Connection $connection): ?DatabaseTransactionRecord
    {
        return app('db.transactions')->getPendingTransactions()->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === $connection->getName());
    }

    private function observe(string $case, array $state): void
    {
        if (! getenv('GE0R311_EVIDENCE_DIR')) {
            return;
        }
        file_put_contents(getenv('GE0R311_EVIDENCE_DIR').'/route-observations.jsonl', json_encode(['utc' => gmdate('c'), 'case' => $case, 'state' => $state], JSON_THROW_ON_ERROR).PHP_EOL, FILE_APPEND);
    }

    private function hash(?string $path): ?string
    {
        return $path !== null && is_file(public_path($path)) ? hash_file('sha256', public_path($path)) : null;
    }

    private function replaceNotice(Notice $notice): void
    {
        $this->put(route('admin.notices.update', $notice), ['title' => 'Independent review', 'subtitle' => 'Review replacement', 'status' => 'active', 'image' => $this->image()])->assertRedirect();
    }

    public static function registrationCases(): array
    {
        $cases = [];
        foreach (['notice', 'teacher', 'blog'] as $kind) {
            $cases[$kind.'-control'] = [$kind, false, 'commit', 'rollback'];
            foreach ([['commit', 'rollback'], ['commit', 'commit'], ['rollback', 'commit'], ['rollback', 'rollback'], ['pending', 'commit'], ['pending', 'rollback']] as [$peerOutcome, $ownerOutcome]) {
                $cases[$kind.'-'.$peerOutcome.'-'.$ownerOutcome] = [$kind, true, $peerOutcome, $ownerOutcome];
            }
        }

        return $cases;
    }

    #[DataProvider('registrationCases')]
    public function test_real_route_callback_owner_survives_default_connection_selection(string $kind, bool $drift, string $peerOutcome, string $ownerOutcome): void
    {
        $peer = $this->peer();
        $old = 'site/img/1730000000_REVIE.png';
        file_put_contents(public_path($old), $this->bytes);
        $field = $kind === 'teacher' ? 'photo' : 'image';
        $class = match ($kind) {
            'teacher' => Teacher::class, 'blog' => BlogPost::class, default => Notice::class
        };
        $model = $class::factory()->create([$field => $old]);
        $helper = null;
        $new = null;
        $class::updated(function ($updated) use ($peer, $drift, $field, &$helper, &$new): void {
            $new = $updated->{$field};
            $helper = $this->record($this->owner);
            $peer->beginTransaction();
            if ($drift) {
                DB::setDefaultConnection($peer->getName());
            }
        });
        $this->owner->beginTransaction();
        $root = $this->record($this->owner);
        if ($kind === 'notice') {
            $this->replaceNotice($model);
        } else {
            $payload = $model->getAttributes();
            $payload[$field] = $this->image();
            if ($kind === 'blog') {
                $payload['published_at'] = now()->format('Y-m-d\TH:i');
            }
            $this->put(route($kind === 'teacher' ? 'admin.teachers.update' : 'admin.blog.update', $model), $payload)->assertRedirect();
        }
        $peerRoot = $this->record($peer);
        $helperCallbacks = count($helper->getCallbacks());
        $peerCallbacks = count($peerRoot->getCallbacks());
        $this->assertSame($root, $helper->parent);
        $this->assertSame($new, $this->owner->table($model->getTable())->where('id', $model->id)->value($field));
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($new));
        $this->observe(__FUNCTION__."/$kind/$peerOutcome/$ownerOutcome/before-peer", $this->state($root, $helper, $peerRoot, $peer, $old, $new));
        if ($peerOutcome !== 'pending') {
            $peer->{$peerOutcome}();
        }
        $this->observe(__FUNCTION__."/$kind/$peerOutcome/$ownerOutcome/after-peer", $this->state($root, $helper, $peerRoot, $peer, $old, $new));
        $afterPeer = $this->hash($old);
        $this->owner->{$ownerOutcome}();
        $reference = $this->owner->table($model->getTable())->where('id', $model->id)->value($field);
        $this->observe(__FUNCTION__."/$kind/".(int) $drift, ['old' => $old, 'new' => $new, 'initialHash' => hash('sha256', $this->bytes),
            'afterPeerOldHash' => $afterPeer, 'finalOldHash' => $this->hash($old), 'finalNewHash' => $this->hash($new), 'durableReference' => $reference,
            'helperCallbacks' => $helperCallbacks, 'peerCallbacks' => $peerCallbacks, 'ownerDepth' => $this->owner->transactionLevel(),
            'peerDepth' => $peer->transactionLevel(), 'ownerNative' => $this->owner->getPdo()->inTransaction(), 'peerNative' => $peer->getPdo()->inTransaction()]);
        $this->observe(__FUNCTION__."/$kind/$peerOutcome/$ownerOutcome/after-owner", $this->state($root, $helper, $peerRoot, $peer, $old, $new));
        $this->assertSame($ownerOutcome === 'rollback' ? $old : $new, $reference);
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($reference), 'Durable reference must retain exact bytes');
        $this->assertSame($ownerOutcome === 'rollback' ? hash('sha256', $this->bytes) : null, $this->hash($old));
        $this->assertSame(hash('sha256', $this->bytes), $afterPeer, 'Independent peer cannot release owner cleanup');
        foreach ($helper->getCallbacks() as $callback) {
            $captured = (new ReflectionFunction($callback))->getStaticVariables();
            if (isset($captured['callback'])) {
                $this->assertSame($this->owner, $captured['connection']);
            }
        }
        $this->assertSame(0, $peerCallbacks, 'Peer record must not own deletion');
        $this->assertGreaterThanOrEqual(1, $helperCallbacks);
    }

    public static function peerPathCases(): array
    {
        return ['old-durable-reference' => [false], 'new-durable-reference' => [true]];
    }

    #[DataProvider('peerPathCases')]
    public function test_durable_peer_reference_vetoes_owner_cleanup(bool $newReference): void
    {
        $peer = $this->peer();
        $old = 'site/img/1730000000_PEERS.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        $this->owner->beginTransaction();
        $this->replaceNotice($notice);
        $new = $this->owner->table('notices')->where('id', $notice->id)->value('image');
        $path = $newReference ? $new : $old;
        $peer->beginTransaction();
        $peer->table('site_settings')->insert(['key' => 'independent_reference', 'value' => $path, 'type' => 'image']);
        $peer->commit();
        $newReference ? $this->owner->rollBack() : $this->owner->commit();
        $this->assertSame($path, $peer->table('site_settings')->where('key', 'independent_reference')->value('value'));
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($path));
        $this->assertSame($newReference ? $old : $new, $this->owner->table('notices')->where('id', $notice->id)->value('image'));
    }

    public function test_proven_owner_compensation_does_not_query_failed_database(): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $primary = new LogicException('Independent owner outage');
        $failed = false;
        $path = null;
        Notice::updating(function (Notice $updated) use ($primary, &$failed, &$path): void {
            $path = $updated->image;
            $failed = true;
            throw $primary;
        });
        $this->owner->beforeExecuting(function () use ($primary, &$failed): void {
            if ($failed) {
                throw $primary;
            }
        });
        $caught = null;
        try {
            $this->replaceNotice($notice);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $failed = false;
        $this->assertSame($primary, $caught);
        $this->assertNull($this->hash($path));
        $this->assertNull($this->owner->table('notices')->where('id', $notice->id)->value('image'));
        $this->assertSame(0, $this->owner->transactionLevel());
    }

    public function test_durable_callback_fresh_root_and_peer_keep_separate_authority(): void
    {
        $peer = $this->peer();
        $notice = Notice::factory()->create(['image' => null]);
        $primary = new LogicException('Independent durable callback');
        $fresh = null;
        Notice::updated(function () use ($peer, $primary, &$fresh): void {
            $peer->beginTransaction();
            $this->owner->afterCommit(function () use ($primary, &$fresh): void {
                $this->owner->beginTransaction();
                $fresh = $this->record($this->owner);
                $this->owner->table('site_settings')->insert(['key' => 'fresh_review', 'value' => 'pending', 'type' => 'text']);
                throw $primary;
            });
        });
        $caught = null;
        try {
            $this->replaceNotice($notice);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $peer->commit();
        $this->assertSame($primary, $caught);
        $this->assertSame($fresh, $this->record($this->owner));
        $this->assertNull($fresh->parent);
        $this->assertSame(1, $this->owner->transactionLevel());
        $this->assertTrue($this->owner->getPdo()->inTransaction());
        $this->assertSame('pending', $this->owner->table('site_settings')->where('key', 'fresh_review')->value('value'));
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($this->owner->table('notices')->where('id', $notice->id)->value('image')));
        $this->owner->rollBack();
    }

    public function test_three_real_helpers_plus_peer_preserve_parents_callbacks_generations_and_final_hashes(): void
    {
        $peer = $this->peer();
        $oldPaths = ['site/img/1730000000_AAAAA.png', 'site/img/1730000000_BBBBB.png', 'site/img/1730000000_CCCCC.png'];
        foreach ($oldPaths as $path) {
            file_put_contents(public_path($path), $this->bytes);
        }
        $notice = Notice::factory()->create(['image' => $oldPaths[0]]);
        $testimonial = Testimonial::factory()->create(['photo' => $oldPaths[1]]);
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->create(['photo' => $oldPaths[2], 'category_id' => $category->id]);
        $this->owner->beginTransaction();
        $root = $this->record($this->owner);
        $generation = $this->owner->getPdo()->nativeTransactionGeneration();
        $records = [];
        Notice::updated(function () use ($testimonial, &$records): void {
            $records['A'] = $this->record($this->owner);
            $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Review B', 'content' => 'Reentrant review', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
        });
        Testimonial::updated(function () use ($course, &$records): void {
            $records['B'] = $this->record($this->owner);
            $payload = $course->getAttributes();
            $payload['photo'] = $this->image();
            $this->put(route('admin.courses.update', $course), $payload)->assertRedirect();
        });
        Course::updated(function () use ($peer, &$records): void {
            $records['C'] = $this->record($this->owner);
            $peer->beginTransaction();
            $records['D'] = $this->record($peer);
            $peer->getPdo()->exec('CREATE TABLE peer_work (value TEXT)');
            $peer->table('peer_work')->insert(['value' => 'durable peer']);
            DB::setDefaultConnection($peer->getName());
        });
        $this->replaceNotice($notice);
        $this->assertSame($root, $records['A']->parent);
        $this->assertSame($records['A'], $records['B']->parent);
        $this->assertSame($records['B'], $records['C']->parent);
        $this->assertNull($records['D']->parent);
        $expectedCommitCallbacks = ['A' => 3, 'B' => 1, 'C' => 2];
        $callbackSources = [];
        foreach (['A', 'B', 'C'] as $key) {
            $this->assertSame($this->owner->getName(), $records[$key]->connection);
            $this->assertCount($expectedCommitCallbacks[$key], $records[$key]->getCallbacks());
            $this->assertCount(1, $records[$key]->getCallbacksForRollback());
            $callbackSources[$key] = [];
            foreach ($records[$key]->getCallbacks() as $callback) {
                $captured = (new ReflectionFunction($callback))->getStaticVariables();
                if (isset($captured['callback'])) {
                    $this->assertSame($this->owner, $captured['connection']);
                    $callbackSources[$key][] = basename((new ReflectionFunction($captured['callback']))->getFileName());
                }
            }
            sort($callbackSources[$key]);
        }
        $this->assertSame(['NoticeController.php', 'TestimonialController.php'], $callbackSources['A']);
        $this->assertSame([], $callbackSources['B']);
        $this->assertSame(['CourseController.php'], $callbackSources['C']);
        $this->assertSame([], $records['D']->getCallbacks());
        $this->assertSame([], $records['D']->getCallbacksForRollback());
        $this->assertSame($generation, $this->owner->getPdo()->nativeTransactionGeneration());
        $peerGeneration = $peer->getPdo()->nativeTransactionGeneration();
        $newPaths = [Notice::on($this->owner->getName())->findOrFail($notice->id)->image, Testimonial::on($this->owner->getName())->findOrFail($testimonial->id)->photo, Course::on($this->owner->getName())->findOrFail($course->id)->photo];
        $peer->commit();
        $this->assertSame($generation, $this->owner->getPdo()->nativeTransactionGeneration());
        $this->assertSame($peerGeneration + 1, $peer->getPdo()->nativeTransactionGeneration());
        foreach ([...$oldPaths, ...$newPaths] as $path) {
            $this->assertSame(hash('sha256', $this->bytes), hash_file('sha256', public_path($path)));
        }
        $this->owner->rollBack();
        $this->assertSame($generation + 1, $this->owner->getPdo()->nativeTransactionGeneration());
        $this->assertSame($oldPaths, [Notice::on($this->owner->getName())->findOrFail($notice->id)->image, Testimonial::on($this->owner->getName())->findOrFail($testimonial->id)->photo, Course::on($this->owner->getName())->findOrFail($course->id)->photo]);
        foreach ($oldPaths as $path) {
            $this->assertSame(hash('sha256', $this->bytes), hash_file('sha256', public_path($path)));
        }
        foreach ($newPaths as $path) {
            $this->assertFileDoesNotExist(public_path($path));
        }
        $this->assertSame('durable peer', $peer->table('peer_work')->value('value'));
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
    }

    public function test_explain_compound_trigger_preserves_native_root_and_normal_upload_commit(): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $before = $after = null;
        $path = null;
        Notice::updated(function (Notice $updated) use (&$before, &$after, &$path): void {
            $path = $updated->image;
            $pdo = $this->owner->getPdo();
            $before = $pdo->nativeTransactionGeneration();
            $pdo->exec('EXPLAIN CREATE TEMP TRIGGER review_explain AFTER UPDATE OF badge ON notices BEGIN SELECT 1; SELECT 2; END;');
            $after = $pdo->nativeTransactionGeneration();
        });
        $caught = null;
        try {
            $this->replaceNotice($notice);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $state = ['utc' => gmdate('c'), 'case' => __FUNCTION__, 'before' => $before, 'after' => $after,
            'exception' => $caught?->getMessage(), 'exceptionClass' => $caught === null ? null : $caught::class,
            'native' => $this->owner->getPdo()->inTransaction(), 'depth' => $this->owner->transactionLevel(),
            'path' => $path, 'hash' => $path !== null && is_file(public_path($path)) ? hash_file('sha256', public_path($path)) : null,
            'triggerCount' => (int) $this->owner->getPdo()->query("SELECT COUNT(*) FROM sqlite_temp_master WHERE type='trigger' AND name='review_explain'")->fetchColumn()];
        if (getenv('GE0R311_EVIDENCE_DIR')) {
            file_put_contents(getenv('GE0R311_EVIDENCE_DIR').'/explain-route-observations.jsonl', json_encode($state, JSON_THROW_ON_ERROR).PHP_EOL, FILE_APPEND);
        }
        $this->assertNull($caught, 'Valid harmless EXPLAIN trigger must not reject the upload transaction');
        $this->assertSame($before, $after);
        $this->assertSame($path, Notice::on($this->owner->getName())->findOrFail($notice->id)->image);
        $this->assertSame(hash('sha256', $this->bytes), hash_file('sha256', public_path($path)));
        $this->assertSame(0, $this->owner->transactionLevel());
        $this->assertFalse($this->owner->getPdo()->inTransaction());
    }

    /** @return array<string, mixed> */
    private function state(DatabaseTransactionRecord $root, DatabaseTransactionRecord $helper, DatabaseTransactionRecord $peerRoot, Connection $peer, string $old, ?string $new): array
    {
        $describe = function (DatabaseTransactionRecord $record): array {
            $callbacks = [];
            foreach ($record->getCallbacks() as $callback) {
                $reflection = new ReflectionFunction($callback);
                $captured = $reflection->getStaticVariables();
                $callbacks[] = ['file' => $reflection->getFileName(), 'line' => $reflection->getStartLine(), 'owner' => isset($captured['connection']) ? $captured['connection']->getName() : null, 'inner' => isset($captured['callback']) ? (new ReflectionFunction($captured['callback']))->getFileName() : null];
            }

            return ['identity' => spl_object_id($record), 'connection' => $record->connection, 'level' => $record->level, 'parent' => $record->parent ? spl_object_id($record->parent) : null, 'callbacks' => $callbacks, 'rollbackCount' => count($record->getCallbacksForRollback())];
        };

        return ['old' => $old, 'new' => $new, 'oldHash' => $this->hash($old), 'newHash' => $this->hash($new), 'default' => DB::getDefaultConnection(), 'root' => $describe($root), 'helper' => $describe($helper), 'peer' => $describe($peerRoot), 'ownerDepth' => $this->owner->transactionLevel(), 'peerDepth' => $peer->transactionLevel(), 'ownerNative' => $this->owner->getPdo()->inTransaction(), 'peerNative' => $peer->getPdo()->inTransaction()];
    }

    /** @return array<string, array{string}> */
    public static function remainingCallerCases(): array
    {
        return ['course' => ['course'], 'testimonial' => ['testimonial'], 'branding' => ['branding'], 'vault' => ['vault']];
    }

    #[DataProvider('remainingCallerCases')]
    public function test_remaining_destructive_callers_capture_owner_before_hooks(string $kind): void
    {
        $peer = $this->peer();
        $old = 'site/img/1730000000_OTHER.png';
        file_put_contents(public_path($old), $this->bytes);
        $model = null;
        $field = 'photo';
        $helper = null;
        $hook = function () use ($peer, &$helper): void {
            $helper = $this->record($this->owner);
            $peer->beginTransaction();
            DB::setDefaultConnection($peer->getName());
        };
        if ($kind === 'course') {
            $category = CourseCategory::factory()->create();
            $model = Course::factory()->create(['photo' => $old, 'category_id' => $category->id]);
            Course::updated($hook);
        } elseif ($kind === 'testimonial') {
            $model = Testimonial::factory()->create(['photo' => $old]);
            Testimonial::updated($hook);
        } else {
            $field = 'value';
            $this->owner->table('site_settings')->insert(['key' => 'site_logo', 'value' => $old, 'type' => 'image']);
            $this->owner->beforeExecuting(function (string $query) use ($hook): void {
                if (str_starts_with($query, 'insert into "site_settings"') || str_starts_with($query, 'update "site_settings"')) {
                    $hook();
                }
            });
        }
        $this->owner->beginTransaction();
        $root = $this->record($this->owner);
        if ($kind === 'course') {
            $payload = $model->getAttributes();
            $payload['photo'] = $this->image();
            $payload['name'] = 'Owner rename';
            $this->put(route('admin.courses.update', $model), $payload)->assertRedirect();
        } elseif ($kind === 'testimonial') {
            $this->put(route('admin.testimonials.update', $model), ['student_name' => 'Owner student', 'content' => 'Explicit owner', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
        } elseif ($kind === 'branding') {
            $this->post(route('admin.branding.update'), ['site_logo' => $this->image()])->assertRedirect();
        } else {
            $this->post(route('admin.branding.asset.store'), ['image' => $this->image(), 'replace_path' => $old])->assertRedirect();
        }
        $this->assertNotNull($helper);
        $this->assertSame($root, $helper->parent);
        $this->assertSame([], $this->record($peer)->getCallbacks());
        $new = $model ? $this->owner->table($model->getTable())->where('id', $model->id)->value($field) : $this->owner->table('site_settings')->where('key', 'site_logo')->value('value');
        $this->assertNotSame($old, $new);
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($new));
        $peer->commit();
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        $this->owner->rollBack();
        $restored = $model ? $this->owner->table($model->getTable())->where('id', $model->id)->value($field) : $this->owner->table('site_settings')->where('key', 'site_logo')->value('value');
        $this->assertSame($old, $restored);
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($restored));
        $this->assertNull($this->hash($new));
    }

    public function test_one_connection_hook_invokes_another_real_route_without_inheriting_cleanup_owner(): void
    {
        $peer = $this->peer();
        $oldA = 'site/img/1730000000_ROOTA.png';
        $oldB = 'site/img/1730000000_ROOTB.png';
        foreach ([$oldA, $oldB] as $path) {
            file_put_contents(public_path($path), $this->bytes);
        }
        $notice = Notice::factory()->create(['image' => $oldA]);
        $testimonial = Testimonial::factory()->connection($peer->getName())->create(['photo' => $oldB]);
        $peer->beginTransaction();
        $peerRoot = $this->record($peer);
        $helperA = $helperB = null;
        Testimonial::updated(function () use ($peer, &$helperB): void {
            $helperB = $this->record($peer);
        });
        Notice::updated(function () use ($peer, $testimonial, &$helperA): void {
            $helperA = $this->record($this->owner);
            DB::usingConnection($peer->getName(), function () use ($testimonial): void {
                $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Independent B', 'content' => 'Reentrant owner', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
            });
            DB::setDefaultConnection($peer->getName());
        });
        $this->owner->beginTransaction();
        $this->replaceNotice($notice);
        foreach ([$helperA, $peerRoot] as $record) {
            $destructive = [];
            foreach ($record->getCallbacks() as $callback) {
                $captured = (new ReflectionFunction($callback))->getStaticVariables();
                if (isset($captured['callback'])) {
                    $this->assertSame($record->connection, $captured['connection']->getName());
                    $destructive[] = basename((new ReflectionFunction($captured['callback']))->getFileName());
                }
            }
            $this->assertSame([$record === $helperA ? 'NoticeController.php' : 'TestimonialController.php'], $destructive);
        }
        $this->assertSame($peerRoot, $helperB->parent);
        $peer->commit();
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($oldA));
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($oldB), 'Pending A can hide durable references; B cleanup must conservatively retain bytes.');
        $newB = $peer->table('testimonials')->where('id', $testimonial->id)->value('photo');
        $this->owner->rollBack();
        $this->assertSame($oldA, $this->owner->table('notices')->where('id', $notice->id)->value('image'));
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($oldA));
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($newB));
    }

    /** @return array<string, array{string}> */
    public static function storeCases(): array
    {
        return ['course' => ['course'], 'testimonial' => ['testimonial'], 'notice' => ['notice'], 'blog' => ['blog']];
    }

    #[DataProvider('storeCases')]
    public function test_store_failure_compensation_keeps_captured_mutation_context(string $kind): void
    {
        $peer = $this->peer();
        $class = match ($kind) {
            'course' => Course::class, 'testimonial' => Testimonial::class, 'notice' => Notice::class, default => BlogPost::class
        };
        $field = in_array($kind, ['course', 'testimonial'], true) ? 'photo' : 'image';
        $primary = new LogicException('Store ownership drift');
        $path = null;
        $class::created(function ($model) use ($peer, $primary, $field, &$path): void {
            $path = $model->{$field};
            $peer->beginTransaction();
            DB::setDefaultConnection($peer->getName());
            throw $primary;
        });
        if ($kind === 'course') {
            $category = CourseCategory::factory()->create();
            $payload = Course::factory()->make(['category_id' => $category->id])->getAttributes();
        } elseif ($kind === 'testimonial') {
            $payload = ['student_name' => 'Failed store', 'content' => 'Owner failure', 'rating' => 5, 'status' => 'active'];
        } elseif ($kind === 'notice') {
            $payload = ['title' => 'Failed store', 'subtitle' => 'Owner failure', 'status' => 'active'];
        } else {
            $payload = BlogPost::factory()->make()->getAttributes();
            $payload['published_at'] = now()->format('Y-m-d\TH:i');
        }
        $payload[$field] = $this->image();
        $caught = null;
        try {
            $this->post(route(match ($kind) {
                'course' => 'admin.courses.store', 'testimonial' => 'admin.testimonials.store', 'notice' => 'admin.notices.store', default => 'admin.blog.store'
            }), $payload);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertSame($primary, $caught);
        $this->assertNotNull($path);
        $this->assertNull($this->hash($path));
        $this->assertSame(0, $this->owner->table((new $class)->getTable())->where($field, $path)->count());
        $this->assertSame(0, $this->owner->transactionLevel());
        $this->assertSame(1, $peer->transactionLevel());
        $this->assertSame([], $this->record($peer)->getCallbacks());
        $peer->rollBack();
    }

    /** @return array<string, array{string, string, string}> */
    public static function explainCases(): array
    {
        $cases = [];
        foreach (['exec', 'query', 'prepare'] as $api) {
            foreach (['EXPLAIN', 'EXPLAIN QUERY PLAN'] as $prefix) {
                foreach (['', 'TEMP ', 'TEMPORARY '] as $temporary) {
                    $cases[$api.'/'.$prefix.'/'.$temporary] = [$api, $prefix, $temporary];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('explainCases')]
    public function test_explained_compound_grammar_preserves_root_and_detects_only_executed_tail(string $api, string $prefix, string $temporary): void
    {
        foreach ([false, true] as $tail) {
            foreach ([Sqlite::class, UploadTransactionSqlitePdo::class] as $class) {
                $pdo = new $class('sqlite::memory:');
                $pdo->exec('CREATE TABLE probe (id INTEGER)');
                $pdo->beginTransaction();
                $before = $pdo instanceof UploadTransactionSqlitePdo ? $pdo->nativeTransactionGeneration() : null;
                $sql = "$prefix /* prefix */ CREATE {$temporary}TRIGGER \"quoted END\" AFTER INSERT ON probe BEGIN SELECT CASE WHEN 1 THEN 'COMMIT; ROLLBACK; END' ELSE 'x' END; -- body\n SELECT 2; END;".($tail ? ' COMMIT; BEGIN;' : '');
                $result = $api === 'prepare' ? $pdo->prepare($sql) : $pdo->{$api}($sql);
                if ($api === 'prepare') {
                    $result->execute();
                }
                if ($result instanceof \PDOStatement) {
                    $result->closeCursor();
                }
                $this->assertTrue($pdo->inTransaction());
                $this->assertSame(0, (int) $pdo->query("SELECT (SELECT COUNT(*) FROM sqlite_master WHERE type='trigger') + (SELECT COUNT(*) FROM sqlite_temp_master WHERE type='trigger')")->fetchColumn());
                if ($before !== null) {
                    $this->assertSame($before + ($tail && $api === 'exec' ? 1 : 0), $pdo->nativeTransactionGeneration());
                }
                $this->observe(__FUNCTION__, ['class' => $class, 'api' => $api, 'sql' => $sql, 'before' => $before, 'after' => $pdo instanceof UploadTransactionSqlitePdo ? $pdo->nativeTransactionGeneration() : null, 'native' => $pdo->inTransaction()]);
                $pdo->rollBack();
            }
        }
    }

    /** @return array<string, array{string, string}> */
    public static function explainedControlCases(): array
    {
        $cases = [];
        foreach (['exec', 'query', 'prepare'] as $api) {
            foreach (['BEGIN', 'COMMIT', 'END', 'ROLLBACK', 'SAVEPOINT observed', 'RELEASE observed'] as $sql) {
                $cases[$api.'/'.$sql] = [$api, $sql];
            }
        }

        return $cases;
    }

    #[DataProvider('explainedControlCases')]
    public function test_explained_transaction_controls_are_observational(string $api, string $sql): void
    {
        foreach ([Sqlite::class, UploadTransactionSqlitePdo::class] as $class) {
            $pdo = new $class('sqlite::memory:');
            $pdo->beginTransaction();
            $before = $pdo instanceof UploadTransactionSqlitePdo ? $pdo->nativeTransactionGeneration() : null;
            $result = $api === 'prepare' ? $pdo->prepare('EXPLAIN '.$sql) : $pdo->{$api}('EXPLAIN '.$sql);
            if ($api === 'prepare') {
                $result->execute();
            }
            if ($result instanceof \PDOStatement) {
                $result->closeCursor();
            }
            $this->assertTrue($pdo->inTransaction());
            if ($before !== null) {
                $this->assertSame($before, $pdo->nativeTransactionGeneration());
            }
            $pdo->rollBack();
        }
    }
}
