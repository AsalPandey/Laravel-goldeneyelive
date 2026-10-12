<?php

namespace App\Http\Controllers;

use App\Support\PublicCacheDependencies;

abstract class Controller
{
    /**
     * Clear cached public-site data after CMS changes.
     *
     * @param  array<int, string>  $extraKeys
     */
    protected function clearSiteCache(array $extraKeys = []): void
    {
        $keys = PublicCacheDependencies::cms($extraKeys);

        foreach ($keys as $key) {
            $this->forgetSiteCacheKey($key);
        }
    }

    protected function forgetSiteCacheKey(string $key): void
    {
        cache()->forget($key);
    }
}
