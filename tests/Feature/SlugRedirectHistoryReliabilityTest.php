<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\SlugRedirect;
use App\Models\User;
use App\Support\CanonicalUrl;
use App\Support\CmsDateTime;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlugRedirectHistoryReliabilityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

    private CourseCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');

        $this->student = User::factory()->create();
        $this->student->assignRole('Student');

        $this->category = CourseCategory::factory()->create([
            'name' => 'IT & Software',
            'slug' => 'it-and-software',
            'status' => 'active',
        ]);
    }

    /**
     * Test 1 — Course old slug redirects 301 to new slug, and destination returns 200.
     */
    public function test_course_old_slug_redirects_301_to_new_slug_and_destination_returns_200(): void
    {
        $course = Course::factory()->create([
            'name' => 'Basic Computer Course',
            'slug' => 'basic-computer-course',
            'category_id' => $this->category->id,
            'category' => $this->category->name,
            'category_slug' => $this->category->slug,
            'status' => 'active',
        ]);

        $this->get(route('courses-detail', 'basic-computer-course'))->assertOk();

        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'computer-course-pokhara',
        ]))->assertRedirect();

        $this->assertSame('computer-course-pokhara', $course->fresh()->slug);

        $response = $this->get('/courses/basic-computer-course');
        $response->assertStatus(301);
        $response->assertRedirect(route('courses-detail', 'computer-course-pokhara'));

        $this->get(route('courses-detail', 'computer-course-pokhara'))
            ->assertOk()
            ->assertSee($course->name);
    }

    /**
     * Test 2 — Unrelated course update creates no slug history.
     */
    public function test_unrelated_course_update_creates_no_slug_history(): void
    {
        $course = Course::factory()->create([
            'name' => 'Web Development',
            'slug' => 'web-development',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'description' => '<p>Updated description without changing slug.</p>',
        ]))->assertRedirect();

        $this->assertSame(0, SlugRedirect::count());
    }

    /**
     * Test 3 — Course multiple slug changes collapse directly to current canonical slug (A -> B -> C).
     */
    public function test_course_multiple_slug_changes_collapse_directly_to_current_slug(): void
    {
        $course = Course::factory()->create([
            'name' => 'Graphic Design',
            'slug' => 'graphic-design-a',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        // A -> B
        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'graphic-design-b',
        ]))->assertRedirect();

        // B -> C
        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'graphic-design-c',
        ]))->assertRedirect();

        $this->assertSame('graphic-design-c', $course->fresh()->slug);

        // A redirects directly to C
        $resA = $this->get('/courses/graphic-design-a');
        $resA->assertStatus(301);
        $resA->assertRedirect(route('courses-detail', 'graphic-design-c'));

        // B redirects directly to C
        $resB = $this->get('/courses/graphic-design-b');
        $resB->assertStatus(301);
        $resB->assertRedirect(route('courses-detail', 'graphic-design-c'));

        // C renders 200 directly
        $this->get('/courses/graphic-design-c')->assertOk();
    }

    /**
     * Test 4 — Course slug reversion (A -> B -> A) handles canonical and redirects cleanly.
     */
    public function test_course_slug_reversion_a_to_b_to_a_handles_canonical_and_redirects_cleanly(): void
    {
        $course = Course::factory()->create([
            'name' => 'Python Basics',
            'slug' => 'python-course-original',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        // A -> B
        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'python-course-alternate',
        ]))->assertRedirect();

        // B -> A
        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'python-course-original',
        ]))->assertRedirect();

        $this->assertSame('python-course-original', $course->fresh()->slug);

        // A renders 200 directly
        $this->get('/courses/python-course-original')->assertOk();

        // B redirects to A
        $resB = $this->get('/courses/python-course-alternate');
        $resB->assertStatus(301);
        $resB->assertRedirect(route('courses-detail', 'python-course-original'));

        // A must not exist in history as a self-referential redirect
        $this->assertFalse(
            SlugRedirect::where('redirectable_type', Course::class)
                ->where('old_slug', 'python-course-original')
                ->exists()
        );
    }

    /**
     * Test 5 — Inactive or non-public course cannot be exposed via historical slug.
     */
    public function test_inactive_or_non_public_course_cannot_be_exposed_via_historical_slug(): void
    {
        $course = Course::factory()->create([
            'name' => 'Draft Course',
            'slug' => 'draft-course-old',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'draft-course-new',
            'status' => 'inactive',
        ]))->assertRedirect();

        $this->assertSame('inactive', $course->fresh()->status);

        // Old slug must return 404, not redirect to inactive content
        $this->get('/courses/draft-course-old')->assertNotFound();

        // New slug must also return 404
        $this->get('/courses/draft-course-new')->assertNotFound();
    }

    /**
     * Test 6 — Course deletion removes historical redirects and returns 404.
     */
    public function test_course_deletion_removes_historical_redirects_and_returns_404(): void
    {
        $course = Course::factory()->create([
            'name' => 'Deleted Course',
            'slug' => 'deleted-course-old',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'deleted-course-new',
        ]))->assertRedirect();

        $this->assertSame(1, SlugRedirect::where('redirectable_type', Course::class)->count());

        $this->actingAs($this->admin)->delete(route('admin.courses.destroy', $course))->assertRedirect();

        $this->assertSame(0, SlugRedirect::where('redirectable_type', Course::class)->count());

        $this->get('/courses/deleted-course-old')->assertNotFound();
        $this->get('/courses/deleted-course-new')->assertNotFound();
    }

    /**
     * Test 7 — Current canonical course slug wins over historical resolution.
     */
    public function test_current_canonical_course_slug_wins_over_historical_resolution(): void
    {
        $course1 = Course::factory()->create([
            'name' => 'Course 1',
            'slug' => 'shared-slug-name',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        // Course 1 moves away
        $this->actingAs($this->admin)->put(route('admin.courses.update', $course1), $this->coursePayload($course1, [
            'slug' => 'course-1-unique',
        ]))->assertRedirect();

        // Course 2 is created with shared-slug-name directly in database
        $course2 = Course::factory()->create([
            'name' => 'Course 2 Current',
            'slug' => 'shared-slug-name',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        // Requesting /courses/shared-slug-name must render Course 2 (200), not redirect to Course 1
        $this->get('/courses/shared-slug-name')
            ->assertOk()
            ->assertSee('Course 2 Current')
            ->assertDontSee('Course 1');
    }

    /**
     * Test 8 — Course collision validation prevents taking another course's historical slug.
     */
    public function test_course_collision_validation_prevents_taking_another_courses_historical_slug(): void
    {
        $course1 = Course::factory()->create([
            'name' => 'Course 1',
            'slug' => 'history-protected-course-slug',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->put(route('admin.courses.update', $course1), $this->coursePayload($course1, [
            'slug' => 'course-1-renamed',
        ]))->assertRedirect();

        $course2 = Course::factory()->create([
            'name' => 'Course 2',
            'slug' => 'course-2-original',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        // Course 2 attempts to use Course 1's historical slug
        $response = $this->actingAs($this->admin)->put(route('admin.courses.update', $course2), $this->coursePayload($course2, [
            'slug' => 'history-protected-course-slug',
        ]));

        $response->assertSessionHasErrors(['slug']);
        $this->assertSame('course-2-original', $course2->fresh()->slug);
    }

    /**
     * Test 9 — Course redirect preserves query string parameters for marketing attribution.
     */
    public function test_course_redirect_preserves_query_string_parameters_for_attribution(): void
    {
        $course = Course::factory()->create([
            'name' => 'Marketing Course',
            'slug' => 'marketing-old-slug',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'marketing-new-slug',
        ]))->assertRedirect();

        $response = $this->get('/courses/marketing-old-slug?utm_source=facebook&utm_campaign=winter2026&ref=ad123');
        $response->assertStatus(301);

        $location = $response->headers->get('Location');
        $this->assertNotNull($location);
        $this->assertStringStartsWith(route('courses-detail', 'marketing-new-slug'), $location);

        parse_str(parse_url($location, PHP_URL_QUERY) ?? '', $queryParams);
        $this->assertSame('facebook', $queryParams['utm_source'] ?? null);
        $this->assertSame('winter2026', $queryParams['utm_campaign'] ?? null);
        $this->assertSame('ad123', $queryParams['ref'] ?? null);
    }

    /**
     * Test 10 — Blog old slug redirects 301 to new slug, and destination returns 200.
     */
    public function test_blog_old_slug_redirects_301_to_new_slug_and_destination_returns_200(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Initial Blog Guide',
            'slug' => 'initial-blog-guide',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('blog-detail', 'initial-blog-guide'))->assertOk();

        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Initial Blog Guide',
            'slug' => 'updated-blog-guide',
            'content' => '<p>Article body content.</p>',
            'status' => 'published',
        ])->assertRedirect();

        $this->assertSame('updated-blog-guide', $post->fresh()->slug);

        $response = $this->get('/blog/initial-blog-guide');
        $response->assertStatus(301);
        $response->assertRedirect(route('blog-detail', 'updated-blog-guide'));

        $this->get(route('blog-detail', 'updated-blog-guide'))
            ->assertOk()
            ->assertSee($post->title);
    }

    /**
     * Test 11 — Unrelated blog update creates no slug history.
     */
    public function test_unrelated_blog_update_creates_no_slug_history(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Stable Blog Guide',
            'slug' => 'stable-blog-guide',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Stable Blog Guide',
            'slug' => 'stable-blog-guide',
            'content' => '<p>Updated content only.</p>',
            'status' => 'published',
        ])->assertRedirect();

        $this->assertSame(0, SlugRedirect::count());
    }

    /**
     * Test 12 — Blog multiple slug changes collapse directly to current canonical slug (A -> B -> C).
     */
    public function test_blog_multiple_slug_changes_collapse_directly_to_current_slug(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Article Evolution',
            'slug' => 'article-slug-a',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        // A -> B
        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Article Evolution',
            'slug' => 'article-slug-b',
            'content' => '<p>Body</p>',
            'status' => 'published',
        ])->assertRedirect();

        // B -> C
        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Article Evolution',
            'slug' => 'article-slug-c',
            'content' => '<p>Body</p>',
            'status' => 'published',
        ])->assertRedirect();

        $this->assertSame('article-slug-c', $post->fresh()->slug);

        // A redirects to C
        $resA = $this->get('/blog/article-slug-a');
        $resA->assertStatus(301);
        $resA->assertRedirect(route('blog-detail', 'article-slug-c'));

        // B redirects to C
        $resB = $this->get('/blog/article-slug-b');
        $resB->assertStatus(301);
        $resB->assertRedirect(route('blog-detail', 'article-slug-c'));

        // C renders 200
        $this->get('/blog/article-slug-c')->assertOk();
    }

    /**
     * Test 13 — Blog slug reversion (A -> B -> A) handles canonical and redirects cleanly.
     */
    public function test_blog_slug_reversion_a_to_b_to_a_handles_canonical_and_redirects_cleanly(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Reversion Article',
            'slug' => 'article-slug-alpha',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        // A -> B
        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Reversion Article',
            'slug' => 'article-slug-beta',
            'content' => '<p>Body</p>',
            'status' => 'published',
        ])->assertRedirect();

        // B -> A
        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Reversion Article',
            'slug' => 'article-slug-alpha',
            'content' => '<p>Body</p>',
            'status' => 'published',
        ])->assertRedirect();

        $this->assertSame('article-slug-alpha', $post->fresh()->slug);

        // Alpha renders directly
        $this->get('/blog/article-slug-alpha')->assertOk();

        // Beta redirects to Alpha
        $resB = $this->get('/blog/article-slug-beta');
        $resB->assertStatus(301);
        $resB->assertRedirect(route('blog-detail', 'article-slug-alpha'));

        // Alpha must not remain in history
        $this->assertFalse(
            SlugRedirect::where('redirectable_type', BlogPost::class)
                ->where('old_slug', 'article-slug-alpha')
                ->exists()
        );
    }

    /**
     * Test 14 — Draft or unpublished blog cannot be exposed through historical slug.
     */
    public function test_draft_or_unpublished_blog_cannot_be_exposed_through_historical_slug(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Draft Blog',
            'slug' => 'draft-blog-old',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Draft Blog',
            'slug' => 'draft-blog-new',
            'content' => '<p>Body</p>',
            'status' => 'draft',
        ])->assertRedirect();

        $this->assertSame('draft', $post->fresh()->status);

        $this->get('/blog/draft-blog-old')->assertNotFound();
        $this->get('/blog/draft-blog-new')->assertNotFound();
    }

    /**
     * Test 15 — Scheduled blog redirect respects GE-0B publication timestamp.
     */
    public function test_scheduled_blog_redirect_respects_ge0b_publication_time(): void
    {
        Carbon::setTestNow('2026-10-05 09:00:00');

        $post = BlogPost::factory()->create([
            'title' => 'Scheduled Blog',
            'slug' => 'scheduled-old-slug',
            'status' => 'published',
            'published_at' => Carbon::parse('2026-10-05 10:00:00'),
        ]);

        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Scheduled Blog',
            'slug' => 'scheduled-new-slug',
            'content' => '<p>Body</p>',
            'status' => 'published',
            'published_at' => CmsDateTime::forStaffInput($post->published_at),
        ])->assertRedirect();

        try {
            // At 09:30:00 (before publication), neither old nor new slug is publicly available
            Carbon::setTestNow('2026-10-05 09:30:00');
            $this->get('/blog/scheduled-old-slug')->assertNotFound();
            $this->get('/blog/scheduled-new-slug')->assertNotFound();

            // At 10:01:00 (after publication), old slug redirects 301 to new slug, and new slug renders 200
            Carbon::setTestNow('2026-10-05 10:01:00');
            $response = $this->get('/blog/scheduled-old-slug');
            $response->assertStatus(301);
            $response->assertRedirect(route('blog-detail', 'scheduled-new-slug'));

            $this->get('/blog/scheduled-new-slug')->assertOk();
        } finally {
            Carbon::setTestNow();
        }
    }

    /**
     * Test 16 — Deleted blog history cannot expose nonexistent article.
     */
    public function test_deleted_blog_history_cannot_expose_nonexistent_article(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Deleted Article',
            'slug' => 'deleted-article-old',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Deleted Article',
            'slug' => 'deleted-article-new',
            'content' => '<p>Body</p>',
            'status' => 'published',
        ])->assertRedirect();

        $this->assertSame(1, SlugRedirect::where('redirectable_type', BlogPost::class)->count());

        $this->actingAs($this->admin)->delete(route('admin.blog.destroy', $post))->assertRedirect();

        $this->assertSame(0, SlugRedirect::where('redirectable_type', BlogPost::class)->count());

        $this->get('/blog/deleted-article-old')->assertNotFound();
        $this->get('/blog/deleted-article-new')->assertNotFound();
    }

    /**
     * Test 17 — Blog collision validation prevents taking another article's historical slug.
     */
    public function test_blog_collision_validation_prevents_taking_another_articles_historical_slug(): void
    {
        $post1 = BlogPost::factory()->create([
            'title' => 'Article 1',
            'slug' => 'history-protected-article-slug',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->actingAs($this->admin)->put(route('admin.blog.update', $post1), [
            'title' => 'Article 1',
            'slug' => 'article-1-renamed',
            'content' => '<p>Body</p>',
            'status' => 'published',
        ])->assertRedirect();

        $post2 = BlogPost::factory()->create([
            'title' => 'Article 2',
            'slug' => 'article-2-original',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        // Post 2 attempts to use Post 1's historical slug
        $response = $this->actingAs($this->admin)->put(route('admin.blog.update', $post2), [
            'title' => 'Article 2',
            'slug' => 'history-protected-article-slug',
            'content' => '<p>Body</p>',
            'status' => 'published',
        ]);

        $response->assertSessionHasErrors(['slug']);
        $this->assertSame('article-2-original', $post2->fresh()->slug);
    }

    /**
     * Test 18 — Blog redirect preserves query string parameters.
     */
    public function test_blog_redirect_preserves_query_string_parameters(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Attribution Blog',
            'slug' => 'attribution-blog-old',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Attribution Blog',
            'slug' => 'attribution-blog-new',
            'content' => '<p>Body</p>',
            'status' => 'published',
        ])->assertRedirect();

        $response = $this->get('/blog/attribution-blog-old?utm_source=newsletter&utm_medium=email');
        $response->assertStatus(301);

        $location = $response->headers->get('Location');
        $this->assertNotNull($location);
        $this->assertStringStartsWith(route('blog-detail', 'attribution-blog-new'), $location);

        parse_str(parse_url($location, PHP_URL_QUERY) ?? '', $queryParams);
        $this->assertSame('newsletter', $queryParams['utm_source'] ?? null);
        $this->assertSame('email', $queryParams['utm_medium'] ?? null);
    }

    /**
     * Test 19 — Sitemap contains only current canonical slugs and excludes historical slugs.
     */
    public function test_sitemap_contains_only_current_canonical_slugs_and_excludes_historical_slugs(): void
    {
        cache()->flush();

        $course = Course::factory()->create([
            'name' => 'Sitemap Course',
            'slug' => 'sitemap-course-old',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'sitemap-course-new',
        ]))->assertRedirect();

        $post = BlogPost::factory()->create([
            'title' => 'Sitemap Post',
            'slug' => 'sitemap-post-old',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->actingAs($this->admin)->put(route('admin.blog.update', $post), [
            'title' => 'Sitemap Post',
            'slug' => 'sitemap-post-new',
            'content' => '<p>Body</p>',
            'status' => 'published',
        ])->assertRedirect();

        $sitemapXml = $this->get(route('sitemap'))->assertOk()->getContent();

        $this->assertStringContainsString(CanonicalUrl::route('courses-detail', ['slug' => 'sitemap-course-new']), $sitemapXml);
        $this->assertStringNotContainsString('sitemap-course-old', $sitemapXml);

        $this->assertStringContainsString(CanonicalUrl::route('blog-detail', ['slug' => 'sitemap-post-new']), $sitemapXml);
        $this->assertStringNotContainsString('sitemap-post-old', $sitemapXml);
    }

    /**
     * Test 20 — Destination page canonical tag points to current canonical URL.
     */
    public function test_destination_page_canonical_tag_points_to_current_canonical_url(): void
    {
        $course = Course::factory()->create([
            'name' => 'Canonical Course',
            'slug' => 'canonical-course-active',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        $this->get(route('courses-detail', 'canonical-course-active'))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('courses-detail', 'canonical-course-active').'">', false);

        $post = BlogPost::factory()->create([
            'title' => 'Canonical Post',
            'slug' => 'canonical-post-active',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('blog-detail', 'canonical-post-active'))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('blog-detail', 'canonical-post-active').'">', false);
    }

    /**
     * Test 21 — Unauthorized user cannot change slug through CMS.
     */
    public function test_unauthorized_user_cannot_change_slug_through_cms(): void
    {
        $course = Course::factory()->create([
            'name' => 'Protected Course',
            'slug' => 'protected-course-slug',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        // Guest cannot update
        $this->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'hacked-course-slug',
        ]))->assertRedirect();

        // Student cannot update
        $this->actingAs($this->student)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'hacked-course-slug',
        ]))->assertForbidden();

        $this->assertSame('protected-course-slug', $course->fresh()->slug);
    }

    /**
     * Test 22 — Redirect target cannot become an external open redirect.
     */
    public function test_redirect_target_cannot_become_external_open_redirect(): void
    {
        $course = Course::factory()->create([
            'name' => 'Safety Course',
            'slug' => 'safety-course-old',
            'category_id' => $this->category->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->coursePayload($course, [
            'slug' => 'safety-course-new',
        ]))->assertRedirect();

        // Query string attempting open redirect injection
        $response = $this->get('/courses/safety-course-old?redirect=https://evil.example.com');
        $response->assertStatus(301);

        // Target must remain within application domain route
        $location = $response->headers->get('Location');
        $this->assertNotNull($location);
        $this->assertStringStartsWith(route('courses-detail', 'safety-course-new'), $location);
        $this->assertStringNotContainsString('evil.example.com/', parse_url($location, PHP_URL_HOST) ?? '');
    }

    /**
     * Test 23 — Artificially orphaned course redirect returns 404 without performing database mutation.
     */
    public function test_artificially_orphaned_course_redirect_returns_404_without_database_mutation(): void
    {
        $orphan = SlugRedirect::create([
            'redirectable_type' => Course::class,
            'redirectable_id' => 999999,
            'old_slug' => 'artificial-orphan-course-slug',
        ]);
        $beforeCount = SlugRedirect::count();

        $response = $this->get('/courses/artificial-orphan-course-slug');

        $response->assertNotFound();
        $this->assertNull($response->headers->get('Location'));

        $this->assertSame($beforeCount, SlugRedirect::count());
        $this->assertDatabaseHas('slug_redirects', [
            'id' => $orphan->id,
            'old_slug' => 'artificial-orphan-course-slug',
        ]);
    }

    /**
     * Test 24 — Artificially orphaned blog redirect returns 404 without performing database mutation.
     */
    public function test_artificially_orphaned_blog_redirect_returns_404_without_database_mutation(): void
    {
        $orphan = SlugRedirect::create([
            'redirectable_type' => BlogPost::class,
            'redirectable_id' => 999999,
            'old_slug' => 'artificial-orphan-blog-slug',
        ]);
        $beforeCount = SlugRedirect::count();

        $response = $this->get('/blog/artificial-orphan-blog-slug');

        $response->assertNotFound();
        $this->assertNull($response->headers->get('Location'));

        $this->assertSame($beforeCount, SlugRedirect::count());
        $this->assertDatabaseHas('slug_redirects', [
            'id' => $orphan->id,
            'old_slug' => 'artificial-orphan-blog-slug',
        ]);
    }

    /**
     * Helper to build a valid Course payload for updates.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function coursePayload(Course $course, array $overrides = []): array
    {
        return array_merge([
            'name' => $course->name,
            'slug' => $course->slug,
            'category_id' => $course->category_id,
            'price' => 'Rs. 10,000',
            'duration' => '6 Weeks',
            'instructor' => 'Expert Faculty',
            'capacity' => '20 Seats',
            'description' => '<p>Course description</p>',
            'course_outline' => '<ul><li>Outline item</li></ul>',
            'status' => 'active',
        ], $overrides);
    }
}
