<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\FAQ;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Ge0r2SlugDeletionAtomicityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
    }

    public static function owners(): array
    {
        return ['course' => [Course::class, 'admin.courses.destroy'], 'blog' => [BlogPost::class, 'admin.blog.destroy']];
    }

    #[DataProvider('owners')]
    public function test_owner_sql_failure_preserves_all_history_and_pivots(string $modelClass, string $route): void
    {
        $owner = $this->ownerWithHistory($modelClass);
        $history = $owner->slugRedirects()->orderBy('id')->get()->toArray();
        $course = $owner instanceof Course ? $owner : Course::factory()->create();
        $faq = FAQ::factory()->create();
        $course->faqs()->attach($faq);
        if ($owner instanceof BlogPost) {
            $owner->courses()->attach($course);
        }
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id]);
        $table = $owner->getTable();
        DB::unprepared("CREATE TRIGGER fail_owner BEFORE DELETE ON {$table} BEGIN SELECT RAISE(ABORT, 'Injected owner delete failure'); END");
        $this->actingAs($this->admin)->delete(route($route, $owner))->assertStatus(500);
        $this->assertModelExists($owner);
        $this->assertSame($history, $owner->slugRedirects()->orderBy('id')->get()->toArray());
        $this->assertSame([$faq->id], $course->fresh()->faqs()->pluck('f_a_q_s.id')->all());
        $this->assertSame($course->id, $testimonial->fresh()->course_id);
        if ($owner instanceof BlogPost) {
            $this->assertSame([$course->id], $owner->fresh()->courses()->pluck('courses.id')->all());
        }
    }

    #[DataProvider('owners')]
    public function test_successful_delete_removes_owner_and_all_history(string $modelClass, string $route): void
    {
        $owner = $this->ownerWithHistory($modelClass);
        $this->actingAs($this->admin)->delete(route($route, $owner))->assertRedirect();
        $this->assertModelMissing($owner);
        $this->assertSame(0, $owner->slugRedirects()->count());
    }

    #[DataProvider('owners')]
    public function test_history_delete_failure_rolls_back_owner_sql_and_cascades(string $modelClass, string $route): void
    {
        $owner = $this->ownerWithHistory($modelClass);
        $history = $owner->slugRedirects()->orderBy('id')->get()->toArray();
        $course = $owner instanceof Course ? $owner : Course::factory()->create();
        $faq = FAQ::factory()->create();
        $course->faqs()->attach($faq);
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id]);
        if ($owner instanceof BlogPost) {
            $owner->courses()->attach($course);
        }
        DB::unprepared("CREATE TRIGGER fail_history BEFORE DELETE ON slug_redirects BEGIN SELECT RAISE(ABORT, 'Injected history delete failure'); END");
        $this->actingAs($this->admin)->delete(route($route, $owner))->assertStatus(500);
        $this->assertModelExists($owner);
        $this->assertSame($history, $owner->slugRedirects()->orderBy('id')->get()->toArray());
        $this->assertSame([$faq->id], $course->fresh()->faqs()->pluck('f_a_q_s.id')->all());
        $this->assertSame($course->id, $testimonial->fresh()->course_id);
        if ($owner instanceof BlogPost) {
            $this->assertSame([$course->id], $owner->fresh()->courses()->pluck('courses.id')->all());
        }
    }

    #[DataProvider('owners')]
    public function test_deleted_event_failure_rolls_back_sql_and_history_for_direct_model_delete(string $modelClass, string $route): void
    {
        $owner = $this->ownerWithHistory($modelClass);
        $history = $owner->slugRedirects()->orderBy('id')->get()->toArray();
        $event = 'eloquent.deleted: '.$modelClass;
        app('events')->listen($event, function () use ($owner): void {
            $this->assertModelMissing($owner);
            $this->assertSame(0, $owner->slugRedirects()->count());
            throw new \RuntimeException('Injected deleted event failure');
        });
        try {
            $owner->delete();
            $this->fail('Expected deleted event failure.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Injected deleted event failure', $exception->getMessage());
        } finally {
            app('events')->forget($event);
        }
        $this->assertModelExists($owner);
        $this->assertSame($history, $owner->slugRedirects()->orderBy('id')->get()->toArray());
    }

    #[DataProvider('owners')]
    public function test_cancelled_delete_preserves_owner_and_history(string $modelClass, string $route): void
    {
        $owner = $this->ownerWithHistory($modelClass);
        $history = $owner->slugRedirects()->orderBy('id')->get()->toArray();
        $event = 'eloquent.deleting: '.$modelClass;
        app('events')->listen($event, fn (): bool => false);
        try {
            $this->assertFalse($owner->delete());
        } finally {
            app('events')->forget($event);
        }
        $this->assertModelExists($owner);
        $this->assertSame($history, $owner->slugRedirects()->orderBy('id')->get()->toArray());
    }

    private function ownerWithHistory(string $modelClass): Model
    {
        $owner = $modelClass::factory()->create();
        foreach (['integrity-old-a', 'integrity-old-b', 'integrity-old-c'] as $slug) {
            $owner->slugRedirects()->create(['old_slug' => $slug]);
        }
        $this->assertSame(3, $owner->slugRedirects()->count());

        return $owner;
    }
}
