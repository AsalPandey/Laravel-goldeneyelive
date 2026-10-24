<?php

namespace App\Support;

use App\Models\SiteSetting;
use App\Services\ManagedCourseMedia;

final class SocialImage
{
    /**
     * @return array{url: string, type: string, width: int, height: int}
     */
    public static function resolve(?string ...$candidates): array
    {
        foreach ([...$candidates, 'site/img/carousel-1.png'] as $candidate) {
            if (config('goldeneye.phase_iv_branding') === true && is_string($candidate) && PublicAsset::isManagedPath($candidate)) {
                $media = app(ManagedCourseMedia::class);
                $response = BrandingResponseProjection::current();
                if ($response !== null) {
                    $snapshot = $response->image($candidate);
                } else {
                    $setting = SiteSetting::query()->whereIn('key', BrandingFieldCatalogue::IMAGE_KEYS)->where('value', $candidate)->first();
                    $snapshot = $setting === null ? null : $media->snapshot((int) $setting->getKey(), 'public', 'branding');
                }
                $image = $snapshot !== null && $snapshot['asset'] !== null && ($snapshot['payload']['value'] ?? null) === $candidate
                    ? $media->openHeldImage($snapshot['hold'], $snapshot['asset']) : null;
                if ($image !== null) {
                    try {
                        $size = getimagesizefromstring(stream_get_contents($image['stream']));
                    } finally {
                        fclose($image['stream']);
                    }
                    if ($size !== false) {
                        return ['url' => preg_replace('/^http:/', 'https:', CanonicalUrl::route('courses.managed-media', ['hold' => $snapshot['hold'], 'asset' => $snapshot['asset']])), 'type' => $image['mime'], 'width' => $size[0], 'height' => $size[1]];
                    }
                }

                continue;
            }
            $host = parse_url($candidate ?? '', PHP_URL_HOST);

            if ($host && $host !== parse_url(config('app.url'), PHP_URL_HOST)) {
                continue;
            }

            $path = ltrim((string) parse_url($candidate ?? '', PHP_URL_PATH), '/');
            $root = realpath(public_path());
            $file = realpath(public_path($path));

            if (! $root || ! $file || ! str_starts_with($file, $root.DIRECTORY_SEPARATOR)
                || ! is_file($file) || in_array(basename($file), ['favicon.ico', 'favicon.svg', 'apple-touch-icon.png'], true)) {
                continue;
            }

            $size = @getimagesize($file);

            if (! $size || ! in_array($size['mime'], ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
                continue;
            }

            return [
                'url' => preg_replace('/^http:/', 'https:', CanonicalUrl::to('/'.$path)).'?v='.substr(hash_file('sha256', $file), 0, 12),
                'type' => $size['mime'],
                'width' => $size[0],
                'height' => $size[1],
            ];
        }

        throw new \RuntimeException('The Golden Eye social image is missing or invalid.');
    }
}
