<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'type'];

    public const DEFAULT_IMAGE_SIZE_LIMIT = 2048;

    public const MIN_IMAGE_SIZE_LIMIT = 512;

    public const MAX_IMAGE_SIZE_LIMIT = 10240;

    public static function getImageSizeLimit(): int
    {
        $value = self::getValue('image_size_limit', self::DEFAULT_IMAGE_SIZE_LIMIT);

        if (is_numeric($value)) {
            $intValue = (int) $value;
            if ($intValue >= self::MIN_IMAGE_SIZE_LIMIT && $intValue <= self::MAX_IMAGE_SIZE_LIMIT) {
                return $intValue;
            }
        }

        return self::DEFAULT_IMAGE_SIZE_LIMIT;
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $cacheKey = "setting_{$key}";
        $cachedValue = cache()->get($cacheKey);

        if (is_scalar($cachedValue)) {
            if ($key === 'image_size_limit' && (! is_numeric($cachedValue) || (int) $cachedValue < self::MIN_IMAGE_SIZE_LIMIT || (int) $cachedValue > self::MAX_IMAGE_SIZE_LIMIT)) {
                cache()->forget($cacheKey);
            } else {
                return $cachedValue;
            }
        }

        if ($cachedValue !== null) {
            cache()->forget($cacheKey);
        }

        $value = self::query()
            ->where('key', $key)
            ->value('value');

        if ($key === 'image_size_limit' && ($value === '' || $value === null || ! is_numeric($value))) {
            return $default ?? self::DEFAULT_IMAGE_SIZE_LIMIT;
        }

        if ($value === null && ! self::query()->where('key', $key)->exists()) {
            return $default;
        }

        cache()->put($cacheKey, $value, 3600);

        return $value;
    }
}
