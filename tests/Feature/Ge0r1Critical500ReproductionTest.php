<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class Ge0r1Critical500ReproductionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private CourseCategory $category;

    /** @var array<int, string> */
    private array $existingCourseImages = [];

    /** @var array<int, string> */
    private array $temporaryUploads = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->existingCourseImages = glob(public_path('site/img/courses/*.*')) ?: [];

        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');

        $this->category = CourseCategory::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
            'description' => 'Web development courses.',
            'status' => 'active',
            'order_priority' => 1,
        ]);
    }

    protected function tearDown(): void
    {
        $currentCourseImages = glob(public_path('site/img/courses/*.*')) ?: [];
        foreach ($currentCourseImages as $file) {
            if (! in_array($file, $this->existingCourseImages, true)) {
                @unlink($file);
            }
        }
        foreach ($this->temporaryUploads as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }

        parent::tearDown();
    }

    private function fakeImage(string $name, int $bytes = 100): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true);
        if ($bytes > strlen($content)) {
            $content .= str_repeat("\0", $bytes - strlen($content));
        }

        $path = tempnam(sys_get_temp_dir(), 'ge0r1_upload_');
        file_put_contents($path, $content);
        $this->temporaryUploads[] = $path;

        return new UploadedFile($path, $name, 'image/png', UPLOAD_ERR_OK, true);
    }

    private function validCoursePayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laravel Mastery',
            'slug' => 'laravel-mastery',
            'category_id' => $this->category->id,
            'price' => 'Rs. 15,000',
            'duration' => '2.5 Months',
            'instructor' => 'Senior Architect',
            'capacity' => '12 Students',
            'description' => 'Comprehensive Laravel framework training.',
            'course_outline' => 'MVC architecture, Eloquent, Testing, Security.',
            'status' => 'active',
            'rating_star' => 5,
            'rating_count' => 10,
        ], $overrides);
    }

    // --- GE-01 TESTS ---

    public function test_ge01_admin_clears_upload_limit_resets_to_documented_default(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.branding.update'), [
            'image_size_limit' => '',
        ]);
        $response->assertSessionHasNoErrors();

        $this->assertSame('2048', SiteSetting::where('key', 'image_size_limit')->value('value'));
        $this->assertSame(2048, SiteSetting::getImageSizeLimit());
        $this->assertSame('2048', SiteSetting::getValue('image_size_limit'));

        $courseResponse = $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->validCoursePayload([
            'photo' => $this->fakeImage('course.png'),
        ]));

        $courseResponse->assertSessionHasNoErrors();
        $courseResponse->assertRedirect(route('admin.courses.index'));
        $this->assertDatabaseHas('courses', ['slug' => 'laravel-mastery']);
        $this->assertFileExists(public_path(Course::where('slug', 'laravel-mastery')->value('photo')));
    }

    public function test_ge01_admin_updates_valid_integer_upload_limit(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.branding.update'), [
            'image_size_limit' => '4096',
        ]);
        $response->assertSessionHasNoErrors();

        $this->assertSame('4096', SiteSetting::where('key', 'image_size_limit')->value('value'));
        $this->assertSame(4096, SiteSetting::getImageSizeLimit());
    }

    public function test_ge01_form_validation_rejects_invalid_upload_limits(): void
    {
        $testCases = [
            '0' => '0',
            'negative' => '-512',
            'nonnumeric' => 'not-a-number',
            'excessively_large' => '50000',
        ];

        foreach ($testCases as $label => $invalidValue) {
            $response = $this->actingAs($this->admin)->post(route('admin.branding.update'), [
                'image_size_limit' => $invalidValue,
            ]);
            $response->assertSessionHasErrors(['image_size_limit']);
        }
    }

    public function test_ge01_runtime_resilience_against_poisoned_or_absent_setting(): void
    {
        // 1. Absent setting
        SiteSetting::where('key', 'image_size_limit')->delete();
        Cache::forget('setting_image_size_limit');

        $this->assertSame(2048, SiteSetting::getImageSizeLimit());
        $this->assertSame(2048, SiteSetting::getValue('image_size_limit', 2048));

        // 2. Corrupt non-numeric in database
        SiteSetting::updateOrCreate(['key' => 'image_size_limit'], ['value' => 'corrupt-string', 'type' => 'text']);
        Cache::forget('setting_image_size_limit');

        $this->assertSame(2048, SiteSetting::getImageSizeLimit());
        $this->assertSame(2048, SiteSetting::getValue('image_size_limit', 2048));

        // 3. Poisoned cache
        Cache::put('setting_image_size_limit', 'corrupt-cache', 3600);
        $this->assertSame(2048, SiteSetting::getImageSizeLimit());

        // 4. CheckImageSize does not throw TypeError even with corrupted setting
        $courseResponse = $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->validCoursePayload([
            'slug' => 'resilience-test-course',
            'photo' => $this->fakeImage('resilience.png'),
        ]));

        $courseResponse->assertSessionHasNoErrors();
        $courseResponse->assertRedirect(route('admin.courses.index'));
        $this->assertFileExists(public_path(Course::where('slug', 'resilience-test-course')->value('photo')));
    }

    // --- GE-02 TESTS ---

    public function test_ge02_upload_errors_handled_gracefully_without_500(): void
    {
        $errorCodes = [
            UPLOAD_ERR_INI_SIZE,
            UPLOAD_ERR_FORM_SIZE,
            UPLOAD_ERR_PARTIAL,
            UPLOAD_ERR_NO_TMP_DIR,
            UPLOAD_ERR_CANT_WRITE,
            UPLOAD_ERR_EXTENSION,
        ];

        foreach ($errorCodes as $errorCode) {
            $errorFile = new UploadedFile(
                '',
                'error-file.png',
                'image/png',
                $errorCode,
                false
            );

            $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->validCoursePayload([
                'slug' => 'error-course-'.$errorCode,
                'photo' => $errorFile,
            ]));

            $response->assertSessionHasErrors(['photo']);
            $this->assertDatabaseMissing('courses', ['slug' => 'error-course-'.$errorCode]);
            $this->assertSame($this->existingCourseImages, glob(public_path('site/img/courses/*.*')) ?: []);
        }
    }

    public function test_ge02_unreadable_temporary_upload_handled_safely(): void
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'test_upload_');
        file_put_contents($tempPath, file_get_contents($this->fakeImage('temporary.png')->getPathname()));

        $missingTempFile = new UploadedFile(
            $tempPath,
            'missing-temp.png',
            'image/png',
            UPLOAD_ERR_OK,
            true
        );

        $this->assertTrue($missingTempFile->isValid());
        $this->assertSame('image/png', $missingTempFile->getMimeType());

        // Delete the temporary file so it is no longer readable
        @unlink($tempPath);
        $this->assertTrue($missingTempFile->isValid());

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->validCoursePayload([
            'photo' => $missingTempFile,
        ]));

        $response->assertSessionHasErrors(['photo']);
        $this->assertDatabaseMissing('courses', ['slug' => 'laravel-mastery']);
        $this->assertSame($this->existingCourseImages, glob(public_path('site/img/courses/*.*')) ?: []);
    }

    public function test_ge02_valid_upload_remains_accepted(): void
    {
        $validFile = $this->fakeImage('valid-course.png', 500);

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->validCoursePayload([
            'photo' => $validFile,
        ]));

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.courses.index'));
        $this->assertDatabaseHas('courses', ['slug' => 'laravel-mastery']);
        $this->assertFileExists(public_path(Course::where('slug', 'laravel-mastery')->value('photo')));
    }

    // --- GE-03 TESTS ---

    public function test_ge03_course_slug_array_fails_gracefully(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->validCoursePayload([
            'slug' => ['bad'],
        ]));

        $response->assertSessionHasErrors(['slug']);
    }

    public function test_ge03_course_category_id_array_fails_gracefully(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->validCoursePayload([
            'category_id' => [$this->category->id],
        ]));

        $response->assertSessionHasErrors(['category_id']);
    }

    public function test_ge03_course_photo_array_fails_gracefully(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->validCoursePayload([
            'photo' => [$this->fakeImage('course.png')],
        ]));

        $response->assertSessionHasErrors(['photo']);
        $this->assertSame($this->existingCourseImages, glob(public_path('site/img/courses/*.*')) ?: []);
    }

    public function test_ge03_contact_phone_array_fails_gracefully(): void
    {
        $response = $this->post(route('contact-submit'), [
            'name' => 'John Doe',
            'phone' => ['9800000000'],
            'email' => 'john@example.com',
            'subject' => 'Course Inquiry',
            'message' => 'I would like to inquire about courses.',
        ]);

        $response->assertSessionHasErrors(['phone']);
    }

    public function test_ge03_contact_phone_scalar_happy_path_normalizes_and_succeeds(): void
    {
        $response = $this->post(route('contact-submit'), [
            'name' => 'John Doe',
            'phone' => '+977 9841234567',
            'email' => 'john@example.com',
            'subject' => 'Course Inquiry',
            'message' => 'I would like to inquire about courses.',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('contacts', ['phone' => '9841234567']);
    }

    public function test_ge03_newsletter_email_array_fails_gracefully(): void
    {
        $response = $this->post(route('newsletter'), [
            'email' => ['test@example.com'],
        ]);

        $response->assertSessionHasErrors(['email'], null, 'newsletter');
    }

    public function test_ge03_newsletter_email_scalar_happy_path_normalizes_and_succeeds(): void
    {
        $response = $this->post(route('newsletter'), [
            'email' => '  SUB_TEST@Example.Com  ',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('news_letters', ['email' => 'sub_test@example.com']);
    }

    public function test_ge03_course_search_array_returns_safe_catalogue(): void
    {
        $response = $this->get('/courses-all?search[]=test');

        $response->assertOk();
        $response->assertViewIs('site.courses.course-all');
        $response->assertViewHas('search', '');
    }

    public function test_ge03_course_search_and_category_arrays_handled_safely(): void
    {
        $response = $this->get('/courses-all?search[]=test&category[]=invalid');

        $response->assertOk();
        $response->assertViewIs('site.courses.course-all');
        $response->assertViewHas('search', '');
        $response->assertViewHas('categorySlug', null);
    }

    public function test_ge03_course_search_scalar_happy_path(): void
    {
        Course::create($this->validCoursePayload([
            'name' => 'PHP Advanced Coding',
            'slug' => 'php-advanced-coding',
            'photo' => 'site/img/courses/php.png',
        ]));

        $response = $this->get('/courses-all?search=PHP');

        $response->assertOk();
        $response->assertViewHas('search', 'PHP');
        $response->assertSee('PHP Advanced Coding');
    }
}
