<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Ge0r11ImageLimitCacheCorrectionTest extends TestCase
{
    use RefreshDatabase;

    public static function storedLimits(): array
    {
        return ['normal' => ['2048', 2048], 'integer' => [2048, 2048], 'blank' => ['', 2048],
            'null' => [null, 2048], 'exponent' => ['2e3', 2048], 'decimal' => ['2048.0', 2048],
            'out of range' => ['50000', 2048], 'negative' => ['-1', 2048], 'text' => ['abc', 2048],
            'below bound' => ['511', 2048], 'minimum' => ['512', 512], 'maximum' => ['10240', 10240],
            'above bound' => ['10241', 2048], 'normal custom' => ['4096', 4096]];
    }

    #[DataProvider('storedLimits')]
    public function test_effective_limit_is_bounded_and_repeated_reads_do_not_reload_invalid_database_values(mixed $value, int $expected): void
    {
        SiteSetting::factory()->create(['key' => 'image_size_limit', 'value' => $value]);
        DB::enableQueryLog();
        DB::flushQueryLog();
        for ($call = 0; $call < 3; $call++) {
            $this->assertSame($expected, SiteSetting::getImageSizeLimit());
        }
        $queries = collect(DB::getQueryLog())->filter(fn (array $query): bool => str_contains($query['query'], 'site_settings'));
        DB::disableQueryLog();
        $this->assertLessThanOrEqual(2, $queries->count());
        $this->assertSame($value === null ? null : (string) $value, SiteSetting::getValue('image_size_limit', 'generic-default'));
    }

    public function test_invalid_numeric_database_value_requires_only_one_query_across_three_reads(): void
    {
        SiteSetting::factory()->create(['key' => 'image_size_limit', 'value' => '50000']);
        DB::enableQueryLog();
        DB::flushQueryLog();
        $this->assertSame([2048, 2048, 2048], [SiteSetting::getImageSizeLimit(), SiteSetting::getImageSizeLimit(), SiteSetting::getImageSizeLimit()]);
        $queries = DB::getQueryLog();
        DB::disableQueryLog();
        $this->assertCount(1, $queries);
    }

    public function test_corrupt_cache_is_tested_independently_of_a_valid_database_value(): void
    {
        SiteSetting::factory()->create(['key' => 'image_size_limit', 'value' => '4096']);
        Cache::put('setting_image_size_limit', 'abc', 3600);
        DB::enableQueryLog();
        DB::flushQueryLog();
        for ($call = 0; $call < 3; $call++) {
            $this->assertSame(2048, SiteSetting::getImageSizeLimit());
        }
        $queries = DB::getQueryLog();
        DB::disableQueryLog();
        $this->assertCount(0, $queries);
        $this->assertDatabaseHas('site_settings', ['key' => 'image_size_limit', 'value' => '4096']);
    }

    public function test_missing_setting_caches_effective_default(): void
    {
        $this->assertSame(2048, SiteSetting::getImageSizeLimit());
        DB::enableQueryLog();
        DB::flushQueryLog();
        $this->assertSame(2048, SiteSetting::getImageSizeLimit());
        $queries = DB::getQueryLog();
        DB::disableQueryLog();
        $this->assertCount(0, $queries);
    }

    public function test_corrupt_effective_cache_is_replaced_with_a_bounded_integer(): void
    {
        SiteSetting::factory()->create(['key' => 'image_size_limit', 'value' => '4096']);
        foreach (['abc', '2e3', '2048.0', '50000', -1, [], new \stdClass, true] as $value) {
            Cache::put(SiteSetting::IMAGE_SIZE_LIMIT_CACHE_KEY, $value, 3600);
            $this->assertSame(4096, SiteSetting::getImageSizeLimit());
            $this->assertSame(4096, Cache::get(SiteSetting::IMAGE_SIZE_LIMIT_CACHE_KEY));
        }
    }

    public function test_generic_setting_retrieval_keeps_unrelated_semantics(): void
    {
        foreach (['50000', '', 'abc', '2e3'] as $value) {
            SiteSetting::query()->updateOrCreate(['key' => 'unrelated_setting'], ['value' => $value]);
            Cache::forget('setting_unrelated_setting');
            $this->assertSame($value, SiteSetting::getValue('unrelated_setting', 'fallback'));
            $this->assertSame($value, Cache::get('setting_unrelated_setting'));
        }

        $this->assertSame('fallback', SiteSetting::getValue('missing_setting', 'fallback'));
    }
}
