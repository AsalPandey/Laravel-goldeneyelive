<?php

namespace App\Support;

use App\Models\SiteSetting;
use App\Services\ManagedCourseMedia;

final class BrandingPresentation
{
    public static function url(?string $path, string $fallback = 'site/img/carousel-1.png'): string
    {
        if (config('goldeneye.phase_iv_branding') === true && is_string($path) && PublicAsset::isManagedPath($path)) {
            $response = BrandingResponseProjection::current();
            if ($response !== null) {
                $audience = 'public';
                $snapshot = $response->image($path);
            } else {
                $setting = SiteSetting::query()->whereIn('key', BrandingFieldCatalogue::IMAGE_KEYS)->where('value', $path)->first();
                $audience = request()->routeIs('admin.*') && auth()->check() ? 'user:'.auth()->id() : 'public';
                $snapshot = $setting === null ? null : app(ManagedCourseMedia::class)->snapshot((int) $setting->getKey(), $audience, 'branding');
            }
            if ($snapshot !== null && $snapshot['asset'] !== null && ($snapshot['payload']['value'] ?? null) === $path) {
                return route('courses.managed-media', ['hold' => $snapshot['hold'], 'asset' => $snapshot['asset'], ...($audience === 'public' ? [] : ['preview' => 1])]);
            }
        }

        $legacy = PublicAsset::path($path, '');
        if (PublicAsset::isManagedPath($fallback) && ($path === null || $path === '' || PublicAsset::isManagedPath($path) || ($legacy === 'site/img/carousel-1.png' && ltrim($path, '/') !== $legacy))) {
            return self::url($fallback);
        }

        return PublicAsset::url($path, $fallback);
    }

    public static function canonicalUrl(?string $path, string $fallback = 'site/img/carousel-1.png'): string
    {
        $url = self::url($path, $fallback);

        if (PublicAsset::isManagedPath($url)) {
            $query = [];
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

            return CanonicalUrl::to($url, $query);
        }

        return PublicAsset::canonicalUrl($path, $fallback);
    }

    public static function path(?string $path, string $fallback = 'site/img/carousel-1.png'): string
    {
        if (is_string($path) && PublicAsset::isManagedPath($path)) {
            return $path;
        }
        $legacy = PublicAsset::path($path, '');

        return PublicAsset::isManagedPath($fallback) && ($path === null || $path === '' || ($legacy === 'site/img/carousel-1.png' && ltrim($path, '/') !== $legacy)) ? $fallback : PublicAsset::path($path, $fallback);
    }

    public static function selectionValue(?string $path): string
    {
        return is_string($path) && ! PublicAsset::isManagedPath($path) ? $path : '';
    }
}
