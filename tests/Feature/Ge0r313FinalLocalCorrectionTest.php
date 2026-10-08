<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\SiteSetting;
use App\Models\SlugRedirect;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class Ge0r313FinalLocalCorrectionTest extends TestCase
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
        $this->owner = DB::connection();
        $this->directory = storage_path('framework/testing/ge0r313/').bin2hex(random_bytes(10));
        mkdir($this->directory.'/site/img', 0777, true);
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
        DB::setDefaultConnection($this->owner->getName());
        foreach (DB::getConnections() as $connection) {
            $connection->rollBack(0);
        }
        Testimonial::flushEventListeners();
        Course::flushEventListeners();
        BlogPost::flushEventListeners();
        $this->app['files']->deleteDirectory($this->directory);
        parent::tearDown();
    }

    private function image(): UploadedFile
    {
        $source = $this->directory.'/'.bin2hex(random_bytes(10)).'.png';
        file_put_contents($source, $this->bytes);

        return new UploadedFile($source, 'correction.png', 'image/png', null, true);
    }

    private function hash(string $path): ?string
    {
        return is_file(public_path($path)) ? hash_file('sha256', public_path($path)) : null;
    }

    private function storeTestimonial(string $name): string
    {
        $this->post(route('admin.testimonials.store'), ['student_name' => $name, 'content' => 'Nested rollback batch', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();

        return Testimonial::where('student_name', $name)->sole()->photo;
    }

    public static function rollbackBatches(): array
    {
        return ['exact-direct' => ['direct'], 'rich-settings' => ['rich'], 'two-later-callbacks' => ['two'], 'multiple-uploads' => ['multiple'], 'peer-reference' => ['peer'], 'pending-peer' => ['pending-peer'], 'root-equivalent' => ['root'], 'reference-then-throw' => ['throw'], 'arbitrary-no-reference' => ['no-reference']];
    }

    #[DataProvider('rollbackBatches')]
    public function test_complete_retiring_batch_protects_later_callback_references(string $case): void
    {
        $survivor = Testimonial::factory()->create(['photo' => null]);
        $this->owner->beginTransaction();
        $this->owner->beginTransaction();
        $paths = [$this->storeTestimonial('First')];
        if ($case === 'multiple') {
            $paths[] = $this->storeTestimonial('Additional');
        }
        $first = $paths[0];
        $peer = null;
        if (in_array($case, ['peer', 'pending-peer'], true)) {
            config(['database.connections.batch_peer' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
            $peer = DB::connection('batch_peer');
            $peer->getSchemaBuilder()->create('site_settings', function (Blueprint $table): void {
                $table->id();
                $table->text('value')->nullable();
            });
            $peer->table('site_settings')->insert(['value' => $first]);
            if ($case === 'pending-peer') {
                $peer->beginTransaction();
                $peer->table('site_settings')->update(['value' => null]);
            }
        }
        $order = [];
        $primary = new LogicException('Later rollback callback failed.');
        Testimonial::creating(function () use ($survivor, $first, $case, $primary, &$order): void {
            if ($case === 'two') {
                $this->owner->afterRollBack(function () use (&$order): void {
                    $order[] = 'first';
                });
            }
            $this->owner->afterRollBack(function () use ($survivor, $first, $case, $primary, &$order): void {
                $order[] = 'reference';
                if ($case === 'rich') {
                    $this->owner->table('site_settings')->insert(['key' => 'batch_reference', 'value' => '<img src="/'.$first.'">']);
                } elseif (! in_array($case, ['peer', 'pending-peer', 'no-reference'], true)) {
                    $this->owner->table('testimonials')->where('id', $survivor->id)->update(['photo' => $first]);
                }
                if ($case === 'throw') {
                    throw $primary;
                }
            });
        });
        $this->storeTestimonial('Last');
        Testimonial::flushEventListeners();
        try {
            $this->owner->rollBack($case === 'root' ? 0 : 1);
            $this->assertNotSame('throw', $case);
        } catch (LogicException $actual) {
            $this->assertSame($primary, $actual);
        }
        if ($this->owner->transactionLevel() > 0) {
            $this->owner->commit();
        }
        if ($peer?->transactionLevel() > 0) {
            $peer->rollBack();
        }
        $this->assertSame($case === 'two' ? ['first', 'reference'] : ['reference'], $order);
        foreach ($paths as $path) {
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($path));
        }
        if (in_array($case, ['direct', 'two', 'multiple', 'root', 'throw'], true)) {
            $this->assertSame($first, $survivor->fresh()->photo);
        } elseif ($case === 'rich') {
            $this->assertSame('<img src="/'.$first.'">', $this->owner->table('site_settings')->where('key', 'batch_reference')->value('value'));
        } elseif ($peer !== null) {
            $this->assertSame($first, $peer->table('site_settings')->value('value'));
        }
        $this->assertSame(0, $this->owner->transactionLevel());
        $this->assertFalse($this->owner->getPdo()->inTransaction());
        $this->owner->beginTransaction();
        $this->owner->commit();
        $this->assertCount($case === 'two' ? 2 : 1, $order);
    }

    public function test_clean_nested_batch_compensates_owned_paths_exactly_once(): void
    {
        $this->owner->beginTransaction();
        $this->owner->beginTransaction();
        $paths = [$this->storeTestimonial('First'), $this->storeTestimonial('Second')];
        File::partialMock()->shouldReceive('delete')->withArgs(fn (string $path): bool => in_array($path, array_map(public_path(...), $paths), true))->passthru()->twice();
        $this->owner->rollBack(1);
        $this->owner->commit();
        $this->assertSame(0, Testimonial::count());
        foreach ($paths as $path) {
            $this->assertNull($this->hash($path));
        }
        $this->owner->beginTransaction();
        $this->owner->commit();
    }

    public function test_nested_batch_keeps_surviving_staged_sibling(): void
    {
        $this->owner->beginTransaction();
        $surviving = $this->storeTestimonial('Surviving');
        $this->owner->beginTransaction();
        $retired = $this->storeTestimonial('Retired');
        $this->owner->rollBack(1);
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($surviving));
        $this->assertNull($this->hash($retired));
        $this->owner->commit();
        $this->assertSame($surviving, Testimonial::sole()->photo);
    }

    public static function slugDeletionCases(): array
    {
        $cases = [];
        foreach (['course', 'blog'] as $model) {
            foreach (['success', 'owned-failure', 'fresh-root', 'native-generation', 'different-pdo', 'foreign-child', 'owned-child', 'deleted-failure'] as $outcome) {
                $cases[$model.'-'.$outcome] = [$model, $outcome];
            }
        }

        return $cases;
    }

    #[DataProvider('slugDeletionCases')]
    public function test_slug_deletion_preserves_exact_transaction_ownership(string $family, string $outcome): void
    {
        $model = $family === 'course' ? Course::factory()->create() : BlogPost::factory()->create();
        $class = $model::class;
        $table = $model->getTable();
        $history = SlugRedirect::create(['redirectable_type' => $class, 'redirectable_id' => $model->id, 'old_slug' => 'correction-history']);
        $primary = new LogicException('Original slug deletion failure.');
        $originalPdo = $this->owner->getPdo();
        $generation = null;
        if ($outcome !== 'success') {
            $hook = function () use ($outcome, $primary, $originalPdo, &$generation): void {
                $generation = $originalPdo->nativeTransactionGeneration();
                if (in_array($outcome, ['fresh-root', 'different-pdo', 'foreign-child'], true)) {
                    $this->owner->rollBack(0);
                    if ($outcome === 'different-pdo') {
                        config(['database.connections.slug_replacement' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
                        $replacement = DB::connection('slug_replacement');
                        $replacement->getSchemaBuilder()->create('site_settings', function (Blueprint $table): void {
                            $table->id();
                            $table->string('key');
                            $table->text('value');
                        });
                        $this->owner->setPdo($replacement->getPdo());
                    }
                    $this->owner->beginTransaction();
                } elseif ($outcome === 'native-generation') {
                    $originalPdo->rollBack();
                    $originalPdo->beginTransaction();
                }
                if (in_array($outcome, ['foreign-child', 'owned-child'], true)) {
                    $this->owner->beginTransaction();
                }
                $this->owner->table('site_settings')->insert(['key' => 'callback_owned_fresh_work', 'value' => 'retain me']);
                throw $primary;
            };
            if ($outcome === 'deleted-failure') {
                $class::deleted($hook);
            } else {
                $class::deleting($hook);
            }
        }
        try {
            $this->delete(route($family === 'course' ? 'admin.courses.destroy' : 'admin.blog.destroy', $model))->assertRedirect();
            $this->assertSame('success', $outcome);
        } catch (LogicException $actual) {
            $this->assertSame($primary, $actual);
        }
        $class::flushEventListeners();
        $foreign = in_array($outcome, ['fresh-root', 'native-generation', 'different-pdo', 'foreign-child'], true);
        if ($foreign) {
            $this->assertSame($outcome === 'foreign-child' ? 2 : 1, $this->owner->transactionLevel());
            $this->assertTrue($this->owner->getPdo()->inTransaction());
            $this->assertSame('retain me', $this->owner->table('site_settings')->where('key', 'callback_owned_fresh_work')->value('value'));
            if ($outcome === 'different-pdo') {
                $this->assertNotSame($originalPdo, $this->owner->getPdo());
            } else {
                $this->assertSame($originalPdo, $this->owner->getPdo());
                $this->assertGreaterThan($generation, $originalPdo->nativeTransactionGeneration());
            }
            while ($this->owner->transactionLevel() > 0) {
                $this->owner->commit();
            }
            $this->assertSame('retain me', $this->owner->table('site_settings')->where('key', 'callback_owned_fresh_work')->value('value'));
            if ($outcome === 'different-pdo') {
                $this->owner->setPdo($originalPdo);
            }
        } else {
            $this->assertSame(0, $this->owner->transactionLevel());
            $this->assertFalse($this->owner->getPdo()->inTransaction());
            $this->assertNull($this->owner->table('site_settings')->where('key', 'callback_owned_fresh_work')->value('value'));
        }
        if ($outcome === 'success') {
            $this->assertDatabaseMissing($table, ['id' => $model->id]);
            $this->assertModelMissing($history);
        } else {
            $this->assertDatabaseHas($table, ['id' => $model->id]);
            $this->assertModelExists($history);
        }
        $this->assertSame(0, $this->owner->transactionLevel());
        $this->assertFalse($this->owner->getPdo()->inTransaction());
    }

    public static function vaultShapes(): array
    {
        $cases = [];
        foreach (['delete', 'replace'] as $operation) {
            foreach (['valid', 'missing', 'null', 'array', 'nested-array', 'integer', 'boolean', 'empty'] as $shape) {
                $cases[$operation.'-'.$shape] = [$operation, $shape];
            }
        }

        return $cases;
    }

    #[DataProvider('vaultShapes')]
    public function test_media_vault_validates_path_shape_before_file_operations(string $operation, string $shape): void
    {
        $this->withExceptionHandling();
        $old = 'site/img/1730000000_SHAPE.png';
        file_put_contents(public_path($old), $this->bytes);
        $setting = SiteSetting::factory()->create(['key' => 'shape_reference', 'value' => $old]);
        $before = $this->owner->table('site_settings')->orderBy('id')->get()->toArray();
        $field = $operation === 'delete' ? 'path' : 'replace_path';
        $payload = $shape === 'missing' ? [] : [$field => match ($shape) {
            'valid' => $old,
            'null' => null,
            'array' => [$old],
            'nested-array' => [[$old]],
            'integer' => 123,
            'boolean' => true,
            'empty' => '',
        }];
        if ($operation === 'replace') {
            $payload['image'] = $this->image();
            $response = $this->postJson(route('admin.branding.asset.store'), $payload);
        } else {
            $response = $this->deleteJson(route('admin.branding.asset.destroy'), $payload);
        }
        $valid = $shape === 'valid' || ($operation === 'replace' && in_array($shape, ['missing', 'null', 'empty'], true));
        if ($valid) {
            $response->assertRedirect();
        } else {
            $response->assertUnprocessable()->assertJsonValidationErrors($field);
        }
        $this->assertSame(hash('sha256', $this->bytes), $this->hash($old));
        if ($operation === 'replace' && $shape === 'valid') {
            $new = $setting->fresh()->value;
            $this->assertNotSame($old, $new);
            $this->assertSame(hash('sha256', $this->bytes), $this->hash($new));
        } else {
            $this->assertEquals($before, $this->owner->table('site_settings')->orderBy('id')->get()->toArray());
        }
        $this->assertCount($operation === 'replace' && $valid ? 2 : 1, glob(public_path('site/img/*.png')));
        $this->assertSame(0, $this->owner->transactionLevel());
        $this->assertFalse($this->owner->getPdo()->inTransaction());
    }

    public static function vaultDeletionControls(): array
    {
        return ['unreferenced' => ['free'], 'protected-setting' => ['protected'], 'shared-reference' => ['shared'], 'traversal' => ['traversal'], 'outside-vault' => ['outside']];
    }

    #[DataProvider('vaultDeletionControls')]
    public function test_media_vault_string_paths_preserve_eligibility_and_reference_guards(string $case): void
    {
        $old = 'site/img/1730000000_VALID.png';
        file_put_contents(public_path($old), $this->bytes);
        if ($case === 'protected') {
            SiteSetting::factory()->create(['key' => 'hero_image', 'value' => $old]);
        } elseif ($case === 'shared') {
            Testimonial::factory()->create(['photo' => $old]);
        }
        $requested = match ($case) {
            'traversal' => 'site/img/../1730000000_VALID.png',
            'outside' => 'other/1730000000_VALID.png',
            default => $old,
        };
        $before = SiteSetting::count();
        $this->delete(route('admin.branding.asset.destroy'), ['path' => $requested])->assertRedirect();
        $this->assertSame($case === 'free' ? null : hash('sha256', $this->bytes), $this->hash($old));
        $this->assertSame($before, SiteSetting::count());
    }
}
