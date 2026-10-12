<?php

namespace App\Models;

use App\Support\PublicCacheDependencies;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'type'];

    public const DEFAULT_IMAGE_SIZE_LIMIT = 2048;

    public const MIN_IMAGE_SIZE_LIMIT = 512;

    public const MAX_IMAGE_SIZE_LIMIT = 10240;

    public const IMAGE_SIZE_LIMIT_CACHE_KEY = 'image_size_limit_effective';

    public static function getImageSizeLimit(): int
    {
        $cachedLimit = cache()->get(self::IMAGE_SIZE_LIMIT_CACHE_KEY);
        if (is_int($cachedLimit) && $cachedLimit >= self::MIN_IMAGE_SIZE_LIMIT && $cachedLimit <= self::MAX_IMAGE_SIZE_LIMIT) {
            return $cachedLimit;
        }
        if ($cachedLimit !== null) {
            cache()->forget(self::IMAGE_SIZE_LIMIT_CACHE_KEY);
        }

        return cache()->remember(self::IMAGE_SIZE_LIMIT_CACHE_KEY, 3600, function (): int {
            $value = self::getValue('image_size_limit', self::DEFAULT_IMAGE_SIZE_LIMIT);

            if (is_int($value) || is_string($value)) {
                $intValue = filter_var($value, FILTER_VALIDATE_INT);
                if ($intValue !== false && $intValue >= self::MIN_IMAGE_SIZE_LIMIT && $intValue <= self::MAX_IMAGE_SIZE_LIMIT) {
                    return $intValue;
                }
            }

            return self::DEFAULT_IMAGE_SIZE_LIMIT;
        });
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $cacheKey = PublicCacheDependencies::settingKey($key);
        $cachedValue = cache()->get($cacheKey);

        if (is_scalar($cachedValue)) {
            return $cachedValue;
        }

        if ($cachedValue !== null) {
            cache()->forget($cacheKey);
        }

        $value = self::query()
            ->where('key', $key)
            ->value('value');

        if ($value === null && ! self::query()->where('key', $key)->exists()) {
            return $default;
        }

        cache()->put($cacheKey, $value, 3600);

        return $value;
    }
}
