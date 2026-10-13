<?php

namespace App\Http\Middleware;

use App\Support\ReleaseContainment;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceReleaseContainment
{
    public function __construct(private readonly ReleaseContainment $containment) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->containment->blocks($request)) {
            $this->containment->assertAdvancedOperationsAvailable();
        }

        return $next($request);
    }
}
