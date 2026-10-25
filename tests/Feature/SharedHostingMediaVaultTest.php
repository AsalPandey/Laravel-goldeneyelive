<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\BrandingFieldCatalogue;
use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingMediaVaultTest extends TestCase
{
    private string $database;

    private string $directory;

    private CourseMutation $writer;

    private ManagedCourseMedia $media;

    private SharedHostingConnectionProfile $profile;

    protected function setUp(): void
    {
        parent::setUp();
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'ge-vault-db-');
        config(['goldeneye.phase_iv_media_vault' => true, 'goldeneye.release_containment' => true]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge();
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $this->profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->writer = new CourseMutation($this->profile);
        $this->directory = sys_get_temp_dir().'/ge-vault-'.Str::uuid();
        $this->media = new ManagedCourseMedia($this->profile, $this->directory);
        $this->app->instance(CourseMutation::class, $this->writer);
        $this->app->instance(ManagedCourseMedia::class, $this->media);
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
        parent::tearDown();
    }

    public function test_h_only_upload_is_private_pinned_listed_and_authenticated(): void
    {
        $receipt = (string) Str::uuid();
        $before = count(File::allFiles(public_path('site/img')));
        $this->post(route('admin.media.store'), $this->uploadPayload(receipt: $receipt))->assertSessionHasNoErrors()->assertRedirect();
        $this->assertCount($before, File::allFiles(public_path('site/img')));
        $this->assertDatabaseHas('cms_mutations', ['scope' => 'media-vault/v1', 'id' => $receipt]);
        $this->assertDatabaseHas('cms_document_holds', ['kind' => 'VaultPin', 'expires_at' => null]);
        $item = collect($this->getJson(route('admin.media.index'))->assertOk()->json('images'))->firstWhere('managed', true);
        $this->assertNotNull($item);
        $this->assertStringStartsWith('cms-managed/', $item['path']);
        $this->assertStringNotContainsString($this->directory, json_encode($item));
        $this->assertFalse($item['can_embed']);
        $preview = $this->get($item['url'])->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertSame($this->image()->getContent(), $preview->streamedContent());
        $this->get(str_replace('preview=1', 'preview=0', $item['url']))->assertNotFound();
        $this->post(route('admin.branding.update'), [])->assertStatus(503);
    }

    public function test_default_off_keeps_all_mutations_contained(): void
    {
        config(['goldeneye.phase_iv_media_vault' => false]);
        $this->post(route('admin.media.store'), ['image' => $this->image()])->assertStatus(503);
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices', 'branding'] as $module) {
            $this->assertFalse(config('goldeneye.phase_iv_'.$module));
        }
        $this->assertTrue(config('goldeneye.release_containment'));
    }

    public function test_staff_upload_does_not_grant_destructive_privileges(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->actingAs($staff)->post(route('admin.media.store'), $this->uploadPayload())->assertSessionHasNoErrors()->assertRedirect();
        $this->post(route('admin.branding.asset.store'), $this->uploadPayload())->assertForbidden();
        $this->delete(route('admin.branding.asset.destroy'), [])->assertForbidden();
        $this->post(route('admin.branding.asset.purge'), [])->assertForbidden();
        $this->assertDatabaseCount('cms_media_assets', 1);
    }

    public static function invalidUploads(): iterable
    {
        yield 'svg' => ['bad.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'];
        yield 'php' => ['bad.png', '<?php echo "unsafe";'];
        yield 'wrong extension' => ['bad.php', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=')];
        yield 'truncated' => ['bad.png', "\x89PNG\r\n\x1a\n"];
    }

    #[DataProvider('invalidUploads')]
    public function test_invalid_upload_does_not_stage_or_admit(string $name, string $bytes): void
    {
        $this->post(route('admin.media.store'), $this->uploadPayload(UploadedFile::fake()->createWithContent($name, $bytes)))->assertSessionHasErrors('image');
        $this->assertDatabaseCount('cms_media_assets', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertFalse(is_dir($this->directory));
    }

    public function test_configured_size_limit_is_applied_before_staging(): void
    {
        $this->post(route('admin.media.store'), $this->uploadPayload($this->image(str_repeat('x', 3 * 1024 * 1024))))->assertRedirect()->assertSessionHas('alert.config');
        $this->assertStringContainsString('File Too Large', (string) session('alert.config'));
        $this->assertStringContainsString('Maximum allowed size is '.SiteSetting::getImageSizeLimit().'KB', (string) session('alert.config'));
        $this->assertFalse(is_dir($this->directory));
        $this->assertDatabaseCount('cms_media_assets', 0);
    }

    public function test_upload_replay_and_conflicting_bytes(): void
    {
        $payload = $this->uploadPayload();
        $this->post(route('admin.media.store'), $payload)->assertSessionHasNoErrors();
        $this->post(route('admin.media.store'), $this->uploadPayload($this->image(), $payload['mutation_id']))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('cms_media_assets', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
        $this->post(route('admin.media.store'), $this->uploadPayload($this->image('different'), $payload['mutation_id']))->assertSessionHasErrors();
        $this->assertDatabaseCount('cms_content_documents', 1);
    }

    public function test_webp_and_legacy_rich_text_lanes_are_preserved(): void
    {
        $webp = UploadedFile::fake()->createWithContent('vault.webp', base64_decode('UklGRiIAAABXRUJQVlA4IBYAAAAwAQCdASoBAAEADsD+JaQAA3AAAAAA'));
        $this->post(route('admin.media.store'), $this->uploadPayload($webp))->assertSessionHasNoErrors()->assertRedirect();
        $item = collect($this->getJson(route('admin.media.index'))->assertOk()->json('images'))->firstWhere('managed', true);
        $this->get($item['url'])->assertOk()->assertHeader('Content-Type', 'image/webp');
        $legacy = $this->getJson(route('admin.media.index', ['legacy' => 1]))->assertOk()->json('images');
        $this->assertNotEmpty($legacy);
        $this->assertFalse(collect($legacy)->contains('managed', true));
    }

    public function test_shared_native_reference_and_hold_survive_library_removal(): void
    {
        $upload = $this->publish();
        config(['goldeneye.phase_iv_branding' => true]);
        $this->writer->saveBranding((string) Str::uuid(), 'test', ['hero_image' => ['value' => '', 'expected' => BrandingFieldCatalogue::version(null), 'asset' => $upload['id']]]);
        $snapshot = $this->media->snapshot((int) DB::table('site_settings')->value('id'), 'public', 'branding');
        $path = $this->directory.'/'.DB::table('cms_media_assets')->value('object_key');
        $hash = hash_file('sha256', $path);
        $this->writer->vault((string) Str::uuid(), 'test', 'remove', ['path' => $upload['path'], 'expected' => $this->writer->vaultVersion($upload['path'])]);
        DB::table('cms_media_assets')->update(['collect_after' => gmdate('Y-m-d H:i:s', time() - 10)]);
        $this->assertSame(0, $this->media->collect(1)['deleted']);
        $this->assertSame($hash, hash_file('sha256', $path));
        $this->assertNotNull($this->media->heldFile($snapshot['hold'], $upload['id']));
    }

    public function test_primary_reuse_uses_existing_owner_and_unlisted_assets_cannot_attach(): void
    {
        $upload = $this->publish();
        config(['goldeneye.phase_iv_branding' => true]);
        $this->post(route('admin.branding.update'), ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'branding/v1', 'branding_versions' => json_encode(['hero_image' => BrandingFieldCatalogue::version(null)]), 'hero_image_path' => $upload['path']])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('site_settings', ['key' => 'hero_image', 'image_asset_id' => $upload['id']]);
        $this->writer->vault((string) Str::uuid(), 'test', 'remove', ['path' => $upload['path'], 'expected' => $this->writer->vaultVersion($upload['path'])]);
        $before = $this->state();
        try {
            $this->writer->saveBranding((string) Str::uuid(), 'test', ['site_logo' => ['value' => '', 'expected' => BrandingFieldCatalogue::version(null), 'asset' => $upload['id']]]);
            $this->fail('Unlisted assets must not acquire new references.');
        } catch (CourseMutationRejected) {
            $this->assertSame($before, $this->state());
        }
    }

    public function test_clean_negative_collects_after_grace_with_limit_one(): void
    {
        $upload = $this->publish();
        $filename = $this->directory.'/'.DB::table('cms_media_assets')->value('object_key');
        $this->writer->vault((string) Str::uuid(), 'test', 'remove', ['path' => $upload['path'], 'expected' => $this->writer->vaultVersion($upload['path'])]);
        $this->assertSame(0, $this->media->collect(1)['deleted']);
        $this->assertFileExists($filename);
        DB::table('cms_media_assets')->update(['collect_after' => gmdate('Y-m-d H:i:s', time() - 1)]);
        $this->assertSame(1, $this->media->collect(1)['deleted']);
        $this->assertFileDoesNotExist($filename);
        $this->assertDatabaseHas('cms_media_assets', ['id' => $upload['id'], 'state' => 'Deleted']);
    }

    public function test_replacement_is_atomic_stale_safe_and_replay_does_not_rewind(): void
    {
        $old = $this->publish();
        config(['goldeneye.phase_iv_branding' => true]);
        $this->writer->saveBranding((string) Str::uuid(), 'test', ['hero_image' => ['value' => '', 'expected' => BrandingFieldCatalogue::version(null), 'asset' => $old['id']]]);
        $snapshot = $this->media->snapshot((int) DB::table('site_settings')->value('id'), 'public', 'branding');
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image('replacement'), $receipt, 'test', 'vault');
        $input = ['asset' => $asset, 'name' => 'replacement.png', 'path' => $old['path'], 'expected' => $this->writer->vaultVersion($old['path'])];
        $result = $this->writer->vault($receipt, 'test', 'replace', $input);
        $this->assertDatabaseHas('site_settings', ['image_asset_id' => $asset, 'content_revision' => 2]);
        $this->assertSame($result, $this->writer->vault($receipt, 'test', 'replace', $input));
        $this->assertNotNull($this->media->heldFile($snapshot['hold'], $old['id']));
        $before = $this->state();
        try {
            $this->writer->vault((string) Str::uuid(), 'test', 'replace', $input);
            $this->fail('Stale replacement must reject.');
        } catch (CourseMutationRejected) {
            $this->assertSame($before, $this->state());
        }
    }

    public function test_disabled_or_uncatalogued_participants_reject_the_whole_replacement(): void
    {
        $course = Course::factory()->create(['photo' => 'site/img/about.jpg']);
        SiteSetting::create(['key' => 'uncatalogued_image', 'value' => 'site/img/about.jpg', 'type' => 'image']);
        $this->assertTrue(method_exists($this->writer, 'vault'));
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image(), $receipt, 'test', 'vault');
        $before = $this->state();
        try {
            $this->writer->vault($receipt, 'test', 'replace', ['asset' => $asset, 'name' => 'replacement.png', 'path' => 'site/img/about.jpg', 'expected' => $this->writer->vaultVersion('site/img/about.jpg')]);
            $this->fail('Unsupported participants must reject.');
        } catch (CourseMutationRejected) {
            $this->assertSame($before, $this->state());
            $this->assertDatabaseHas('courses', ['id' => $course->id, 'photo' => 'site/img/about.jpg']);
        }
    }

    public function test_caller_rollback_retains_stage_bytes_and_parent_authority(): void
    {
        $this->assertTrue(method_exists($this->writer, 'vault'));
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image(), $receipt, 'test', 'vault');
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
        $caller = CourseCallerContext::enroll($connection, $this->profile);
        $caller->begin();
        try {
            $caller->vault($this->writer, $receipt, 'test', 'publish', ['asset' => $asset, 'name' => 'caller.png']);
            $this->assertTrue($connection->inTransaction());
            $caller->rollBack();
        } finally {
            $caller->disposeConnection($connection);
            $caller->releaseAfterDisposition();
        }
        $this->assertDatabaseCount('cms_document_holds', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertFileExists($this->directory.'/'.DB::table('cms_media_assets')->value('object_key'));
    }

    public function test_h_only_recovery_and_reachable_vault_actions(): void
    {
        $this->publish();
        $this->get(route('admin.branding.index'))->assertOk()->assertSee('Media Library')->assertSee('Remove from library')->assertSee('Replace')->assertSee('media-vault/v1');
        $this->artisan('courses:recover', ['--limit' => 1])->assertSuccessful();
        $this->assertTrue(config('goldeneye.release_containment'));
    }

    /** @return array<string, mixed> */
    private function publish(): array
    {
        $this->assertTrue(method_exists($this->writer, 'vault'));
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image(), $receipt, 'test', 'vault');

        return $this->writer->vault($receipt, 'test', 'publish', ['asset' => $asset, 'name' => 'vault.png']);
    }

    /** @return array<string, mixed> */
    private function uploadPayload(?UploadedFile $file = null, ?string $receipt = null): array
    {
        return ['image' => $file ?? $this->image(), 'mutation_id' => $receipt ?? (string) Str::uuid(), 'mutation_scope' => 'media-vault/v1'];
    }

    private function image(string $suffix = ''): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('vault.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII=').$suffix);
    }

    /** @return array<string, mixed> */
    private function state(): array
    {
        return json_decode(json_encode(['settings' => DB::table('site_settings')->orderBy('id')->get()->all(), 'courses' => DB::table('courses')->orderBy('id')->get()->all(), 'documents' => DB::table('cms_content_documents')->orderBy('id')->get()->all(), 'receipts' => DB::table('cms_mutations')->orderBy('scope')->orderBy('id')->get()->all(), 'references' => DB::table('cms_media_references')->orderBy('document_id')->get()->all()], JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR);
    }
}
