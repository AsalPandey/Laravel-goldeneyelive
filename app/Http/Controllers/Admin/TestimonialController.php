<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Course;
use App\Models\Testimonial;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseMutationRejected;
use App\Traits\InteractsWithAssets;
use Illuminate\Database\Connection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use RealRashid\SweetAlert\Facades\Alert;

class TestimonialController extends Controller
{
    use InteractsWithAssets;

    public function index(Request $request)
    {
        $search = $request->input('search');

        $testimonials = Testimonial::query()
            ->when($search, function ($query, $search) {
                $query->where('student_name', 'like', "%{$search}%")
                    ->orWhere('course_name', 'like', "%{$search}%");
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        $courses = Course::orderBy('name')->get(['id', 'name', 'status']);

        return view('admin.testimonials.create', compact('courses'));
    }

    public function store(TestimonialRequest $request)
    {
        if (config('goldeneye.phase_iv_testimonials') === true) {
            return $this->saveNativeTestimonial($request);
        }
        $validated = $request->validated();

        $validated['course_name'] = filled($validated['course_id'] ?? null)
            ? Course::findOrFail($validated['course_id'])->name
            : null;

        $validated['is_featured'] = $request->boolean('is_featured');
        $newPhotoUploaded = $request->hasFile('photo');
        $validated['photo'] = $this->resolveAssetUpdate($request, 'photo', 'site/img/testimonials', null, 'remove_photo');
        unset($validated['photo_path'], $validated['remove_photo']);

        $this->persistWithUploadedAssets(fn (Connection $connection): Testimonial => Testimonial::on($connection->getName())->create($validated), $newPhotoUploaded ? [$validated['photo']] : []);

        $this->clearSiteCache();

        Alert::success('Success', 'Testimonial added successfully.');

        return redirect()->route('admin.testimonials.index');
    }

    public function show(string $id)
    {
        if (! auth()->user()->hasRole('Admin')) {
            return redirect()->route('admin.testimonials.index');
        }

        return redirect()->route('admin.testimonials.edit', $id);
    }

    public function edit(string $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $courses = Course::orderBy('name')->get(['id', 'name', 'status']);

        return view('admin.testimonials.edit', compact('testimonial', 'courses'));
    }

    public function update(TestimonialRequest $request, $id)
    {
        if (config('goldeneye.phase_iv_testimonials') === true) {
            return $this->saveNativeTestimonial($request, (int) $id);
        }
        $testimonial = Testimonial::findOrFail($id);
        $connection = $testimonial->getConnection();
        $oldPhoto = $testimonial->photo;
        $validated = $request->validated();

        if (filled($validated['course_id'] ?? null)) {
            $validated['course_name'] = Course::findOrFail($validated['course_id'])->name;
        } else {
            unset($validated['course_name']);
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $newPhotoUploaded = $request->hasFile('photo');
        $validated['photo'] = $this->resolveAssetUpdate($request, 'photo', 'site/img/testimonials', $testimonial->photo, 'remove_photo');
        unset($validated['photo_path'], $validated['remove_photo']);

        $this->persistWithUploadedAssets(fn (): bool => $testimonial->update($validated), $newPhotoUploaded ? [$validated['photo']] : [], $connection);

        $this->afterAssetCommit($connection, fn (): bool => $this->deleteReplacedAsset($oldPhoto, $testimonial->photo, $connection));
        $this->clearSiteCache();

        Alert::success('Success', 'Testimonial updated successfully.');

        return redirect()->route('admin.testimonials.index');
    }

    /**
     * Quick Toggle for Testimonial Status
     */
    public function toggleStatus($id)
    {
        if (config('goldeneye.phase_iv_testimonials') === true) {
            return $this->nativeSimpleMutation((int) $id, 'status');
        }
        $testimonial = Testimonial::findOrFail($id);
        $newStatus = $testimonial->status === 'active' ? 'inactive' : 'active';
        $testimonial->update(['status' => $newStatus]);
        $this->clearSiteCache();

        Alert::success('Success', "Testimonial marked as {$newStatus}.");

        return back();
    }

    /**
     * Quick Toggle for Featured Status
     */
    public function toggleFeatured($id)
    {
        if (config('goldeneye.phase_iv_testimonials') === true) {
            return $this->nativeSimpleMutation((int) $id, 'featured');
        }
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update(['is_featured' => ! $testimonial->is_featured]);
        $this->clearSiteCache();

        $message = $testimonial->is_featured ? 'Testimonial is now featured on homepage.' : 'Testimonial removed from featured list.';
        Alert::success('Success', $message);

        return back();
    }

    public function destroy(string $id)
    {
        if (config('goldeneye.phase_iv_testimonials') === true) {
            return $this->nativeSimpleMutation((int) $id, 'delete');
        }
        $testimonial = Testimonial::findOrFail($id);

        $path = $testimonial->photo;
        $this->destroyWithAsset($testimonial, $path);
        $this->clearSiteCache();

        Alert::success('Success', 'Testimonial permanently deleted.');

        return back();
    }

    private function saveNativeTestimonial(TestimonialRequest $request, ?int $id = null): RedirectResponse
    {
        $validated = $request->validated();
        $receipt = $validated['mutation_id'];
        $actor = 'user:'.$request->user()->getAuthIdentifier();
        if (array_key_exists('testimonial_revision', $validated)) {
            $validated['_expected_revision'] = (int) $validated['testimonial_revision'];
            unset($validated['testimonial_revision']);
        }
        $asset = null;
        unset($validated['photo'], $validated['course_name']);
        try {
            if ($request->hasFile('photo')) {
                $media = app(ManagedCourseMedia::class);
                $asset = $request->replayReceipt() !== null
                    ? $media->replayImage($request->file('photo'), $receipt, $actor, 'testimonial')
                    : $media->stage($request->file('photo'), $receipt, $actor, 'testimonial');
            }
            $legacyPath = $validated['photo_path'] ?? null;
            $asset ??= $this->managedLibrarySelection($legacyPath, 'photo_path');
            unset($validated['mutation_id'], $validated['mutation_scope'], $validated['photo_path'], $validated['remove_photo']);
            $validated['is_featured'] = $request->boolean('is_featured');
            if ($asset === null && $request->boolean('remove_photo')) {
                $validated['photo'] = null;
            } elseif ($asset === null && filled($legacyPath)) {
                $validated['photo'] = $this->normalizePublicAssetPath($legacyPath);
            }
            app(CourseMutation::class)->saveTestimonial($receipt, $actor, $id, $validated, $asset);
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'testimonial') {
                abort(404);
            }
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush('testimonial')['pending'];
        $message = 'Testimonial saved.'.($pending ? ' The public cache refresh is pending.' : '');
        Alert::success('Success', $message);

        return redirect()->route('admin.testimonials.index')->with('status', $message);
    }

    private function nativeSimpleMutation(int $id, string $operation): RedirectResponse
    {
        $delete = $operation === 'delete';
        $validated = request()->validate(['mutation_id' => ['required', 'uuid'], 'mutation_scope' => ['required', 'in:'.CourseMutation::TestimonialScope]]);
        $actor = 'user:'.request()->user()->getAuthIdentifier();
        try {
            $mutation = app(CourseMutation::class);
            if ($delete) {
                $mutation->deleteTestimonial($validated['mutation_id'], $actor, $id);
            } else {
                $mutation->toggleTestimonial($validated['mutation_id'], $actor, $id, $operation === 'featured');
            }
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'testimonial') {
                abort(404);
            }
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush('testimonial')['pending'];
        $message = ($delete ? 'Testimonial deleted. Unused media will be cleaned up later.' : 'Testimonial status updated.').($pending ? ' The public cache refresh is pending.' : '');
        Alert::success('Success', $message);

        return back()->with('status', $message);
    }
}
