<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\Teacher;
use App\Models\User;
use App\Services\SlugRedirectService;
use App\Traits\InteractsWithAssets;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Tests\TestCase;

class CourseCreationReliabilityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    private CourseCategory $category;

    private Teacher $teacher;

    private FAQ $faq1;

    private FAQ $faq2;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Staff', 'guard_name' => 'web']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');

        $this->staff = User::factory()->create();
        $this->staff->assignRole('Staff');

        $this->category = CourseCategory::create([
            'name' => 'Information Technology',
            'slug' => 'information-technology',
            'description' => 'IT and computer courses.',
            'status' => 'active',
            'order_priority' => 1,
        ]);

        $this->teacher = Teacher::create([
            'name' => 'Er. Rajesh Kumar',
            'slug' => 'er-rajesh-kumar',
            'email' => 'rajesh@example.com',
            'phone' => '9800000000',
            'designation' => 'Lead Instructor',
            'bio' => 'Senior instructor bio.',
            'status' => 'active',
        ]);

        $this->faq1 = FAQ::create([
            'question' => 'What are the course timings?',
            'answer' => 'Morning and evening batches are available.',
            'status' => 'active',
            'order_priority' => 1,
        ]);

        $this->faq2 = FAQ::create([
            'question' => 'Is certification provided?',
            'answer' => 'Yes, verified certificate is provided upon completion.',
            'status' => 'active',
            'order_priority' => 2,
        ]);
    }

    /** Scenario A: Normal complete course creation */
    public function test_scenario_a_normal_complete_course_creation(): void
    {
        $payload = [
            'name' => 'Full Stack Web Development',
            'slug' => 'full-stack-web-development',
            'badge_text' => 'High Demand',
            'display_order' => 10,
            'category_id' => $this->category->id,
            'price' => 'Rs. 15,000',
            'duration' => '3 Months',
            'teacher_id' => $this->teacher->id,
            'capacity' => '25 Seats',
            'status' => 'active',
            'is_featured' => 1,
            'description' => '<p>Comprehensive full stack development curriculum covering HTML, CSS, JS, PHP, and Laravel.</p>',
            'course_outline' => '<p>Module 1: Frontend basics.<br>Module 2: Backend development.<br>Module 3: Project building.</p>',
            'fit_note' => 'Basic computer literacy recommended before joining.',
            'meta_title' => 'Full Stack Web Development in Butwal',
            'meta_description' => 'Learn web development with industry experts at Golden Eye Academy.',
            'meta_keywords' => 'web development, laravel, php, butwal',
            'aeo_summary' => 'Comprehensive full stack course designed for career transition into software engineering.',
            'faqs' => [$this->faq1->id, $this->faq2->id],
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('courses', [
            'name' => 'Full Stack Web Development',
            'slug' => 'full-stack-web-development',
            'category_id' => $this->category->id,
            'category' => 'Information Technology',
            'category_slug' => 'information-technology',
            'instructor' => 'Er. Rajesh Kumar',
            'teacher_id' => $this->teacher->id,
            'price' => 'Rs. 15,000',
            'duration' => '3 Months',
            'capacity' => '25 Seats',
            'status' => 'active',
            'is_featured' => 1,
            'display_order' => 10,
            'badge_text' => 'High Demand',
            'fit_note' => 'Basic computer literacy recommended before joining.',
            'photo' => 'site/img/carousel-1.png',
        ]);

        $course = Course::where('slug', 'full-stack-web-development')->firstOrFail();
        $this->assertCount(2, $course->faqs);
    }

    /** Scenario B: Course creation with no image falls back to default safely */
    public function test_scenario_b_no_image_fallback(): void
    {
        $payload = [
            'name' => 'Office Package Mastery',
            'slug' => 'office-package-mastery',
            'category_id' => $this->category->id,
            'instructor' => 'Staff Instructor',
            'price' => 'Rs. 5,000',
            'duration' => '1 Month',
            'capacity' => '20 Seats',
            'status' => 'inactive',
            'description' => 'Office automation course.',
            'course_outline' => 'Word, Excel, PowerPoint.',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $this->assertDatabaseHas('courses', [
            'slug' => 'office-package-mastery',
            'photo' => 'site/img/carousel-1.png',
            'status' => 'inactive',
        ]);
    }

    /** Scenario C: Course creation with uploaded file image */
    public function test_scenario_c_uploaded_file_image(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'course_banner.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true)
        );

        $payload = [
            'name' => 'Graphic Design Professional',
            'slug' => 'graphic-design-professional',
            'category_id' => $this->category->id,
            'instructor' => 'Creative Lead',
            'price' => 'Rs. 8,000',
            'duration' => '2 Months',
            'capacity' => '15 Seats',
            'status' => 'active',
            'description' => 'Photoshop and Illustrator training.',
            'course_outline' => 'Principles of design and raster/vector art.',
            'photo' => $file,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $course = Course::where('slug', 'graphic-design-professional')->firstOrFail();

        $this->assertNotEquals('site/img/carousel-1.png', $course->photo);
        $this->assertStringStartsWith('site/img/courses/', $course->photo);

        // Verify the file was written to disk and then clean it up
        $fullPath = public_path($course->photo);
        $this->assertTrue(File::exists($fullPath));
        File::delete($fullPath);
    }

    /** Scenario D: Course creation with no FAQs */
    public function test_scenario_d_no_faqs(): void
    {
        $payload = [
            'name' => 'Hardware and Networking',
            'slug' => 'hardware-and-networking',
            'category_id' => $this->category->id,
            'instructor' => 'Network Engineer',
            'price' => 'Rs. 10,000',
            'duration' => '2 Months',
            'capacity' => '12 Seats',
            'status' => 'active',
            'description' => 'PC assembly, maintenance and networking.',
            'course_outline' => 'Cabling, routing, troubleshooting.',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $course = Course::where('slug', 'hardware-and-networking')->firstOrFail();
        $this->assertCount(0, $course->faqs);
    }

    /** Scenario E: Course creation with FAQs assigned */
    public function test_scenario_e_with_faqs(): void
    {
        $payload = [
            'name' => 'Accounting with Tally Prime',
            'slug' => 'accounting-with-tally-prime',
            'category_id' => $this->category->id,
            'instructor' => 'Chartered Accountant',
            'price' => 'Rs. 7,000',
            'duration' => '45 Days',
            'capacity' => '20 Seats',
            'status' => 'active',
            'description' => 'Complete computerized accounting.',
            'course_outline' => 'Ledgers, inventory, VAT, reports.',
            'faqs' => [$this->faq1->id],
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $course = Course::where('slug', 'accounting-with-tally-prime')->firstOrFail();
        $this->assertCount(1, $course->faqs);
        $this->assertEquals($this->faq1->id, $course->faqs->first()->id);
    }

    /** Scenario F: Blank optional SEO fields */
    public function test_scenario_f_blank_optional_seo_fields(): void
    {
        $payload = [
            'name' => 'Digital Marketing Essentials',
            'slug' => 'digital-marketing-essentials',
            'category_id' => $this->category->id,
            'instructor' => 'Growth Strategist',
            'price' => 'Rs. 9,000',
            'duration' => '6 Weeks',
            'capacity' => '18 Seats',
            'status' => 'active',
            'description' => 'SEO, SEM, Social media ads.',
            'course_outline' => 'Search ads, Meta ads, analytics.',
            'meta_title' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'aeo_summary' => '',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $course = Course::where('slug', 'digital-marketing-essentials')->firstOrFail();
        $this->assertNull($course->meta_title);
        $this->assertNull($course->meta_description);
        $this->assertNull($course->meta_keywords);
        $this->assertNull($course->aeo_summary);
    }

    /** Scenario G: Blank optional fit_note & badge_text */
    public function test_scenario_g_blank_fit_note_and_badge_text(): void
    {
        $payload = [
            'name' => 'Python for Beginners',
            'slug' => 'python-for-beginners',
            'category_id' => $this->category->id,
            'instructor' => 'Python Developer',
            'price' => 'Rs. 12,000',
            'duration' => '2 Months',
            'capacity' => '15 Seats',
            'status' => 'active',
            'description' => 'Python programming basics.',
            'course_outline' => 'Syntax, data structures, OOP.',
            'badge_text' => '',
            'fit_note' => '',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $course = Course::where('slug', 'python-for-beginners')->firstOrFail();
        $this->assertNull($course->fit_note);
    }

    /** Scenario H: Category selected and populated accurately */
    public function test_scenario_h_category_selected(): void
    {
        $payload = [
            'name' => 'AutoCAD 2D and 3D',
            'slug' => 'autocad-2d-and-3d',
            'category_id' => $this->category->id,
            'instructor' => 'Civil Engineer',
            'price' => 'Rs. 11,000',
            'duration' => '2 Months',
            'capacity' => '15 Seats',
            'status' => 'active',
            'description' => 'Architectural and engineering drafting.',
            'course_outline' => 'Drafting, floor plans, 3D modeling.',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $this->assertDatabaseHas('courses', [
            'slug' => 'autocad-2d-and-3d',
            'category_id' => $this->category->id,
            'category' => $this->category->name,
            'category_slug' => $this->category->slug,
        ]);
    }

    /** Scenario I: teacher_id selected, manual instructor blank */
    public function test_scenario_i_teacher_id_selected_manual_instructor_blank(): void
    {
        $payload = [
            'name' => 'Java Enterprise Edition',
            'slug' => 'java-enterprise-edition',
            'category_id' => $this->category->id,
            'teacher_id' => $this->teacher->id,
            'instructor' => '',
            'price' => 'Rs. 18,000',
            'duration' => '3 Months',
            'capacity' => '20 Seats',
            'status' => 'active',
            'description' => 'Core Java, Spring Boot, Microservices.',
            'course_outline' => 'OOP, collections, Spring Boot, REST APIs.',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $course = Course::where('slug', 'java-enterprise-edition')->firstOrFail();
        $this->assertEquals($this->teacher->id, $course->teacher_id);
        $this->assertEquals($this->teacher->name, $course->instructor);
    }

    /** Scenario J: teacher_id blank, manual instructor provided */
    public function test_scenario_j_teacher_id_blank_manual_instructor_provided(): void
    {
        $payload = [
            'name' => 'IELTS Intensive Preparation',
            'slug' => 'ielts-intensive-preparation',
            'category_id' => $this->category->id,
            'teacher_id' => '',
            'instructor' => 'Visiting IELTS Examiner',
            'price' => 'Rs. 10,000',
            'duration' => '6 Weeks',
            'capacity' => '15 Seats',
            'status' => 'active',
            'description' => 'Target 7.5+ in IELTS Academic and General.',
            'course_outline' => 'Reading, Writing, Listening, Speaking mocks.',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $course = Course::where('slug', 'ielts-intensive-preparation')->firstOrFail();
        $this->assertNull($course->teacher_id);
        $this->assertEquals('Visiting IELTS Examiner', $course->instructor);
    }

    /** Scenario K: Staff role submission forces inactive status and not featured */
    public function test_scenario_k_staff_role_submission(): void
    {
        $payload = [
            'name' => 'Basic Typing and Computer Skills',
            'slug' => 'basic-typing-and-computer-skills',
            'category_id' => $this->category->id,
            'instructor' => 'Support Instructor',
            'price' => 'Rs. 3,000',
            'duration' => '1 Month',
            'capacity' => '25 Seats',
            'status' => 'active', // Staff tries to make it active
            'is_featured' => 1,   // Staff tries to make it featured
            'description' => 'English and Nepali typing mastery.',
            'course_outline' => 'Key positions, speed typing, accuracy.',
        ];

        $response = $this->actingAs($this->staff)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $course = Course::where('slug', 'basic-typing-and-computer-skills')->firstOrFail();
        // Staff content is forced to inactive and not featured
        $this->assertEquals('inactive', $course->status);
        $this->assertEquals(0, $course->is_featured);
    }

    /** Scenario L: SlugRedirectService defensive schema safety and mutation integrity */
    public function test_scenario_l_slug_redirect_service_schema_safety_and_mutation_integrity(): void
    {
        // 1. Conflict check returns false when checking a non-conflicting slug
        $this->assertFalse(SlugRedirectService::hasConflict(Course::class, 'some-new-slug'));

        // 2. Resolve redirect safely returns null
        $this->assertNull(SlugRedirectService::resolveRedirect(Course::class, 'non-existent-old-slug'));

        $course = Course::factory()->create([
            'category_id' => $this->category->id,
            'slug' => 'demo-course',
        ]);

        // 3. Drop slug_redirects table to test missing-schema defensive invariants
        Schema::dropIfExists('slug_redirects');

        // Conflict check should log warning and return false gracefully without exception
        $this->assertFalse(SlugRedirectService::hasConflict(Course::class, 'some-new-slug'));

        // Resolve redirect should return null gracefully without exception
        $this->assertNull(SlugRedirectService::resolveRedirect(Course::class, 'non-existent-old-slug'));

        // BUT administrative mutation must fail loudly with RuntimeException to prevent silent URL history loss
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Cannot record slug redirect: required database table 'slug_redirects' is missing.");
        SlugRedirectService::recordSlugChange($course, 'old-slug', 'new-slug');
    }

    /** Scenario M: Validation errors redirect back with 302, never 500 */
    public function test_scenario_m_validation_errors_redirect_back_gracefully(): void
    {
        $payload = [
            'name' => '', // missing name
            'slug' => '',
            'price' => '',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['name', 'slug', 'category_id', 'price', 'duration', 'capacity', 'description', 'course_outline']);
    }

    /** Scenario N: Non-ASCII Nepali text handles cleanly without crash */
    public function test_scenario_n_unicode_nepali_content_saved_safely(): void
    {
        $payload = [
            'name' => 'कम्प्युटर बेसिक र अफिस प्याकेज तालिम',
            'slug' => 'computer-basic-office-package-np',
            'category_id' => $this->category->id,
            'instructor' => 'सरोज पाण्डे',
            'price' => 'रु. ५,०००',
            'duration' => '३ महिना',
            'capacity' => '२० जना',
            'status' => 'active',
            'description' => '<p>नेपाली र अंग्रेजी टाइपिङ, वर्ड, एक्सेल, पावरपोइन्टको आधारभूत देखि एडभान्स ज्ञान।</p>',
            'course_outline' => '<p>पाठ १: कम्प्युटर परिचय। पाठ २: अफिस प्याकेज।</p>',
            'fit_note' => 'कक्षा ८ उत्तीर्ण भएका जो कोही सहभागी हुन सक्ने।',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertRedirect(route('admin.courses.index'));
        $this->assertDatabaseHas('courses', [
            'slug' => 'computer-basic-office-package-np',
            'name' => 'कम्प्युटर बेसिक र अफिस प्याकेज तालिम',
            'instructor' => 'सरोज पाण्डे',
            'price' => 'रु. ५,०००',
            'duration' => '३ महिना',
            'capacity' => '२० जना',
        ]);
    }

    /** Scenario O: Unwritable upload failure redirects with clean validation message and logs diagnostic context */
    public function test_scenario_o_upload_file_exception_converted_to_validation_error(): void
    {
        Log::spy();

        $temp = tempnam(sys_get_temp_dir(), 'test');
        file_put_contents($temp, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true));

        $file = new class($temp, 'banner.png', 'image/png', null, true) extends UploadedFile
        {
            public function move(string $directory, ?string $name = null): \Symfony\Component\HttpFoundation\File\File
            {
                throw new FileException('Disk unwritable');
            }
        };

        $payload = [
            'name' => 'Cybersecurity Essentials',
            'slug' => 'cybersecurity-essentials',
            'category_id' => $this->category->id,
            'instructor' => 'Security Specialist',
            'price' => 'Rs. 20,000',
            'duration' => '3 Months',
            'capacity' => '15 Seats',
            'status' => 'active',
            'description' => 'Network defense and ethical hacking.',
            'course_outline' => 'Threat modeling, pentesting, SIEM.',
            'photo' => $file,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('photo');
        $this->assertDatabaseMissing('courses', ['slug' => 'cybersecurity-essentials']);

        Log::shouldHaveReceived('error')
            ->withArgs(function ($message, $context) {
                return $message === 'Asset upload failed due to filesystem error.'
                    && ($context['field'] ?? '') === 'photo';
            });
    }

    /** Scenario P: Non-filesystem programming errors propagate as 500 without masking */
    public function test_scenario_p_non_filesystem_programming_error_propagates(): void
    {
        $this->withoutExceptionHandling();

        $temp = tempnam(sys_get_temp_dir(), 'test');
        file_put_contents($temp, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true));

        $file = new class($temp, 'banner.png', 'image/png', null, true) extends UploadedFile
        {
            public function move(string $directory, ?string $name = null): \Symfony\Component\HttpFoundation\File\File
            {
                throw new \LogicException('Unexpected developer logic bug inside upload pipeline');
            }
        };

        $payload = [
            'name' => 'Advanced Cloud Computing',
            'slug' => 'advanced-cloud-computing',
            'category_id' => $this->category->id,
            'instructor' => 'Cloud Architect',
            'price' => 'Rs. 25,000',
            'duration' => '3 Months',
            'capacity' => '15 Seats',
            'status' => 'active',
            'description' => 'AWS and Azure cloud engineering.',
            'course_outline' => 'VPC, EC2, IAM, S3, Kubernetes.',
            'photo' => $file,
        ];

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Unexpected developer logic bug inside upload pipeline');

        $this->actingAs($this->admin)->post(route('admin.courses.store'), $payload);
    }

    /** Scenario Q: Directory creation failure logs error and redirects with validation message */
    public function test_scenario_q_directory_creation_failure_converted_to_validation_error(): void
    {
        Log::spy();

        $blockedDir = public_path('site/img/blocked_upload_dir_test');
        if (File::exists($blockedDir)) {
            File::delete($blockedDir);
        }
        file_put_contents($blockedDir, 'blocking file');

        $temp = tempnam(sys_get_temp_dir(), 'test');
        file_put_contents($temp, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true));
        $file = new UploadedFile($temp, 'banner.png', 'image/png', null, true);

        $consumer = new class
        {
            use InteractsWithAssets;

            public function triggerUpload($file, string $dir, string $field): string
            {
                return $this->uploadAsset($file, $dir, null, $field);
            }
        };

        try {
            $consumer->triggerUpload($file, 'site/img/blocked_upload_dir_test/subdir', 'photo');
            $this->fail('Expected ValidationException was not thrown on directory creation failure.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('photo', $e->errors());
            $this->assertStringContainsString('Unable to save the uploaded image', $e->errors()['photo'][0]);
        } finally {
            if (File::exists($blockedDir)) {
                File::delete($blockedDir);
            }
        }

        Log::shouldHaveReceived('error')
            ->withArgs(function ($message, $context) {
                return $message === 'Asset upload directory could not be created.'
                    && ($context['field'] ?? '') === 'photo';
            });
    }
}
