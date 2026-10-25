<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogRequest;
use App\Models\BlogPost;
use App\Models\Course;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Services\SlugRedirectService;
use App\Support\CmsDateTime;
use App\Support\CourseMutationRejected;
use App\Traits\InteractsWithAssets;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RealRashid\SweetAlert\Facades\Alert;

class BlogController extends Controller
{
    use InteractsWithAssets;

    public function index(Request $request)
    {
        $query = BlogPost::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest()->paginate(15)->withQueryString();

        return view('admin.blog.index', compact('posts'));
    }

    public function toggleStatus($id)
    {
        if (config('goldeneye.phase_iv_blog') === true) {
            return $this->nativeSimpleMutation((int) $id, false);
        }
        $post = BlogPost::findOrFail($id);
        $newStatus = $post->status === 'published' ? 'draft' : 'published';

        $post->update([
            'status' => $newStatus,
            'published_at' => $newStatus === 'published' ? ($post->published_at ?? now()) : $post->published_at,
        ]);
        $this->clearSiteCache();

        Alert::success('Success', "Article marked as {$newStatus}.");

        return back();
    }

    public function create()
    {
        $courses = Course::where('status', 'active')->orderBy('name')->get(['id', 'name', 'status']);
        $blogCategories = $this->blogCategories();

        return view('admin.blog.create', compact('courses', 'blogCategories'));
    }

    public function store(BlogRequest $request)
    {
        if (config('goldeneye.phase_iv_blog') === true) {
            return $this->saveNativeBlog($request);
        }
        $connection = DB::connection();
        $validated = $request->validated();
        $courseIds = $validated['courses'] ?? [];
        unset($validated['courses'], $validated['courses_present']);

        $rawSlug = $request->filled('slug') && filled(Str::slug((string) $request->slug))
            ? (string) $request->slug
            : (string) $validated['title'];

        $validated['slug'] = (new BlogPost)->generateUniqueSlug($rawSlug);

        $validated['published_at'] = CmsDateTime::fromStaffInput($validated['published_at'] ?? null);

        if ($validated['status'] === 'published' && blank($validated['published_at'] ?? null)) {
            $validated['published_at'] = now();
        }

        $validated['image'] = $this->resolveAssetUpdate($request, 'image', 'site/img/blog', 'site/img/carousel-2.jpg', 'remove_image');
        unset($validated['image_path'], $validated['remove_image']);
        $uploadedImage = $request->hasFile('image') ? $validated['image'] : null;

        try {
            $connection->transaction(function () use ($connection, $validated, $courseIds): void {
                $post = BlogPost::on($connection->getName())->create($validated);
                $post->courses()->sync($courseIds);

                DB::afterCommit(fn () => $this->clearSiteCache());
            });
        } catch (\Throwable $exception) {
            if ($uploadedImage) {
                DB::usingConnection($connection->getName(), fn (): bool => $this->secureAssetDeletion($uploadedImage, $connection));
            }

            throw $exception;
        }

        Alert::success('Success', 'Blog post created successfully.');

        return redirect()->route('admin.blog.index');
    }

    public function show($id)
    {
        if (! auth()->user()->hasRole('Admin')) {
            return redirect()->route('admin.blog.preview', $id);
        }

        return redirect()->route('admin.blog.edit', $id);
    }

    public function edit($id)
    {
        $post = BlogPost::with('courses')->findOrFail($id);
        $assignedCourseIds = $post->courses->pluck('id')->all();
        $courses = Course::where('status', 'active')
            ->orWhereIn('id', $assignedCourseIds)
            ->orderBy('name')
            ->get(['id', 'name', 'status']);
        $blogCategories = $this->blogCategories();

        return view('admin.blog.edit', compact('post', 'courses', 'blogCategories'));
    }

    public function update(BlogRequest $request, $id)
    {
        if (config('goldeneye.phase_iv_blog') === true) {
            return $this->saveNativeBlog($request, (int) $id);
        }
        $post = BlogPost::findOrFail($id);
        $connection = $post->getConnection();
        $oldImage = $post->image;
        $oldSlug = $post->slug;

        $validated = $request->validated();
        $courseIds = $validated['courses'] ?? [];
        unset($validated['courses'], $validated['courses_present']);

        $rawSlug = $request->filled('slug') && filled(Str::slug((string) $request->slug))
            ? (string) $request->slug
            : (string) $validated['title'];

        $validated['slug'] = $post->generateUniqueSlug($rawSlug, $id);

        if (filled($validated['published_at'] ?? null)) {
            $validated['published_at'] = CmsDateTime::fromStaffInput(
                $validated['published_at'],
                $post->published_at,
            );
        } else {
            $validated['published_at'] = $post->published_at;
        }

        if ($validated['status'] === 'published' && $validated['published_at'] === null) {
            $validated['published_at'] = now();
        }

        $validated['image'] = $this->resolveAssetUpdate($request, 'image', 'site/img/blog', $post->image, 'remove_image');
        unset($validated['image_path'], $validated['remove_image']);
        $newImage = $validated['image'];
        $newImageUploaded = $request->hasFile('image') && $newImage !== $oldImage;

        try {
            $connection->transaction(function () use ($connection, $post, $validated, $courseIds, $oldImage, $newImage, $oldSlug): void {
                $post->update($validated);
                if ($oldSlug !== $post->slug) {
                    DB::usingConnection($connection->getName(), fn () => SlugRedirectService::recordSlugChange($post, $oldSlug, $post->slug));
                }
                $post->courses()->sync($courseIds);

                $this->afterAssetCommit($connection, function () use ($connection, $oldImage, $newImage): void {
                    $this->deleteReplacedAsset($oldImage, $newImage, $connection);
                    $this->clearSiteCache();
                });
            });
        } catch (\Throwable $exception) {
            if ($newImageUploaded) {
                DB::usingConnection($connection->getName(), fn (): bool => $this->secureAssetDeletion($newImage, $connection));
            }

            throw $exception;
        }

        Alert::success('Success', 'Blog post updated successfully.');

        return redirect()->route('admin.blog.index');
    }

    public function destroy($id)
    {
        if (config('goldeneye.phase_iv_blog') === true) {
            return $this->nativeSimpleMutation((int) $id, true);
        }
        $post = BlogPost::findOrFail($id);

        $path = $post->image;
        $this->destroyWithAsset($post, $path);
        $this->clearSiteCache();

        Alert::success('Success', 'Article permanently deleted.');

        return back();
    }

    private function saveNativeBlog(BlogRequest $request, ?int $id = null): RedirectResponse
    {
        $validated = $request->validated();
        $receipt = $validated['mutation_id'];
        $actor = 'user:'.$request->user()->getAuthIdentifier();
        $replay = $request->replayReceipt();
        $post = $id === null || $replay !== null ? null : BlogPost::findOrFail($id);
        $courseIds = array_map(intval(...), $validated['courses'] ?? []);
        $rawSlug = filled($validated['slug'] ?? null) && filled(Str::slug($validated['slug']))
            ? $validated['slug'] : $validated['title'];
        $validated['_slug_input'] = Str::slug($rawSlug);
        $validated['slug'] = $replay['attributes']['slug'] ?? ($post ?? new BlogPost)->generateUniqueSlug($rawSlug, $id);
        $validated['_publish_now'] = $validated['status'] === 'published' && blank($validated['published_at'] ?? null);
        if (filled($validated['published_at'] ?? null)) {
            $current = $replay !== null && filled($replay['attributes']['published_at'] ?? null)
                ? Carbon::parse($replay['attributes']['published_at']) : $post?->published_at;
            $validated['published_at'] = CmsDateTime::fromStaffInput($validated['published_at'], $current)?->format('Y-m-d H:i:s');
        } else {
            unset($validated['published_at']);
        }
        $asset = null;
        try {
            if ($request->hasFile('image')) {
                $media = app(ManagedCourseMedia::class);
                $asset = $replay !== null
                    ? $media->replayImage($request->file('image'), $receipt, $actor, true)
                    : $media->stage($request->file('image'), $receipt, $actor, true);
            }
        } catch (CourseMutationRejected $exception) {
            throw ValidationException::withMessages(['image' => $exception->getMessage()]);
        }
        $legacyPath = $validated['image_path'] ?? null;
        $asset ??= $this->managedLibrarySelection($legacyPath, 'image_path');
        $remove = $request->boolean('remove_image');
        unset($validated['mutation_id'], $validated['mutation_scope'], $validated['courses'], $validated['courses_present'], $validated['image'], $validated['image_path'], $validated['remove_image']);
        if ($asset === null && $remove) {
            $validated['image'] = null;
        } elseif ($asset === null && filled($legacyPath)) {
            $normalizedPath = $this->normalizePublicAssetPath($legacyPath);
            if ($normalizedPath !== null) {
                $validated['image'] = $normalizedPath;
            }
        } elseif ($id === null && $asset === null) {
            $validated['image'] = 'site/img/carousel-2.jpg';
        }
        try {
            app(CourseMutation::class)->saveBlog($receipt, $actor, $id, $validated, $courseIds, $asset);
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'blog') {
                abort(404);
            }
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush(true)['pending'];
        $message = 'Article saved.'.($pending ? ' The public cache refresh is pending.' : '');
        Alert::success('Success', $message);

        return redirect()->route('admin.blog.index')->with('status', $message);
    }

    private function nativeSimpleMutation(int $id, bool $delete): RedirectResponse
    {
        $validated = request()->validate(['mutation_id' => ['required', 'uuid'], 'mutation_scope' => ['required', 'in:'.CourseMutation::BlogScope]]);
        $actor = 'user:'.request()->user()->getAuthIdentifier();
        try {
            $mutation = app(CourseMutation::class);
            if ($delete) {
                $mutation->deleteBlog($validated['mutation_id'], $actor, $id);
            } else {
                $mutation->toggleBlog($validated['mutation_id'], $actor, $id);
            }
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'blog') {
                abort(404);
            }
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush(true)['pending'];
        $message = ($delete ? 'Article deleted. Unused media will be cleaned up later.' : 'Article publication updated.').($pending ? ' The public cache refresh is pending.' : '');
        Alert::success('Success', $message);

        return back()->with('status', $message);
    }

    /**
     * @return Collection<int, string>
     */
    private function blogCategories(): Collection
    {
        return BlogPost::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
    }
}
