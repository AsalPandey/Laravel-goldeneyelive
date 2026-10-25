<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeacherRequest;
use App\Models\Course;
use App\Models\Teacher;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseMutationRejected;
use App\Traits\InteractsWithAssets;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use RealRashid\SweetAlert\Facades\Alert;

class TeacherController extends Controller
{
    use InteractsWithAssets;

    public function index(Request $request)
    {
        $search = $request->input('search');

        $teachers = Teacher::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%");
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(TeacherRequest $request)
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            return $this->saveNativeTeacher($request);
        }
        $validated = $request->validated();

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['photo'] = $this->resolveAssetUpdate($request, 'photo', 'site/img/teachers', 'site/img/team-1.jpg', 'remove_photo');
        unset($validated['photo_path'], $validated['remove_photo']);

        Teacher::create($validated);
        $this->clearSiteCache();

        Alert::success('Success', 'Teacher added successfully.');

        return redirect()->route('admin.teachers.index');
    }

    public function show(string $id)
    {
        if (! auth()->user()->hasRole('Admin')) {
            return redirect()->route('admin.teachers.index');
        }

        return redirect()->route('admin.teachers.edit', $id);
    }

    public function edit(string $id)
    {
        $teacher = Teacher::findOrFail($id);

        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(TeacherRequest $request, $id)
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            return $this->saveNativeTeacher($request, (int) $id);
        }
        $teacher = Teacher::findOrFail($id);
        $connection = $teacher->getConnection();
        $validated = $request->validated();

        $validated['is_featured'] = $request->boolean('is_featured');
        $oldPhoto = $teacher->photo;
        $validated['photo'] = $this->resolveAssetUpdate($request, 'photo', 'site/img/teachers', $teacher->photo, 'remove_photo');
        unset($validated['photo_path'], $validated['remove_photo']);
        $oldName = $teacher->name;

        $connection->transaction(function () use ($connection, $teacher, $validated, $oldName, $oldPhoto): void {
            $teacher->update($validated);

            if ($oldName !== $teacher->name) {
                Course::on($connection->getName())->where('teacher_id', $teacher->id)->update([
                    'instructor' => $teacher->name,
                ]);
            }

            $this->afterAssetCommit($connection, function () use ($connection, $oldPhoto, $teacher): void {
                $this->deleteReplacedAsset($oldPhoto, $teacher->photo, $connection);
                $this->clearSiteCache();
            });
        });

        Alert::success('Success', 'Teacher updated successfully.');

        return redirect()->route('admin.teachers.index');
    }

    /**
     * Quick Toggle for Teacher Status
     */
    public function toggleStatus($id)
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            return $this->nativeSimpleMutation((int) $id, 'status');
        }
        $teacher = Teacher::findOrFail($id);
        $newStatus = $teacher->status === 'active' ? 'inactive' : 'active';
        $teacher->update(['status' => $newStatus]);
        $this->clearSiteCache();

        Alert::success('Success', "Teacher marked as {$newStatus}.");

        return back();
    }

    /**
     * Quick Toggle for Featured Status
     */
    public function toggleFeatured($id)
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            return $this->nativeSimpleMutation((int) $id, 'featured');
        }
        $teacher = Teacher::findOrFail($id);
        $teacher->update(['is_featured' => ! $teacher->is_featured]);
        $this->clearSiteCache();

        $message = $teacher->is_featured ? 'Teacher is now featured on homepage.' : 'Teacher removed from featured list.';
        Alert::success('Success', $message);

        return back();
    }

    public function destroy(string $id)
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            return $this->nativeSimpleMutation((int) $id, 'delete');
        }
        $teacher = Teacher::findOrFail($id);

        $path = $teacher->photo;
        $this->destroyWithAsset($teacher, $path);
        $this->clearSiteCache();

        Alert::success('Success', 'Teacher permanently deleted.');

        return back();
    }

    private function saveNativeTeacher(TeacherRequest $request, ?int $id = null): RedirectResponse
    {
        $validated = $request->validated();
        $receipt = $validated['mutation_id'];
        $actor = 'user:'.$request->user()->getAuthIdentifier();
        if (array_key_exists('teacher_revision', $validated)) {
            $validated['_expected_revision'] = (int) $validated['teacher_revision'];
            unset($validated['teacher_revision']);
        }
        $asset = null;
        unset($validated['photo']);
        if ($id === null && ! $request->hasFile('photo') && ! $request->boolean('remove_photo') && blank($validated['photo_path'] ?? null)) {
            $validated['photo'] = 'site/img/team-1.jpg';
        }
        try {
            if ($request->hasFile('photo')) {
                $media = app(ManagedCourseMedia::class);
                $asset = $request->replayReceipt() !== null
                    ? $media->replayImage($request->file('photo'), $receipt, $actor, 'teacher')
                    : $media->stage($request->file('photo'), $receipt, $actor, 'teacher');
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
            app(CourseMutation::class)->saveTeacher($receipt, $actor, $id, $validated, $asset);
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'teacher') {
                abort(404);
            }
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush('teacher')['pending'];
        $message = 'Teacher saved.'.($pending ? ' The public cache refresh is pending.' : '');
        Alert::success('Success', $message);

        return redirect()->route('admin.teachers.index')->with('status', $message);
    }

    private function nativeSimpleMutation(int $id, string $operation): RedirectResponse
    {
        $delete = $operation === 'delete';
        $validated = request()->validate(['mutation_id' => ['required', 'uuid'], 'mutation_scope' => ['required', 'in:'.CourseMutation::TeacherScope]]);
        $actor = 'user:'.request()->user()->getAuthIdentifier();
        try {
            $mutation = app(CourseMutation::class);
            if ($delete) {
                $mutation->deleteTeacher($validated['mutation_id'], $actor, $id);
            } else {
                $mutation->toggleTeacher($validated['mutation_id'], $actor, $id, $operation === 'featured');
            }
        } catch (CourseMutationRejected $exception) {
            if ($exception->field === 'teacher') {
                abort(404);
            }
            if ($exception->field === 'courses') {
                Alert::error('Cannot Delete', $exception->getMessage());

                return back()->withErrors(['courses' => $exception->getMessage()]);
            }
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush('teacher')['pending'];
        $message = ($delete ? 'Teacher deleted. Unused media will be cleaned up later.' : 'Teacher status updated.').($pending ? ' The public cache refresh is pending.' : '');
        Alert::success('Success', $message);

        return back()->with('status', $message);
    }
}
