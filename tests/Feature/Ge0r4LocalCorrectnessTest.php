<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\SlugRedirect;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class Ge0r4LocalCorrectnessTest extends TestCase
{
    use DatabaseMigrations;

    public function runDatabaseMigrations(): void
    {
        $this->refreshTestDatabase();
        $this->beforeApplicationDestroyed(function (): void {
            RefreshDatabaseState::$migrated = false;
        });
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
    }

    public static function slugTitles(): array
    {
        return ['ordinary' => ['Ordinary Article'], 'near-limit' => [str_repeat('a', 253)], 'at-limit' => [str_repeat('b', 255)], 'transliterated-expansion' => [str_repeat('Æ', 255)], 'unicode' => [str_repeat('नयाँ समाचार ', 20)], 'untransliterated-unicode' => [str_repeat('𐐀', 255)], 'empty-normalized' => ['!!!']];
    }

    #[DataProvider('slugTitles')]
    public function test_generated_and_persisted_blog_slugs_fit_column_including_collisions(string $title): void
    {
        $previous = [];
        for ($collision = 0; $collision < 3; $collision++) {
            $this->post(route('admin.blog.store'), ['title' => $title, 'content' => '<p>Bounded slug</p>', 'status' => 'draft'])->assertRedirect();
            $slug = BlogPost::latest('id')->firstOrFail()->slug;
            $this->assertLessThanOrEqual(255, strlen($slug));
            $this->assertSame(1, preg_match('//u', $slug), 'Byte truncation must preserve valid UTF-8.');
            $this->assertMatchesRegularExpression('/^[\pL\pN-]+$/u', $slug);
            $this->assertNotContains($slug, $previous);
            $previous[] = $slug;
        }
        if ($title === 'Ordinary Article') {
            $this->assertSame(['ordinary-article', 'ordinary-article-1', 'ordinary-article-2'], $previous);
        }
    }

    public static function suffixWidths(): array
    {
        return ['first' => [1], 'second' => [2], '9-to-10' => [10], '99-to-100' => [100], 'many' => [125]];
    }

    public function test_long_ascii_generation_is_bounded_and_request_limits_remain(): void
    {
        $title = str_repeat('a', 600);
        $this->assertSame(str_repeat('a', 255), (new BlogPost)->generateUniqueSlug($title));
        $this->post(route('admin.blog.store'), ['title' => $title, 'content' => 'Long title', 'status' => 'draft'])->assertSessionHasErrors('title');
        $this->assertDatabaseCount('blog_posts', 0);
    }

    public function test_truncated_candidate_cannot_collide_with_a_different_original_stem(): void
    {
        $base = str_repeat('a', 254).'b';
        BlogPost::factory()->create(['slug' => $base]);
        $occupied = str_repeat('a', 253).'-1';
        BlogPost::factory()->create(['slug' => $occupied]);
        $slug = (new BlogPost)->generateUniqueSlug($base);
        $this->assertSame(str_repeat('a', 253).'-2', $slug);
        $this->assertNotSame($occupied, $slug);
        $this->assertSame(255, strlen($slug));
    }

    #[DataProvider('suffixWidths')]
    public function test_bounded_slug_candidates_recheck_current_and_historical_collisions(int $next): void
    {
        $base = str_repeat('x', 255);
        BlogPost::factory()->create(['slug' => $base]);
        for ($number = 1; $number < $next; $number++) {
            $suffix = '-'.$number;
            $candidate = substr($base, 0, 255 - strlen($suffix)).$suffix;
            if ($number % 2 === 0) {
                $post = BlogPost::factory()->create();
                SlugRedirect::create(['redirectable_type' => BlogPost::class, 'redirectable_id' => $post->id, 'old_slug' => $candidate]);
            } else {
                BlogPost::factory()->create(['slug' => $candidate]);
            }
        }
        $slug = (new BlogPost)->generateUniqueSlug($base);
        $this->assertSame(substr($base, 0, 255 - strlen('-'.$next)).'-'.$next, $slug);
        $this->assertSame(255, strlen($slug));
        $this->assertFalse(BlogPost::where('slug', $slug)->exists());
        $this->assertFalse(SlugRedirect::where('old_slug', $slug)->exists());
        BlogPost::factory()->create(['slug' => $slug]);
        $another = (new BlogPost)->generateUniqueSlug($base);
        $this->assertNotSame($slug, $another);
        $this->assertLessThanOrEqual(255, strlen($another));
    }

    public function test_manual_slug_and_update_keep_bounded_history_and_existing_identity(): void
    {
        $manual = str_repeat('m', 255);
        BlogPost::factory()->create(['slug' => $manual]);
        $this->post(route('admin.blog.store'), ['title' => 'Manual title', 'slug' => $manual, 'content' => 'Manual content', 'status' => 'draft'])->assertRedirect();
        $post = BlogPost::latest('id')->firstOrFail();
        $old = $post->slug;
        $this->assertLessThanOrEqual(255, strlen($old));
        $this->assertNotSame($manual, $old);
        $this->put(route('admin.blog.update', $post), ['title' => 'Renamed Article', 'content' => 'Changed content', 'status' => 'draft'])->assertRedirect();
        $this->assertSame('renamed-article', $post->fresh()->slug);
        $this->assertDatabaseHas('slug_redirects', ['redirectable_id' => $post->id, 'old_slug' => $old]);
        $this->assertSame('renamed-article', $post->fresh()->generateUniqueSlug('Renamed Article', $post->id));
    }

    public static function categoryStates(): array
    {
        return ['no-children' => [true, [], false, 0], 'inactive-children' => [true, ['inactive'], false, 0], 'public-child' => [true, ['active'], true, 1], 'mixed-children' => [true, ['active', 'inactive'], true, 1], 'inactive-parent' => [false, ['active'], false, 0]];
    }

    #[DataProvider('categoryStates')]
    public function test_public_promotion_uses_actual_public_course_visibility(bool $active, array $states, bool $promoted, int $count): void
    {
        $category = CourseCategory::factory()->create(['name' => 'Visibility category', 'slug' => 'visibility-category', 'status' => $active ? 'active' : 'inactive']);
        foreach ($states as $index => $state) {
            Course::factory()->create(['name' => 'Visibility course '.$index, 'slug' => 'visibility-course-'.$index, 'category_id' => $category->id, 'status' => $state]);
        }
        $this->assertSame($promoted, CourseCategory::publiclyVisible()->whereKey($category->id)->exists());
        $this->assertSame($count, Course::publiclyVisible()->where('category_id', $category->id)->count());
        foreach (['home', 'catalogue', 'courses-all'] as $route) {
            cache()->flush();
            $response = $this->get(route($route))->assertOk();
            $key = $route === 'catalogue' ? 'catalogueCategories' : 'categories';
            $categories = collect($response->viewData($key));
            $this->assertSame($promoted, $categories->contains(fn ($row): bool => (int) $row->id === $category->id), $route.' promotion');
            if ($promoted) {
                $this->assertSame($count, (int) $categories->first()->courses_count);
            }
            $navigation = cache()->get('site_shared_data')['activeCategories'];
            $this->assertSame($promoted, collect($navigation)->contains(fn ($row): bool => (int) (is_array($row) ? $row['id'] : $row->id) === $category->id), $route.' navigation');
        }
        if ($active && ! $promoted) {
            $this->get(route('courses-all', ['category' => $category->slug]))->assertOk()->assertSee($category->name)->assertSee('noindex, follow');
        }
    }

    public function test_category_public_order_and_count_refresh_after_cms_visibility_change(): void
    {
        $later = CourseCategory::factory()->create(['name' => 'Later category', 'slug' => 'later-category', 'status' => 'active', 'order_priority' => 20]);
        $first = CourseCategory::factory()->create(['name' => 'First category', 'slug' => 'first-category', 'status' => 'active', 'order_priority' => 1]);
        Course::factory()->create(['category_id' => $later->id, 'status' => 'active']);
        $course = Course::factory()->create(['category_id' => $first->id, 'status' => 'active']);
        $this->get(route('home'))->assertOk();
        $response = $this->get(route('courses-all'))->assertOk();
        $this->assertSame([$first->id, $later->id], $response->viewData('categories')->pluck('id')->all());
        $this->patch(route('admin.courses.toggle-status', $course))->assertRedirect();
        $response = $this->get(route('home'))->assertOk();
        $this->assertSame([$later->id], collect($response->viewData('categories'))->pluck('id')->all());
    }

    public static function migrationSchemas(): array
    {
        return ['isolated' => [true], 'fully-migrated' => [false]];
    }

    #[DataProvider('migrationSchemas')]
    public function test_display_order_migration_reverses_index_and_restores_schema(bool $isolated): void
    {
        $owner = DB::connection();
        $schema = $owner->getSchemaBuilder();
        if ($isolated) {
            config(['database.connections.migration_fixture' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
            $schema = DB::connection('migration_fixture')->getSchemaBuilder();
            $schema->create('courses', function (Blueprint $table): void {
                $table->id();
                $table->boolean('is_featured')->default(false);
            });
        }
        $migration = require database_path('migrations/2026_05_04_032707_add_display_order_to_courses_table.php');
        Schema::swap($schema);
        try {
            if ($isolated) {
                $migration->up();
            }
            $columns = $schema->getColumnListing('courses');
            sort($columns);
            for ($cycle = 0; $cycle < 2; $cycle++) {
                $this->assertTrue($schema->hasIndex('courses', 'courses_display_order_index'));
                $migration->down();
                $this->assertFalse($schema->hasColumn('courses', 'display_order'));
                $this->assertFalse($schema->hasIndex('courses', 'courses_display_order_index'));
                $migration->up();
                $after = $schema->getColumnListing('courses');
                sort($after);
                $this->assertSame($columns, $after);
                $indexes = array_filter($schema->getIndexes('courses'), fn (array $index): bool => $index['name'] === 'courses_display_order_index');
                $this->assertCount(1, $indexes);
            }
        } finally {
            Schema::swap($owner->getSchemaBuilder());
        }
        $this->get(route('courses-all'))->assertOk();
    }
}
