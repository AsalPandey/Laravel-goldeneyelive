<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use App\Services\SlugRedirectService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Ge0r11BlogSlugCorrectionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling([ValidationException::class]);
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
    }

    public static function malformedSlugs(): array
    {
        return ['array' => [['bad']], 'nested array' => [[['bad']]], 'empty array' => [[]]];
    }

    #[DataProvider('malformedSlugs')]
    public function test_blog_create_rejects_malformed_slug_without_persistence(array $slug): void
    {
        $this->actingAs($this->admin)->post(route('admin.blog.store'), [
            'title' => 'Correction article', 'content' => '<p>Article.</p>', 'status' => 'draft', 'slug' => $slug,
        ])->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('blog_posts', 0);
        $this->assertDatabaseCount('slug_redirects', 0);
    }

    #[DataProvider('malformedSlugs')]
    public function test_blog_update_rejects_malformed_slug_without_changing_article(array $slug): void
    {
        $blog = BlogPost::factory()->create();
        $before = $blog->fresh()->getAttributes();
        $this->actingAs($this->admin)->put(route('admin.blog.update', $blog), [
            'title' => 'Changed title', 'content' => '<p>Changed.</p>', 'status' => 'draft', 'slug' => $slug,
        ])->assertSessionHasErrors('slug');

        $this->assertSame($before, $blog->fresh()->getAttributes());
        $this->assertDatabaseCount('slug_redirects', 0);
    }

    public function test_blank_blog_slug_still_generates_slug_and_historical_conflicts_are_rejected(): void
    {
        $this->actingAs($this->admin)->post(route('admin.blog.store'), [
            'title' => 'Correction article', 'content' => '<p>Article.</p>', 'status' => 'draft', 'slug' => '  ',
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.blog.index'));
        $blog = BlogPost::where('slug', 'correction-article')->firstOrFail();
        SlugRedirectService::recordSlugChange($blog, 'historical-article', $blog->slug);

        $other = BlogPost::factory()->create();
        foreach ([['POST', route('admin.blog.store')], ['PUT', route('admin.blog.update', $other)]] as [$method, $url]) {
            $this->call($method, $url, [
                'title' => 'Conflict', 'content' => '<p>Article.</p>', 'status' => 'draft', 'slug' => 'historical-article',
            ])->assertSessionHasErrors('slug');
        }
        $this->assertDatabaseCount('blog_posts', 2);
        $this->assertSame($other->slug, $other->fresh()->slug);
    }

    public function test_course_and_category_slug_arrays_remain_validation_errors_on_create_and_update(): void
    {
        $category = CourseCategory::factory()->create();
        $course = Course::factory()->create(['category_id' => $category->id]);
        foreach ([['courses', $course], ['categories', $category]] as [$resource, $model]) {
            $payload = $model->getAttributes();
            $payload['slug'] = ['bad'];
            foreach ([['POST', route("admin.{$resource}.store")], ['PUT', route("admin.{$resource}.update", $model)]] as [$method, $url]) {
                $this->actingAs($this->admin)->call($method, $url, $payload)->assertSessionHasErrors('slug');
            }
            $this->assertSame($model->slug, $model->fresh()->slug);
            $this->assertDatabaseCount($model->getTable(), 1);
        }
    }
}
