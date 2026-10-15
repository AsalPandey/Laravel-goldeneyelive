<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PublicAsset
{
    public static function url(?string $path, string $fallback = 'site/img/carousel-1.png'): string
    {
        $resolvedPath = self::path($path, $fallback);

        if (Str::startsWith($resolvedPath, ['http://', 'https://', '//'])) {
            return $resolvedPath;
        }

        return asset($resolvedPath);
    }

    public static function canonicalUrl(?string $path, string $fallback = 'site/img/carousel-1.png'): string
    {
        $resolvedPath = self::path($path, $fallback);

        if (Str::startsWith($resolvedPath, ['http://', 'https://', '//'])) {
            return $resolvedPath;
        }

        return CanonicalUrl::to('/'.$resolvedPath);
    }

    public static function path(?string $path, string $fallback = 'site/img/carousel-1.png'): string
    {
        $candidate = self::normalize($path);

        if ($candidate && self::exists($candidate)) {
            return $candidate;
        }

        $fallbackPath = self::normalize($fallback);

        if ($fallbackPath && self::exists($fallbackPath)) {
            return $fallbackPath;
        }

        return 'site/img/carousel-1.png';
    }

    protected static function normalize(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (self::isManagedPath($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        $path = parse_url($path, PHP_URL_PATH) ?: $path;

        return ltrim(str_replace('\\', '/', $path), '/');
    }

    public static function isManagedPath(string $path): bool
    {
        $decoded = html_entity_decode($path, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        for ($iteration = 0; $iteration < 4; $iteration++) {
            $next = rawurldecode($decoded);
            if ($next === $decoded) {
                break;
            }
            $decoded = $next;
        }
        $normalized = str_replace('\\', '/', preg_replace('/[\x00-\x20\x7f]+/', '', $decoded));

        return preg_match('~(?:\A|/)(?:cms-managed|cms-media)(?:/|\z)~i', $normalized) === 1;
    }

    protected static function exists(string $path): bool
    {
        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return true;
        }

        $fullPath = public_path($path);

        return File::exists($fullPath) && File::size($fullPath) > 0;
    }
}
