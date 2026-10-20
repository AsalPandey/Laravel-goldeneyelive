<?php

namespace Tests\Feature;

use App\Models\Notice;
use App\Models\User;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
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

final class SharedHostingNoticeCorrectionTest extends TestCase
{
    private string $database;

    private string $mediaDirectory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->database = tempnam(sys_get_temp_dir(), 'ge-notice-correction-');
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices'] as $module) {
            config(['goldeneye.phase_iv_'.$module => false]);
        }
        config(['goldeneye.release_containment' => true]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->mediaDirectory = sys_get_temp_dir().'/ge-notice-correction-media-'.Str::uuid();
        $this->app->instance(CourseMutation::class, new CourseMutation($profile));
        $this->app->instance(ManagedCourseMedia::class, new ManagedCourseMedia($profile, $this->mediaDirectory));
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
        }
        if (isset($this->mediaDirectory) && str_starts_with($this->mediaDirectory, sys_get_temp_dir().'/ge-notice-correction-media-')) {
            File::deleteDirectory($this->mediaDirectory);
        }
        parent::tearDown();
    }

    /** @return iterable<string, array{string, bool}> */
    public static function imageStates(): iterable
    {
        foreach (['new without image', 'legacy null', 'removed image', 'legacy path', 'managed asset'] as $state) {
            foreach ([false, true] as $enabled) {
                yield $state.' feature '.($enabled ? 'on' : 'off') => [$state, $enabled];
            }
        }
    }

    /** @return array<string, mixed> */
    private function form(array $changes = []): array
    {
        return array_replace(['title' => 'Optional notice photograph', 'status' => 'inactive', 'display_type' => 'popup', 'mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'notice/v1'], $changes);
    }

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('notice.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII='));
    }

    /** @return array<string, string> */
    private function businessState(): array
    {
        $state = [];
        foreach (['notices', 'cms_mutations', 'cms_content_documents', 'cms_media_assets', 'cms_media_references'] as $table) {
            $state[$table] = DB::table($table)->orderBy($table === 'cms_media_references' ? 'document_id' : 'id')->get()->toJson();
        }

        return $state;
    }

    #[DataProvider('imageStates')]
    public function test_editor_accepts_optional_and_managed_images_without_business_writes(string $state, bool $enabled): void
    {
        if (str_starts_with($state, 'legacy')) {
            $notice = Notice::factory()->create(['image' => $state === 'legacy path' ? 'site/img/carousel-1.png' : null]);
        } else {
            config(['goldeneye.phase_iv_notices' => true]);
            $payload = $this->form();
            if ($state !== 'new without image') {
                $payload['image'] = $this->image();
            }
            $this->post(route('admin.notices.store'), $payload)->assertSessionHasNoErrors()->assertRedirect();
            $notice = Notice::query()->sole();
            if ($state === 'removed image') {
                $this->put(route('admin.notices.update', $notice), $this->form(['remove_image' => true]))->assertSessionHasNoErrors()->assertRedirect();
            }
        }
        config(['goldeneye.phase_iv_notices' => $enabled]);
        $before = $this->businessState();
        $html = $this->get(route('admin.notices.edit', $notice))->assertOk()->getContent();
        $this->assertSame($before, $this->businessState());
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $this->assertTrue($document->loadHTML($html));
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new DOMXPath($document);
        $inputs = $xpath->query('//input[@name="image_path"]');
        $this->assertCount(1, $inputs);
        $this->assertSame($state === 'legacy path' ? 'site/img/carousel-1.png' : '', $inputs->item(0)->getAttribute('value'));
        $preview = $xpath->query('//img[@id="preview"]')->item(0)->getAttribute('src');
        if ($state === 'managed asset' && $enabled) {
            $this->assertStringContainsString('/cms-media/', $preview);
        } else {
            $this->assertSame(asset('site/img/carousel-1.png'), $preview);
        }
        $this->assertStringNotContainsString('cms-managed/', $inputs->item(0)->getAttribute('value'));
    }

    public function test_library_input_keeps_old_input_escaped(): void
    {
        $notice = Notice::factory()->create(['image' => null]);
        $value = '"><script>alert(1)</script>';
        $this->withSession(['_old_input' => ['image_path' => $value]])
            ->get(route('admin.notices.edit', $notice))->assertOk()
            ->assertSee(e($value), false)->assertDontSee($value, false);
    }
}
