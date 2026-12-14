<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\Notice;
use App\Models\ServicePillar;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Support\CanonicalUrl;
use App\Support\CmsPublicContent;
use App\Support\PublicSiteCache;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\AcceptHeader;

class SiteController extends Controller
{
    public function index(Request $request): Response
    {
        $viewData = $this->homepageViewData();
        $preferred = AcceptHeader::fromString($request->header('Accept'))
            ->filter('~^(?:text/(?:html|markdown|\*)|\*/\*)$~i')->first();
        $markdown = $preferred?->getQuality() > 0 && strtolower($preferred->getValue()) === 'text/markdown';

        $response = $markdown
            ? response()->view('site.academy-guide', ['courses' => $viewData['courses']], 200, ['Content-Type' => 'text/markdown; charset=UTF-8'])
            : response()->view('site.index', $viewData);

        $response->setVary('Accept', false);

        return $response->header('Link', implode(', ', [
            '<'.CanonicalUrl::route('llms').'>; rel="describedby"; type="text/plain"',
            '<'.CanonicalUrl::baseUrl().'>; rel="alternate"; type="text/markdown"',
            '<'.CanonicalUrl::route('mcp.card').'>; rel="service-desc"; type="application/json"',
        ]));
    }

    public function llms(): Response
    {
        return response()->view('site.academy-guide', [], 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /** @return array<string, Collection<int, object>> */
    public function homepageViewData(): array
    {
        $cachedData = cache()->remember('homepage_data', PublicSiteCache::secondsUntilHomepageTransition(), function (): array {
            return $this->homepageDataForCache();
        });

        if (! $this->isPortableHomepageCache($cachedData)) {
            cache()->forget('homepage_data');
            $cachedData = $this->homepageDataForCache();
            cache()->put('homepage_data', $cachedData, PublicSiteCache::secondsUntilHomepageTransition());
        }

        $viewData = collect($cachedData)
            ->map(fn (array $items): Collection => collect($items)
                ->map(fn (array $item): object => json_decode(json_encode($item), false, 512, JSON_THROW_ON_ERROR)))
            ->all();

        if (config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) {
            $viewData['courses'] = Course::publiclyVisible()->salesOrdered()->limit(6)->get()
                ->filter(static fn (Course $course): bool => $course->hasPresentation());
        }
        if (config('goldeneye.phase_iv_categories') === true) {
            $viewData['categories'] = CourseCategory::publiclyVisible()->withCount(['courses' => fn ($query) => $query->publiclyVisible()])
                ->orderBy('order_priority')->get()->filter(static fn (CourseCategory $category): bool => $category->hasPresentation());
        }
        if (config('goldeneye.phase_iv_blog') === true) {
            $viewData['posts'] = BlogPost::publiclyVisible()->latest('published_at')->limit(3)->get()
                ->filter(static fn (BlogPost $post): bool => $post->hasPresentation());
        }

        if (config('goldeneye.phase_iv_teachers') === true) {
            $viewData['teachers'] = Teacher::where('status', 'active')->orderByDesc('is_featured')->latest()->limit(4)->get()->filter(static fn (Teacher $teacher): bool => $teacher->hasPresentation());
        }

        if (config('goldeneye.phase_iv_testimonials') === true) {
            $viewData['testimonials'] = Testimonial::where('status', 'active')->with('course:id,name')->orderByDesc('is_featured')->latest()->limit(6)->get()
                ->filter(static fn (Testimonial $testimonial): bool => $testimonial->hasPresentation());
        }

        return $viewData;
    }

    /**
     * Get homepage data for caching or direct use.
     */
    protected function getHomepageData(): array
    {
        $categories = CourseCategory::publiclyVisible()->withCount(['courses' => function ($query) {
            $query->publiclyVisible();
        }])->orderBy('order_priority', 'asc')->get();

        return [
            'courses' => Course::publiclyVisible()
                ->salesOrdered()
                ->limit(6)
                ->get(),
            'teachers' => Teacher::where('status', 'active')->orderByDesc('is_featured')->latest()->limit(4)->get(),
            'testimonials' => Testimonial::where('status', 'active')
                ->with('course:id,name')
                ->orderByDesc('is_featured')
                ->latest()
                ->limit(6)
                ->get(),
            'posts' => BlogPost::publiclyVisible()->latest('published_at')->limit(3)->get(),
            'servicePillars' => ServicePillar::active()->ordered()->get(),
            'faqs' => FAQ::where('status', 'active')
                ->orderBy('order_priority', 'asc')
                ->latest()
                ->limit(4)
                ->get(),
            'notices' => Notice::where('status', 'active')
                ->where(function ($query) {
                    $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
                })
                ->where(function ($query) {
                    $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                })
                ->orderByDesc('is_urgent')
                ->orderByRaw('CASE WHEN starts_at IS NOT NULL THEN 1 ELSE 0 END DESC')
                ->latest('starts_at')
                ->latest('updated_at')
                ->limit(3)
                ->get(),
            'categories' => $categories,
        ];
    }

    /**
     * Cache only portable arrays, never serialized Eloquent model instances.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    protected function homepageDataForCache(): array
    {
        return collect($this->getHomepageData())
            ->map(fn (Collection $items): array => $items->toArray())
            ->all();
    }

    private function isPortableHomepageCache(mixed $cachedData): bool
    {
        $expectedKeys = ['courses', 'teachers', 'testimonials', 'posts', 'servicePillars', 'faqs', 'notices', 'categories'];

        if (! is_array($cachedData) || array_diff($expectedKeys, array_keys($cachedData)) !== []) {
            return false;
        }

        return collect($expectedKeys)->every(function (string $key) use ($cachedData): bool {
            return is_array($cachedData[$key])
                && collect($cachedData[$key])->every(fn (mixed $item): bool => is_array($item));
        });
    }

    public function about()
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            return view('site.about.about', ['teachers' => Teacher::where('status', 'active')->orderByDesc('is_featured')->latest()->get()->filter(static fn (Teacher $teacher): bool => $teacher->hasPresentation())]);
        }
        $teacherRows = cache()->remember('about_teachers', 3600, function (): array {
            return Teacher::where('status', 'active')->orderByDesc('is_featured')->latest()->get()->toArray();
        });

        if (! is_array($teacherRows)) {
            cache()->forget('about_teachers');
            $teacherRows = Teacher::where('status', 'active')->orderByDesc('is_featured')->latest()->get()->toArray();
        }

        $teachers = collect($teacherRows)->map(fn (array $teacher): object => (object) $teacher);

        return view('site.about.about', [
            'teachers' => $teachers,
        ]);
    }

    public function catalogue()
    {
        return view('site.catalogue.index', [
            'servicePillars' => ServicePillar::active()->ordered()->get(),
            'catalogueCategories' => CourseCategory::publiclyVisible()
                ->withCount(['courses' => function ($query) {
                    $query->publiclyVisible();
                }])
                ->orderBy('order_priority', 'asc')
                ->get()->filter(static fn (CourseCategory $category): bool => $category->hasPresentation()),
            'catalogueCourses' => Course::publiclyVisible()
                ->with('courseCategory')
                ->salesOrdered()
                ->get()->filter(static fn (Course $course): bool => $course->hasPresentation()),
        ]);
    }

    public function forStudents(): View
    {
        return $this->audienceLandingPage('students');
    }

    public function forParents(): View
    {
        return $this->audienceLandingPage('parents');
    }

    public function studyAbroadGuidance(): View
    {
        return $this->audienceLandingPage('study_abroad');
    }

    public function jobComputerSkills(): View
    {
        return $this->audienceLandingPage('job_computer_skills');
    }

    protected function audienceLandingPage(string $page): View
    {
        $settings = config('goldeneye.phase_iv_branding') === true ? SiteSetting::publicValues() : SiteSetting::query()->pluck('value', 'key')->toArray();
        $landingPage = CmsPublicContent::audiencePages($settings)[$page] ?? null;

        abort_if($landingPage === null || ! $landingPage['is_active'], 404);

        return view('site.audience.landing', [
            'landingPage' => $landingPage,
        ]);
    }

    /**
     * FAQ Page
     */
    public function faq()
    {
        $faqRows = cache()->remember('site_faqs', 3600, function (): array {
            return FAQ::where('status', 'active')->orderBy('order_priority', 'asc')->latest()->get()->toArray();
        });

        if (! is_array($faqRows)) {
            cache()->forget('site_faqs');
            $faqRows = FAQ::where('status', 'active')->orderBy('order_priority', 'asc')->latest()->get()->toArray();
        }

        $faqs = collect($faqRows)->map(fn (array $faq): object => (object) $faq);

        return view('site.faq.faq', [
            'faqs' => $faqs,
        ]);
    }

    public function privacyPolicy()
    {
        return view('site.others.privacyPolicy');
    }

    public function termsAndConditions()
    {
        return view('site.others.termsAndConditions');
    }
}
