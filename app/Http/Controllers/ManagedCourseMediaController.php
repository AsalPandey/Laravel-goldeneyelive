<?php

namespace App\Http\Controllers;

use App\Services\ManagedCourseMedia;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagedCourseMediaController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $hold, string $asset): StreamedResponse
    {
        abort_unless(config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_blog') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true || config('goldeneye.phase_iv_notices') === true || config('goldeneye.phase_iv_branding') === true || config('goldeneye.phase_iv_media_vault') === true, 404);
        $audience = 'public';
        if ($request->boolean('preview')) {
            abort_unless($request->user(), 404);
            $audience = 'user:'.$request->user()->getAuthIdentifier();
        }
        $image = app(ManagedCourseMedia::class)->openHeldImage(strtolower($hold), strtolower($asset), $audience);
        abort_if($image === null, 404);

        return response()->stream(static function () use ($image): void {
            try {
                fpassthru($image['stream']);
            } finally {
                fclose($image['stream']);
            }
        }, 200, ['Content-Type' => $image['mime'], 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=300']);
    }
}
