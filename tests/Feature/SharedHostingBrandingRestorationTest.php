<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\BrandingFieldCatalogue;
use App\Support\BrandingPresentation;
use App\Support\CourseMutationRejected;
use App\Support\PublicAsset;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Cache\Events\ForgettingKey;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use LogicException;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Tests\TestCase;

final class SharedHostingBrandingRestorationTest extends TestCase
{
    private string $database;

    private string $directory;

    private string $ignoreArgs;

    private CourseMutation $mutation;

    private ManagedCourseMedia $media;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ignoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'ge-branding-');
        config(['goldeneye.phase_iv_branding' => false, 'goldeneye.release_containment' => true]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->directory = sys_get_temp_dir().'/ge-branding-media-'.Str::uuid();
        $this->mutation = new CourseMutation($profile);
        $this->media = new ManagedCourseMedia($profile, $this->directory);
        $this->app->instance(CourseMutation::class, $this->mutation);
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
        if (isset($this->ignoreArgs)) {
            ini_set('zend.exception_ignore_args', $this->ignoreArgs);
        }
        parent::tearDown();
    }

    /** @return array<string, mixed> */
    private function payload(array $values): array
    {
        $versions = [];
        foreach (BrandingFieldCatalogue::keys() as $key) {
            $versions[$key] = BrandingFieldCatalogue::version(SiteSetting::where('key', $key)->first()?->getAttributes());
        }

        return $values + ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::BrandingScope, 'branding_versions' => json_encode($versions, JSON_THROW_ON_ERROR)];
    }

    /** @return array<string, array{value: string, expected: string, asset?: ?string}> */
    private function changes(array $values): array
    {
        $changes = [];
        foreach ($values as $key => $value) {
            $changes[$key] = ['value' => $value, 'expected' => BrandingFieldCatalogue::version(SiteSetting::where('key', $key)->first()?->getAttributes())];
        }

        return $changes;
    }

    public function test_opt_in_partial_null_unicode_validation_and_other_module_containment(): void
    {
        SiteSetting::create(['key' => 'site_phone', 'value' => 'unchanged', 'type' => 'text']);
        SiteSetting::create(['key' => 'recaptcha_secret_key', 'value' => 'untouched', 'type' => 'text']);
        $payload = $this->payload(['hero_title' => 'नेपाली Golden Eye', 'site_address' => null]);
        $this->post(route('admin.branding.update'), $payload)->assertStatus(503);
        config(['goldeneye.phase_iv_branding' => true]);
        $this->post(route('admin.branding.update'), $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('नेपाली Golden Eye', SiteSetting::getValue('hero_title'));
        $this->assertSame('', SiteSetting::getValue('site_address'));
        $this->assertSame('unchanged', SiteSetting::getValue('site_phone'));
        $this->assertSame('untouched', SiteSetting::getValue('recaptcha_secret_key'));
        $this->assertDatabaseHas('cms_mutations', ['scope' => 'branding/v1', 'id' => $payload['mutation_id'], 'cache_pending' => 0]);
        $this->post(route('admin.branding.asset.store'), [])->assertStatus(503);
        $this->post(route('admin.notices.store'), [])->assertStatus(503);
        $this->post(route('admin.branding.update'), ['hero_title' => 'No identity'])->assertSessionHasErrors(['mutation_id', 'mutation_scope', 'branding_versions']);
        $this->post(route('admin.branding.update'), $this->payload(['site_email' => 'invalid', 'facebook_url' => 'javascript:alert(1)']))->assertSessionHasErrors(['site_email', 'facebook_url']);
        $this->get(route('admin.branding.index'))->assertOk()->assertSee('name="branding_versions"', false)->assertSee('branding/v1');
    }

    public function test_saved_legacy_favicon_remains_readable_with_branding_off(): void
    {
        SiteSetting::create(['key' => 'site_favicon', 'value' => 'site/img/logo.png', 'type' => 'image']);
        $this->get('/')->assertOk()->assertSee('rel="icon" href="'.asset('site/img/logo.png').'"', false)->assertSee('rel="apple-touch-icon"', false);
    }

    public function test_staff_authorization_and_escaped_public_output(): void
    {
        config(['goldeneye.phase_iv_branding' => true]);
        $this->post(route('admin.branding.update'), $this->payload(['hero_title' => '<script>alert("unsafe")</script>']))->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert("unsafe")</script>', false);
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->actingAs($staff)->post(route('admin.branding.update'), $this->payload(['site_name' => 'Changed']))->assertForbidden();
        $this->assertDatabaseCount('cms_mutations', 1);
    }

    public function test_exact_replay_changed_actor_payload_and_stale_batch_atomicity(): void
    {
        config(['goldeneye.phase_iv_branding' => true]);
        $receipt = (string) Str::uuid();
        $changes = $this->changes(['site_phone' => 'First']);
        $first = $this->mutation->saveBranding($receipt, 'actor', $changes);
        $this->assertSame($first, $this->mutation->saveBranding($receipt, 'actor', $changes));
        foreach (['actor', 'payload'] as $conflict) {
            try {
                $changed = $changes;
                if ($conflict === 'payload') {
                    $changed['site_phone']['value'] = 'Different';
                }
                $this->mutation->saveBranding($receipt, $conflict === 'actor' ? 'other' : 'actor', $changed);
                $this->fail('Changed commands must reject.');
            } catch (CourseMutationRejected $exception) {
                $this->assertSame('mutation_id', $exception->field);
            }
        }
        $stale = $this->changes(['hero_title' => 'Must roll back']);
        $stale['site_phone'] = $changes['site_phone'];
        try {
            $this->mutation->saveBranding((string) Str::uuid(), 'actor', $stale);
            $this->fail('The stale member must roll back the complete batch.');
        } catch (CourseMutationRejected $exception) {
            $this->assertSame('branding_versions', $exception->field);
        }
        $this->assertDatabaseMissing('site_settings', ['key' => 'hero_title']);
        $this->assertDatabaseCount('cms_content_documents', 1);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertSame('First', $this->mutation->replayCandidate($receipt, 'actor', 'branding')['settings']['site_phone']['value']);
    }

    public function test_real_late_sql_failure_rolls_back_complete_batch_and_receipt(): void
    {
        $changes = $this->changes(['hero_title' => 'Roll back', 'site_phone' => 'Late value']);
        DB::unprepared(DB::getDriverName() === 'sqlite'
            ? "CREATE TRIGGER branding_late_refusal BEFORE INSERT ON cms_content_documents WHEN (SELECT COUNT(*) FROM cms_content_documents)>0 BEGIN SELECT RAISE(ABORT,'branding late failure'); END"
            : "CREATE TRIGGER branding_late_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW BEGIN IF (SELECT COUNT(*) FROM cms_content_documents)>0 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='branding late failure'; END IF; END");
        try {
            $this->mutation->saveBranding((string) Str::uuid(), 'actor', $changes);
            $this->fail('A real late SQL exception must escape.');
        } catch (PDOException $exception) {
            $this->assertStringContainsString('branding late failure', $exception->getMessage());
        }
        $this->assertDatabaseCount('site_settings', 0);
        $this->assertDatabaseCount('cms_content_documents', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_instance_quiet_helper_bulk_and_base_paths_reject_only_managed_keys(): void
    {
        $setting = SiteSetting::create(['key' => 'hero_title', 'value' => 'Protected', 'type' => 'text']);
        config(['goldeneye.phase_iv_branding' => true]);
        SiteSetting::create(['key' => 'scratch_unmanaged', 'value' => 'Scratch', 'type' => 'text']);
        $writers = [
            fn () => $setting->fill(['value' => 'Bypass'])->saveQuietly(), fn () => $setting->saveOrFail(), fn () => $setting->deleteQuietly(),
            fn () => SiteSetting::where('key', 'hero_title')->update(['value' => 'Bypass']),
            fn () => SiteSetting::where('key', 'hero_title')->toBase()->update(['value' => 'Bypass']),
            fn () => SiteSetting::where('key', 'hero_title')->getQuery()->delete(),
            fn () => SiteSetting::upsert([['key' => 'hero_title', 'value' => 'Bypass']], ['key'], ['value']),
            fn () => SiteSetting::query()->toBase()->insert([['key' => 'hero_title', 'value' => 'Bypass']]),
            fn () => SiteSetting::where('key', 'hero_title')->incrementEach(['content_revision' => 1]),
            fn () => SiteSetting::where('key', 'scratch_unmanaged')->upsert([['id' => $setting->id, 'key' => 'scratch_other', 'value' => 'Bypass']], ['id'], ['key', 'value']),
            fn () => SiteSetting::where('key', 'scratch_unmanaged')->update(['key' => DB::raw("'hero_title'")]),
            fn () => SiteSetting::query()->toBase()->insert(['key' => DB::raw("'hero_title'"), 'value' => 'Bypass', 'type' => 'text']),
        ];
        foreach ($writers as $writer) {
            try {
                $writer();
                $this->fail('Managed writes must reject.');
            } catch (LogicException) {
                $this->assertDatabaseHas('site_settings', ['key' => 'hero_title', 'value' => 'Protected']);
                $this->assertSame(0, DB::transactionLevel());
            }
        }
        SiteSetting::create(['key' => 'recaptcha_secret_key', 'value' => 'first', 'type' => 'text']);
        SiteSetting::where('key', 'recaptcha_secret_key')->toBase()->update(['value' => 'second']);
        $this->assertDatabaseHas('site_settings', ['key' => 'recaptcha_secret_key', 'value' => 'second']);
        SiteSetting::where('key', 'recaptcha_secret_key')->orWhere('key', 'scratch_unmanaged')->update(['value' => 'unmanaged bulk']);
        $this->assertDatabaseHas('site_settings', ['key' => 'scratch_unmanaged', 'value' => 'unmanaged bulk']);
    }

    public function test_cache_failure_retains_pending_and_current_public_text_and_limit(): void
    {
        config(['goldeneye.phase_iv_branding' => true]);
        Cache::put('setting_hero_title', 'Old cached title', 3600);
        Cache::put(SiteSetting::IMAGE_SIZE_LIMIT_CACHE_KEY, 512, 3600);
        Cache::put('site_shared_data', ['settings' => ['hero_title' => 'Old cached title']], 3600);
        $receipt = (string) Str::uuid();
        $this->mutation->saveBranding($receipt, 'actor', $this->changes(['hero_title' => 'Current title', 'image_size_limit' => '4096']));
        Event::listen(ForgettingKey::class, static function (): never {
            throw new \RuntimeException('cache failure');
        });
        $this->assertTrue(app(CourseCacheInvalidation::class)->flush('branding')['pending']);
        $this->assertDatabaseHas('cms_mutations', ['id' => $receipt, 'cache_pending' => 1]);
        $this->assertSame('Current title', SiteSetting::getValue('hero_title'));
        $this->assertSame(4096, SiteSetting::getImageSizeLimit());
        $this->get('/')->assertOk()->assertSee('Current title')->assertDontSee('Old cached title');
        Event::forget(ForgettingKey::class);
        $this->assertFalse(app(CourseCacheInvalidation::class)->flush('branding')['pending']);
        $this->assertDatabaseHas('cms_mutations', ['id' => $receipt, 'cache_pending' => 0]);
        $this->artisan('courses:recover', ['--limit' => 1])->assertSuccessful();
    }

    public static function imageRemovalRules(): iterable
    {
        foreach (BrandingFieldCatalogue::IMAGE_KEYS as $key) {
            yield $key => [$key, in_array($key, BrandingFieldCatalogue::REMOVABLE_IMAGE_KEYS, true)];
        }
    }

    #[DataProvider('imageRemovalRules')]
    public function test_only_existing_removable_image_slots_can_be_cleared(string $key, bool $removable): void
    {
        SiteSetting::create(['key' => $key, 'value' => 'site/img/logo.png', 'type' => 'image']);
        config(['goldeneye.phase_iv_branding' => true]);
        $this->post(route('admin.branding.update'), $this->payload(['remove_'.$key => '1']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('site_settings', ['key' => $key, 'value' => $removable ? '' : 'site/img/logo.png']);
        if (! $removable) {
            try {
                $this->mutation->saveBranding((string) Str::uuid(), 'caller', $this->changes([$key => '']));
                $this->fail('The native capability must preserve the same non-removable image slots.');
            } catch (CourseMutationRejected $exception) {
                $this->assertSame($key, $exception->field);
            }
            $this->assertDatabaseHas('site_settings', ['key' => $key, 'value' => 'site/img/logo.png']);
        }
    }

    public function test_replacement_shared_references_and_old_valid_holds_protect_exact_bytes(): void
    {
        config(['goldeneye.phase_iv_branding' => true]);
        $old = $this->media->stage($this->image(), (string) Str::uuid(), 'actor', 'branding:about_image');
        $changes = $this->changes(['about_image' => '', 'popup_image' => '']);
        $changes['about_image']['asset'] = $old;
        $changes['popup_image']['asset'] = $old;
        $this->mutation->saveBranding((string) Str::uuid(), 'actor', $changes);
        $about = SiteSetting::where('key', 'about_image')->firstOrFail();
        $hold = $this->media->snapshot((int) $about->id, 'public', 'branding');
        $this->get(route('courses.managed-media', ['hold' => $hold['hold'], 'asset' => $hold['asset']]))->assertOk()->assertHeader('Content-Type', 'image/png');
        $oldPath = $this->media->heldFile($hold['hold'], $old);
        $hash = hash_file('sha256', $oldPath);
        $new = $this->media->stage($this->image('new'), (string) Str::uuid(), 'actor', 'branding:about_image');
        $changes = $this->changes(['about_image' => '']);
        $changes['about_image']['asset'] = $new;
        $this->mutation->saveBranding((string) Str::uuid(), 'actor', $changes);
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->assertSame(0, $this->media->collect()['deleted']);
        $this->mutation->saveBranding((string) Str::uuid(), 'actor', $this->changes(['popup_image' => '']));
        $this->assertSame(0, $this->media->collect()['deleted']);
        $this->assertSame($hash, hash_file('sha256', $oldPath));
        DB::table('cms_document_holds')->update(['expires_at' => '2000-01-01 00:00:00']);
        $this->assertSame(1, $this->media->collect()['deleted']);
        $this->assertFileDoesNotExist($oldPath);
        $this->assertDatabaseHas('cms_media_assets', ['id' => $new, 'state' => 'Ready']);
        $this->assertStringContainsString('/cms-media/', BrandingPresentation::url(SiteSetting::getValue('about_image')));
        $this->assertStringNotContainsString('/cms-media/', PublicAsset::url(SiteSetting::getValue('about_image')));
    }

    public function test_supported_webp_upload_and_legacy_svg_selection_preserve_previews(): void
    {
        config(['goldeneye.phase_iv_branding' => true]);
        $webp = base64_decode('UklGRiIAAABXRUJQVlA4IBYAAAAwAQCdASoBAAEADsD+JaQAA3AAAAAA');
        $this->post(route('admin.branding.update'), $this->payload(['site_logo' => UploadedFile::fake()->createWithContent('brand.webp', $webp)]))->assertSessionHasNoErrors();
        $logo = SiteSetting::getValue('site_logo');
        $this->assertStringEndsWith('.webp', $logo);
        $this->get(BrandingPresentation::url($logo))->assertOk()->assertHeader('Content-Type', 'image/webp');
        $svg = public_path('site/img/branding-selection-test.svg');
        file_put_contents($svg, '<svg xmlns="http://www.w3.org/2000/svg" width="2" height="2"></svg>');
        try {
            $this->post(route('admin.branding.update'), $this->payload(['site_favicon_path' => 'site/img/branding-selection-test.svg']))->assertSessionHasNoErrors();
            $this->get('/')->assertOk()->assertSee('rel="icon" href="'.asset('site/img/branding-selection-test.svg').'"', false);
            $this->get(route('admin.branding.index'))->assertOk()->assertSee('name="site_logo_path" id="input_site_logo" value=""', false)->assertSee('/cms-media/');
        } finally {
            unlink($svg);
        }
    }

    public function test_all_managed_branding_image_consumers_and_blog_default_metadata_have_held_authority(): void
    {
        $post = BlogPost::factory()->create(['status' => 'published', 'published_at' => now()->subMinute(), 'image' => null]);
        config(['goldeneye.phase_iv_branding' => true]);
        $asset = $this->media->stage($this->image(), (string) Str::uuid(), 'actor', 'branding:site_logo');
        $changes = $this->changes(array_fill_keys(BrandingFieldCatalogue::IMAGE_KEYS, ''));
        foreach ($changes as &$change) {
            $change['asset'] = $asset;
        }
        unset($change);
        $this->mutation->saveBranding((string) Str::uuid(), 'actor', $changes);
        foreach (['home', 'about', 'for-students', 'contact', 'courses-all', 'faq'] as $route) {
            $response = $this->get(route($route))->assertOk()->assertSee('/cms-media/');
            $this->assertMatchesRegularExpression('~property="og:image" content="[^"]*/cms-media/[0-9a-f-]+/'.$asset.'"~', $response->getContent());
        }
        $response = $this->get(route('blog-detail', $post->slug))->assertOk();
        $this->assertMatchesRegularExpression('~property="og:image" content="[^"]*/cms-media/[0-9a-f-]+/'.$asset.'"~', $response->getContent());
        $this->assertDatabaseCount('cms_media_assets', 1);
    }

    public function test_mixed_apply_stays_contained_and_dry_run_read_only(): void
    {
        config(['goldeneye.phase_iv_branding' => true]);
        foreach (['goldeneye:normalize-brand-copy', 'goldeneye:normalize-public-settings'] as $command) {
            try {
                $this->artisan($command)->run();
                $this->fail('Mixed apply must remain contained.');
            } catch (ServiceUnavailableHttpException $exception) {
                $this->assertSame(503, $exception->getStatusCode());
            }
            $this->artisan($command, ['--dry-run' => true])->assertSuccessful();
        }
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_committed_audience_visibility_and_sitemap_ignore_stale_cache(): void
    {
        config(['goldeneye.phase_iv_branding' => true]);
        $this->get(route('sitemap'))->assertOk()->assertSee('/for-students');
        $this->get(route('for-students'))->assertOk();
        $this->mutation->saveBranding((string) Str::uuid(), 'actor', $this->changes(['audience_students_status' => 'inactive']));
        $this->get(route('sitemap'))->assertOk()->assertDontSee('/for-students');
        $this->get(route('for-students'))->assertNotFound();
    }

    public function test_form_values_and_versions_share_one_coherent_read(): void
    {
        $row = SiteSetting::create(['key' => 'hero_title', 'value' => 'Displayed original', 'type' => 'text']);
        $version = BrandingFieldCatalogue::version($row->getAttributes());
        config(['goldeneye.phase_iv_branding' => true]);
        $armed = true;
        $writer = $this->mutation;
        $receipt = (string) Str::uuid();
        DB::listen(static function ($event) use (&$armed, $writer, $receipt, $version): void {
            if ($armed && str_contains(strtolower($event->sql), 'select * from') && str_contains($event->sql, 'site_settings')) {
                $armed = false;
                $writer->saveBranding($receipt, 'concurrent', ['hero_title' => ['value' => 'Concurrent committed title', 'expected' => $version]]);
            }
        });
        $response = $this->get(route('admin.branding.index'))->assertOk();
        $this->assertSame('Displayed original', $response->viewData('settings')['hero_title']);
        $this->assertSame($version, $response->viewData('brandingVersions')['hero_title']);
        $this->assertDatabaseHas('site_settings', ['key' => 'hero_title', 'value' => 'Concurrent committed title', 'content_revision' => 1]);
        $this->assertDatabaseHas('cms_mutations', ['scope' => 'branding/v1', 'id' => $receipt, 'actor' => 'concurrent']);
    }

    private function image(string $suffix = ''): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('branding.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=').$suffix);
    }
}
