<?php

namespace App\Support;

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BrandingController;
use App\Http\Controllers\Admin\CourseCategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Models\Course;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

class ReleaseContainment
{
    public const MESSAGE = 'This operation is temporarily unavailable while maintenance is in progress.';

    /** @var list<string> */
    private const COURSE_CONTENT_INPUTS = [
        '_token', '_method', 'name', 'slug', 'category_id', 'price', 'duration',
        'instructor', 'teacher_id', 'capacity', 'description', 'course_outline', 'fit_note',
        'badge_text', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary',
        'status', 'is_featured', 'display_order', 'faqs', 'faqs_present', 'photo', 'photo_path',
    ];

    public function enabled(): bool
    {
        return config('goldeneye.release_containment', true) !== false;
    }

    public function blocks(Request $request): bool
    {
        if (! $this->enabled()) {
            return false;
        }
        $action = $request->route()?->getAction('controller');
        if (! is_string($action) || ! str_contains($action, '@')) {
            return false;
        }
        [$controller, $method] = explode('@', $action, 2);
        if (config('goldeneye.phase_iv_media_vault') === true
            && (($controller === BrandingController::class && in_array($method, ['storeAsset', 'destroyAsset', 'purgeAssets'], true)) || ($controller === MediaController::class && $method === 'store'))) {
            return false;
        }
        if ($controller === BrandingController::class && $method === 'update' && config('goldeneye.phase_iv_branding') === true) {
            return false;
        }
        if ($controller === NoticeController::class && config('goldeneye.phase_iv_notices') === true) {
            return false;
        }
        if ($controller === NoticeController::class && $method === 'toggleStatus') {
            return $request->method() === 'PATCH';
        }
        if ($controller === TestimonialController::class && config('goldeneye.phase_iv_testimonials') === true) {
            return false;
        }
        if ($controller === TestimonialController::class && in_array($method, ['toggleStatus', 'toggleFeatured'], true)) {
            return $request->method() === 'PATCH';
        }
        if ($controller === TeacherController::class && config('goldeneye.phase_iv_teachers') === true) {
            return false;
        }
        if ($controller === TeacherController::class && in_array($method, ['toggleStatus', 'toggleFeatured'], true)) {
            return $request->method() === 'PATCH';
        }
        if ($controller === CourseCategoryController::class && config('goldeneye.phase_iv_categories') === true) {
            return false;
        }
        if ($controller === CourseCategoryController::class && $method === 'toggleStatus') {
            return $request->method() === 'PATCH';
        }
        if ($controller === BlogController::class && config('goldeneye.phase_iv_blog') === true) {
            return false;
        }
        if ($controller === CourseController::class && config('goldeneye.phase_iv_courses') === true) {
            return false;
        }
        if ($controller === CourseController::class && $method === 'update' && in_array($request->method(), ['PUT', 'PATCH'], true)) {
            return $this->courseUpdateChangesMedia($request, $request->route('course'));
        }
        if (in_array($controller, [CourseController::class, BlogController::class, CourseCategoryController::class, TeacherController::class, TestimonialController::class, NoticeController::class], true)) {
            $verbs = ['store' => ['POST'], 'update' => ['PUT', 'PATCH'], 'destroy' => ['DELETE']];
        } elseif ($controller === BrandingController::class) {
            $verbs = ['update' => ['POST'], 'storeAsset' => ['POST'], 'destroyAsset' => ['DELETE'], 'purgeAssets' => ['POST']];
        } elseif ($controller === MediaController::class) {
            $verbs = ['store' => ['POST']];
        } else {
            return false;
        }

        return in_array($request->method(), $verbs[$method] ?? [], true);
    }

    public function assertAdvancedOperationsAvailable(): void
    {
        if ($this->enabled()) {
            throw new ServiceUnavailableHttpException(null, self::MESSAGE);
        }
    }

    public function assertCourseContentUpdateAllowed(Request $request, int|string $id): void
    {
        if ($this->enabled() && config('goldeneye.phase_iv_courses') !== true && $this->courseUpdateChangesMedia($request, $id)) {
            $this->assertAdvancedOperationsAvailable();
        }
    }

    /** Only audited inputs and the exact existing media reference may enter this path. */
    private function courseUpdateChangesMedia(Request $request, mixed $id): bool
    {
        $allowed = (config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) ? [...self::COURSE_CONTENT_INPUTS, 'mutation_id', 'mutation_scope'] : self::COURSE_CONTENT_INPUTS;
        if ($request->allFiles() !== [] || array_diff(array_keys($request->input()), $allowed) !== []) {
            return true;
        }
        if ($request->input('photo') !== null && $request->input('photo') !== '') {
            return true;
        }
        if (! array_key_exists('photo_path', $request->input())) {
            return false;
        }
        if (! is_int($id) && ! is_string($id)) {
            return true;
        }
        if ((config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) && blank($request->input('photo_path'))) {
            return false;
        }
        $course = Course::query()->select(['id', 'photo'])->find($id);

        return $course === null || $request->input('photo_path') !== $course->photo;
    }
}
