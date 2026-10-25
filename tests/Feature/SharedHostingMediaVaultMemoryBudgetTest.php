<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseMutationRejected;
use App\Support\MediaVaultBitmap;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tests\TestCase;
use Tests\VaultMemory\BudgetProbe;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class SharedHostingMediaVaultMemoryBudgetTest extends TestCase
{
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII=';

    private string $directory;

    private ManagedCourseMedia $media;

    /** @var list<array<string, mixed>> */
    private array $observations = [];

    protected function setUp(): void
    {
        parent::setUp();
        require_once dirname(__DIR__).'/phase_iv_vault_memory_instrumentation.php';
        $this->directory = sys_get_temp_dir().'/ge-vault-budget-'.Str::uuid();
        mkdir($this->directory, 0700, true);
    }

    protected function tearDown(): void
    {
        BudgetProbe::$enabled = false;
        $evidence = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
        if ($evidence !== false && $evidence !== '') {
            File::ensureDirectoryExists($evidence);
            file_put_contents($evidence.'/'.hash('sha256', $this->nameWithDataSet()).'.json', json_encode(['case' => $this->nameWithDataSet(), 'actual_limit' => ini_get('memory_limit'), 'peak_usage' => memory_get_peak_usage(true), 'observations' => $this->observations], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        }
        DB::purge();
        File::deleteDirectory($this->directory);
        parent::tearDown();
    }

    /** @param array<string, mixed> $options */
    private function begin(string $path, array $options = []): void
    {
        BudgetProbe::$path = $path;
        BudgetProbe::$limit = $options['limit'] ?? '512M';
        BudgetProbe::$usage = $options['usage'] ?? 2097152;
        BudgetProbe::$afterCopy = $options['afterCopy'] ?? null;
        BudgetProbe::$size = $options['size'] ?? null;
        BudgetProbe::$preventCopy = $options['preventCopy'] ?? true;
        BudgetProbe::$preventDecode = $options['preventDecode'] ?? true;
        BudgetProbe::$readFails = $options['readFails'] ?? false;
        BudgetProbe::$missingCodec = $options['missingCodec'] ?? null;
        BudgetProbe::$events = [];
        BudgetProbe::$enabled = true;
    }

    /** @return array{string|false, string|false, int, mixed} */
    private function processState(): array
    {
        $handler = set_error_handler(static fn (): bool => false);
        restore_error_handler();

        return [ini_get('memory_limit'), ini_get('gd.jpeg_ignore_warning'), error_reporting(), $handler];
    }

    private function input(string $kind = 'png'): UploadedFile
    {
        $path = $this->directory.'/incoming-'.Str::uuid();
        $bytes = base64_decode(self::PNG);
        if (in_array($kind, ['decoded', 'oversized dimensions'], true)) {
            $side = $kind === 'decoded' ? 4096 : 100000;
            $header = 'IHDR'.pack('NNCCCCC', $side, $side, 8, 2, 0, 0, 0);
            $bytes = "\x89PNG\r\n\x1a\n".pack('N', 13).$header.hash('crc32b', $header, true);
        } elseif ($kind === 'crc') {
            $bytes[55] = chr(ord($bytes[55]) ^ 1);
        } elseif ($kind === 'truncated') {
            $bytes = substr($bytes, 0, 33);
        } elseif ($kind === 'unsupported') {
            $bytes = '<svg xmlns="http://www.w3.org/2000/svg" width="1" height="1"/>';
        } elseif (in_array($kind, ['jpeg', 'gif', 'webp', 'animated', 'bad later frame'], true)) {
            $image = imagecreatetruecolor(2, 2);
            ob_start();
            match ($kind) {
                'jpeg' => imagejpeg($image), 'webp' => imagewebp($image), default => imagegif($image)
            };
            $bytes = ob_get_clean();
            if (in_array($kind, ['animated', 'bad later frame'], true)) {
                $frame = 13 + 3 * (1 << ((ord($bytes[10]) & 7) + 1));
                $bytes = substr($bytes, 0, -1).($kind === 'animated' ? substr($bytes, $frame) : substr($bytes, $frame, -3).';');
            }
        }
        file_put_contents($path, $bytes);
        if (in_array($kind, ['witness', 'ceiling', 'over ceiling'], true)) {
            $target = match ($kind) {
                'witness' => 9437252, 'ceiling' => 10485760, default => 10485761
            };
            $out = fopen($path, 'ab');
            for ($left = $target - strlen($bytes); $left > 0; $left -= $written) {
                $written = fwrite($out, str_repeat('x', min(65536, $left)));
            }
            fclose($out);
            $this->assertSame($target, filesize($path));
            if ($kind === 'witness') {
                $this->assertSame('c0d591a832e6b2bb8e6876edf63076cc1987d29f3bc50a1b96b6216f63df3e6d', hash_file('sha256', $path));
            }
        }
        $extension = match ($kind) {
            'jpeg' => 'jpg', 'gif', 'animated', 'bad later frame' => 'gif', 'webp' => 'webp', default => 'png'
        };

        return new UploadedFile($path, 'image.'.$extension, null, UPLOAD_ERR_OK, true);
    }

    /** @return iterable<string, array{string, array<string, mixed>}> */
    public static function insufficientBudgets(): iterable
    {
        yield 'small input low remaining' => ['png', ['limit' => '10M']];
        yield 'exact reviewer witness low remaining' => ['witness', ['limit' => '10M']];
        yield 'accepted input ceiling low remaining' => ['ceiling', ['limit' => '10M']];
        yield 'anticipated decoded canvas' => ['decoded', ['limit' => '64M']];
        yield 'large declaration unlimited' => ['oversized dimensions', ['limit' => '-1']];
        yield 'over encoded ceiling' => ['over ceiling', []];
        yield 'unsupported type' => ['unsupported', []];
        yield 'metadata unavailable' => ['png', ['size' => false]];
        yield 'metadata negative' => ['png', ['size' => -1]];
        yield 'metadata overflow' => ['png', ['size' => PHP_INT_MAX]];
        yield 'usage overflow' => ['png', ['limit' => (string) PHP_INT_MAX, 'usage' => PHP_INT_MAX]];
        yield 'missing GD' => ['png', ['missingCodec' => 'imagecreatefromstring']];
        foreach (['0', '-2', 'invalid', '512M garbage', '9223372036854775808', '999999999999G'] as $limit) {
            yield 'invalid limit '.$limit => ['png', ['limit' => $limit]];
        }
        yield 'one byte below full budget' => ['png', ['limit' => '18874723']];
        yield 'budget drops before inflate' => ['png', ['afterCopy' => PHP_INT_MAX, 'preventCopy' => false]];
        yield 'input grew beyond metadata' => ['png', ['size' => 67, 'preventCopy' => false]];
        yield 'read failed' => ['png', ['readFails' => true, 'preventCopy' => false]];
    }

    #[DataProvider('insufficientBudgets')]
    public function test_helper_rejects_before_the_protected_allocation(string $kind, array $options): void
    {
        $file = $this->input($kind);
        $before = $this->processState();
        $this->begin($file->getRealPath(), $options);
        try {
            $this->assertFalse(MediaVaultBitmap::accepts($file->getRealPath(), 'image/png'));
        } finally {
            BudgetProbe::$enabled = false;
            $this->observations[] = ['options' => $options, 'events' => BudgetProbe::$events];
        }
        $this->assertSame($before, $this->processState());
        $this->assertNotContains('decode', BudgetProbe::$events);
        $this->assertNotContains('inflate', BudgetProbe::$events);
        if ($options['preventCopy'] ?? true) {
            $this->assertNotContains('copy', BudgetProbe::$events);
        }
    }

    /** @return iterable<string, array{string}> */
    public static function sufficientBudgets(): iterable
    {
        foreach (['512M', '536870912', '+512M', '0x20000000', '0o4000000000', '0b100000000000000000000000000000', '512 M', '524288K', '1G', '-1', '18874724'] as $limit) {
            yield $limit => [$limit];
        }
    }

    #[DataProvider('sufficientBudgets')]
    public function test_helper_preserves_valid_limits_and_exact_fitting_budget(string $limit): void
    {
        $file = $this->input();
        $this->begin($file->getRealPath(), ['limit' => $limit, 'preventCopy' => false, 'preventDecode' => false]);
        try {
            $this->assertTrue(MediaVaultBitmap::accepts($file->getRealPath(), 'image/png'));
        } finally {
            BudgetProbe::$enabled = false;
            $this->observations[] = ['limit' => $limit, 'events' => BudgetProbe::$events];
        }
        $copy = array_search('copy', BudgetProbe::$events, true);
        $this->assertIsInt($copy);
        $this->assertContains('limit', array_slice(BudgetProbe::$events, 0, $copy));
        $this->assertContains('usage', array_slice(BudgetProbe::$events, 0, $copy));
        $this->assertContains('decode', BudgetProbe::$events);
    }

    private function prepareWorkflow(): void
    {
        config(['goldeneye.phase_iv_media_vault' => true, 'goldeneye.release_containment' => true]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            $database = $this->directory.'/qualification.sqlite';
            touch($database);
            config(['database.connections.sqlite.database' => $database]);
            DB::purge();
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->media = new ManagedCourseMedia($profile, $this->directory.'/private');
        $this->app->instance(ManagedCourseMedia::class, $this->media);
        $this->app->instance(CourseMutation::class, new CourseMutation($profile));
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin)->withoutVite();
        Cache::put(SiteSetting::IMAGE_SIZE_LIMIT_CACHE_KEY, 10240, 3600);
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->input(), $receipt, 'memory-preserved', 'vault');
        app(CourseMutation::class)->vault($receipt, 'memory-preserved', 'publish', ['asset' => $asset, 'name' => 'preserved.png']);
    }

    /** @return array<string, mixed> */
    private function state(): array
    {
        $state = [];
        foreach (['cms_media_assets', 'cms_asset_admissions', 'cms_content_documents', 'cms_document_admissions', 'cms_media_references', 'cms_document_holds', 'cms_mutations'] as $table) {
            $state[$table] = DB::table($table)->get()->map(static fn ($row): array => (array) $row)->all();
            usort($state[$table], static fn (array $a, array $b): int => strcmp(json_encode($a), json_encode($b)));
        }
        $state['files'] = [];
        foreach (File::allFiles($this->directory.'/private') as $file) {
            $state['files'][$file->getRelativePathname()] = hash_file('sha256', $file->getPathname());
        }
        ksort($state['files']);

        return $state;
    }

    /** @return iterable<string, array{string, string, array<string, mixed>}> */
    public static function rejectedUploads(): iterable
    {
        foreach (['native', 'http'] as $entry) {
            foreach (['witness' => ['limit' => '10M'], 'decoded' => ['limit' => '64M'], 'png' => ['limit' => 'invalid'], 'crc' => ['preventCopy' => false], 'truncated' => ['preventCopy' => false], 'bad later frame' => ['preventCopy' => false, 'preventDecode' => false], 'webp' => ['preventCopy' => false, 'missingCodec' => 'imagecreatefromwebp']] as $kind => $options) {
                yield $entry.' '.$kind => [$entry, $kind, $options];
            }
        }
    }

    #[DataProvider('rejectedUploads')]
    public function test_rejected_upload_preserves_all_authority_and_held_bytes(string $entry, string $kind, array $options): void
    {
        $this->prepareWorkflow();
        $file = $this->input($kind);
        $before = $this->state();
        $receipt = (string) Str::uuid();
        $settings = $this->processState();
        $this->begin($file->getRealPath(), $options);
        try {
            if ($entry === 'http') {
                $this->post(route('admin.media.store'), ['image' => $file, 'mutation_scope' => CourseMutation::VaultScope, 'mutation_id' => $receipt])->assertSessionHasErrors('image');
            } else {
                try {
                    $this->media->stage($file, $receipt, 'memory-rejected', 'vault');
                    $this->fail('Rejected input reached immutable staging.');
                } catch (CourseMutationRejected $error) {
                    $this->assertSame('image', $error->field);
                }
            }
        } finally {
            BudgetProbe::$enabled = false;
            $this->observations[] = ['entry' => $entry, 'kind' => $kind, 'options' => $options, 'events' => BudgetProbe::$events, 'before' => $before, 'after' => $this->state()];
        }
        $this->assertSame($before, $this->state());
        $this->assertDatabaseMissing('cms_mutations', ['id' => $receipt]);
        $this->assertSame($settings, $this->processState());
        if ($options['preventCopy'] ?? true) {
            $this->assertNotContains('copy', BudgetProbe::$events);
        }
    }

    /** @return iterable<string, array{string, string}> */
    public static function acceptedUploads(): iterable
    {
        foreach (['native', 'http'] as $entry) {
            foreach (['png', 'jpeg', 'gif', 'webp', 'animated', 'witness', 'ceiling'] as $kind) {
                yield $entry.' '.$kind => [$entry, $kind];
            }
        }
    }

    #[DataProvider('acceptedUploads')]
    public function test_sufficient_memory_preserves_complete_images_and_exact_original_bytes(string $entry, string $kind): void
    {
        $this->prepareWorkflow();
        $preserved = DB::table('cms_media_assets')->value('id');
        $file = $this->input($kind);
        $sha = hash_file('sha256', $file->getRealPath());
        $count = DB::table('cms_media_assets')->count();
        $receipt = (string) Str::uuid();
        $this->begin($file->getRealPath(), ['preventCopy' => false, 'preventDecode' => false]);
        try {
            if ($entry === 'http') {
                $this->post(route('admin.media.store'), ['image' => $file, 'mutation_scope' => CourseMutation::VaultScope, 'mutation_id' => $receipt])->assertSessionHasNoErrors();
            } else {
                $asset = $this->media->stage($file, $receipt, 'memory-accepted', 'vault');
                app(CourseMutation::class)->vault($receipt, 'memory-accepted', 'publish', ['asset' => $asset, 'name' => $file->getClientOriginalName()]);
            }
        } finally {
            BudgetProbe::$enabled = false;
            $this->observations[] = ['entry' => $entry, 'kind' => $kind, 'events' => BudgetProbe::$events];
        }
        $this->assertSame($count + 1, DB::table('cms_media_assets')->count());
        $asset = DB::table('cms_media_assets')->where('id', '<>', $preserved)->sole();
        $this->assertSame($sha, $asset->sha256);
        $this->assertSame($sha, hash_file('sha256', $this->directory.'/private/'.$asset->object_key));
        $this->assertSame(filesize($file->getRealPath()), (int) $asset->byte_size);
        $copy = array_search('copy', BudgetProbe::$events, true);
        $this->assertIsInt($copy);
        $this->assertContains('limit', array_slice(BudgetProbe::$events, 0, $copy));
        $this->assertContains('usage', array_slice(BudgetProbe::$events, 0, $copy));
    }
}
