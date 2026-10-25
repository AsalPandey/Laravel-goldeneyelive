<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseMutationRejected;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingMediaVaultCorrectionTest extends TestCase
{
    private string $database;

    private string $directory;

    private ManagedCourseMedia $media;

    /** @var list<string> */
    private array $incoming = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->database = tempnam(sys_get_temp_dir(), 'ge-vault-correction-');
        config(['goldeneye.phase_iv_media_vault' => true, 'goldeneye.release_containment' => true]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge();
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->directory = sys_get_temp_dir().'/ge-vault-correction-'.Str::uuid();
        $this->media = new ManagedCourseMedia($profile, $this->directory);
        $this->app->instance(ManagedCourseMedia::class, $this->media);
        $this->app->instance(CourseMutation::class, new CourseMutation($profile));
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin)->withoutVite();
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
        }
        if (isset($this->directory)) {
            File::deleteDirectory($this->directory);
        }
        foreach ($this->incoming as $path) {
            unlink($path);
        }
        parent::tearDown();
    }

    private static function bitmap(string $format, int $size = 2): string
    {
        $image = imagecreatetruecolor($size, $size);
        imagefill($image, 0, 0, imagecolorallocate($image, 40, 100, 180));
        ob_start();
        match ($format) {
            'png' => imagepng($image),
            'gif' => imagegif($image),
            'jpg' => imagejpeg($image),
            'webp' => imagewebp($image),
        };

        return ob_get_clean();
    }

    /** @return iterable<string, array{string, string}> */
    public static function invalidBitmaps(): iterable
    {
        $original = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=');
        yield 'independent PNG exact 33 bytes' => ['png', substr($original, 0, 33)];
        yield 'independent GIF exact 13 bytes' => ['gif', "GIF89a\x01\x00\x01\x00\x80\x00\x00"];
        yield 'original positive PNG invalid IDAT CRC' => ['png', $original];
        foreach (['png', 'gif', 'jpg', 'webp'] as $format) {
            $bytes = self::bitmap($format);
            yield $format.' truncated payload' => [$format, substr($bytes, 0, intdiv(strlen($bytes), 2))];
            yield $format.' missing ending' => [$format, substr($bytes, 0, -2)];
        }
        $png = self::bitmap('png');
        yield 'PNG missing IEND' => ['png', substr($png, 0, -12)];
        yield 'PNG corrupt pixel stream with valid CRC' => ['png', self::pngChunk('IHDR', substr($png, 16, 13), true).self::pngChunk('IDAT', 'not compressed pixels').self::pngChunk('IEND', '')];
        $gif = self::bitmap('gif');
        $frame = 13 + 3 * (1 << ((ord($gif[10]) & 7) + 1));
        yield 'GIF valid first frame truncated second frame' => ['gif', substr($gif, 0, -1).substr($gif, $frame, -3).';'];
        yield 'GIF frame with no compressed pixels' => ['gif', substr($gif, 0, $frame + 10)."\x02\x00;"];
        $jpeg = self::bitmap('jpg');
        $scan = strpos($jpeg, "\xff\xda");
        yield 'JPEG missing scan data with EOI present' => ['jpg', substr($jpeg, 0, $scan + 14)."\xff\xd9"];
        $webp = self::bitmap('webp');
        $truncated = substr($webp, 0, -8);
        yield 'WebP shortened RIFF still claims complete chunk' => ['webp', 'RIFF'.pack('V', strlen($truncated) - 8).substr($truncated, 8)];
        yield 'decoded pixel bomb before allocation' => ['png', self::pngChunk('IHDR', pack('NNCCCCC', 100000, 100000, 8, 2, 0, 0, 0), true).self::pngChunk('IDAT', gzcompress("\0\0\0\0")).self::pngChunk('IEND', '')];
        yield 'APNG complete default invalid later frame' => ['png', self::animatedPng(true)];
        yield 'WebP animation complete first invalid later frame' => ['webp', self::animatedWebp(true)];
    }

    private static function pngChunk(string $type, string $data, bool $signature = false): string
    {
        return ($signature ? "\x89PNG\r\n\x1a\n" : '').pack('N', strlen($data)).$type.$data.hash('crc32b', $type.$data, true);
    }

    private static function animatedPng(bool $corrupt): string
    {
        $pixels = gzcompress("\0\x28\x64\xb4");
        $control = pack('NNNNNnnCC', 0, 1, 1, 0, 0, 1, 10, 0, 0);

        return self::pngChunk('IHDR', pack('NNCCCCC', 1, 1, 8, 2, 0, 0, 0), true)
            .self::pngChunk('acTL', pack('NN', 2, 0)).self::pngChunk('fcTL', $control)
            .self::pngChunk('IDAT', $pixels).self::pngChunk('fcTL', pack('N', 1).substr($control, 4))
            .self::pngChunk('fdAT', pack('N', 2).($corrupt ? 'broken pixels' : $pixels)).self::pngChunk('IEND', '');
    }

    private static function riffChunk(string $type, string $data): string
    {
        return $type.pack('V', strlen($data)).$data.(strlen($data) % 2 ? "\0" : '');
    }

    private static function animatedWebp(bool $corrupt): string
    {
        $frame = substr(self::bitmap('webp'), 12);
        $header = str_repeat("\0", 6)."\x01\0\0\x01\0\0\x0a\0\0\0";
        $body = 'WEBP'.self::riffChunk('VP8X', "\x02\0\0\0\x01\0\0\x01\0\0")
            .self::riffChunk('ANIM', str_repeat("\0", 6))
            .self::riffChunk('ANMF', $header.$frame)
            .self::riffChunk('ANMF', $header.($corrupt ? self::riffChunk('VP8 ', 'bad pixels') : $frame));

        return 'RIFF'.pack('V', strlen($body)).$body;
    }

    #[DataProvider('invalidBitmaps')]
    public function test_invalid_content_rejects_before_staging_and_preserves_existing_authority(string $extension, string $bytes): void
    {
        $this->post(route('admin.media.store'), $this->payload(self::bitmap('png'), 'preserved.png'))->assertSessionHasNoErrors();
        $before = $this->authority();
        $files = $this->files();
        $this->post(route('admin.media.store'), $this->payload($bytes, 'valid-name.'.$extension))->assertSessionHasErrors('image');
        $this->assertSame($before, $this->authority());
        $this->assertSame($files, $this->files());
    }

    #[DataProvider('invalidBitmaps')]
    public function test_direct_vault_stage_cannot_bypass_complete_content_validation(string $extension, string $bytes): void
    {
        $before = $this->authority();
        try {
            $this->media->stage(UploadedFile::fake()->createWithContent('valid-name.'.$extension, $bytes), (string) Str::uuid(), 'correction', 'vault');
            $this->fail('Invalid bitmap content reached private staging.');
        } catch (CourseMutationRejected $error) {
            $this->assertSame('image', $error->field);
        }
        $this->assertSame($before, $this->authority());
        $this->assertDirectoryDoesNotExist($this->directory);
    }

    /** @return iterable<string, array{string, int}> */
    public static function completeImages(): iterable
    {
        foreach (['png', 'gif', 'jpg', 'webp'] as $format) {
            yield $format => [$format, 2];
        }
        yield 'valid one pixel PNG' => ['png', 1];
    }

    #[DataProvider('completeImages')]
    public function test_valid_complete_image_upload_selection_and_authenticated_preview(string $format, int $size): void
    {
        $bytes = self::bitmap($format, $size);
        $this->post(route('admin.media.store'), $this->payload($bytes, 'complete.'.$format))->assertSessionHasNoErrors();
        $asset = DB::table('cms_media_assets')->sole();
        $item = collect($this->getJson(route('admin.media.index'))->assertOk()->json('images'))->firstWhere('managed', true);
        $this->assertSame($asset->id, $this->media->vaultSelection($item['path']));
        $this->assertDatabaseHas('cms_document_holds', ['kind' => 'VaultPin', 'expires_at' => null]);
        $this->assertDatabaseCount('cms_asset_admissions', 1);
        $this->assertDatabaseCount('cms_document_admissions', 1);
        $this->assertDatabaseCount('cms_media_references', 1);
        $preview = $this->get($item['url'])->assertOk()->assertHeader('Content-Type', $format === 'jpg' ? 'image/jpeg' : 'image/'.$format);
        $this->assertSame($bytes, $preview->streamedContent());
        $this->getJson(route('admin.media.index', ['legacy' => 1]))->assertOk()->assertJsonMissing(['path' => $item['path']]);
    }

    public function test_valid_animated_gif_checks_all_frames_and_preserves_original_bytes(): void
    {
        $gif = self::bitmap('gif');
        $frame = 13 + 3 * (1 << ((ord($gif[10]) & 7) + 1));
        $bytes = substr($gif, 0, -1).substr($gif, $frame);
        $this->post(route('admin.media.store'), $this->payload($bytes, 'two-frames.gif'))->assertSessionHasNoErrors();
        $this->assertSame($bytes, file_get_contents($this->directory.'/'.DB::table('cms_media_assets')->value('object_key')));
    }

    public function test_valid_animated_png_and_webp_check_each_frame_without_rewriting_bytes(): void
    {
        foreach (['png' => self::animatedPng(false), 'webp' => self::animatedWebp(false)] as $format => $bytes) {
            $this->post(route('admin.media.store'), $this->payload($bytes, 'two-frames.'.$format))->assertSessionHasNoErrors();
            $asset = DB::table('cms_media_assets')->where('sha256', hash('sha256', $bytes))->sole();
            $this->assertSame($bytes, file_get_contents($this->directory.'/'.$asset->object_key));
        }
    }

    public function test_mime_extension_canonicalization_and_legacy_selection_remain_available(): void
    {
        $this->post(route('admin.media.store'), $this->payload(self::bitmap('png'), 'allowed-disagreement.jpg'))->assertSessionHasNoErrors();
        $asset = DB::table('cms_media_assets')->sole();
        $this->assertSame('image/png', $asset->mime_type);
        $this->assertStringEndsWith('.png', $asset->object_key);
        $legacy = collect($this->getJson(route('admin.media.index', ['legacy' => 1]))->assertOk()->json('images'))->firstWhere('path', 'site/img/about.jpg');
        $this->assertTrue($legacy['can_embed']);
        $course = Course::factory()->create(['photo' => 'site/img/about.jpg']);
        config(['goldeneye.phase_iv_courses' => true]);
        app(CourseMutation::class)->save((string) Str::uuid(), 'correction', $course->id, ['photo' => 'site/img/about.jpg'], null);
        $this->assertSame('site/img/about.jpg', DB::table('courses')->where('id', $course->id)->value('photo'));
    }

    /** @return array<string, mixed> */
    private function payload(string $bytes, string $name): array
    {
        $path = tempnam(sys_get_temp_dir(), 'ge-vault-incoming-');
        file_put_contents($path, $bytes);
        $this->incoming[] = $path;

        return ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::VaultScope, 'image' => new UploadedFile($path, $name, null, UPLOAD_ERR_OK, true)];
    }

    /** @return array<string, mixed> */
    private function authority(): array
    {
        $state = [];
        foreach (['cms_media_assets', 'cms_asset_admissions', 'cms_content_documents', 'cms_document_admissions', 'cms_media_references', 'cms_document_holds', 'cms_mutations'] as $table) {
            $state[$table] = DB::table($table)->get()->map(static fn ($row): array => (array) $row)->all();
        }

        return $state;
    }

    /** @return array<string, string> */
    private function files(): array
    {
        $files = [];
        foreach (glob($this->directory.'/*') ?: [] as $path) {
            $files[basename($path)] = hash_file('sha256', $path);
        }

        return $files;
    }
}
