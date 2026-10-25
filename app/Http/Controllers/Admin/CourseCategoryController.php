<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseMutationRejected;
use App\Traits\InteractsWithAssets;
use Illuminate\Database\Connection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RealRashid\SweetAlert\Facades\Alert;

class CourseCategoryController extends Controller
{
    use InteractsWithAssets;

    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $categories = CourseCategory::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->withCount(['courses as active_courses_count' => function ($query) {
                $query->where('status', 'active');
            }])
            ->withCount('courses as total_courses_count')
            ->orderBy('order_priority', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(CategoryRequest $request)
    {
        if (config('goldeneye.phase_iv_categories') === true) {
            return $this->saveNativeCategory($request);
        }
        $validated = $request->validated();
        $validated['order_priority'] = (int) ($validated['order_priority'] ?? 0);

        $validated['slug'] = Str::slug($validated['slug']);

        $validated['image'] = $this->resolveAssetUpdate($request, 'image', 'site/img/categories', null, 'remove_image');
        unset($validated['image_path'], $validated['remove_image']);

        CourseCategory::create($validated);
        $this->clearSiteCache();

        Alert::success('Success', 'Category created successfully.');

        return redirect()->route('admin.categories.index');
    }

    public function show($id)
    {
        if (! auth()->user()->hasRole('Admin')) {
            return redirect()->route('admin.categories.index');
        }

        return redirect()->route('admin.categories.edit', $id);
    }

    public function edit($id)
    {
        $category = CourseCategory::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, $id)
    {
        if (config('goldeneye.phase_iv_categories') === true) {
            return $this->saveNativeCategory($request, (int) $id);
        }
        $category = CourseCategory::findOrFail($id);
        $owner = $category->getConnection();
        $validated = $request->validated();
        $validated['order_priority'] = (int) ($validated['order_priority'] ?? 0);

        $validated['slug'] = Str::slug($validated['slug']);

        $oldImage = $category->image;
        $validated['image'] = $this->resolveAssetUpdate($request, 'image', 'site/img/categories', $category->image, 'remove_image');
        unset($validated['image_path'], $validated['remove_image']);

        $uploads = $request->hasFile('image') ? [$validated['image']] : [];
        $this->persistWithUploadedAssets(function (Connection $connection) use ($category, $validated, $id, $oldImage): void {
            $category->update($validated);
            $category->refresh();
            Course::on($connection->getName())->where('category_id', $id)->update([
                'category' => $category->name,
                'category_slug' => $category->slug,
            ]);
            $this->afterAssetCommit($connection, fn (): bool => $this->deleteReplacedAsset($oldImage, $category->image, $connection));
        }, $uploads, $owner);

        $this->clearSiteCache();

        Alert::success('Success', 'Category updated successfully.');

        return redirect()->route('admin.categories.index');
    }

    public function toggleStatus($id)
    {
        if (config('goldeneye.phase_iv_categories') === true) {
            return $this->nativeSimpleMutation((int) $id, false);
        }
        $category = CourseCategory::findOrFail($id);
        $newStatus = $category->status === 'active' ? 'inactive' : 'active';
        $category->update(['status' => $newStatus]);
        $this->clearSiteCache();

        Alert::success('Success', "Category marked as {$newStatus}.");

        return back();
    }

    public function destroy($id)
    {
        if (config('goldeneye.phase_iv_categories') === true) {
            return $this->nativeSimpleMutation((int) $id, true);
        }
        $category = CourseCategory::findOrFail($id);

        if ($category->courses()->count() > 0) {
            Alert::error('Cannot Delete', 'This category contains courses. Reassign or remove them first.');

            return back();
        }

        $path = $category->image;
        $this->destroyWithAsset($category, $path);

        $this->clearSiteCache();

        Alert::success('Success', 'Category permanently deleted.');

        return back();
    }

    private function saveNativeCategory(CategoryRequest $request, ?int $id = null): RedirectResponse
    {
        $validated = $request->validated();
        $receipt = $validated['mutation_id'];
        $actor = 'user:'.$request->user()->getAuthIdentifier();
        $asset = null;
        try {
            if ($request->hasFile('image')) {
                $media = app(ManagedCourseMedia::class);
                $asset = $request->replayReceipt() !== null
                    ? $media->replayImage($request->file('image'), $receipt, $actor, 'category')
                    : $media->stage($request->file('image'), $receipt, $actor, 'category');
            }
            $legacyPath = $validated['image_path'] ?? null;
            $asset ??= $this->managedLibrarySelection($legacyPath, 'image_path');
            unset($validated['mutation_id'], $validated['mutation_scope'], $validated['image'], $validated['image_path'], $validated['remove_image']);
            $validated['order_priority'] = (int) ($validated['order_priority'] ?? 0);
            if ($asset === null && $request->boolean('remove_image')) {
                $validated['image'] = null;
            } elseif ($asset === null && filled($legacyPath)) {
                $validated['image'] = $this->normalizePublicAssetPath($legacyPath);
            }
            app(CourseMutation::class)->saveCategory($receipt, $actor, $id, $validated, $asset);
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'category') {
                abort(404);
            }
            throw ValidationException::withMessages([$exception->field === 'photo' ? 'image' : $exception->field => $exception->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush('category')['pending'];
        $message = 'Category saved.'.($pending ? ' The public cache refresh is pending.' : '');
        Alert::success('Success', $message);

        return redirect()->route('admin.categories.index')->with('status', $message);
    }

    private function nativeSimpleMutation(int $id, bool $delete): RedirectResponse
    {
        $validated = request()->validate(['mutation_id' => ['required', 'uuid'], 'mutation_scope' => ['required', 'in:'.CourseMutation::CategoryScope]]);
        $actor = 'user:'.request()->user()->getAuthIdentifier();
        try {
            $mutation = app(CourseMutation::class);
            if ($delete) {
                $mutation->deleteCategory($validated['mutation_id'], $actor, $id);
            } else {
                $mutation->toggleCategory($validated['mutation_id'], $actor, $id);
            }
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'category') {
                abort(404);
            }
            if ($exception->field === 'courses') {
                Alert::error('Cannot Delete', $exception->getMessage());

                return back()->withErrors(['courses' => $exception->getMessage()]);
            }
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush('category')['pending'];
        $message = ($delete ? 'Category deleted. Unused media will be cleaned up later.' : 'Category status updated.').($pending ? ' The public cache refresh is pending.' : '');
        Alert::success('Success', $message);

        return back()->with('status', $message);
    }
}
