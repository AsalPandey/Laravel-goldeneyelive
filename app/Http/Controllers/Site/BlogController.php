<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Course;
use App\Services\SlugRedirectService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::publiclyVisible()->latest('published_at')->paginate(9);
        $posts->setCollection($posts->getCollection()->filter(static fn (BlogPost $post): bool => $post->hasPresentation()));

        return view('site.blog.index', compact('posts'));
    }

    public function show(Request $request, string $slug): View|RedirectResponse
    {
        $post = BlogPost::publiclyVisible()->where('slug', $slug)->first();

        if ($post) {
            abort_unless($post->hasPresentation(), 404);

            return view('site.blog.show', $this->blogDetailViewData($post));
        }

        // If another post currently owns this slug but is draft/scheduled, do not redirect
        if (BlogPost::where('slug', $slug)->exists()) {
            abort(404);
        }

        $targetPost = SlugRedirectService::resolveRedirect(BlogPost::class, $slug);

        if ($targetPost instanceof BlogPost && BlogPost::publiclyVisible()->whereKey($targetPost->id)->exists()) {
            $targetUrl = route('blog-detail', ['slug' => $targetPost->slug]);
            $queryString = $request->getQueryString();
            $redirectUrl = $queryString ? $targetUrl.'?'.$queryString : $targetUrl;

            return redirect()->to($redirectUrl, 301);
        }

        abort(404);
    }

    public function preview(BlogPost $post): Response
    {
        return response()
            ->view('site.blog.show', [
                ...$this->blogDetailViewData($post),
                'isPreview' => true,
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    /**
     * @return array{post: BlogPost, relatedCourses: Collection<int, Course>, recentPosts: Collection<int, BlogPost>}
     */
    private function blogDetailViewData(BlogPost $post): array
    {
        $relatedCourses = $post->courses()
            ->publiclyVisible()
            ->with('courseCategory:id,name,status')
            ->orderByDesc('courses.is_featured')
            ->orderBy('courses.display_order')
            ->orderBy('courses.name')
            ->limit(3)
            ->get()->filter(static fn (Course $course): bool => $course->hasPresentation());
        $recentPosts = BlogPost::publiclyVisible()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(3)
            ->get()->filter(static fn (BlogPost $post): bool => $post->hasPresentation());

        return compact('post', 'relatedCourses', 'recentPosts');
    }
}
