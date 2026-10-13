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
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

class ReleaseContainment
{
    public const MESSAGE = 'This operation is temporarily unavailable while maintenance is in progress.';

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
}
