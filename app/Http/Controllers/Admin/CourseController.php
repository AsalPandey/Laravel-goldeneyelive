<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseRequest;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\JoinNowQuery;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Services\SlugRedirectService;
use App\Support\CourseMutationRejected;
use App\Support\ReleaseContainment;
use App\Traits\InteractsWithAssets;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Cache\Events\ForgettingKey;
use Illuminate\Cache\Events\KeyForgetFailed;
use Illuminate\Cache\Events\KeyForgotten;
use Illuminate\Cache\FileStore;
use Illuminate\Cache\MemcachedStore;
use Illuminate\Cache\RedisStore;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PDOException;
use Predis\Connection\ConnectionException;
use RealRashid\SweetAlert\Facades\Alert;
use Throwable;

class CourseController extends Controller
{
    use InteractsWithAssets;

    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $courses = Course::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('category_slug', 'like', "%{$search}%")
                        ->orWhere('price', 'like', "%{$search}%")
                        ->orWhere('duration', 'like', "%{$search}%")
                        ->orWhere('instructor', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_featured')
            ->orderBy('display_order')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.courses.index', compact('courses', 'search'));
    }

    public function create()
    {
        $categories = CourseCategory::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get(['id', 'name', 'status']);
        $faqs = FAQ::where('status', 'active')->orderBy('order_priority')->get();

        return view('admin.courses.create', compact('categories', 'teachers', 'faqs'));
    }

    public function store(CourseRequest $request)
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            return $this->saveNativeCourse($request);
        }
        $validated = $request->validated();
        $validated['status'] ??= 'inactive';
        $faqIds = $validated['faqs'] ?? [];
        unset($validated['faqs']);

        $category = CourseCategory::findOrFail($validated['category_id']);
        $validated['category'] = $category->name;
        $validated['category_slug'] = $category->slug;

        if (filled($validated['teacher_id'] ?? null)) {
            $validated['instructor'] = Teacher::findOrFail($validated['teacher_id'])->name;
        }

        $validated['slug'] = Str::slug($validated['slug']);

        $validated['rating_star'] = '0';
        $validated['rating_count'] = '0';
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['display_order'] = $validated['display_order'] ?? 100;

        $validated['photo'] = $this->handleAssetUpload(
            $request,
            'photo',
            'site/img/courses',
            'site/img/carousel-1.png',
        );
        unset($validated['photo_path']);

        $uploadedPhoto = $request->hasFile('photo') ? $validated['photo'] : null;

        $this->persistWithUploadedAssets(function (Connection $connection) use ($validated, $faqIds) {
            $course = Course::on($connection->getName())->create($validated);
            $course->faqs()->sync($faqIds);
        }, [$uploadedPhoto]);

        DB::afterCommit(fn () => $this->clearSiteCache());

        Alert::success('Success', 'Course created successfully.');

        return redirect()->route('admin.courses.index');
    }

    public function show($id)
    {
        if (! auth()->user()->hasRole('Admin')) {
            return redirect()->route('admin.courses.preview', $id);
        }

        return redirect()->route('admin.courses.edit', $id);
    }

    public function edit($id)
    {
        $course = Course::with(['courseCategory', 'faqs'])->findOrFail($id);
        $categories = CourseCategory::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get(['id', 'name', 'status']);

        $assignedFaqIds = $course->faqs->pluck('id')->toArray();
        $faqs = FAQ::where('status', 'active')
            ->orWhereIn('id', $assignedFaqIds)
            ->orderBy('order_priority')
            ->get();

        return view('admin.courses.edit', compact('course', 'categories', 'teachers', 'faqs'));
    }

    public function update(CourseRequest $request, int|string $id): RedirectResponse
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            return $this->saveNativeCourse($request, (int) $id);
        }
        $containment = app(ReleaseContainment::class);
        $containment->assertCourseContentUpdateAllowed($request, $id);
        $owner = Course::findOrFail($id)->getConnection();
        $validated = $request->validated();
        $faqIds = $validated['faqs'] ?? [];
        unset($validated['faqs']);

        $category = CourseCategory::findOrFail($validated['category_id']);
        $validated['category'] = $category->name;
        $validated['category_slug'] = $category->slug;

        if (filled($validated['teacher_id'] ?? null)) {
            $validated['instructor'] = Teacher::findOrFail($validated['teacher_id'])->name;
        }

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['display_order'] = $validated['display_order'] ?? 100;

        if ($containment->enabled()) {
            if (! $owner->getSchemaBuilder()->hasColumn('courses', 'fit_note') || ! $owner->getSchemaBuilder()->hasTable('slug_redirects')) {
                $containment->assertAdvancedOperationsAvailable();
            }
            unset($validated['photo'], $validated['photo_path']);
            $syncFaqs = $request->exists('faqs') || $request->boolean('faqs_present');
            $owner->transaction(function (Connection $connection) use ($id, $validated, $faqIds, $syncFaqs): void {
                $course = Course::on($connection->getName())->lockForUpdate()->findOrFail($id);
                $oldCourseName = $course->name;
                $oldSlug = $course->slug;
                $course->update($validated);
                if ($oldSlug !== $course->slug) {
                    DB::usingConnection($connection->getName(), fn () => SlugRedirectService::recordSlugChange($course, $oldSlug, $course->slug));
                }
                if ($syncFaqs) {
                    $course->faqs()->sync($faqIds);
                }
                JoinNowQuery::on($connection->getName())->where('course_id', $course->id)->update([
                    'course' => $course->name,
                    'course_slug' => $course->slug,
                ]);
                if ($oldCourseName !== $course->name) {
                    Testimonial::on($connection->getName())->where('course_id', $course->id)->update(['course_name' => $course->name]);
                }
                $connection->afterCommit(fn () => $this->clearSiteCache());
            });

            Alert::success('Success', 'Course updated successfully.');

            return redirect()->route('admin.courses.index');
        }

        $photo = $this->handleAssetUpload($request, 'photo', 'site/img/courses');
        unset($validated['photo_path']);

        $uploadedPhoto = $request->hasFile('photo') ? $photo : null;

        $this->persistWithUploadedAssets(function (Connection $connection) use ($id, $validated, $faqIds, $photo): void {
            $course = Course::on($connection->getName())->lockForUpdate()->findOrFail($id);
            $oldCourseName = $course->name;
            $oldPhoto = $course->photo;
            $oldSlug = $course->slug;
            $validated['photo'] = $photo ?? $oldPhoto;
            $course->update($validated);
            if ($oldSlug !== $course->slug) {
                DB::usingConnection($connection->getName(), fn () => SlugRedirectService::recordSlugChange($course, $oldSlug, $course->slug));
            }
            $course->faqs()->sync($faqIds);

            JoinNowQuery::on($connection->getName())->where('course_id', $course->id)->update([
                'course' => $course->name,
                'course_slug' => $course->slug,
            ]);

            if ($oldCourseName !== $course->name) {
                Testimonial::on($connection->getName())->where('course_id', $course->id)
                    ->update([
                        'course_name' => $course->name,
                    ]);
            }
            $this->afterAssetCommit($connection, function () use ($connection, $oldPhoto, $course): void {
                $this->deleteReplacedAsset($oldPhoto, $course->photo, $connection);
                $this->clearSiteCache();
            });
        }, [$uploadedPhoto], $owner);

        Alert::success('Success', 'Course updated successfully.');

        return redirect()->route('admin.courses.index');
    }

    /**
     * Quick Toggle for Course Status
     */
    public function toggleStatus($id)
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            $pending = $this->nativeSimpleMutation((int) $id, [], toggle: 'status');
            Alert::success('Success', 'Course publication updated.'.($pending ? ' The public cache refresh is pending.' : ''));

            return back();
        }
        $course = Course::findOrFail($id);
        $newStatus = $course->status === 'active' ? 'inactive' : 'active';
        $course->update(['status' => $newStatus]);
        $this->clearSiteCache();

        Alert::success('Success', "Course marked as {$newStatus}.");

        return back();
    }

    /**
     * Quick Toggle for Featured Status
     */
    public function toggleFeatured($id)
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            $pending = $this->nativeSimpleMutation((int) $id, [], toggle: 'is_featured');
            Alert::success('Success', 'Course featured status updated.'.($pending ? ' The public cache refresh is pending.' : ''));

            return back();
        }
        $course = Course::findOrFail($id);
        $course->update(['is_featured' => ! $course->is_featured]);
        $this->clearSiteCache();

        $message = $course->is_featured ? 'Course is now featured on homepage.' : 'Course removed from featured list.';
        Alert::success('Success', $message);

        return back();
    }

    public function destroy($id)
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            $pending = $this->nativeSimpleMutation((int) $id, [], true);
            Alert::success('Success', 'Course deleted. Unused media will be cleaned up later.'.($pending ? ' The public cache refresh is pending.' : ''));

            return back();
        }
        $course = Course::findOrFail($id);
        $path = $course->photo;

        $this->destroyWithAsset($course, $path);
        $this->clearSiteCache();

        Alert::success('Success', 'Course permanently deleted.');

        return back();
    }

    private function saveNativeCourse(CourseRequest $request, ?int $id = null): RedirectResponse
    {
        $validated = $request->validated();
        $receipt = $validated['mutation_id'];
        $actor = 'user:'.$request->user()->getAuthIdentifier();
        $faqs = ($id === null || $request->exists('faqs') || $request->boolean('faqs_present'))
            ? array_map(intval(...), $validated['faqs'] ?? []) : null;
        $asset = null;
        try {
            if ($request->hasFile('photo')) {
                $media = app(ManagedCourseMedia::class);
                $asset = $request->replayReceipt() !== null
                    ? $media->replayImage($request->file('photo'), $receipt, $actor)
                    : $media->stage($request->file('photo'), $receipt, $actor);
            }
        } catch (CourseMutationRejected $exception) {
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $legacyPath = $validated['photo_path'] ?? null;
        $asset ??= $this->managedLibrarySelection($legacyPath, 'photo_path');
        unset($validated['mutation_id'], $validated['mutation_scope'], $validated['photo'], $validated['photo_path'], $validated['faqs']);
        if ($asset === null && filled($legacyPath)) {
            $validated['photo'] = $legacyPath;
        }
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['display_order'] ??= 100;
        try {
            app(CourseMutation::class)->save($receipt, $actor, $id, $validated, $faqs, $asset);
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'course') {
                abort(404);
            }
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $cache = app(CourseCacheInvalidation::class)->flush();
        $message = $cache['pending'] ? 'Course saved. The public cache refresh is pending.' : 'Course saved successfully.';
        Alert::success('Success', $message);

        return redirect()->route('admin.courses.index')->with('status', $message);
    }

    /** @param array<string, string|int|bool|null> $attributes */
    private function nativeSimpleMutation(int $id, array $attributes, bool $delete = false, ?string $toggle = null): bool
    {
        $validated = request()->validate(['mutation_id' => ['required', 'uuid'], 'mutation_scope' => ['required', 'in:'.CourseMutation::Scope]]);
        $mutation = app(CourseMutation::class);
        $actor = 'user:'.request()->user()->getAuthIdentifier();
        try {
            if ($delete) {
                $mutation->delete($validated['mutation_id'], $actor, $id);
            } elseif ($toggle !== null) {
                $mutation->toggle($validated['mutation_id'], $actor, $id, $toggle);
            } else {
                $mutation->save($validated['mutation_id'], $actor, $id, $attributes, null);
            }
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'course') {
                abort(404);
            }
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }

        return app(CourseCacheInvalidation::class)->flush()['pending'];
    }

    /**
     * Cache backend failures must not contradict an already persisted Course write.
     * Continue invalidating other keys; failed entries retain their bounded TTL.
     */
    protected function forgetSiteCacheKey(string $key): void
    {
        $repository = cache()->store();
        $store = $repository->getStore();
        $events = $repository->getEventDispatcher();
        $events?->dispatch(new ForgettingKey($repository->getName(), $key));
        try {
            $forgotten = $store->forget($key);
            $failed = ! $forgotten && $store instanceof FileStore
                && $store->getFilesystem()->exists($store->path($key));
            if (! $forgotten && $store instanceof MemcachedStore) {
                $failed = $store->getMemcached()->getResultCode() !== \Memcached::RES_NOTFOUND;
            }
        } catch (Throwable $exception) {
            $operational = ($store instanceof DatabaseStore && $exception instanceof PDOException && ! $exception instanceof QueryException)
                || ($store instanceof DatabaseStore && $exception instanceof QueryException && $exception->getPrevious() instanceof PDOException)
                || ($store instanceof RedisStore && ($exception instanceof \RedisException || $exception instanceof \RedisClusterException || $exception instanceof ConnectionException));
            if (! $operational) {
                throw $exception;
            }
            $this->logCacheInvalidationFailure($key, $exception);

            return;
        }
        $events?->dispatch($forgotten
            ? new KeyForgotten($repository->getName(), $key)
            : new KeyForgetFailed($repository->getName(), $key));
        if ($failed) {
            $this->logCacheInvalidationFailure($key);
        }
    }

    private function logCacheInvalidationFailure(string $key, ?Throwable $exception = null): void
    {
        Log::warning('Course change persisted, but public cache invalidation failed.', [
            'key' => $key, 'route' => request()->route()?->getName(),
            'exception' => $exception ? $exception::class : null,
            'message' => $exception?->getMessage(), 'result' => false,
        ]);
    }
}
