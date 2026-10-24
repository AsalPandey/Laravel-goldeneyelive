<?php

namespace App\Http\Middleware;

use App\Support\BrandingResponseProjection;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CaptureBrandingResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (config('goldeneye.phase_iv_branding') !== true || $request->is('admin', 'admin/*')) {
            return $next($request);
        }
        $request->attributes->set(BrandingResponseProjection::class, new BrandingResponseProjection);
        try {
            return $next($request);
        } finally {
            $request->attributes->remove(BrandingResponseProjection::class);
        }
    }
}
