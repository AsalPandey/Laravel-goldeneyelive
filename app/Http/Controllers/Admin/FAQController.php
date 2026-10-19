<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FAQRequest;
use App\Models\Course;
use App\Models\FAQ;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Support\CourseMutationRejected;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RealRashid\SweetAlert\Facades\Alert;

class FAQController extends Controller
{
    public function index(Request $request)
    {
        $query = FAQ::withCount('courses');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('question', 'like', "%{$search}%")
                ->orWhere('answer', 'like', "%{$search}%");
        }

        $faqs = $query->orderBy('order_priority', 'asc')->latest()->paginate(15)->withQueryString();

        return view('admin.faq.index', compact('faqs'));
    }

    public function toggleStatus($id)
    {
        $faq = FAQ::findOrFail($id);
        $faq->status = $faq->status === 'active' ? 'inactive' : 'active';
        $faq->save();
        $this->clearSiteCache();

        Alert::success('Success', 'FAQ visibility updated.');

        return back();
    }

    public function create()
    {
        $courses = Course::where('status', 'active')->orderBy('name')->get();

        return view('admin.faq.create', compact('courses'));
    }

    public function store(FAQRequest $request)
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            return $this->nativeFaqMutation($request, $request->validated());
        }
        $validated = $request->validated();
        $validated['order_priority'] = (int) ($validated['order_priority'] ?? 0);
        $validated['status'] ??= 'inactive';
        $courseIds = $validated['courses'] ?? [];
        unset($validated['courses']);

        DB::transaction(function () use ($validated, $courseIds) {
            $faq = FAQ::create($validated);
            $faq->courses()->sync($courseIds);

            DB::afterCommit(fn () => $this->clearSiteCache());
        });

        Alert::success('Success', 'FAQ created successfully.');

        return redirect()->route('admin.faq.index');
    }

    public function show($id)
    {
        if (! auth()->user()->hasRole('Admin')) {
            return redirect()->route('admin.faq.index');
        }

        return redirect()->route('admin.faq.edit', $id);
    }

    public function edit($id)
    {
        $faq = FAQ::with('courses')->findOrFail($id);
        $assignedCourseIds = $faq->courses->pluck('id')->toArray();
        $courses = Course::where('status', 'active')
            ->orWhereIn('id', $assignedCourseIds)
            ->orderBy('name')
            ->get();

        return view('admin.faq.edit', compact('faq', 'courses'));
    }

    public function update(FAQRequest $request, $id)
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            return $this->nativeFaqMutation($request, $request->validated(), (int) $id);
        }
        $faq = FAQ::findOrFail($id);
        $validated = $request->validated();
        $validated['order_priority'] = (int) ($validated['order_priority'] ?? 0);
        $courseIds = $validated['courses'] ?? [];
        unset($validated['courses']);

        DB::transaction(function () use ($faq, $validated, $courseIds) {
            $faq->update($validated);
            $faq->courses()->sync($courseIds);

            DB::afterCommit(fn () => $this->clearSiteCache());
        });

        Alert::success('Success', 'FAQ updated successfully.');

        return redirect()->route('admin.faq.index');
    }

    public function destroy($id)
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            $request = request();

            return $this->nativeFaqMutation($request, $request->validate(['mutation_id' => ['nullable', 'uuid']]), (int) $id, true);
        }
        $faq = FAQ::findOrFail($id);
        $faq->delete();
        $this->clearSiteCache();

        Alert::success('Success', 'FAQ permanently deleted.');

        return back();
    }

    /** @param array<string, mixed> $validated */
    private function nativeFaqMutation(Request $request, array $validated, ?int $id = null, bool $delete = false): RedirectResponse
    {
        $receipt = $validated['mutation_id'] ?? (string) Str::uuid();
        $actor = 'user:'.$request->user()->getAuthIdentifier();
        $courseIds = array_map(intval(...), $validated['courses'] ?? []);
        unset($validated['mutation_id'], $validated['courses']);
        $validated['order_priority'] = (int) ($validated['order_priority'] ?? 0);
        try {
            $mutation = app(CourseMutation::class);
            if ($delete) {
                $mutation->deleteFaq($receipt, $actor, $id);
            } else {
                $mutation->saveFaq($receipt, $actor, $id, $validated, $courseIds);
            }
        } catch (CourseMutationRejected $error) {
            if ($error->field === 'faq') {
                abort(404);
            }
            throw ValidationException::withMessages([$error->field => $error->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush()['pending'];
        $message = $pending ? 'FAQ saved. The public cache refresh is pending.' : ($delete ? 'FAQ permanently deleted.' : 'FAQ saved successfully.');
        Alert::success('Success', $message);

        return redirect()->route('admin.faq.index')->with('status', $message);
    }
}
