<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use App\Traits\InteractsWithAssets;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class Ge0r312DurableDestructiveCleanupTest extends TestCase
{
    use DatabaseMigrations;

    private Connection $owner;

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
        $this->directory = str_replace('/', DIRECTORY_SEPARATOR, storage_path('framework/testing/ge0r312/').bin2hex(random_bytes(10)));
        mkdir($this->directory.'/site/img', 0777, true);
        $this->app->usePublicPath($this->directory);
        $this->withoutVite();
        $this->withoutExceptionHandling();
        $this->bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $this->owner = DB::connection();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
    }

    protected function tearDown(): void
    {
        DB::setDefaultConnection($this->owner->getName());
        foreach (DB::getConnections() as $connection) {
            $connection->rollBack(0);
        }
        Notice::flushEventListeners();
        $this->app['files']->deleteDirectory($this->directory);
        parent::tearDown();
    }

    private function hash(string $path): ?string
    {
        return is_file(public_path($path)) ? hash_file('sha256', public_path($path)) : null;
    }

    private function evidence(string $case, array $state): void
    {
        file_put_contents(storage_path('logs/ge0r312-evidence.jsonl'), json_encode(['utc' => gmdate('c'), 'case' => $case, 'state' => $state], JSON_THROW_ON_ERROR).PHP_EOL, FILE_APPEND);
    }

    public static function executionCases(): array
    {
        return ['control' => [false, 'site_settings'], 'drift-first' => [true, 'site_settings'], 'drift-course' => [true, 'courses'], 'drift-teacher' => [true, 'teachers'], 'drift-testimonial' => [true, 'testimonials'], 'drift-blog' => [true, 'blog_posts'], 'drift-repeated' => [true, 'repeated'], 'drift-peer' => [true, 'peer'], 'drift-reentrant' => [true, 'reentrant'], 'drift-rich-text' => [true, 'rich-text']];
    }

    #[DataProvider('executionCases')]
    public function test_callback_queries_keep_captured_owner_after_reference_hook_changes_default(bool $drift, string $at): void
    {
        config(['database.connections.execution_peer' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
        $peer = DB::connection('execution_peer');
        config(['database.connections.execution_third' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
        $third = DB::connection('execution_third');
        foreach ($this->owner->select("SELECT sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'") as $table) {
            $peer->getPdo()->exec($table->sql);
            $third->getPdo()->exec($table->sql);
        }
        $old = 'site/img/1730000000_EXECU.png';
        file_put_contents(public_path($old), $this->bytes);
        $replacement = 'site/img/1730000000_NEWEX.png';
        file_put_contents(public_path($replacement), $this->bytes);
        $first = Notice::factory()->create(['image' => $old]);
        $survivor = Notice::factory()->create(['image' => $at === 'rich-text' ? null : $old, 'subtitle' => $at === 'rich-text' ? '<img src="'.$old.'">' : 'Survivor']);
        $this->owner->beginTransaction();
        $this->put(route('admin.notices.update', $first), ['title' => 'Execution context review', 'subtitle' => 'Reference check', 'status' => 'active', 'image' => new UploadedFile(public_path($replacement), 'review.png', 'image/png', null, true)])->assertRedirect();
        $replacement = $this->owner->table('notices')->where('id', $first->id)->value('image');
        $switched = false;
        $queries = [];
        $switchCount = 0;
        $this->owner->beforeExecuting(function (string $query) use ($peer, $third, $drift, $at, &$switchCount, &$switched, &$queries): void {
            $queries[] = ['connection' => 'owner', 'query' => $query];
            $table = in_array($at, ['repeated', 'reentrant', 'rich-text'], true) ? 'site_settings' : $at;
            if ($drift && str_starts_with($query, 'select') && ((! $switched && str_contains($query, '"'.$table.'"')) || ($at === 'repeated' && $switched))) {
                $switched = true;
                DB::setDefaultConnection($switchCount++ % 2 === 0 ? $peer->getName() : $third->getName());
                if ($at === 'reentrant' && $switchCount === 1) {
                    $peer->transaction(fn () => $peer->table('site_settings')->insert(['key' => 'legitimate_work', 'value' => 'safe', 'type' => 'text']));
                }
            }
        });
        $peer->beforeExecuting(function (string $query) use ($at, $third, &$switched, &$queries): void {
            $queries[] = ['connection' => 'peer', 'query' => $query];
            if ($at === 'peer') {
                $switched = true;
                DB::setDefaultConnection($third->getName());
            }
        });
        $this->owner->commit();
        $durable = $this->owner->table('notices')->where('id', $survivor->id)->value('image');
        $this->evidence(__FUNCTION__, ['drift' => $drift, 'switched' => $switched, 'expectedHash' => hash('sha256', $this->bytes), 'actualHash' => $this->hash($old), 'durablePath' => $durable, 'replacementHash' => $this->hash($replacement), 'ownerDepth' => $this->owner->transactionLevel(), 'peerDepth' => $peer->transactionLevel(), 'ownerNative' => $this->owner->getPdo()->inTransaction(), 'queries' => $queries]);
        $this->assertSame($at === 'rich-text' ? null : $old, $durable);
        $this->assertSame($drift, $switched);
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($old), 'Committed surviving owner reference must retain original exact bytes');
        $this->assertNotEmpty(array_filter($queries, fn (array $query): bool => $query['connection'] === 'owner' && str_contains($query['query'], '"notices"') && str_contains($query['query'], 'exists')));
        if ($at === 'reentrant') {
            $this->assertSame('safe', $peer->table('site_settings')->where('key', 'legitimate_work')->value('value'));
        }
    }

    public static function immediateCases(): array
    {
        return ['category-replace' => ['category'], 'category-repeat' => ['category'], 'notice-destroy' => ['notice'], 'notice-repeat' => ['notice']];
    }

    public static function destructionCases(): array
    {
        $cases = [];
        foreach (['notices' => [Notice::class, 'image'], 'categories' => [CourseCategory::class, 'image'], 'blog' => [BlogPost::class, 'image'], 'teachers' => [Teacher::class, 'photo'], 'testimonials' => [Testimonial::class, 'photo'], 'courses' => [Course::class, 'photo']] as $route => [$model, $field]) {
            foreach (['rollback', 'commit', 'nested-rollback', 'shared', 'peer'] as $outcome) {
                $cases[$route.'-'.$outcome] = [$route, $model, $field, $outcome];
            }
        }

        return $cases;
    }

    public static function nativeIdentityCases(): array
    {
        $cases = [];
        foreach (['notices' => [Notice::class, 'image'], 'categories' => [CourseCategory::class, 'image'], 'blog' => [BlogPost::class, 'image'], 'teachers' => [Teacher::class, 'photo'], 'testimonials' => [Testimonial::class, 'photo'], 'courses' => [Course::class, 'photo']] as $route => [$model, $field]) {
            foreach (['after-route', 'deleted-hook'] as $at) {
                $cases[$route.'-'.$at] = [$route, $model, $field, $at];
            }
        }

        return $cases;
    }

    #[DataProvider('nativeIdentityCases')]
    public function test_destroy_retains_bytes_when_native_database_identity_changes(string $route, string $modelClass, string $field, string $at): void
    {
        $old = 'site/img/1730000000_NATIV.png';
        file_put_contents(public_path($old), $this->bytes);
        $model = $modelClass::factory()->create([$field => $old]);
        config(['database.connections.native_identity' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
        $peer = DB::connection('native_identity');
        foreach ($this->owner->select("SELECT sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'") as $table) {
            $peer->getPdo()->exec($table->sql);
        }
        $original = $this->owner->getPdo();
        $this->owner->beginTransaction();
        if ($at === 'deleted-hook') {
            $modelClass::deleted(function () use ($peer): void {
                $this->owner->setPdo($peer->getPdo());
            });
        }
        try {
            $this->delete(route('admin.'.$route.'.destroy', $model))->assertRedirect();
            if ($at === 'after-route') {
                $this->owner->setPdo($peer->getPdo());
            }
            $this->owner->beginTransaction();
            $this->owner->commit();
            $original->rollBack();
            $this->owner->setPdo($original);
            $this->assertSame($old, $this->owner->table($model->getTable())->where('id', $model->id)->value($field));
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        } finally {
            $modelClass::flushEventListeners();
            if ($original->inTransaction()) {
                $original->rollBack();
            }
            $this->owner->setPdo($original);
        }
    }

    public function test_native_fresh_root_cannot_execute_stale_destroy_reference_checks(): void
    {
        $old = 'site/img/1730000000_FRESH.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        $this->owner->beginTransaction();
        $this->delete(route('admin.notices.destroy', $notice))->assertRedirect();
        $pdo = $this->owner->getPdo();
        $pdo->rollBack();
        $pdo->beginTransaction();
        $checks = [];
        $this->owner->beforeExecuting(function (string $sql) use (&$checks): void {
            if (str_contains($sql, 'exists')) {
                $checks[] = $sql;
            }
        });
        $this->owner->commit();
        $this->assertSame([], $checks, 'A fresh native root must not release the original cleanup.');
        $this->assertSame($old, $notice->fresh()->image);
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
    }

    public function test_reference_query_native_identity_drift_retains_original_database_bytes(): void
    {
        $old = 'site/img/1730000000_QUERY.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        Notice::factory()->create(['image' => $old]);
        config(['database.connections.query_identity' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
        $peer = DB::connection('query_identity');
        foreach ($this->owner->select("SELECT sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'") as $table) {
            $peer->getPdo()->exec($table->sql);
        }
        $original = $this->owner->getPdo();
        $fired = false;
        $this->owner->beforeExecuting(function (string $sql) use ($peer, &$fired): void {
            if (! $fired && str_starts_with($sql, 'select') && str_contains($sql, '"site_settings"')) {
                $fired = true;
                $this->owner->setPdo($peer->getPdo());
            }
        });
        try {
            $this->delete(route('admin.notices.destroy', $notice))->assertRedirect();
            $this->assertTrue($fired);
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        } finally {
            $this->owner->setPdo($original);
        }
    }

    #[DataProvider('destructionCases')]
    public function test_each_destroy_preserves_durable_bytes(string $route, string $modelClass, string $field, string $outcome): void
    {
        $old = 'site/img/1730000000_DURAB.png';
        file_put_contents(public_path($old), $this->bytes);
        $model = $modelClass::factory()->create([$field => $old]);
        if ($outcome === 'shared') {
            Notice::factory()->create(['image' => $old]);
        }
        if ($outcome === 'peer') {
            config(['database.connections.destroy_peer' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
            $peer = DB::connection('destroy_peer');
            $peer->getSchemaBuilder()->create('site_settings', function (Blueprint $table): void {
                $table->id();
                $table->string('value');
            });
            $peer->table('site_settings')->insert(['value' => $old]);
        }
        $this->owner->beginTransaction();
        if ($outcome === 'nested-rollback') {
            $this->owner->beginTransaction();
        }
        $this->delete(route('admin.'.$route.'.destroy', $model))->assertRedirect();
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        if ($outcome === 'nested-rollback') {
            $this->owner->commit();
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        }
        if (str_contains($outcome, 'rollback')) {
            $this->owner->rollBack();
            $this->assertSame($old, $this->owner->table($model->getTable())->where('id', $model->id)->value($field));
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        } else {
            $this->owner->commit();
            $this->assertNull($this->owner->table($model->getTable())->where('id', $model->id)->first());
            $this->assertSame($outcome === 'commit' ? null : hash('sha256', $this->bytes), $this->hash($old));
        }
    }

    #[DataProvider('replacementOutcomes')]
    public function test_category_uploaded_replacement_compensates_only_proven_rollback(string $outcome): void
    {
        $old = 'site/img/1730000000_CATOL.png';
        file_put_contents(public_path($old), $this->bytes);
        $category = CourseCategory::factory()->create(['image' => $old]);
        if ($outcome === 'shared') {
            Notice::factory()->create(['image' => $old]);
        }
        $source = $this->directory.'/category.png';
        file_put_contents($source, $this->bytes);
        $this->owner->beginTransaction();
        if ($outcome === 'nested-rollback') {
            $this->owner->beginTransaction();
        }
        $this->put(route('admin.categories.update', $category), ['name' => $category->name, 'slug' => $category->slug, 'status' => 'active', 'image' => new UploadedFile($source, 'category.png', 'image/png', null, true)])->assertRedirect();
        $new = $category->fresh()->image;
        $this->assertNotSame($old, $new);
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($new));
        if ($outcome === 'nested-rollback') {
            $this->owner->commit();
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        }
        if (str_contains($outcome, 'rollback')) {
            $this->owner->rollBack();
            $this->assertSame($old, $category->fresh()->image);
            $this->assertNull($this->hash($new));
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        } else {
            $this->owner->commit();
            $this->assertSame($new, $category->fresh()->image);
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($new));
            $this->assertSame($outcome === 'shared' ? hash('sha256', $this->bytes) : null, $this->hash($old));
        }
    }

    public static function replacementOutcomes(): array
    {
        return ['rollback' => ['rollback'], 'commit' => ['commit'], 'nested-rollback' => ['nested-rollback'], 'shared' => ['shared']];
    }

    public static function vaultCases(): array
    {
        return ['delete-rollback' => ['delete', false], 'delete-commit' => ['delete', true], 'purge-rollback' => ['purge', false], 'purge-commit' => ['purge', true], 'upload-rollback' => ['upload', false], 'upload-commit' => ['upload', true]];
    }

    public static function uncertainReferenceCases(): array
    {
        return ['peer-update' => ['peer-update'], 'peer-delete' => ['peer-delete'], 'native-owner' => ['native-owner'], 'hook-owner' => ['hook-owner']];
    }

    #[DataProvider('uncertainReferenceCases')]
    public function test_pending_reference_changes_cannot_hide_durable_bytes(string $case): void
    {
        $old = 'site/img/1730000000_UNCER.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        if (str_starts_with($case, 'peer-')) {
            config(['database.connections.pending_reference' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
            $peer = DB::connection('pending_reference');
            $peer->getSchemaBuilder()->create('site_settings', function (Blueprint $table): void {
                $table->id();
                $table->string('value')->nullable();
            });
            $peer->table('site_settings')->insert(['value' => $old]);
            $peer->beginTransaction();
            if ($case === 'peer-update') {
                $peer->table('site_settings')->update(['value' => null]);
            } else {
                $peer->table('site_settings')->delete();
            }
        } elseif ($case === 'native-owner') {
            $this->owner->getPdo()->beginTransaction();
        } else {
            $survivor = Notice::factory()->create(['image' => $old]);
            $fired = false;
            $this->owner->beforeExecuting(function (string $sql) use ($survivor, &$fired): void {
                if (! $fired && str_starts_with($sql, 'select') && str_contains($sql, '"site_settings"')) {
                    $fired = true;
                    $this->owner->beginTransaction();
                    $this->owner->table('notices')->where('id', $survivor->id)->update(['image' => null]);
                }
            });
        }
        $this->delete(route('admin.notices.destroy', $notice))->assertRedirect();
        $beforeRollback = $this->hash($old);
        if (isset($peer)) {
            $peer->rollBack();
            $this->assertSame($old, $peer->table('site_settings')->value('value'));
        } elseif ($case === 'native-owner') {
            $this->owner->getPdo()->rollBack();
            $this->assertSame($old, $notice->fresh()->image);
        } else {
            $this->owner->rollBack();
            $this->assertSame($old, $survivor->fresh()->image);
        }
        $this->assertSame(hash('sha256', $this->bytes), $beforeRollback);
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
    }

    #[DataProvider('vaultCases')]
    public function test_vault_and_legacy_cleanup_wait_for_caller_root(string $operation, bool $commit): void
    {
        $old = 'site/img/1730000000_VAULT.png';
        file_put_contents(public_path($old), $this->bytes);
        $notice = Notice::factory()->create(['image' => $old]);
        $this->owner->beginTransaction();
        $notice->update(['image' => null]);
        if ($operation === 'upload') {
            $source = $this->directory.'/legacy.png';
            file_put_contents($source, $this->bytes);
            $handler = new class
            {
                use InteractsWithAssets;

                public function replace(UploadedFile $file, string $old): string
                {
                    return $this->uploadAsset($file, 'site/img', $old);
                }
            };
            $handler->replace(new UploadedFile($source, 'legacy.png', 'image/png', null, true), $old);
        } elseif ($operation === 'purge') {
            $this->post(route('admin.branding.asset.purge'))->assertRedirect();
        } else {
            $this->delete(route('admin.branding.asset.destroy'), ['path' => $old])->assertRedirect();
        }
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        if ($commit) {
            $this->owner->commit();
            $this->assertNull($notice->fresh()->image);
            $this->assertNull($this->hash($old));
        } else {
            $this->owner->rollBack();
            $this->assertSame($old, $notice->fresh()->image);
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        }
    }

    #[DataProvider('immediateCases')]
    public function test_all_destructive_callers_preserve_bytes_when_caller_root_rolls_back(string $kind): void
    {
        $old = 'site/img/1730000000_IMMED.png';
        file_put_contents(public_path($old), $this->bytes);
        if ($kind === 'category') {
            $model = CourseCategory::factory()->create(['image' => $old]);
            $new = 'site/img/1730000000_CATNW.png';
            file_put_contents(public_path($new), $this->bytes);
            $this->owner->beginTransaction();
            $this->put(route('admin.categories.update', $model), ['name' => $model->name, 'slug' => $model->slug, 'description' => 'Independent review', 'status' => 'active', 'image' => new UploadedFile(public_path($new), 'category.png', 'image/png', null, true)])->assertRedirect();
        } else {
            $model = Notice::factory()->create(['image' => $old]);
            $this->owner->beginTransaction();
            $this->delete(route('admin.notices.destroy', $model))->assertRedirect();
        }
        $beforeRollbackHash = $this->hash($old);
        $this->owner->rollBack();
        $durable = $this->owner->table($model->getTable())->where('id', $model->id)->value('image');
        $this->evidence(__FUNCTION__, ['kind' => $kind, 'durablePath' => $durable, 'expectedHash' => hash('sha256', $this->bytes), 'beforeRollbackHash' => $beforeRollbackHash, 'actualHash' => $this->hash($old), 'depth' => $this->owner->transactionLevel(), 'native' => $this->owner->getPdo()->inTransaction()]);
        $this->assertSame($old, $durable);
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($durable), 'Rolled back caller mutation restores committed reference and must preserve exact bytes');
    }
}
