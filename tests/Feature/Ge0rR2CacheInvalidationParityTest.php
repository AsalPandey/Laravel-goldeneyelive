<?php

namespace Tests\Feature;

use App\Console\Commands\NormalizeBrandCopy;
use App\Console\Commands\NormalizePublicSettings;
use App\Console\Commands\PublishGoldenEyeContentBaseline;
use App\Http\Controllers\Admin\BrandingController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\SEOController;
use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\CanonicalUrl;
use App\Support\CmsPublicContent;
use App\Support\GoldenEyeContentBaseline;
use App\Support\PublicSiteCache;
use Database\Seeders\RoleSeeder;
use Illuminate\Cache\Events\ForgettingKey;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Mockery;
use ReflectionClass;
use ReflectionMethod;
use Tests\TestCase;

class Ge0rR2CacheInvalidationParityTest extends TestCase
{
    use RefreshDatabase;

    /** @var list<string> */
    private array $forgotten = [];

    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array', 'app.url' => 'https://canonical.example.test/base']);
        Event::listen(ForgettingKey::class, function (ForgettingKey $event): void {
            $this->forgotten[] = $event->key;
        });
    }

    public function test_generic_cms_keeps_all_legacy_keys_order_and_unique_extra_keys(): void
    {
        $controller = new class extends Controller
        {
            public function invalidate(): void
            {
                $this->clearSiteCache(['homepage_data', 'service_pillars', 'service_pillars']);
            }
        };
        $controller->invalidate();
        $this->assertSame([...$this->cmsKeys(), 'service_pillars'], $this->forgotten);
    }

    public function test_blog_compatibility_api_keeps_its_narrow_ordered_subset(): void
    {
        PublicSiteCache::clearBlogCaches();
        $this->assertSame(['homepage_data', 'homepage_data_v2', 'sitemap_xml', $this->sitemapKey()], $this->forgotten);
    }

    public function test_branding_keeps_granular_settings_effective_limit_and_duplicate_global_forgets(): void
    {
        $this->signInAdmin();
        Cache::put(SiteSetting::IMAGE_SIZE_LIMIT_CACHE_KEY, 2048);
        $this->forgotten = [];
        $this->post(route('admin.branding.update'), ['hero_title' => 'R2 parity title'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $keys = array_merge(BrandingController::TEXT_KEYS, CmsPublicContent::textKeys(), BrandingController::IMAGE_KEYS);
        $this->assertSame(['site_settings', ...$this->settingKeys($keys), SiteSetting::IMAGE_SIZE_LIMIT_CACHE_KEY, ...$this->cmsKeys()], $this->forgotten);
        $this->assertDatabaseHas('site_settings', ['key' => 'hero_title', 'value' => 'R2 parity title']);
    }

    public function test_seo_keeps_the_same_granular_and_global_forget_operations(): void
    {
        $this->signInAdmin();
        $this->forgotten = [];
        $this->post(route('admin.seo.update'), ['meta_title' => 'R2 SEO parity'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame(['site_settings', ...$this->settingKeys(SEOController::SEO_KEYS), ...$this->cmsKeys()], $this->forgotten);
        $this->assertDatabaseHas('site_settings', ['key' => 'meta_title', 'value' => 'R2 SEO parity']);
    }

    public function test_media_upload_invalidates_only_used_assets(): void
    {
        Cache::put(SiteSetting::IMAGE_SIZE_LIMIT_CACHE_KEY, 2048);
        $controller = Mockery::mock(MediaController::class)->makePartial()->shouldAllowMockingProtectedMethods();
        $controller->shouldReceive('uploadAsset')->once()->andReturn('site/img/r2-owned-test.jpg');
        $file = UploadedFile::fake()->createWithContent('r2.jpg', file_get_contents(public_path('site/img/cat-1.jpg')));
        $request = Request::create('/admin/media', 'POST', [], [], ['image' => $file]);
        $this->forgotten = [];
        $this->assertSame(302, $controller->store($request)->status());
        $this->assertSame(['site_used_assets'], $this->forgotten);
    }

    public function test_command_invalidation_keeps_distinct_subsets_and_granular_duplicate_rules(): void
    {
        $brandKeys = (new ReflectionClass(NormalizeBrandCopy::class))->getConstant('SiteSettingKeys');
        (new ReflectionMethod(NormalizeBrandCopy::class, 'clearAffectedCaches'))->invoke(app(NormalizeBrandCopy::class));
        $this->assertSame([...$this->settingKeys($brandKeys), 'homepage_data', 'homepage_data_v2', 'site_settings', 'site_shared_data', 'site_active_notice', 'service_pillars', 'sitemap_xml'], $this->forgotten);
        $this->forgotten = [];
        (new ReflectionMethod(NormalizePublicSettings::class, 'clearAffectedCaches'))->invoke(app(NormalizePublicSettings::class), ['hero_title', 'hero_title', 'site_phone']);
        $this->assertSame(['setting_hero_title', 'setting_site_phone', 'homepage_data', 'homepage_data_v2', 'site_active_notice', 'site_settings', 'site_shared_data', 'service_pillars'], $this->forgotten);
        $this->forgotten = [];
        (new ReflectionMethod(PublishGoldenEyeContentBaseline::class, 'clearAffectedCaches'))->invoke(app(PublishGoldenEyeContentBaseline::class));
        $this->assertSame([...$this->settingKeys(array_keys(GoldenEyeContentBaseline::siteSettings())), 'homepage_data', 'homepage_data_v2', 'site_settings', 'site_shared_data', 'service_pillars', 'sitemap_xml'], $this->forgotten);
    }

    private function signInAdmin(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
    }

    /** @return list<string> */
    private function cmsKeys(): array
    {
        return ['homepage_data', 'homepage_data_v2', 'homepage_categories', 'category_counts', 'site_active_notice', 'site_footer_faqs', 'site_faqs', 'about_teachers', 'site_used_assets', 'site_settings', 'site_active_categories', 'sitemap_xml', $this->sitemapKey(), 'site_shared_data'];
    }

    private function sitemapKey(): string
    {
        return 'sitemap_xml_'.hash('xxh128', CanonicalUrl::baseUrl());
    }

    /**
     * @param  list<string>  $keys
     * @return list<string>
     */
    private function settingKeys(array $keys): array
    {
        return array_map(fn (string $key): string => 'setting_'.$key, $keys);
    }
}
