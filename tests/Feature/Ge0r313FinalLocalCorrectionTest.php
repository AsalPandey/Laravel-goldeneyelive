<?php

namespace Tests\Feature;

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
}
