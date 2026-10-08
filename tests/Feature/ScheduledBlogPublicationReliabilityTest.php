<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\User;
use App\Support\CanonicalUrl;
use App\Support\PublicSiteCache;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class ScheduledBlogPublicationReliabilityTest extends TestCase
{
    use DatabaseMigrations;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
    }

    /**
     * Test 1 — Scheduled direct publication.
     * Future blog is not publicly accessible before published_at (404).
     * At/after publication time it becomes publicly accessible (200).
     */
    public function test_scheduled_direct_publication(): void
    {
        Carbon::setTestNow('2026-10-05 09:50:00');

        $post = BlogPost::factory()->create([
            'title' => 'Scheduled Direct Guide',
            'slug' => 'scheduled-direct-guide',
            'status' => 'published',
            'published_at' => Carbon::parse('2026-10-05 10:00:00'),
        ]);

        $this->get(route('blog-detail', $post->slug))
            ->assertNotFound();

        Carbon::setTestNow('2026-10-05 10:00:00');

        $this->get(route('blog-detail', $post->slug))
            ->assertOk()
            ->assertSee('Scheduled Direct Guide');
    }

    /**
     * Test 2 — Homepage cache boundary.
     * 1. Populate homepage cache before future blog publication.
     * 2. Advance test time to publication timestamp.
     * 3. Request homepage.
     * 4. Newly public blog appears in homepage cached posts without manual cache clear.
     */
    public function test_homepage_cache_boundary(): void
    {
        Carbon::setTestNow('2026-10-05 09:50:00');
        cache()->flush();

        $post = BlogPost::factory()->create([
            'title' => 'Upcoming Homepage Feature',
            'slug' => 'upcoming-homepage-feature',
            'status' => 'published',
            'published_at' => Carbon::parse('2026-10-05 10:00:00'),
        ]);

        // 1. Populate homepage cache before publication
        $this->get(route('home'))->assertOk();
        $initialCachedPosts = collect(cache()->get('homepage_data')['posts'] ?? []);
        $this->assertFalse(
            $initialCachedPosts->contains(fn ($p) => ($p['slug'] ?? null) === $post->slug),
            'Future blog must not appear in homepage cache before published_at'
        );

        // 2. Advance test time past publication
        Carbon::setTestNow('2026-10-05 10:01:00');

        // 3. Request homepage without manual cache clear
        $response = $this->get(route('home'))->assertOk();

        // 4. Assert newly public blog appears in homepage cache and viewData
        $refreshedCachedPosts = collect(cache()->get('homepage_data')['posts'] ?? []);
        $this->assertTrue(
            $refreshedCachedPosts->contains(fn ($p) => ($p['slug'] ?? null) === $post->slug),
            'Newly published blog must automatically appear in homepage cache after schedule timestamp'
        );

        $viewPosts = collect($response->viewData('posts') ?? []);
        $this->assertTrue(
            $viewPosts->contains(fn ($p) => ($p->slug ?? null) === $post->slug),
            'Newly published blog must be passed in viewData posts to homepage'
        );
    }

    /**
     * Test 3 — Blog index.
     * Scheduled blog appears on /blog at the correct publication time.
     */
    public function test_blog_index_scheduled_publication(): void
    {
        Carbon::setTestNow('2026-10-05 09:59:00');

        $post = BlogPost::factory()->create([
            'title' => 'Blog Index Scheduled Article',
            'slug' => 'blog-index-scheduled-article',
            'status' => 'published',
            'published_at' => Carbon::parse('2026-10-05 10:00:00'),
        ]);

        $this->get(route('blog'))
            ->assertOk()
            ->assertDontSee('Blog Index Scheduled Article');

        Carbon::setTestNow('2026-10-05 10:00:00');

        $this->get(route('blog'))
            ->assertOk()
            ->assertSee('Blog Index Scheduled Article');
    }

    /**
     * Test 4 — Sitemap cache boundary.
     * 1. Cache sitemap before publication.
     * 2. Advance test time.
     * 3. Request sitemap after publication.
     * 4. Blog URL is included without manual cache clear.
     */
    public function test_sitemap_cache_boundary(): void
    {
        Carbon::setTestNow('2026-10-05 09:50:00');
        cache()->flush();

        $post = BlogPost::factory()->create([
            'title' => 'Sitemap Scheduled Article',
            'slug' => 'sitemap-scheduled-article',
            'status' => 'published',
            'published_at' => Carbon::parse('2026-10-05 10:00:00'),
        ]);

        $postUrl = CanonicalUrl::route('blog-detail', ['slug' => $post->slug]);

        // 1. Cache sitemap before publication
        $initialSitemap = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertStringNotContainsString($postUrl, $initialSitemap);

        // Verify cache key exists in cache
        $cacheKey = 'sitemap_xml_'.hash('xxh128', CanonicalUrl::baseUrl());
        $this->assertTrue(cache()->has($cacheKey), 'Sitemap must be cached');

        // 2. Advance test time to after publication
        Carbon::setTestNow('2026-10-05 10:01:00');

        // 3. Request sitemap after publication without manual cache clear
        $newSitemap = $this->get(route('sitemap'))->assertOk()->getContent();

        // 4. Blog URL is now included
        $this->assertStringContainsString($postUrl, $newSitemap);
    }

    /**
     * Test 5 — Future article remains excluded from all public surfaces.
     */
    public function test_future_article_remains_excluded_from_all_public_surfaces(): void
    {
        Carbon::setTestNow('2026-10-05 10:00:00');
        cache()->flush();

        $futurePost = BlogPost::factory()->create([
            'title' => 'Distant Future Article',
            'slug' => 'distant-future-article',
            'status' => 'published',
            'published_at' => Carbon::parse('2026-10-20 10:00:00'),
        ]);

        $postUrl = CanonicalUrl::route('blog-detail', ['slug' => $futurePost->slug]);

        // Public detail is 404
        $this->get(route('blog-detail', $futurePost->slug))->assertNotFound();

        // Blog index does not contain title
        $this->get(route('blog'))->assertDontSee('Distant Future Article');

        // Homepage does not contain in cached posts
        $this->get(route('home'))->assertOk();
        $cachedPosts = collect(cache()->get('homepage_data')['posts'] ?? []);
        $this->assertFalse($cachedPosts->contains(fn ($p) => ($p['slug'] ?? null) === $futurePost->slug));

        // Sitemap does not contain URL
        $sitemap = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertStringNotContainsString($postUrl, $sitemap);
    }

    /**
     * Test 6 — Admin publish-now invalidation.
     * Populate relevant caches, publish a blog immediately via Admin, caches update immediately.
     */
    public function test_admin_publish_now_invalidates_relevant_caches(): void
    {
        Carbon::setTestNow('2026-10-05 10:00:00');
        cache()->flush();

        $draft = BlogPost::factory()->draft()->create([
            'title' => 'Staff Ready Article',
            'slug' => 'staff-ready-article',
            'published_at' => null,
        ]);

        // Populate homepage and sitemap caches
        $this->get(route('home'))->assertOk();
        $this->get(route('sitemap'))->assertOk();

        // Admin publishes now via update
        $this->actingAs($this->admin)->put(route('admin.blog.update', $draft->id), [
            'title' => 'Staff Ready Article',
            'slug' => 'staff-ready-article',
            'content' => '<p>Now published content.</p>',
            'status' => 'published',
            'published_at' => '2026-10-05 10:00',
        ])->assertRedirect(route('admin.blog.index'));

        // Direct route is accessible immediately
        $this->get(route('blog-detail', 'staff-ready-article'))
            ->assertOk()
            ->assertSee('Staff Ready Article');

        // Homepage cache is regenerated and contains the article
        $this->get(route('home'))->assertOk();
        $cachedPosts = collect(cache()->get('homepage_data')['posts'] ?? []);
        $this->assertTrue($cachedPosts->contains(fn ($p) => ($p['slug'] ?? null) === 'staff-ready-article'));

        // Sitemap cache is regenerated and contains URL
        $postUrl = CanonicalUrl::route('blog-detail', ['slug' => 'staff-ready-article']);
        $sitemap = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertStringContainsString($postUrl, $sitemap);
    }

    /**
     * Test 7 — Reschedule from earlier to later.
     * Changing publication from earlier to later must not leave article publicly visible.
     */
    public function test_reschedule_earlier_to_later_invalidates_stale_cache(): void
    {
        Carbon::setTestNow('2026-10-05 10:00:00');
        cache()->flush();

        $post = BlogPost::factory()->create([
            'title' => 'Rescheduled Blog',
            'slug' => 'rescheduled-blog',
            'status' => 'published',
            'published_at' => Carbon::parse('2026-10-05 09:00:00'),
        ]);

        // Populate caches while it is public
        $this->get(route('blog-detail', $post->slug))->assertOk();
        $this->get(route('home'))->assertOk();
        $this->get(route('sitemap'))->assertOk();

        // Admin reschedules to future
        $this->actingAs($this->admin)->put(route('admin.blog.update', $post->id), [
            'title' => 'Rescheduled Blog',
            'slug' => 'rescheduled-blog',
            'content' => '<p>Updated content.</p>',
            'status' => 'published',
            'published_at' => '2026-10-10 10:00',
        ])->assertRedirect(route('admin.blog.index'));

        // Direct route must be 404 now
        $this->get(route('blog-detail', $post->slug))->assertNotFound();

        // Homepage cache must not have it
        $this->get(route('home'))->assertOk();
        $cachedPosts = collect(cache()->get('homepage_data')['posts'] ?? []);
        $this->assertFalse($cachedPosts->contains(fn ($p) => ($p['slug'] ?? null) === $post->slug));

        // Sitemap must not have it
        $postUrl = CanonicalUrl::route('blog-detail', ['slug' => $post->slug]);
        $sitemap = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertStringNotContainsString($postUrl, $sitemap);
    }

    /**
     * Test 8 — Unpublish / inactivate.
     * A previously public article must disappear immediately from cached public surfaces.
     */
    public function test_unpublish_removes_article_from_cached_surfaces(): void
    {
        Carbon::setTestNow('2026-10-05 10:00:00');
        cache()->flush();

        $post = BlogPost::factory()->create([
            'title' => 'Retracted Article',
            'slug' => 'retracted-article',
            'status' => 'published',
            'published_at' => Carbon::parse('2026-10-05 09:00:00'),
        ]);

        // Populate caches
        $this->get(route('home'))->assertOk();
        $this->get(route('sitemap'))->assertOk();

        // Admin toggles status to draft
        $this->actingAs($this->admin)
            ->patch(route('admin.blog.toggle-status', $post->id))
            ->assertRedirect();

        $this->assertSame('draft', $post->fresh()->status);

        // Direct route must now return 404
        $this->get(route('blog-detail', $post->slug))->assertNotFound();

        // Homepage cache must not have it
        $this->get(route('home'))->assertOk();
        $cachedPosts = collect(cache()->get('homepage_data')['posts'] ?? []);
        $this->assertFalse($cachedPosts->contains(fn ($p) => ($p['slug'] ?? null) === $post->slug));

        // Sitemap must not have it
        $postUrl = CanonicalUrl::route('blog-detail', ['slug' => $post->slug]);
        $sitemap = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertStringNotContainsString($postUrl, $sitemap);
    }

    /**
     * Test 9 — Nepal timezone consistency.
     * Verify publication boundary using the application's Nepal timezone convention.
     */
    public function test_nepal_timezone_scheduling_consistency(): void
    {
        // 10:00 AM Nepal time (+05:45) is 04:15 AM UTC
        $nepalScheduledString = '2026-10-05T10:00';
        $utcScheduledTime = Carbon::parse('2026-10-05 10:00:00', 'Asia/Kathmandu')->utc();

        // Admin enters scheduled time in Nepal timezone
        $this->actingAs($this->admin)->post(route('admin.blog.store'), [
            'title' => 'Kathmandu Timezone Article',
            'slug' => 'kathmandu-timezone-article',
            'content' => '<p>Nepal time content.</p>',
            'status' => 'published',
            'published_at' => $nepalScheduledString,
        ])->assertRedirect(route('admin.blog.index'));

        $post = BlogPost::where('slug', 'kathmandu-timezone-article')->firstOrFail();
        $this->assertTrue($post->published_at->equalTo($utcScheduledTime));

        // 1 second before Nepal publication time (09:59:59 Nepal time = 04:14:59 UTC)
        Carbon::setTestNow($utcScheduledTime->copy()->subSecond());
        $this->get(route('blog-detail', $post->slug))->assertNotFound();

        // At exact Nepal publication time (10:00:00 Nepal time = 04:15:00 UTC)
        Carbon::setTestNow($utcScheduledTime);
        $this->get(route('blog-detail', $post->slug))
            ->assertOk()
            ->assertSee('Kathmandu Timezone Article');
    }

    /**
     * Test 10 — Preview isolation.
     * Preview of future/draft blog does not poison public cache or sitemap.
     */
    public function test_preview_isolation_does_not_poison_public_cache_or_sitemap(): void
    {
        Carbon::setTestNow('2026-10-05 10:00:00');
        cache()->flush();

        $draft = BlogPost::factory()->draft()->create([
            'title' => 'Secret Preview Article',
            'slug' => 'secret-preview-article',
            'published_at' => Carbon::parse('2026-10-25 10:00:00'),
        ]);

        // Staff can preview with noindex header
        $previewResponse = $this->actingAs($this->admin)
            ->get(route('admin.blog.preview', $draft->id))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertSee('Secret Preview Article');

        // Public visitor cannot access preview route
        auth()->logout();
        $this->get(route('admin.blog.preview', $draft->id))->assertRedirect(route('login'));

        // Public detail is 404
        $this->get(route('blog-detail', $draft->slug))->assertNotFound();

        // Public homepage does not contain previewed draft
        $this->get(route('home'))->assertOk();
        $cachedPosts = collect(cache()->get('homepage_data')['posts'] ?? []);
        $this->assertFalse($cachedPosts->contains(fn ($p) => ($p['slug'] ?? null) === $draft->slug));

        // Public sitemap does not contain previewed draft
        $postUrl = CanonicalUrl::route('blog-detail', ['slug' => $draft->slug]);
        $sitemap = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertStringNotContainsString($postUrl, $sitemap);
    }

    /**
     * Test 11 — Direct TTL calculation and safe lower bounds.
     */
    public function test_effective_cache_ttl_and_safe_lower_bounds(): void
    {
        Carbon::setTestNow('2026-10-05 10:00:00');

        // With no scheduled blogs, default maximum TTLs are returned
        BlogPost::query()->delete();
        $this->assertSame(3600, PublicSiteCache::secondsUntilBlogTransition(3600));
        $this->assertSame(86400, PublicSiteCache::secondsUntilSitemapTransition());

        // Blog scheduled 600 seconds from now
        $post = BlogPost::factory()->create([
            'status' => 'published',
            'published_at' => now()->addSeconds(600),
        ]);

        $homepageTtl = PublicSiteCache::secondsUntilHomepageTransition();
        $this->assertLessThanOrEqual(601, $homepageTtl);
        $this->assertGreaterThanOrEqual(599, $homepageTtl);

        $sitemapTtl = PublicSiteCache::secondsUntilSitemapTransition();
        $this->assertLessThanOrEqual(601, $sitemapTtl);
        $this->assertGreaterThanOrEqual(599, $sitemapTtl);

        // Edge case: blog scheduled in 1 second
        $post->update(['published_at' => now()->addSecond()]);
        $this->assertGreaterThanOrEqual(1, PublicSiteCache::secondsUntilHomepageTransition());
        $this->assertLessThanOrEqual(3, PublicSiteCache::secondsUntilHomepageTransition());

        // Edge case: safe lower bound when publication timestamp has just arrived
        $post->update(['published_at' => now()]);
        // Since published_at <= now, it is now publicly visible, not scheduled in future
        $this->assertSame(3600, PublicSiteCache::secondsUntilBlogTransition(3600));
    }
}
