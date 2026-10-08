<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadTransactionMySqlPdo;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use Throwable;

final class Ge0gMySqlApplicationTest extends TestCase
{
    use DatabaseTruncation;

    protected function beforeTruncatingDatabase(): void
    {
        self::$allTables = [];
    }

    private Connection $owner;

    private string $directory;

    private string $bytes;

    protected function setUp(): void
    {
        if (($_SERVER['GE0G_RUNTIME'] ?? getenv('GE0G_RUNTIME')) !== '1') {
            $this->markTestSkipped('Requires the isolated GE-0G MySQL runtime.');
        }
        $this->assertSame('ge0g_owner', $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE'));
        $this->assertSame('127.0.0.1', $_SERVER['DB_HOST'] ?? getenv('DB_HOST'));
        $this->assertSame('33067', $_SERVER['DB_PORT'] ?? getenv('DB_PORT'));
        parent::setUp();
        $this->owner = DB::connection();
        $this->directory = storage_path('framework/testing/ge0g/').bin2hex(random_bytes(8));
        mkdir($this->directory.'/site/img', 0755, true);
        $this->app->usePublicPath($this->directory);
        $this->withoutVite();
        $this->withoutExceptionHandling();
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
            foreach (DB::getConnections() as $connection) {
                if ($connection->getRawPdo() instanceof \PDO && $connection->getRawPdo()->inTransaction()) {
                    $connection->getRawPdo()->rollBack();
                }
            }
            Testimonial::flushEventListeners();
            BlogPost::flushEventListeners();
            $this->app['files']->deleteDirectory($this->directory);
        }
        parent::tearDown();
    }

    private function image(): UploadedFile
    {
        $source = $this->directory.'/'.bin2hex(random_bytes(8)).'.png';
        file_put_contents($source, $this->bytes);

        return new UploadedFile($source, 'runtime.png', 'image/png', null, true);
    }

    private function store(string $name): Testimonial
    {
        $this->post(route('admin.testimonials.store'), ['student_name' => $name, 'content' => 'Runtime qualification', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();

        return Testimonial::where('student_name', $name)->sole();
    }

    private function assertBytes(string $path): void
    {
        $this->assertFileExists(public_path($path));
        $this->assertSame(hash('sha256', $this->bytes), hash_file('sha256', public_path($path)));
    }

    public function test_real_upload_root_commit_has_durable_reference_and_bytes(): void
    {
        $record = $this->store('Root commit');
        $this->assertSame(0, $this->owner->transactionLevel());
        $this->assertFalse($this->owner->getPdo()->inTransaction());
        $this->assertBytes($record->photo);
    }

    public static function outerOutcomes(): array
    {
        return ['root-commit' => [1, true], 'root-rollback' => [1, false], 'child-commit' => [2, true], 'child-rollback' => [2, false]];
    }

    #[DataProvider('outerOutcomes')]
    public function test_caller_and_nested_roots_control_upload_durability(int $depth, bool $commit): void
    {
        for ($level = 0; $level < $depth; $level++) {
            $this->owner->beginTransaction();
        }
        $record = $this->store('Caller-owned');
        $path = $record->photo;
        $this->assertBytes($path);
        if ($commit) {
            for ($level = 0; $level < $depth; $level++) {
                $this->owner->commit();
            }
            $this->assertBytes($path);
            $this->assertDatabaseHas('testimonials', ['id' => $record->id, 'photo' => $path]);
        } else {
            $this->owner->rollBack(0);
            $this->assertDatabaseMissing('testimonials', ['id' => $record->id]);
            $this->assertFileDoesNotExist(public_path($path));
        }
    }

    public function test_same_pdo_new_native_root_is_preserved_after_helper_exception(): void
    {
        $pdo = $this->owner->getPdo();
        Testimonial::created(function () use ($pdo): void {
            $pdo->commit();
            $pdo->beginTransaction();
            $pdo->exec("INSERT INTO site_settings (`key`,value) VALUES ('foreign-runtime-root','preserved')");
        });
        $rejected = false;
        try {
            $this->store('Native replacement');
        } catch (Throwable $exception) {
            $rejected = true;
            $this->assertStringContainsString('continuity', $exception->getMessage());
        }
        $this->assertTrue($rejected);
        $this->assertTrue($pdo->inTransaction());
        $this->assertSame('preserved', $pdo->query("SELECT value FROM site_settings WHERE `key`='foreign-runtime-root'")->fetchColumn());
        $path = $pdo->query("SELECT photo FROM testimonials WHERE student_name='Native replacement'")->fetchColumn();
        $pdo->rollBack();
        $this->assertBytes($path);
    }

    public function test_blog_generation_respects_case_insensitive_current_and_historical_uniqueness(): void
    {
        $existing = BlogPost::factory()->create(['slug' => 'Runtime-Collision']);
        $next = (new BlogPost)->generateUniqueSlug('runtime collision');
        $this->assertNotSame('runtime-collision', $next);
        BlogPost::factory()->create(['slug' => $next]);
        $this->owner->table('slug_redirects')->insert(['old_slug' => 'HISTORICAL-RUNTIME', 'redirectable_type' => $existing->getMorphClass(), 'redirectable_id' => $existing->id, 'created_at' => now(), 'updated_at' => now()]);
        $this->assertNotSame('historical-runtime', (new BlogPost)->generateUniqueSlug('historical runtime'));
    }

    public static function destructiveOutcomes(): array
    {
        return ['replacement-commit' => ['replace', true], 'replacement-rollback' => ['replace', false], 'destroy-commit' => ['destroy', true], 'destroy-rollback' => ['destroy', false]];
    }

    #[DataProvider('destructiveOutcomes')]
    public function test_replacement_and_destruction_follow_real_caller_root(string $operation, bool $commit): void
    {
        $record = $this->store('Existing bytes');
        $old = $record->photo;
        $new = null;
        $this->owner->beginTransaction();
        if ($operation === 'replace') {
            $this->put(route('admin.testimonials.update', $record), ['student_name' => 'Replaced', 'content' => 'Runtime replacement', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
            $new = $record->fresh()->photo;
            $this->assertNotSame($old, $new);
            $this->assertBytes($new);
        } else {
            $this->delete(route('admin.testimonials.destroy', $record))->assertRedirect();
        }
        $this->assertBytes($old);
        if ($commit) {
            $this->owner->commit();
            $this->assertFileDoesNotExist(public_path($old));
            if ($new !== null) {
                $this->assertBytes($new);
                $this->assertDatabaseHas('testimonials', ['id' => $record->id, 'photo' => $new]);
            } else {
                $this->assertDatabaseMissing('testimonials', ['id' => $record->id]);
            }
        } else {
            $this->owner->rollBack();
            $this->assertBytes($old);
            $this->assertDatabaseHas('testimonials', ['id' => $record->id, 'photo' => $old]);
            if ($new !== null) {
                $this->assertFileDoesNotExist(public_path($new));
            }
        }
    }

    public function test_durable_completion_retires_old_helper_before_callback_fresh_root_and_exception(): void
    {
        Testimonial::created(function (): void {
            $this->owner->afterCommit(function (): void {
                $this->owner->beginTransaction();
                $this->owner->table('site_settings')->insert(['key' => 'callback-foreign-root', 'value' => 'preserved']);
                throw new LogicException('After durable completion');
            });
        });
        try {
            $this->store('Durable callback');
            $this->fail('The primary callback exception must propagate.');
        } catch (LogicException $exception) {
            $this->assertSame('After durable completion', $exception->getMessage());
        }
        $this->assertSame(1, $this->owner->transactionLevel());
        $this->assertTrue($this->owner->getPdo()->inTransaction());
        $path = $this->owner->table('testimonials')->where('student_name', 'Durable callback')->value('photo');
        $this->assertBytes($path);
        $this->owner->rollBack();
        $this->assertDatabaseMissing('site_settings', ['key' => 'callback-foreign-root']);
        $this->assertDatabaseHas('testimonials', ['student_name' => 'Durable callback', 'photo' => $path]);
        $this->assertBytes($path);
    }

    public static function nativeEntries(): array
    {
        return ['direct-rollback' => ['rollback'], 'exec' => ['exec'], 'query' => ['query'], 'prepared' => ['prepared'], 'implicit-ddl' => ['ddl'], 'framework-commit' => ['framework-commit'], 'framework-rollback' => ['framework-rollback']];
    }

    #[DataProvider('nativeEntries')]
    public function test_native_and_framework_replacements_never_authorize_foreign_rollback(string $entry): void
    {
        $pdo = $this->owner->getPdo();
        Testimonial::created(function () use ($pdo, $entry): void {
            if ($entry === 'rollback') {
                $pdo->rollBack();
                $pdo->beginTransaction();
            } elseif ($entry === 'framework-commit' || $entry === 'framework-rollback') {
                if ($entry === 'framework-commit') {
                    $this->owner->commit();
                } else {
                    $this->owner->rollBack();
                }
                $this->owner->beginTransaction();
            } elseif ($entry === 'prepared') {
                $pdo->prepare('COMMIT')->execute();
                $pdo->prepare('START TRANSACTION')->execute();
            } elseif ($entry === 'query') {
                $pdo->query('COMMIT')->closeCursor();
                $pdo->query('START TRANSACTION')->closeCursor();
            } elseif ($entry === 'ddl') {
                $pdo->exec('CREATE TABLE ge0g_implicit_route (id INT) ENGINE=InnoDB');
                $pdo->beginTransaction();
            } else {
                $pdo->exec('COMMIT');
                $pdo->exec('START TRANSACTION');
            }
            $pdo->exec("INSERT INTO site_settings (`key`,value) VALUES ('replacement-owned','preserved')");
        });
        $rejected = false;
        try {
            $this->store('Replaced root');
        } catch (\RuntimeException $exception) {
            $rejected = true;
            $this->assertStringContainsString('uncertain', $exception->getMessage());
        }
        $this->assertTrue($rejected);
        $this->assertTrue($pdo->inTransaction());
        $this->assertSame('preserved', $pdo->query("SELECT value FROM site_settings WHERE `key`='replacement-owned'")->fetchColumn());
        $files = glob($this->directory.'/site/img/testimonials/*.png');
        $this->assertCount($entry === 'framework-rollback' ? 0 : 1, $files);
        if ($files !== []) {
            $this->assertSame(hash('sha256', $this->bytes), hash_file('sha256', $files[0]));
        }
        $pdo->rollBack();
        if ($entry === 'ddl') {
            $pdo->exec('DROP TABLE ge0g_implicit_route');
        }
    }

    public function test_balanced_child_rollback_preserves_exact_physical_commit_owner(): void
    {
        $this->owner->getEventDispatcher()->listen(TransactionCommitting::class, function (TransactionCommitting $event): void {
            if ($event->connection === $this->owner) {
                $this->owner->beginTransaction();
                $this->owner->table('site_settings')->insert(['key' => 'balanced-child', 'value' => 'rolled back']);
                $this->owner->rollBack(1);
            }
        });
        $record = $this->store('Balanced child');
        $this->assertBytes($record->photo);
        $this->assertDatabaseMissing('site_settings', ['key' => 'balanced-child']);
        $this->assertFalse($this->owner->getPdo()->inTransaction());
    }

    public function test_connected_peer_and_default_drift_keep_callback_queries_on_mutation_owner(): void
    {
        config(['database.connections.ge0g_peer' => config('database.connections.mysql')]);
        $peer = DB::connection('ge0g_peer');
        $this->assertNotSame($this->owner->getPdo(), $peer->getPdo());
        $record = $this->store('Shared bytes');
        $peer->table('site_settings')->insert(['key' => 'durable-peer-reference', 'value' => $record->photo]);
        $this->owner->beginTransaction();
        $this->delete(route('admin.testimonials.destroy', $record))->assertRedirect();
        DB::setDefaultConnection('ge0g_peer');
        $this->owner->commit();
        $this->assertBytes($record->photo);
        $peer->beginTransaction();
        $peer->table('site_settings')->where('key', 'durable-peer-reference')->update(['value' => null]);
        $this->assertTrue($peer->getPdo()->inTransaction());
        $peer->rollBack();
        $this->assertSame($record->photo, $peer->table('site_settings')->where('key', 'durable-peer-reference')->value('value'));
        $this->assertBytes($record->photo);
    }

    public function test_complete_retiring_rollback_batch_retains_callback_created_reference(): void
    {
        $survivor = Testimonial::factory()->create(['photo' => null]);
        $this->owner->beginTransaction();
        $this->owner->beginTransaction();
        $first = $this->store('First rollback upload')->photo;
        Testimonial::creating(function () use ($survivor, $first): void {
            $this->owner->afterRollBack(function () use ($survivor, $first): void {
                $this->owner->table('testimonials')->where('id', $survivor->id)->update(['photo' => $first]);
            });
        });
        $this->store('Last rollback upload');
        Testimonial::flushEventListeners();
        $this->owner->rollBack(1);
        $this->owner->commit();
        $this->assertDatabaseHas('testimonials', ['id' => $survivor->id, 'photo' => $first]);
        $this->assertBytes($first);
    }

    public function test_category_replacement_and_notice_destruction_survive_caller_rollback(): void
    {
        $path = $this->store('Bytes for callers')->photo;
        $category = CourseCategory::factory()->create(['image' => $path]);
        $notice = Notice::factory()->create(['image' => $path, 'status' => 'inactive']);
        $this->owner->beginTransaction();
        $this->put(route('admin.categories.update', $category), ['name' => $category->name, 'slug' => $category->slug, 'status' => 'active', 'image' => $this->image()])->assertRedirect();
        $replacement = $category->fresh()->image;
        $this->delete(route('admin.notices.destroy', $notice))->assertRedirect();
        $this->owner->rollBack();
        $this->assertDatabaseHas('course_categories', ['id' => $category->id, 'image' => $path]);
        $this->assertDatabaseHas('notices', ['id' => $notice->id, 'image' => $path]);
        $this->assertBytes($path);
        $this->assertFileDoesNotExist(public_path($replacement));
    }

    public static function pdoReplacements(): array
    {
        return ['replaced-pdo' => [false], 'reconnect' => [true]];
    }

    #[DataProvider('pdoReplacements')]
    public function test_replaced_pdo_and_reconnect_preserve_the_new_session(bool $reconnect): void
    {
        $original = $this->owner->getPdo();
        $observer = new \PDO('mysql:host=127.0.0.1;port=33067;dbname=ge0g_owner;charset=utf8mb4', 'ge0g_user', getenv('DB_PASSWORD'), [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
        $evidence = [];
        Testimonial::created(function (Testimonial $record) use ($original, $observer, $reconnect, &$evidence): void {
            $original->commit();
            $lookup = $observer->prepare('SELECT photo FROM testimonials WHERE id=?');
            $lookup->execute([$record->id]);
            $evidence = [
                'durable_reference_before_reconnect' => $lookup->fetchColumn(),
                'bytes_before_reconnect' => is_file(public_path($record->photo)),
                'sha256_before_reconnect' => hash_file('sha256', public_path($record->photo)),
            ];
            if ($reconnect) {
                DB::reconnect($this->owner->getName());
            } else {
                $replacement = new UploadTransactionMySqlPdo('mysql:host=127.0.0.1;port=33067;dbname=ge0g_owner;charset=utf8mb4', 'ge0g_user', getenv('DB_PASSWORD'), [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
                $this->owner->setPdo($replacement);
            }
            $evidence['bytes_immediately_after_reconnect'] = is_file(public_path($record->photo));
            $this->owner->beginTransaction();
            $this->owner->table('site_settings')->insert(['key' => 'new-session-owned', 'value' => 'preserved']);
        });
        try {
            $this->store('PDO replacement');
            $this->fail('The old helper must reject replacement ownership.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('uncertain', $exception->getMessage());
        }
        $this->assertNotSame($original, $this->owner->getPdo());
        $this->assertTrue($this->owner->getPdo()->inTransaction());
        $this->assertSame('preserved', $this->owner->table('site_settings')->where('key', 'new-session-owned')->value('value'));
        $evidence['foreign_native_root_preserved'] = $this->owner->getPdo()->inTransaction();
        $this->owner->rollBack();
        $record = Testimonial::where('student_name', 'PDO replacement')->sole();
        $lookup = $observer->prepare('SELECT photo FROM testimonials WHERE id=?');
        $lookup->execute([$record->id]);
        $evidence['durable_reference_after_foreign_rollback'] = $lookup->fetchColumn();
        $evidence['expected_sha256'] = hash('sha256', $this->bytes);
        $evidence['bytes_after_foreign_rollback'] = is_file(public_path($record->photo));
        $this->assertSame($record->photo, $evidence['durable_reference_before_reconnect']);
        $this->assertSame($record->photo, $evidence['durable_reference_after_foreign_rollback']);
        if ($reconnect) {
            $root = storage_path('app/ge0g-evidence');
            if (! is_dir($root)) {
                mkdir($root, 0755, true);
            }
            file_put_contents($root.'/reconnect-invariant.json', json_encode($evidence, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        }
        $this->assertBytes($record->photo);
    }

    public function test_real_upload_failure_rolls_back_only_original_work_and_compensates_bytes(): void
    {
        Testimonial::creating(function (): void {
            throw new LogicException('Original persistence failure');
        });
        try {
            $this->store('Failed persistence');
            $this->fail('Persistence failure must propagate.');
        } catch (LogicException $exception) {
            $this->assertSame('Original persistence failure', $exception->getMessage());
        }
        $this->assertDatabaseMissing('testimonials', ['student_name' => 'Failed persistence']);
        $this->assertSame([], glob($this->directory.'/site/img/testimonials/*.png'));
        $this->assertFalse($this->owner->getPdo()->inTransaction());
    }

    public function test_runtime_backup_fixture_exports_isolated_reference_bytes(): void
    {
        $record = $this->store('GE0G backup fixture');
        $root = storage_path('app/ge0g-evidence/backup-public');
        $destination = $root.'/'.$record->photo;
        if (! is_dir(dirname($destination))) {
            mkdir(dirname($destination), 0755, true);
        }
        copy(public_path($record->photo), $destination);
        $this->assertSame(hash('sha256', $this->bytes), hash_file('sha256', $destination));
        file_put_contents(storage_path('app/ge0g-evidence/backup-reference.json'), json_encode(['id' => $record->id, 'path' => $record->photo, 'sha256' => hash('sha256', $this->bytes)], JSON_THROW_ON_ERROR));
    }

    public static function slugBoundaries(): array
    {
        return ['ascii-255' => [str_repeat('x', 255)], 'unicode-expansion' => [str_repeat('Æ', 255)], 'unicode-title' => [str_repeat('नयाँ समाचार ', 20)], 'nontransliterated' => [str_repeat('𐐀', 255)]];
    }

    #[DataProvider('slugBoundaries')]
    public function test_slug_byte_boundaries_and_collision_suffixes_persist_under_strict_mysql(string $title): void
    {
        $model = new BlogPost;
        $first = $model->generateUniqueSlug($title);
        BlogPost::factory()->create(['slug' => $first]);
        $second = $model->generateUniqueSlug($title);
        $this->assertNotSame($first, $second);
        $this->assertLessThanOrEqual(255, strlen($second));
        $this->assertSame(1, preg_match('//u', $second));
        BlogPost::factory()->create(['slug' => $second]);
        $this->assertDatabaseHas('blog_posts', ['slug' => $second]);
    }

    public function test_accented_and_combined_history_candidates_use_actual_database_equivalence(): void
    {
        $existing = BlogPost::factory()->create(['slug' => 'CAFÉ-RUNTIME']);
        $this->assertTrue(BlogPost::where('slug', 'cafe-runtime')->exists());
        $this->assertSame('cafe-runtime-1', (new BlogPost)->generateUniqueSlug('cafe runtime'));
        $this->owner->table('slug_redirects')->insert(['old_slug' => 'CAFÉ-RUNTIME-1', 'redirectable_type' => $existing->getMorphClass(), 'redirectable_id' => $existing->id, 'created_at' => now(), 'updated_at' => now()]);
        $this->assertSame('cafe-runtime-2', (new BlogPost)->generateUniqueSlug('cafe runtime'));
        BlogPost::factory()->create(['slug' => 'cafe-runtime-2']);
        $this->assertSame('cafe-runtime-3', (new BlogPost)->generateUniqueSlug('cafe runtime'));
    }
}
