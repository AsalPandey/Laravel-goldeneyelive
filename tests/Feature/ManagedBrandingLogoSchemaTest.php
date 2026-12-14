<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\BrandingFieldCatalogue;
use App\Support\CanonicalUrl;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ManagedBrandingLogoSchemaTest extends TestCase
{
    private string $database;

    private string $directory;

    private string $ignoreArgs;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ignoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'ge-logo-schema-');
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        config(['goldeneye.phase_iv_branding' => false, 'goldeneye.phase_iv_media_vault' => true, 'goldeneye.release_containment' => true]);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->directory = sys_get_temp_dir().'/ge-logo-schema-media-'.Str::uuid();
        $this->app->instance(CourseMutation::class, new CourseMutation($profile));
        $this->app->instance(ManagedCourseMedia::class, new ManagedCourseMedia($profile, $this->directory));
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin)->withoutVite();
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database) && is_file($this->database)) {
            unlink($this->database);
        }
        if (isset($this->directory)) {
            File::deleteDirectory($this->directory);
        }
        if (isset($this->ignoreArgs)) {
            ini_set('zend.exception_ignore_args', $this->ignoreArgs);
        }
        parent::tearDown();
    }

    /** @return array<string, array{string}> */
    public static function logoSurfaces(): array
    {
        return ['public page' => ['public'], 'course preview' => ['course'], 'blog preview' => ['blog']];
    }

    #[DataProvider('logoSurfaces')]
    public function test_selected_managed_logo_matches_visible_logo_and_streams_committed_bytes(string $surface): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('Managed image admission requires GD; qualified native runs provide it.');
        }

        $page = match ($surface) {
            'course' => route('admin.courses.preview', Course::factory()->create()),
            'blog' => route('admin.blog.preview', BlogPost::factory()->create()),
            default => '/',
        };
        config(['goldeneye.phase_iv_branding' => true, 'goldeneye.phase_iv_media_vault' => true]);
        $upload = UploadedFile::fake()->image('organization-logo.png', 12, 12);
        $png = file_get_contents($upload->getRealPath());
        $this->post(route('admin.media.store'), [
            'mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::VaultScope,
            'image' => $upload,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $asset = DB::table('cms_media_assets')->first();
        $this->assertNotNull($asset);
        $path = 'cms-managed/'.$asset->object_key;
        $this->post(route('admin.branding.update'), [
            'mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::BrandingScope,
            'branding_versions' => json_encode(['site_logo' => BrandingFieldCatalogue::version(null)], JSON_THROW_ON_ERROR),
            'site_logo_path' => $path,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('site_settings', ['key' => 'site_logo', 'value' => $path, 'image_asset_id' => $asset->id]);
        [$xpath, $organization] = $this->organization($this->get($page)->assertOk()->getContent());
        $visible = $xpath->query('//img[contains(concat(" ",normalize-space(@class)," ")," img-logo ")]')->item(0)?->getAttribute('src');
        $this->assertIsString($visible);
        if ($surface === 'public') {
            $this->assertSame($visible, $organization['logo']);
            $this->assertStringNotContainsString('preview=1', $organization['logo']);
        } else {
            $this->assertStringContainsString('preview=1', $visible);
            $this->assertStringContainsString('preview=1', $organization['logo']);
            $this->assertSame($png, $this->get($visible)->assertOk()->streamedContent());
        }
        $this->assertStringContainsString('/cms-media/', $organization['logo']);
        $this->assertStringContainsString($asset->id, $organization['logo']);
        $this->assertSame($png, $this->get($organization['logo'])->assertOk()->streamedContent());
        $this->assertSame($asset->sha256, hash('sha256', $png));
        if ($surface !== 'public') {
            auth()->logout();
            $this->get($organization['logo'])->assertNotFound();
        }
    }

    /** @return array<string, array{?string, string, bool}> */
    public static function legacyLogoCases(): array
    {
        return [
            'missing' => [null, '/site/img/logo.png', true],
            'legacy file' => ['site/img/about.jpg', '/site/img/about.jpg', true],
            'invalid old value' => ['site/img/does-not-exist.png', '/site/img/logo.png', true],
            'legacy mode' => ['site/img/about.jpg', '/site/img/about.jpg', false],
        ];
    }

    #[DataProvider('legacyLogoCases')]
    public function test_legacy_and_missing_logos_keep_existing_canonical_fallbacks(?string $logo, string $expected, bool $branding): void
    {
        if ($logo !== null) {
            SiteSetting::factory()->create(['key' => 'site_logo', 'value' => $logo, 'type' => 'image']);
        }
        config(['goldeneye.phase_iv_branding' => $branding]);
        [, $organization] = $this->organization($this->get('/')->assertOk()->getContent());
        $this->assertSame(CanonicalUrl::to($expected), $organization['logo']);
    }

    /** @return array{DOMXPath, array<string, mixed>} */
    private function organization(string $html): array
    {
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $dom->loadHTML($html);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new DOMXPath($dom);
        foreach ($xpath->query('//script[@type="application/ld+json"]') as $script) {
            $schema = json_decode($script->textContent, true, flags: JSON_THROW_ON_ERROR);
            foreach ($schema['@graph'] ?? [] as $node) {
                if (in_array('EducationalOrganization', (array) ($node['@type'] ?? []), true)) {
                    return [$xpath, $node];
                }
            }
        }

        $this->fail('The public response must include Organization structured data.');
    }
}
