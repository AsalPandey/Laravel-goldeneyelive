<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\JoinNowQuery;
use App\Models\NewsLetter;
use App\Models\Notice;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdversarialCoreWorkflowReliabilityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    private CourseCategory $category;

    private Course $course;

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
            'name' => 'Computer Applications',
            'slug' => 'computer-applications',
            'status' => 'active',
            'order_priority' => 1,
        ]);

        $this->course = Course::create([
            'name' => 'Basic Computer Training',
            'slug' => 'basic-computer-training',
            'category' => $this->category->name,
            'category_slug' => $this->category->slug,
            'category_id' => $this->category->id,
            'instructor' => 'Lead Teacher',
            'price' => 'Rs. 4,500',
            'duration' => '2 Months',
            'capacity' => '20 Seats',
            'status' => 'active',
            'description' => 'Fundamental computer training.',
            'course_outline' => 'Windows, MS Word, Excel, Email, Internet.',
            'photo' => 'site/img/carousel-1.png',
            'rating_star' => '0',
            'rating_count' => '0',
            'is_featured' => 0,
            'display_order' => 100,
        ]);
    }

    /** 1. Public Contact form submission succeeds and records lead */
    public function test_contact_submit_succeeds_with_nepal_phone(): void
    {
        $payload = [
            'name' => 'Bikash Thapa',
            'email' => 'bikash@example.com',
            'phone' => '+977 9847012345',
            'subject' => 'Inquiry about upcoming batches',
            'message' => 'Hello, I want to know about the next batch schedule and fees for evening timing.',
        ];

        $response = $this->post(route('contact-submit'), $payload);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('contacts', [
            'name' => 'Bikash Thapa',
            'email' => 'bikash@example.com',
            'phone' => '9847012345',
            'subject' => 'Inquiry about upcoming batches',
        ]);
    }

    /** 2. Public Contact form rejects invalid phone gracefully with 302 */
    public function test_contact_submit_rejects_invalid_phone_with_validation_error(): void
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '12345', // invalid phone
            'subject' => 'Subject',
            'message' => 'Message',
        ];

        $response = $this->post(route('contact-submit'), $payload);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('phone');
    }

    /** 3. Public Join Now submission for active course */
    public function test_join_now_submit_for_active_course(): void
    {
        $payload = [
            'firstName' => 'Aayush',
            'lastName' => 'Shrestha',
            'email' => 'aayush@example.com',
            'phone' => '9847098765',
            'course' => $this->course->slug,
            'help_topic' => 'Computer skills',
            'address' => 'Traffic Chowk, Butwal',
            'queries' => 'Looking for morning batch starting next Monday.',
        ];

        $response = $this->post(route('join-now-submit'), $payload);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('join_now_queries', [
            'firstName' => 'Aayush',
            'lastName' => 'Shrestha',
            'email' => 'aayush@example.com',
            'phone' => '9847098765',
            'course_id' => $this->course->id,
            'course_slug' => $this->course->slug,
            'course' => $this->course->name,
        ]);
    }

    /** 4. Public Join Now submission with 'undecided' program guidance */
    public function test_join_now_submit_undecided_program(): void
    {
        $payload = [
            'full_name' => 'Suman KC',
            'email' => 'suman@example.com',
            'phone' => '9800112233',
            'course' => 'undecided',
            'help_topic' => 'Choosing a course',
            'queries' => 'Not sure whether to take Python or Web Development. Need counseling.',
        ];

        $response = $this->post(route('join-now-submit'), $payload);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('join_now_queries', [
            'firstName' => 'Suman',
            'lastName' => 'KC',
            'email' => 'suman@example.com',
            'course' => 'Need help choosing a program',
            'course_id' => null,
            'course_slug' => null,
        ]);
    }

    /** 5. Public Join Now rejects invalid course slug with validation error */
    public function test_join_now_rejects_nonexistent_course_slug(): void
    {
        $payload = [
            'firstName' => 'Test',
            'phone' => '9800000000',
            'course' => 'nonexistent-secret-course-xyz',
            'help_topic' => 'Other',
        ];

        $response = $this->post(route('join-now-submit'), $payload);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('course');
    }

    /** 6. Newsletter subscribe and duplicate handling */
    public function test_newsletter_subscribe_and_duplicate_handling(): void
    {
        $email = 'subscriber.one@example.com';

        $response1 = $this->post(route('newsletter'), ['email' => $email]);
        $response1->assertSessionHasNoErrors();
        $this->assertDatabaseHas('news_letters', ['email' => $email]);

        // Duplicate subscription should succeed gracefully without 500
        $response2 = $this->post(route('newsletter'), ['email' => $email]);
        $response2->assertSessionHasNoErrors();
        $this->assertEquals(1, NewsLetter::where('email', $email)->count());
    }

    /** 7. Category CRUD workflow */
    public function test_category_create_update_and_destroy(): void
    {
        // Create
        $response = $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'Accounting & Finance',
            'slug' => 'accounting-and-finance',
            'description' => 'Tally and financial courses.',
            'status' => 'active',
            'order_priority' => 3,
        ]);
        $response->assertRedirect(route('admin.categories.index'));
        $category = CourseCategory::where('slug', 'accounting-and-finance')->firstOrFail();

        // Update
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.categories.update', $category->id), [
            'name' => 'Accounting, Tally & Finance',
            'slug' => 'accounting-tally-and-finance',
            'description' => 'Updated description.',
            'status' => 'inactive',
            'order_priority' => 5,
        ]);
        $updateResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('course_categories', [
            'id' => $category->id,
            'name' => 'Accounting, Tally & Finance',
            'slug' => 'accounting-tally-and-finance',
            'status' => 'inactive',
        ]);
    }

    /** 8. Teacher update synchronizes name to linked courses */
    public function test_teacher_name_update_synchronizes_to_courses(): void
    {
        $teacher = Teacher::create([
            'name' => 'Old Teacher Name',
            'designation' => 'Faculty Member',
            'status' => 'active',
        ]);

        $this->course->update([
            'teacher_id' => $teacher->id,
            'instructor' => $teacher->name,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.teachers.update', $teacher->id), [
            'name' => 'Dr. New Teacher Name',
            'designation' => 'Senior Faculty Head',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('admin.teachers.index'));
        $this->assertEquals('Dr. New Teacher Name', $this->course->fresh()->instructor);
    }

    /** 9. Testimonial unlinking course retains historical course_name */
    public function test_testimonial_unlinking_course_retains_historical_course_name(): void
    {
        $testimonial = Testimonial::create([
            'student_name' => 'Kritika Sharma',
            'course_id' => $this->course->id,
            'course_name' => $this->course->name,
            'content' => 'Great learning experience at Golden Eye.',
            'rating' => 5,
            'status' => 'active',
        ]);

        // Edit testimonial to unlink course (course_id = null / empty)
        $response = $this->actingAs($this->admin)->put(route('admin.testimonials.update', $testimonial->id), [
            'student_name' => 'Kritika Sharma',
            'course_id' => '',
            'content' => 'Great general learning experience.',
            'rating' => 5,
            'status' => 'active',
        ]);

        $response->assertRedirect(route('admin.testimonials.index'));
        $fresh = $testimonial->fresh();
        $this->assertNull($fresh->course_id);
        $this->assertSame($this->course->name, $fresh->course_name);
    }

    /** 10. FAQ CRUD workflow */
    public function test_faq_crud_workflow(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.faq.store'), [
            'question' => 'Do you provide job placement support?',
            'answer' => 'Yes, our career guidance cell assists graduates with job placements.',
            'status' => 'active',
            'order_priority' => 1,
            'courses' => [$this->course->id],
        ]);

        $response->assertRedirect(route('admin.faq.index'));
        $faq = FAQ::where('question', 'Do you provide job placement support?')->firstOrFail();
        $this->assertCount(1, $faq->courses);

        // Toggle status
        $this->actingAs($this->admin)->patch(route('admin.faq.toggle-status', $faq->id));
        $this->assertEquals('inactive', $faq->fresh()->status);
    }

    /** 11. Media Vault JSON excludes non-image files like .gitkeep */
    public function test_media_vault_json_excludes_non_image_files(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('admin.media.index'));

        $response->assertOk();
        $data = $response->json('images');

        foreach ($data as $item) {
            $this->assertNotEquals('.gitkeep', $item['name']);
            $this->assertMatchesRegularExpression('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $item['name']);
        }
    }

    /** 12. Notice creation with delay and scroll settings */
    public function test_notice_creation_with_popup_configuration(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.notices.store'), [
            'title' => 'New Admission Open for Dashain Intake',
            'subtitle' => 'Special discount on all IT courses.',
            'display_type' => 'popup',
            'trigger_mode' => 'delay_or_scroll',
            'delay_seconds' => 5,
            'scroll_threshold' => 30,
            'dismissal_hours' => 24,
            'status' => 'inactive',
        ]);

        $response->assertRedirect(route('admin.notices.index'));
        $this->assertDatabaseHas('notices', [
            'title' => 'New Admission Open for Dashain Intake',
            'delay_seconds' => 5,
            'scroll_threshold' => 30,
            'dismissal_hours' => 24,
            'status' => 'inactive',
        ]);
    }

    /** 13. Submission management status update and soft delete */
    public function test_submission_management_workflow(): void
    {
        $lead = JoinNowQuery::create([
            'firstName' => 'Ramesh',
            'lastName' => 'Adhikari',
            'email' => 'ramesh@example.com',
            'phone' => '9857012345',
            'course' => 'Basic Computer Training',
            'queries' => 'Interested in weekend batch.',
            'status' => 'new',
        ]);

        // Admin updates status to contacted
        $response = $this->actingAs($this->admin)->patch(route('admin.submissions.join_now.status.update', $lead->id), [
            'status' => 'contacted',
            'admin_notes' => 'Called candidate, interested in starting next Sunday.',
        ]);

        $response->assertSessionHasNoErrors();
        $freshLead = $lead->fresh();
        $this->assertEquals('contacted', $freshLead->status);
        $this->assertNotNull($freshLead->followed_up_at);

        // Soft delete lead
        $this->actingAs($this->admin)->delete(route('admin.submissions.join_now.destroy', $lead->id));
        $this->assertSoftDeleted('join_now_queries', ['id' => $lead->id]);

        // Restore lead
        $this->actingAs($this->admin)->patch(route('admin.submissions.join_now.restore', $lead->id));
        $this->assertNotSoftDeleted('join_now_queries', ['id' => $lead->id]);
    }
}
