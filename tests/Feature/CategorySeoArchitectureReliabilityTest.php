<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategorySeoArchitectureReliabilityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');

        $this->staff = User::factory()->create();
        $this->staff->assignRole('Staff');

        cache()->flush();
    }

    /**
     * Scenario 1: Main /courses permanently redirects to /courses-all.
     */
    public function test_main_courses_route_permanently_redirects_to_courses_all(): void
    {
        $this->get('/courses')
            ->assertStatus(301)
            ->assertRedirect(route('courses-all'));
    }

    /**
     * Scenario 2: Main catalogue indexability, self-canonical, and structured data remain correct.
     */
    public function test_main_catalogue_indexability_canonical_and_structured_data(): void
    {
        config()->set('app.url', 'https://goldeneye.example');

        $category = CourseCategory::factory()->create(['status' => 'active']);
        Course::factory()->count(3)->create([
            'status' => 'active',
            'category_id' => $category->id,
            'category' => $category->name,
            'category_slug' => $category->slug,
        ]);

        $response = $this->get('/courses-all');
        $response->assertOk();

        $html = $response->getContent();

        $this->assertSame(['https://goldeneye.example/courses-all'], $this->extractLinks($html, 'canonical'));
        $this->assertNotSame('noindex, follow', $this->extractMeta($html, 'robots'));
        $this->assertStringContainsString('https://schema.org', $html);
        $this->assertStringContainsString('"@type": "ItemList"', $html);
    }

    /**
     * Scenario 3: Category-filtered state works for users and filters matching courses.
     */
    public function test_category_filtered_state_works_for_users_and_filters_courses(): void
    {
        $categoryA = CourseCategory::factory()->create([
            'name' => 'Computer Classes',
            'slug' => 'computer-classes',
            'status' => 'active',
            'order_priority' => 1,
        ]);
        $categoryB = CourseCategory::factory()->create([
            'name' => 'Language Classes',
            'slug' => 'language-classes',
            'status' => 'active',
            'order_priority' => 2,
        ]);

        $courseA = Course::factory()->create([
            'name' => 'Advanced Diploma in Computer Science',
            'slug' => 'advanced-diploma-computer-science',
            'status' => 'active',
            'category_id' => $categoryA->id,
            'category' => $categoryA->name,
            'category_slug' => $categoryA->slug,
        ]);

        $courseB = Course::factory()->create([
            'name' => 'JLPT N5 Japanese Course',
            'slug' => 'jlpt-n5-japanese-course',
            'status' => 'active',
            'category_id' => $categoryB->id,
            'category' => $categoryB->name,
            'category_slug' => $categoryB->slug,
        ]);

        $response = $this->get(route('courses-all', ['category' => 'computer-classes']));
        $response->assertOk()
            ->assertSee($courseA->name)
            ->assertDontSee($courseB->name)
            ->assertSee('Active filters:')
            ->assertSee('Category: Computer Classes');
    }

    /**
     * Scenario 4: Category-filtered state has noindex robots protection.
     */
    public function test_category_filtered_state_has_noindex_robots_protection(): void
    {
        $category = CourseCategory::factory()->create([
            'slug' => 'test-category-noindex',
            'status' => 'active',
        ]);
        Course::factory()->create([
            'status' => 'active',
            'category_id' => $category->id,
        ]);

        $html = $this->get(route('courses-all', ['category' => 'test-category-noindex']))
            ->assertOk()
            ->getContent();

        $this->assertSame('noindex, follow', $this->extractMeta($html, 'robots'));
    }

    /**
     * Scenario 5: Category-filtered state canonicalizes to the clean catalogue.
     */
    public function test_category_filtered_state_canonicalizes_to_clean_catalogue(): void
    {
        config()->set('app.url', 'https://goldeneye.example');

        $category = CourseCategory::factory()->create([
            'slug' => 'test-category-canonical',
            'status' => 'active',
        ]);
        Course::factory()->create([
            'status' => 'active',
            'category_id' => $category->id,
        ]);

        $html = $this->get(route('courses-all', ['category' => 'test-category-canonical']))
            ->assertOk()
            ->getContent();

        $this->assertSame(['https://goldeneye.example/courses-all'], $this->extractLinks($html, 'canonical'));
    }

    /**
     * Scenario 6: Category SEO metadata does not falsely replace primary catalogue metadata.
     */
    public function test_category_seo_metadata_does_not_falsely_replace_catalogue_metadata(): void
    {
        SiteSetting::updateOrCreate(
            ['key' => 'courses_title'],
            ['value' => 'Authoritative Catalogue Title | Golden Eye Academy', 'type' => 'text'],
        );
        SiteSetting::updateOrCreate(
            ['key' => 'courses_subtitle'],
            ['value' => 'Authoritative catalogue subtitle and description.', 'type' => 'text'],
        );

        $category = CourseCategory::factory()->create([
            'name' => 'Fictional Category',
            'slug' => 'fictional-category',
            'status' => 'active',
            'meta_title' => 'Misleading Category Meta Title',
            'meta_description' => 'Misleading category meta description.',
            'meta_keywords' => 'misleading, keywords',
            'aeo_summary' => 'Misleading AEO summary.',
        ]);
        Course::factory()->create([
            'status' => 'active',
            'category_id' => $category->id,
        ]);

        $filteredHtml = $this->get(route('courses-all', ['category' => 'fictional-category']))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('Authoritative Catalogue Title | Golden Eye Academy', $filteredHtml);
        $this->assertStringNotContainsString('Misleading Category Meta Title', $filteredHtml);
        $this->assertStringNotContainsString('Misleading category meta description', $filteredHtml);
    }

    /**
     * Scenario 7: Sitemap excludes filter and category-facet URLs.
     */
    public function test_sitemap_excludes_category_filter_urls_and_redirects(): void
    {
        $category = CourseCategory::factory()->create(['slug' => 'sitemap-category', 'status' => 'active']);
        $course = Course::factory()->create([
            'slug' => 'sitemap-course',
            'status' => 'active',
            'category_id' => $category->id,
        ]);

        $sitemapContent = $this->get(route('sitemap'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString(route('courses-all'), $sitemapContent);
        $this->assertStringContainsString(route('courses-detail', $course->slug), $sitemapContent);
        $this->assertStringNotContainsString('category=', $sitemapContent);
        $this->assertStringNotContainsString(route('course-category', $category->slug), $sitemapContent);
    }

    /**
     * Scenario 8: Inactive category does not expose public courses.
     */
    public function test_inactive_category_hides_its_courses_publicly_and_in_filtering(): void
    {
        $category = CourseCategory::factory()->create([
            'name' => 'Draft Category',
            'slug' => 'draft-category',
            'status' => 'inactive',
        ]);

        $course = Course::factory()->create([
            'name' => 'Private Inactive Category Course',
            'slug' => 'private-inactive-course',
            'status' => 'active',
            'category_id' => $category->id,
        ]);

        // General catalogue should not list it
        $this->get(route('courses-all'))
            ->assertOk()
            ->assertDontSee($course->name);

        // Course detail should 404
        $this->get(route('courses-detail', $course->slug))
            ->assertNotFound();

        // Filtering by inactive category slug yields 0 matching courses
        $this->get(route('courses-all', ['category' => 'draft-category']))
            ->assertOk()
            ->assertDontSee($course->name)
            ->assertSee('0 courses found');
    }

    /**
     * Scenario 9: Zero-course category is hidden from public course filter shortcuts.
     */
    public function test_zero_course_category_is_not_promoted_in_public_surfaces(): void
    {
        $activeWithCourses = CourseCategory::factory()->create([
            'name' => 'Active Category With Courses',
            'slug' => 'active-with-courses',
            'status' => 'active',
            'order_priority' => 1,
        ]);
        Course::factory()->create([
            'name' => 'Live Course A',
            'slug' => 'live-course-a',
            'status' => 'active',
            'category_id' => $activeWithCourses->id,
        ]);

        $emptyCategory = CourseCategory::factory()->create([
            'name' => 'Empty Upcoming Category',
            'slug' => 'empty-upcoming-category',
            'status' => 'active',
            'order_priority' => 2,
        ]);

        // 1. /courses-all filter shortcuts: active category with courses appears, empty category is hidden
        $coursesAllResponse = $this->get(route('courses-all'))->assertOk();
        $coursesAllResponse->assertSee($activeWithCourses->name);
        $coursesAllResponse->assertDontSee($emptyCategory->name);
        $coursesAllResponse->assertDontSee('(0)');

        // 2. Direct filtered navigation to empty category handles gracefully with noindex and clean canonical
        $emptyFilterResponse = $this->get(route('courses-all', ['category' => 'empty-upcoming-category']))->assertOk();
        $emptyFilterResponse->assertSee('Empty Upcoming Category');
        $emptyFilterResponse->assertSee('0 courses found');
        $this->assertSame('noindex, follow', $this->extractMeta($emptyFilterResponse->getContent(), 'robots'));
    }

    /**
     * Scenario 10: Active category with public courses appears in filters and navigation.
     */
    public function test_active_category_with_public_courses_appears_in_filters_and_navigation(): void
    {
        $category = CourseCategory::factory()->create([
            'name' => 'Active Language Prep',
            'slug' => 'active-language-prep',
            'status' => 'active',
            'order_priority' => 1,
        ]);
        Course::factory()->create([
            'name' => 'PTE Elite Batch',
            'slug' => 'pte-elite-batch',
            'status' => 'active',
            'category_id' => $category->id,
        ]);

        $this->get(route('courses-all'))
            ->assertOk()
            ->assertSee('Active Language Prep')
            ->assertSee('(1)');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Active Language Prep');
    }

    /**
     * Scenario 11: CMS category editing continues to work smoothly.
     */
    public function test_cms_category_editing_updates_details_correctly(): void
    {
        $category = CourseCategory::factory()->create([
            'name' => 'Old Category Name',
            'slug' => 'old-category-slug',
            'order_priority' => 5,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Refined Department Name',
                'slug' => 'refined-department-name',
                'description' => 'Updated department scope description.',
                'status' => 'active',
                'order_priority' => 10,
            ]);

        $response->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas(CourseCategory::class, [
            'id' => $category->id,
            'name' => 'Refined Department Name',
            'slug' => 'refined-department-name',
            'order_priority' => 10,
        ]);
    }

    /**
     * Scenario 12: Misleading SEO fields are removed from create and clearly documented in edit.
     */
    public function test_cms_category_views_show_architecture_guidance_without_misleading_seo_inputs(): void
    {
        // Create view for Staff
        $createHtml = $this->actingAs($this->staff)
            ->get(route('admin.categories.create'))
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString('name="meta_title"', $createHtml);
        $this->assertStringNotContainsString('name="meta_description"', $createHtml);
        $this->assertStringNotContainsString('name="aeo_summary"', $createHtml);
        $this->assertStringContainsString('Search & Catalogue Navigation', $createHtml);
        $this->assertStringContainsString('Category filters serve as catalogue navigation', $createHtml);

        // Edit view for Admin
        $category = CourseCategory::factory()->create([
            'meta_title' => 'Legacy Stored Title',
            'meta_description' => 'Legacy Stored Description',
        ]);

        $editHtml = $this->actingAs($this->admin)
            ->get(route('admin.categories.edit', $category))
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString('name="meta_title"', $editHtml);
        $this->assertStringNotContainsString('name="meta_description"', $editHtml);
        $this->assertStringContainsString('Search & Catalogue Navigation', $editHtml);
        $this->assertStringContainsString('Reserved Legacy Metadata', $editHtml);
        $this->assertStringContainsString('Legacy Stored Title', $editHtml);
    }

    /**
     * Scenario 13: Stored category SEO data remains preserved in database after CMS update.
     */
    public function test_stored_category_seo_data_remains_preserved_after_updating_category(): void
    {
        $category = CourseCategory::factory()->create([
            'name' => 'Original Category',
            'slug' => 'original-category',
            'meta_title' => 'Preserved Meta Title',
            'meta_description' => 'Preserved Meta Description',
            'meta_keywords' => 'preserved, keywords',
            'aeo_summary' => 'Preserved AEO summary answer.',
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Renamed Category Without Touching SEO',
                'slug' => 'original-category',
                'description' => 'New description text.',
                'status' => 'active',
                'order_priority' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $fresh = $category->fresh();
        $this->assertSame('Renamed Category Without Touching SEO', $fresh->name);
        $this->assertSame('Preserved Meta Title', $fresh->meta_title);
        $this->assertSame('Preserved Meta Description', $fresh->meta_description);
        $this->assertSame('preserved, keywords', $fresh->meta_keywords);
        $this->assertSame('Preserved AEO summary answer.', $fresh->aeo_summary);
    }

    /**
     * Scenario 14: Admin and Staff permissions remain enforced on category routes.
     */
    public function test_admin_and_staff_permissions_on_category_management(): void
    {
        $category = CourseCategory::factory()->create(['status' => 'active']);

        // Staff cannot access edit or destroy
        $this->actingAs($this->staff)
            ->get(route('admin.categories.edit', $category))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->delete(route('admin.categories.destroy', $category))
            ->assertForbidden();

        // Staff can access index and create
        $this->actingAs($this->staff)
            ->get(route('admin.categories.index'))
            ->assertOk();

        $this->actingAs($this->staff)
            ->get(route('admin.categories.create'))
            ->assertOk();

        // Admin can access edit
        $this->actingAs($this->admin)
            ->get(route('admin.categories.edit', $category))
            ->assertOk();
    }

    /**
     * Scenario 15: Course detail SEO and canonical behavior remain intact.
     */
    public function test_course_detail_seo_and_canonical_behavior_remains_intact(): void
    {
        config()->set('app.url', 'https://goldeneye.example');

        $category = CourseCategory::factory()->create([
            'name' => 'Language Track',
            'slug' => 'language-track',
            'status' => 'active',
        ]);

        $course = Course::factory()->create([
            'name' => 'Japanese JLPT N4',
            'slug' => 'japanese-jlpt-n4',
            'meta_title' => 'Master JLPT N4 Japanese',
            'meta_description' => 'Comprehensive JLPT N4 preparation course in Pokhara.',
            'status' => 'active',
            'category_id' => $category->id,
            'category' => $category->name,
            'category_slug' => $category->slug,
        ]);

        $html = $this->get(route('courses-detail', $course->slug))
            ->assertOk()
            ->getContent();

        $this->assertSame(['https://goldeneye.example/courses/japanese-jlpt-n4'], $this->extractLinks($html, 'canonical'));
        $this->assertStringContainsString('Master JLPT N4 Japanese', $html);
        $this->assertSame('Comprehensive JLPT N4 preparation course in Pokhara.', $this->extractMeta($html, 'description'));

        $courseNode = collect($this->jsonLdNodes($html))->first(fn (array $node): bool => ($node['@type'] ?? null) === 'Course');
        $this->assertNotNull($courseNode);
        $this->assertSame('Japanese JLPT N4', $courseNode['name'] ?? null);
    }

    /**
     * Scenario 16: GE-0C course slug redirect history remains intact.
     */
    public function test_course_slug_redirect_history_continues_working(): void
    {
        $category = CourseCategory::factory()->create(['status' => 'active']);
        $course = Course::factory()->create([
            'name' => 'IELTS Elite Track',
            'slug' => 'ielts-elite-initial',
            'status' => 'active',
            'category_id' => $category->id,
            'category' => $category->name,
            'category_slug' => $category->slug,
        ]);

        // Rename slug via admin update
        $this->actingAs($this->admin)
            ->put(route('admin.courses.update', $course), [
                'name' => 'IELTS Elite Track',
                'slug' => 'ielts-elite-renamed',
                'category_id' => $category->id,
                'price' => 'Rs. 10,000',
                'duration' => '6 Weeks',
                'instructor' => 'GoldenEye Team',
                'capacity' => '20 Seats',
                'description' => '<p>Updated description for IELTS Elite Track.</p>',
                'course_outline' => '<ul><li>Speaking and Writing Modules</li></ul>',
                'photo_path' => 'site/img/cat-1.jpg',
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.courses.index'));

        // Requesting old slug should 301 redirect to new slug
        $this->get(route('courses-detail', 'ielts-elite-initial'))
            ->assertStatus(301)
            ->assertRedirect(route('courses-detail', 'ielts-elite-renamed'));
    }

    /**
     * Scenario 17: Search, pagination, and category route aliases do not create indexability regressions.
     */
    public function test_search_pagination_and_aliases_indexability_matrix(): void
    {
        config()->set('app.url', 'https://goldeneye.example');

        $category = CourseCategory::factory()->create([
            'slug' => 'digital-skills',
            'status' => 'active',
        ]);
        foreach (range(1, 15) as $i) {
            Course::factory()->create([
                'name' => "Digital Course {$i}",
                'slug' => "digital-course-{$i}",
                'status' => 'active',
                'category_id' => $category->id,
                'category' => $category->name,
                'category_slug' => $category->slug,
            ]);
        }

        // Clean catalogue page 2 is indexable self-canonical
        $page2Html = $this->get('/courses-all?page=2')->assertOk()->getContent();
        $this->assertSame(['https://goldeneye.example/courses-all?page=2'], $this->extractLinks($page2Html, 'canonical'));
        $this->assertNotSame('noindex, follow', $this->extractMeta($page2Html, 'robots'));

        // Search alone is noindex and canonicalizes to /courses-all
        $searchHtml = $this->get('/courses-all?search=digital')->assertOk()->getContent();
        $this->assertSame('noindex, follow', $this->extractMeta($searchHtml, 'robots'));
        $this->assertSame(['https://goldeneye.example/courses-all'], $this->extractLinks($searchHtml, 'canonical'));

        // Category with page 2 is noindex and canonicalizes to /courses-all
        $catPage2Html = $this->get('/courses-all?category=digital-skills&page=2')->assertOk()->getContent();
        $this->assertSame('noindex, follow', $this->extractMeta($catPage2Html, 'robots'));
        $this->assertSame(['https://goldeneye.example/courses-all'], $this->extractLinks($catPage2Html, 'canonical'));

        // Category + search combined is noindex and canonicalizes to /courses-all
        $comboHtml = $this->get('/courses-all?category=digital-skills&search=digital')->assertOk()->getContent();
        $this->assertSame('noindex, follow', $this->extractMeta($comboHtml, 'robots'));
        $this->assertSame(['https://goldeneye.example/courses-all'], $this->extractLinks($comboHtml, 'canonical'));

        // Legacy category URL aliases 301 redirect to /courses-all?category={slug}
        $this->get(route('course-category', 'digital-skills'))
            ->assertStatus(301)
            ->assertRedirect(route('courses-all', ['category' => 'digital-skills']));

        $this->get(route('course-catagory', 'digital-skills'))
            ->assertStatus(301)
            ->assertRedirect(route('courses-all', ['category' => 'digital-skills']));

        $this->get(route('course-category-legacy', 'digital-skills'))
            ->assertStatus(301)
            ->assertRedirect(route('courses-all', ['category' => 'digital-skills']));
    }

    /**
     * @return array<int, string>
     */
    private function extractLinks(string $html, string $rel): array
    {
        $dom = new DOMDocument;
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        $nodes = $xpath->query(sprintf('//link[@rel="%s"]/@href', $rel));
        $urls = [];

        if ($nodes !== false) {
            foreach ($nodes as $node) {
                $urls[] = $node->nodeValue ?? '';
            }
        }

        return $urls;
    }

    private function extractMeta(string $html, string $name): ?string
    {
        $dom = new DOMDocument;
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        $node = $xpath->query(sprintf('//meta[@name="%s"]/@content', $name))->item(0);

        return $node?->nodeValue;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function jsonLdNodes(string $html): array
    {
        preg_match_all('/<script[^>]+type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $matches);
        $nodes = [];

        foreach ($matches[1] as $json) {
            $decoded = json_decode(html_entity_decode(trim($json), ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);
            if (is_array($decoded)) {
                $nodes[] = $decoded;
            }
        }

        return $nodes;
    }
}
