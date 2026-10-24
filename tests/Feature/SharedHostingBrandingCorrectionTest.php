<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\BrandingFieldCatalogue;
use App\Support\BrandingPresentation;
use App\Support\SharedHostingConnectionProfile;
use App\Support\SocialImage;
use Illuminate\Cache\Events\ForgettingKey;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingBrandingCorrectionTest extends TestCase
{
    private string $database;

    private string $directory;

    private CourseMutation $writer;

    private ManagedCourseMedia $media;

    protected function setUp(): void
    {
        parent::setUp();
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'ge-branding-correction-');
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
        $this->directory = sys_get_temp_dir().'/ge-branding-correction-'.Str::uuid();
        $this->writer = new CourseMutation($profile);
        $this->media = new ManagedCourseMedia($profile, $this->directory);
        $this->app->instance(CourseMutation::class, $this->writer);
        $this->app->instance(ManagedCourseMedia::class, $this->media);
        $this->withoutVite();
        config(['goldeneye.phase_iv_branding' => true]);
    }

    protected function tearDown(): void
    {
        Event::forget(ForgettingKey::class);
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
        }
        if (isset($this->directory)) {
            File::deleteDirectory($this->directory);
        }
        parent::tearDown();
    }

    /** @return array<string, array{value: string, expected: string, asset?: string}> */
    private function changes(array $values): array
    {
        $changes = [];
        foreach ($values as $key => $value) {
            $row = DB::table('site_settings')->where('key', $key)->first();
            $changes[$key] = ['value' => $value, 'expected' => BrandingFieldCatalogue::version($row === null ? null : (array) $row)];
        }

        return $changes;
    }

    private function save(array $values): void
    {
        $this->writer->saveBranding((string) Str::uuid(), 'correction', $this->changes($values));
    }

    public static function renderStages(): iterable
    {
        foreach (['about', 'home'] as $page) {
            foreach (['cold', 'warm', 'pending'] as $cache) {
                yield $page.'-'.$cache => [$page, $cache];
            }
        }
    }

    #[DataProvider('renderStages')]
    public function test_response_keeps_atomic_identity_across_nested_views_and_scalar_helpers(string $page, string $cache): void
    {
        $this->save(['site_name' => 'IDENTITY-BEFORE', 'site_name_suffix' => 'ACADEMY-BEFORE', 'hero_title' => 'HERO-BEFORE']);
        if ($cache !== 'cold') {
            $this->get(route($page))->assertOk();
            Cache::put('site_shared_data', ['settings' => ['site_name' => 'STALE-CACHED-IDENTITY']], 3600);
        }
        if ($cache === 'pending') {
            Event::listen(ForgettingKey::class, static function (): never {
                throw new \RuntimeException('controlled cache invalidation failure');
            });
        }
        $armed = true;
        $scalar = [];
        $nested = [];
        View::composer('site.layout.app', function () use (&$armed, &$scalar): void {
            if ($armed) {
                $armed = false;
                $this->save(['site_name' => 'IDENTITY-AFTER', 'site_name_suffix' => 'ACADEMY-AFTER', 'hero_title' => 'HERO-AFTER']);
                $scalar = [SiteSetting::getValue('site_name'), SiteSetting::getValue('site_name_suffix')];
            }
        });
        View::composer(['site.layout.header', 'site.layout.navbar', 'site.layout.footer'], static function ($view) use (&$nested): void {
            $nested[$view->name()] = $view->getData()['settings']['site_name'] ?? null;
        });
        $html = $this->get(route($page))->assertOk()->getContent();
        $this->assertFalse($armed);
        $this->assertSame(['IDENTITY-BEFORE', 'ACADEMY-BEFORE'], $scalar);
        $this->assertGreaterThanOrEqual(2, count($nested));
        foreach ($nested as $name) {
            $this->assertSame('IDENTITY-BEFORE', $name);
        }
        $this->assertStringContainsString('property="og:site_name" content="IDENTITY-BEFORE ACADEMY-BEFORE"', $html);
        $this->assertStringNotContainsString('IDENTITY-AFTER', $html);
        $this->assertStringNotContainsString('STALE-CACHED-IDENTITY', $html);
        $this->assertStringContainsString($page === 'home' ? 'HERO-BEFORE' : 'About Golden Eye Academy - IDENTITY-BEFORE ACADEMY-BEFORE', $html);
        $this->assertSame('IDENTITY-AFTER', SiteSetting::getValue('site_name'));
        $this->get(route($page))->assertOk()->assertSee('IDENTITY-AFTER')->assertDontSee('IDENTITY-BEFORE');
        if ($cache === 'pending') {
            $this->assertTrue(app(CourseCacheInvalidation::class)->flush('branding')['pending']);
        }
    }

    public function test_images_and_social_metadata_keep_response_hold_after_replacement(): void
    {
        $old = $this->asset('old');
        $new = $this->asset('new');
        $this->saveImage($old, 'IMAGE-BEFORE');
        $armed = true;
        $observed = [];
        View::composer('site.layout.app', function () use (&$armed, &$observed, $new): void {
            if ($armed) {
                $armed = false;
                $this->saveImage($new, 'IMAGE-AFTER');
                $path = SiteSetting::getValue('hero_image');
                $observed = [BrandingPresentation::url($path), SocialImage::resolve($path)];
            }
        });
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertFalse($armed);
        $this->assertStringContainsString('/'.$old, $observed[0]);
        $this->assertStringContainsString('/'.$old, $observed[1]['url']);
        $this->assertSame('image/png', $observed[1]['type']);
        $this->assertSame([1, 1], [$observed[1]['width'], $observed[1]['height']]);
        $this->assertMatchesRegularExpression('~property="og:image" content="[^"]*/'.$old.'"~', $html);
        $this->assertStringNotContainsString('/'.$new, $html);
        $this->get($observed[0])->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get('/')->assertOk()->assertSee('/'.$new, false)->assertSee('IMAGE-AFTER');
    }

    public function test_capture_reconciles_writer_between_joined_values_and_first_image_hold(): void
    {
        $old = $this->asset('capture-old');
        $new = $this->asset('capture-new');
        $this->saveImage($old, 'CAPTURE-BEFORE');
        $armed = true;
        DB::listen(function ($event) use (&$armed, $new): void {
            if ($armed && str_contains($event->sql, 'cms_document_admissions') && str_contains($event->sql, 'site_settings')) {
                $armed = false;
                $this->saveImage($new, 'CAPTURE-AFTER');
            }
        });
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertFalse($armed);
        $before = str_contains($html, 'CAPTURE-BEFORE');
        $this->assertStringContainsString('/'.($before ? $old : $new), $html);
        $this->assertStringNotContainsString('/'.($before ? $new : $old), $html);
        $this->assertMatchesRegularExpression('~property="og:image" content="[^"]*/'.($before ? $old : $new).'"~', $html);
        $this->get('/')->assertOk()->assertSee('CAPTURE-AFTER')->assertSee('/'.$new, false);
    }

    public function test_render_exception_does_not_leave_projection_in_followup_request(): void
    {
        $this->save(['site_name' => 'EXCEPTION-BEFORE']);
        $armed = true;
        View::composer('site.layout.app', static function () use (&$armed): void {
            if ($armed) {
                $armed = false;
                throw new \RuntimeException('controlled render failure');
            }
        });
        $this->withoutExceptionHandling();
        try {
            $this->get('/');
            $this->fail('Controlled view failure must escape.');
        } catch (\Throwable $exception) {
            $this->assertStringContainsString('controlled render failure', $exception->getMessage());
        }
        $this->save(['site_name' => 'EXCEPTION-AFTER']);
        $this->assertSame('EXCEPTION-AFTER', SiteSetting::getValue('site_name'));
        $this->get('/')->assertOk()->assertSee('EXCEPTION-AFTER')->assertDontSee('EXCEPTION-BEFORE');
    }

    public function test_branding_off_preserves_legacy_cache_and_uncatalogued_write_behavior(): void
    {
        config(['goldeneye.phase_iv_branding' => false]);
        SiteSetting::create(['key' => 'site_name', 'value' => 'LEGACY-BEFORE', 'type' => 'text']);
        $this->get('/')->assertOk()->assertSee('LEGACY-BEFORE');
        SiteSetting::where('key', 'site_name')->update(['value' => 'LEGACY-AFTER']);
        $this->get('/')->assertOk()->assertSee('LEGACY-BEFORE');
        config(['goldeneye.phase_iv_branding' => true]);
        SiteSetting::create(['key' => 'scratch_unowned', 'value' => 'first', 'type' => 'text']);
        SiteSetting::where('key', 'scratch_unowned')->toBase()->update(['value' => 'second']);
        $this->assertDatabaseHas('site_settings', ['key' => 'scratch_unowned', 'value' => 'second']);
        $this->get('/')->assertOk()->assertSee('LEGACY-AFTER');
    }

    public static function schedules(): iterable
    {
        yield 'branding-only' => [['branding'], true];
        yield 'courses-only' => [['courses'], true];
        yield 'notices-only' => [['notices'], true];
        yield 'all-off' => [[], false];
        yield 'multiple' => [['branding', 'blog', 'notices'], true];
    }

    #[DataProvider('schedules')]
    public function test_actual_bounded_scheduler_event_admits_exact_module_flags(array $enabled, bool $admitted): void
    {
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices', 'branding'] as $module) {
            config(['goldeneye.phase_iv_'.$module => in_array($module, $enabled, true)]);
        }
        $events = array_values(array_filter(app(Schedule::class)->events(), static fn ($event): bool => str_contains($event->command ?? '', 'courses:recover')));
        $this->assertCount(1, $events);
        $this->assertStringContainsString('courses:recover --limit=25', $events[0]->command);
        $this->assertSame('* * * * *', $events[0]->expression);
        $this->assertTrue($events[0]->withoutOverlapping);
        $this->assertSame(10, $events[0]->expiresAt);
        $this->assertSame($admitted, $events[0]->filtersPass($this->app));
        $this->assertTrue(config('goldeneye.release_containment'));
        foreach (array_diff(['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices', 'branding'], $enabled) as $module) {
            $this->assertFalse(config('goldeneye.phase_iv_'.$module));
        }
    }

    public function test_branding_only_admitted_recovery_flushes_pending_and_retires_document_media(): void
    {
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices'] as $module) {
            config(['goldeneye.phase_iv_'.$module => false]);
        }
        $old = $this->asset('retire-old');
        $new = $this->asset('retire-new');
        $this->saveImage($old, 'RETIRE-BEFORE');
        $this->saveImage($new, 'RETIRE-AFTER');
        DB::table('cms_media_assets')->where('id', $old)->update(['collect_after' => '2000-01-01 00:00:00']);
        Cache::put('site_shared_data', ['settings' => ['site_name' => 'stale']], 3600);
        $event = collect(app(Schedule::class)->events())->first(static fn ($event): bool => str_contains($event->command ?? '', 'courses:recover'));
        $this->assertTrue($event->filtersPass($this->app));
        $this->artisan('courses:recover', ['--limit' => 25])->assertSuccessful();
        $this->assertSame(0, DB::table('cms_mutations')->where('scope', 'branding/v1')->where('cache_pending', 1)->count());
        $this->assertDatabaseHas('cms_media_assets', ['id' => $old, 'state' => 'Deleted']);
        $this->assertDatabaseHas('cms_media_assets', ['id' => $new, 'state' => 'Ready']);
        $this->assertNull(Cache::get('site_shared_data'));
        $this->assertSame('RETIRE-AFTER', SiteSetting::getValue('site_name'));
        $this->assertSame(2, DB::table('cms_content_documents')->where('state', 'Retired')->count());
    }

    private function asset(string $suffix): string
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=');

        return $this->media->stage(UploadedFile::fake()->createWithContent('correction.png', $png.$suffix), (string) Str::uuid(), 'correction', 'branding:hero_image');
    }

    private function saveImage(string $asset, string $name): void
    {
        $changes = $this->changes(['hero_image' => '', 'site_name' => $name]);
        $changes['hero_image']['asset'] = $asset;
        $this->writer->saveBranding((string) Str::uuid(), 'correction', $changes);
    }
}
