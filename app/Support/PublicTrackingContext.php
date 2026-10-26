<?php

namespace App\Support;

final class PublicTrackingContext
{
    public static function input(string $key, string $fallback = ''): string
    {
        $value = request()->input($key, $fallback);

        return is_string($value) ? $value : $fallback;
    }

    public static function old(string $key, string $fallback = ''): string
    {
        $value = old($key, $fallback);

        return is_string($value) ? $value : $fallback;
    }
}
