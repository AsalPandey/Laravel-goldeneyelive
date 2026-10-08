<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\BrandingController;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\File as SymfonyFile;
use Tests\TestCase;

class Ge0r2UploadIntegrityTest extends TestCase
{
    use DatabaseMigrations;

    private User $admin;

    private string $fixtureRoot;

    private array $temporaryUploads = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
        $this->fixtureRoot = storage_path('framework/testing/ge0r2-uploads-'.uniqid());
        File::makeDirectory($this->fixtureRoot.'/site/img/testimonials', 0755, true);
        $this->app->usePublicPath($this->fixtureRoot);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->fixtureRoot);
        File::delete($this->temporaryUploads);
        parent::tearDown();
    }

    public static function brandingUploadPairs(): array
    {
        $pairs = [];
        foreach (array_slice(BrandingController::IMAGE_KEYS, 1) as $field) {
            $pairs[$field] = ['about_image', $field];
        }

        return $pairs;
    }

    #[DataProvider('brandingUploadPairs')]
    public function test_later_branding_upload_failure_compensates_every_earlier_upload(string $firstField, string $failingField): void
    {
        $oldPath = $this->oldAsset();
        SiteSetting::factory()->create(['key' => $firstField, 'value' => $oldPath, 'type' => 'image']);
        SiteSetting::factory()->create(['key' => $failingField, 'value' => $oldPath, 'type' => 'image']);
        SiteSetting::factory()->create(['key' => 'hero_title', 'value' => 'Original title']);
        $before = $this->files();
        $beforeSettings = SiteSetting::orderBy('id')->get()->toArray();
        $image = $this->image('failure.png');
        $failingUpload = new class($image->getPathname(), 'failure.png', 'image/png', null, true) extends UploadedFile
        {
            public function move(string $directory, ?string $name = null): SymfonyFile
            {
                throw new FileException('Injected later Branding upload failure');
            }
        };
        $this->actingAs($this->admin)->post(route('admin.branding.update'), [
            $firstField => $this->image('first.png'), $failingField => $failingUpload,
            'hero_title' => 'Unsaved title',
        ])->assertSessionHasErrors($failingField);
        $this->assertSame($beforeSettings, SiteSetting::orderBy('id')->get()->toArray());
        $this->assertSame($before, $this->files(), 'Failed operation leaked a new Branding upload.');
        $this->assertSame('original image', File::get(public_path($oldPath)));
    }

    public function test_branding_database_failure_cleans_multiple_uploads_and_preserves_old_settings(): void
    {
        $oldPath = $this->oldAsset();
        foreach (['about_image', 'hero_image'] as $key) {
            SiteSetting::factory()->create(['key' => $key, 'value' => $oldPath, 'type' => 'image']);
        }
        $before = $this->files();
        $beforeSettings = SiteSetting::orderBy('id')->get()->toArray();
        DB::unprepared("CREATE TRIGGER fail_settings BEFORE UPDATE ON site_settings BEGIN SELECT RAISE(ABORT, 'Injected Branding database failure'); END");
        $this->actingAs($this->admin)->post(route('admin.branding.update'), [
            'about_image' => $this->image('about.png'),
            'hero_image' => $this->image('hero.png'), 'hero_title' => 'Unsaved title',
        ])->assertStatus(500);
        $this->assertSame($beforeSettings, SiteSetting::orderBy('id')->get()->toArray());
        $this->assertSame($before, $this->files());
        $this->assertSame('original image', File::get(public_path($oldPath)));
    }

    public function test_failed_testimonial_insert_removes_new_photo_without_creating_record(): void
    {
        $before = $this->files();
        DB::unprepared("CREATE TRIGGER fail_testimonial BEFORE INSERT ON testimonials BEGIN SELECT RAISE(ABORT, 'Injected testimonial insert failure'); END");
        $this->actingAs($this->admin)->post(route('admin.testimonials.store'), $this->reviewPayload())->assertStatus(500);
        $this->assertDatabaseCount('testimonials', 0);
        $this->assertSame($before, $this->files(), 'Failed insert leaked the uploaded photo.');
    }

    public function test_failed_testimonial_update_preserves_old_record_and_photo_and_removes_new_photo(): void
    {
        $oldPath = $this->oldAsset();
        $testimonial = Testimonial::factory()->create(['photo' => $oldPath]);
        $before = $this->files();
        $beforeRecord = $testimonial->fresh()->toArray();
        DB::unprepared("CREATE TRIGGER fail_testimonial BEFORE UPDATE ON testimonials BEGIN SELECT RAISE(ABORT, 'Injected testimonial update failure'); END");
        $this->actingAs($this->admin)->put(route('admin.testimonials.update', $testimonial), $this->reviewPayload())->assertStatus(500);
        $this->assertSame($beforeRecord, $testimonial->fresh()->toArray());
        $this->assertSame($before, $this->files(), 'Failed update leaked the replacement photo.');
        $this->assertSame('original image', File::get(public_path($oldPath)));
    }

    public function test_successful_testimonial_replacement_persists_new_photo_before_deleting_old(): void
    {
        $oldPath = $this->oldAsset();
        $testimonial = Testimonial::factory()->create(['photo' => $oldPath]);
        $this->actingAs($this->admin)->put(route('admin.testimonials.update', $testimonial), $this->reviewPayload())
            ->assertRedirect(route('admin.testimonials.index'));
        $this->assertFileExists(public_path($testimonial->fresh()->photo));
        $this->assertFileDoesNotExist(public_path($oldPath));
        $this->assertCount(1, $this->files());
    }

    public function test_successful_branding_multi_upload_persists_files_and_releases_old_asset(): void
    {
        $oldPath = $this->oldAsset();
        foreach (['about_image', 'hero_image'] as $key) {
            SiteSetting::factory()->create(['key' => $key, 'value' => $oldPath, 'type' => 'image']);
        }
        $this->actingAs($this->admin)->post(route('admin.branding.update'), [
            'about_image' => $this->image('about.png'), 'hero_image' => $this->image('hero.png'),
        ])->assertRedirect()->assertSessionHasNoErrors();
        foreach (['about_image', 'hero_image'] as $key) {
            $this->assertFileExists(public_path(SiteSetting::where('key', $key)->value('value')));
        }
        $this->assertFileDoesNotExist(public_path($oldPath));
        $this->assertCount(2, $this->files());
    }

    private function image(string $name): UploadedFile
    {
        $path = dirname($this->fixtureRoot).'/upload-'.bin2hex(random_bytes(12)).'.png';
        $this->temporaryUploads[] = $path;
        File::put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true));

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    private function oldAsset(): string
    {
        $path = 'site/img/1700000000_OLDab.png';
        File::put(public_path($path), 'original image');

        return $path;
    }

    private function files(): array
    {
        $files = array_map(fn (\SplFileInfo $file): string => $file->getPathname(), File::allFiles($this->fixtureRoot));
        sort($files);

        return $files;
    }

    private function reviewPayload(): array
    {
        return [
            'student_name' => 'Integrity Student', 'course_id' => null,
            'content' => 'Integrity testimonial', 'rating' => 5, 'status' => 'active',
            'photo' => $this->image('testimonial.png'),
        ];
    }
}
