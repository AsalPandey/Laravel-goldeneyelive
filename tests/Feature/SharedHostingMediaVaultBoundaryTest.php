<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseMutationRejected;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Cache\Events\ForgettingKey;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingMediaVaultBoundaryTest extends TestCase
{
    private string $database;

    private string $directory;

    private CourseMutation $writer;

    private ManagedCourseMedia $media;

    protected function setUp(): void
    {
        parent::setUp();
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'ge-vault-boundary-');
        config(['goldeneye.phase_iv_media_vault' => true, 'goldeneye.release_containment' => true]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge();
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->writer = new CourseMutation($profile);
        $this->directory = sys_get_temp_dir().'/ge-vault-boundary-'.Str::uuid();
        $this->media = new ManagedCourseMedia($profile, $this->directory);
        $this->app->instance(CourseMutation::class, $this->writer);
        $this->app->instance(ManagedCourseMedia::class, $this->media);
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin)->withoutVite();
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

    public function test_explicit_remove_wins_over_a_managed_path_in_the_existing_request_contract(): void
    {
        $asset = $this->publish();
        config(['goldeneye.phase_iv_testimonials' => true]);
        $this->post(route('admin.testimonials.store'), ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'testimonial/v1', 'student_name' => 'Removal precedence', 'content' => 'Verified feedback', 'rating' => 5, 'status' => 'active', 'photo_path' => $asset['path'], 'remove_photo' => 1])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('testimonials', ['student_name' => 'Removal precedence', 'photo' => null, 'photo_asset_id' => null]);
        $this->assertDatabaseCount('cms_document_holds', 1);
    }

    public function test_uncatalogued_whole_setting_is_rejected_even_with_every_native_owner_enabled(): void
    {
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices', 'branding'] as $module) {
            config(['goldeneye.phase_iv_'.$module => true]);
        }
        $course = Course::factory()->create(['photo' => 'site/img/about.jpg']);
        SiteSetting::create(['key' => 'unowned_whole_image', 'value' => 'site/img/about.jpg', 'type' => 'image']);
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image(), $receipt, 'boundary', 'vault');
        $before = DB::table('courses')->where('id', $course->id)->first();
        $setting = DB::table('site_settings')->where('key', 'unowned_whole_image')->first();
        $documents = DB::table('cms_content_documents')->count();
        $receipts = DB::table('cms_mutations')->count();
        try {
            $this->writer->vault($receipt, 'boundary', 'replace', ['asset' => $asset, 'name' => 'new.png', 'path' => 'site/img/about.jpg', 'expected' => $this->writer->vaultVersion('site/img/about.jpg')]);
            $this->fail('An uncatalogued setting must not silently become Branding-owned.');
        } catch (CourseMutationRejected) {
            $this->assertEquals($before, DB::table('courses')->where('id', $course->id)->first());
            $this->assertEquals($setting, DB::table('site_settings')->where('key', 'unowned_whole_image')->first());
            $this->assertDatabaseCount('cms_mutations', $receipts);
            $this->assertDatabaseCount('cms_content_documents', $documents);
        }
    }

    public static function corruptions(): iterable
    {
        yield 'missing bytes' => ['missing'];
        yield 'changed bytes' => ['bytes'];
        yield 'changed admitted metadata' => ['metadata'];
    }

    #[DataProvider('corruptions')]
    public function test_corrupt_or_missing_objects_fail_closed_for_selection_and_existing_preview(string $mode): void
    {
        $asset = $this->publish();
        $item = collect($this->getJson(route('admin.media.index'))->assertOk()->json('images'))->firstWhere('managed', true);
        $filename = $this->directory.'/'.DB::table('cms_media_assets')->value('object_key');
        if ($mode === 'missing') {
            unlink($filename);
        } elseif ($mode === 'bytes') {
            file_put_contents($filename, 'corrupt bytes');
        } else {
            DB::table('cms_media_assets')->update(['sha256' => str_repeat('0', 64)]);
        }
        $this->assertNull($this->media->vaultSelection($asset['path']));
        $this->get($item['url'])->assertNotFound();
        $this->assertDatabaseCount('cms_media_assets', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
    }

    public function test_h_only_scheduler_uses_the_existing_bounded_nonoverlapping_event(): void
    {
        $schedule = $this->app->make(Schedule::class);
        $events = array_values(array_filter($schedule->events(), static fn ($event): bool => str_contains($event->command ?? '', 'courses:recover')));
        $this->assertCount(1, $events);
        $this->assertStringContainsString('--limit=25', $events[0]->command);
        $this->assertTrue($events[0]->withoutOverlapping);
        $this->assertSame(10, $events[0]->expiresAt);
        $this->assertTrue($events[0]->filtersPass($this->app));
        config(['goldeneye.phase_iv_media_vault' => false]);
        $this->assertFalse($events[0]->filtersPass($this->app));
    }

    public function test_management_and_picker_have_distinct_ids_external_forms_and_escaped_file_names(): void
    {
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image(), $receipt, 'boundary', 'vault');
        $this->writer->vault($receipt, 'boundary', 'publish', ['asset' => $asset, 'name' => '<img onerror=alert(1)>.png']);
        $html = $this->get(route('admin.branding.index'))->assertOk()->assertSee('<img onerror=alert(1)>.png')->getContent();
        $this->assertStringNotContainsString('<img onerror=alert(1)>.png', $html);
        $this->assertSame(1, substr_count($html, 'id="vaultGrid"'));
        $this->assertSame(1, substr_count($html, 'id="mediaVaultGrid"'));
        $dom = new \DOMDocument;
        @$dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        foreach (['brandingAssetUploadForm', 'brandingVaultReplaceForm', 'brandingVaultRemoveForm', 'brandingPurgeForm'] as $id) {
            $forms = $xpath->query('//form[@id="'.$id.'"]');
            $this->assertCount(1, $forms);
            $this->assertSame(0, $xpath->query('ancestor::form', $forms->item(0))->length);
        }
        $this->getJson(route('admin.media.index', ['legacy' => 1]))->assertOk()->assertJsonMissing(['managed' => true]);
    }

    public function test_empty_private_library_does_not_offer_an_invalid_purge_submission(): void
    {
        $html = $this->get(route('admin.branding.index'))->assertOk()->getContent();
        $dom = new \DOMDocument;
        @$dom->loadHTML($html);
        $buttons = (new \DOMXPath($dom))->query('//button[@form="brandingPurgeForm"]');
        $this->assertCount(1, $buttons);
        $this->assertTrue($buttons->item(0)->hasAttribute('disabled'));
    }

    public function test_cache_failure_keeps_receipt_pending_until_h_only_recovery_acknowledges_it(): void
    {
        $asset = $this->publish();
        Cache::put('site_shared_data', ['stale' => true], 3600);
        Event::listen(ForgettingKey::class, static function (): never {
            throw new \RuntimeException('Owned cache acknowledgement fault');
        });
        $this->assertTrue(app(CourseCacheInvalidation::class)->flush('vault')['pending']);
        $this->assertSame(1, DB::table('cms_mutations')->where('scope', CourseMutation::VaultScope)->where('cache_pending', 1)->count());
        $this->assertDatabaseHas('cms_media_assets', ['id' => $asset['id'], 'state' => 'Ready']);
        Event::forget(ForgettingKey::class);
        $this->artisan('courses:recover', ['--limit' => 1])->assertSuccessful();
        $this->assertSame(0, DB::table('cms_mutations')->where('scope', CourseMutation::VaultScope)->where('cache_pending', 1)->count());
        $this->assertNull(Cache::get('site_shared_data'));
    }

    public function test_native_publish_rejects_explicit_null_name_before_admitting_a_document(): void
    {
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image(), $receipt, 'boundary', 'vault');
        try {
            $this->writer->vault($receipt, 'boundary', 'publish', ['asset' => $asset, 'name' => null]);
            $this->fail('A present null name must not bypass the finite command validation.');
        } catch (CourseMutationRejected) {
            $this->assertDatabaseCount('cms_content_documents', 0);
            $this->assertDatabaseCount('cms_document_admissions', 0);
            $this->assertDatabaseCount('cms_mutations', 0);
            $this->assertDatabaseHas('cms_media_assets', ['id' => $asset, 'state' => 'Ready']);
        }
    }

    /** @return array<string, mixed> */
    private function publish(): array
    {
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image(), $receipt, 'boundary', 'vault');

        return $this->writer->vault($receipt, 'boundary', 'publish', ['asset' => $asset, 'name' => 'vault.png']);
    }

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('vault.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII='));
    }
}
