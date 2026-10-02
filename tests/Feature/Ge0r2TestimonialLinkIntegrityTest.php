<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Ge0r2TestimonialLinkIntegrityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
        $this->course = Course::factory()->create([
            'category_id' => CourseCategory::factory()->create()->id,
        ]);
    }

    public function test_explicit_unlink_survives_course_rename_with_historical_text_intact(): void
    {
        $testimonial = Testimonial::factory()->create([
            'course_id' => $this->course->id, 'course_name' => $this->course->name,
        ]);
        $this->actingAs($this->admin)->put(route('admin.testimonials.update', $testimonial), [
            'student_name' => $testimonial->student_name, 'course_id' => null,
            'content' => $testimonial->content, 'rating' => $testimonial->rating, 'status' => 'active',
        ])->assertRedirect(route('admin.testimonials.index'));
        $this->assertNull($testimonial->fresh()->course_id);
        $this->assertSame($this->course->name, $testimonial->fresh()->course_name);
        $this->renameCourse();
        $this->assertNull($testimonial->fresh()->course_id);
        $this->assertSame($this->course->name, $testimonial->fresh()->course_name);
    }

    public function test_linked_testimonial_keeps_relationship_and_updates_display_name(): void
    {
        $testimonial = Testimonial::factory()->create([
            'course_id' => $this->course->id, 'course_name' => $this->course->name,
        ]);
        $this->renameCourse();
        $this->assertSame($this->course->id, $testimonial->fresh()->course_id);
        $this->assertSame('Renamed Integrity Course', $testimonial->fresh()->course_name);
    }

    public function test_legacy_historical_text_does_not_infer_a_relationship(): void
    {
        $testimonial = Testimonial::factory()->create([
            'course_id' => null, 'course_name' => $this->course->name,
        ]);
        $this->renameCourse();
        $this->assertNull($testimonial->fresh()->course_id);
        $this->assertSame($this->course->name, $testimonial->fresh()->course_name);
    }

    public function test_coincidental_name_match_does_not_link_an_unrelated_testimonial(): void
    {
        $otherCourse = Course::factory()->create(['name' => $this->course->name]);
        $testimonial = Testimonial::factory()->create([
            'course_id' => null, 'course_name' => $otherCourse->name,
        ]);
        $this->renameCourse();
        $this->assertNull($testimonial->fresh()->course_id);
        $this->assertSame($otherCourse->name, $testimonial->fresh()->course_name);
        $this->assertSame($this->course->name, $otherCourse->fresh()->name);
    }

    private function renameCourse(): void
    {
        $this->actingAs($this->admin)->put(route('admin.courses.update', $this->course), [
            'name' => 'Renamed Integrity Course', 'slug' => $this->course->slug,
            'category_id' => $this->course->category_id, 'price' => $this->course->price,
            'duration' => $this->course->duration, 'capacity' => $this->course->capacity,
            'description' => $this->course->description, 'course_outline' => $this->course->course_outline,
            'status' => $this->course->status, 'instructor' => $this->course->instructor,
        ])->assertRedirect(route('admin.courses.index'));
    }
}
