<?php

namespace App\Models;

use App\Support\BrandingFieldCatalogue;
use App\Support\BrandingResponseProjection;
use App\Support\BrandingSettingBuilder;
use App\Support\PublicAsset;
use App\Support\PublicCacheDependencies;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use LogicException;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'type'];

    public const DEFAULT_IMAGE_SIZE_LIMIT = 2048;

    public const MIN_IMAGE_SIZE_LIMIT = 512;

    public const MAX_IMAGE_SIZE_LIMIT = 10240;

    public const IMAGE_SIZE_LIMIT_CACHE_KEY = 'image_size_limit_effective';

    protected function newBaseQueryBuilder(): Builder
    {
        if (config('goldeneye.phase_iv_branding') !== true) {
            return parent::newBaseQueryBuilder();
        }
        $connection = $this->getConnection();

        return new BrandingSettingBuilder($connection, $connection->getQueryGrammar(), $connection->getPostProcessor());
    }

    private function assertLegacyWriteAllowed(): void
    {
        if (config('goldeneye.phase_iv_branding') === true
            && (in_array($this->getAttribute('key'), BrandingFieldCatalogue::keys(), true) || in_array($this->getRawOriginal('key'), BrandingFieldCatalogue::keys(), true))) {
            throw new LogicException('Use the finite Branding mutation with an explicit receipt and setting versions.');
        }
    }

    public function save(array $options = []): bool
    {
        $this->assertLegacyWriteAllowed();

        return parent::save($options);
    }

    public function saveOrFail(array $options = []): bool
    {
        $this->assertLegacyWriteAllowed();

        return parent::saveOrFail($options);
    }

    public function delete(): ?bool
    {
        $this->assertLegacyWriteAllowed();

        return parent::delete();
    }

    public function deleteOrFail(): bool
    {
        $this->assertLegacyWriteAllowed();

        return parent::deleteOrFail();
    }

    /** @return array<string, mixed> */
    public static function publicValues(): array
    {
        $response = BrandingResponseProjection::current();

        return $response === null ? self::readPublicProjection()['values'] : $response->values(static fn (): array => self::readPublicProjection());
    }

    /** @return array{values: array<string, mixed>, images: array<string, int>} */
    private static function readPublicProjection(): array
    {
        $rows = DB::table('site_settings as s')
            ->leftJoin('cms_content_documents as d', 'd.id', '=', 's.current_document_id')
            ->leftJoin('cms_document_admissions as a', 'a.document_id', '=', 'd.id')
            ->select('s.*', 'd.payload', 'd.payload_hash', 'd.manifest_hash', 'd.owner_type', 'd.owner_key', 'd.owner_incarnation as document_incarnation', 'd.revision', 'd.coverage_version', 'd.state', 'a.document_id as admitted')
            ->get();
        $values = [];
        $images = [];
        foreach ($rows as $row) {
            if ($row->current_document_id !== null) {
                $payload = is_string($row->payload) ? json_decode($row->payload, true) : null;
                $manifest = $row->image_asset_id === null ? [] : [['asset' => $row->image_asset_id, 'slot' => 'image']];
                if (! in_array($row->key, BrandingFieldCatalogue::keys(), true)
                    || $row->admitted !== $row->current_document_id || $row->state !== 'Ready' || $row->owner_type !== 'branding'
                    || (string) $row->owner_key !== (string) $row->id || $row->owner_incarnation !== $row->document_incarnation
                    || (int) $row->revision !== (int) $row->content_revision || (int) $row->coverage_version !== 1
                    || hash('sha256', $row->payload ?? '') !== $row->payload_hash
                    || hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR)) !== $row->manifest_hash
                    || $payload !== ['key' => $row->key, 'value' => $row->value, 'type' => $row->type]) {
                    continue;
                }
            }
            $values[$row->key] = $row->value;
            if ($row->current_document_id !== null && in_array($row->key, BrandingFieldCatalogue::IMAGE_KEYS, true)
                && is_string($row->value) && PublicAsset::isManagedPath($row->value)) {
                $images[$row->value] = (int) $row->id;
            }
        }

        return ['values' => $values, 'images' => $images];
    }

    public static function getImageSizeLimit(): int
    {
        if (config('goldeneye.phase_iv_branding') === true) {
            $value = self::getValue('image_size_limit', self::DEFAULT_IMAGE_SIZE_LIMIT);
            $limit = is_int($value) || is_string($value) ? filter_var($value, FILTER_VALIDATE_INT) : false;

            return $limit !== false && $limit >= self::MIN_IMAGE_SIZE_LIMIT && $limit <= self::MAX_IMAGE_SIZE_LIMIT ? $limit : self::DEFAULT_IMAGE_SIZE_LIMIT;
        }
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
        if (config('goldeneye.phase_iv_branding') === true && in_array($key, BrandingFieldCatalogue::keys(), true)) {
            $values = self::publicValues();

            return array_key_exists($key, $values) ? $values[$key] : $default;
        }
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
