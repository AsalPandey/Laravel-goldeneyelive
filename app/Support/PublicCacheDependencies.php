<?php

namespace App\Support;

final class PublicCacheDependencies
{
    public const UsedAssets = 'site_used_assets';

    public const AboutTeachers = 'about_teachers';

    public const BrandCopy = [
        'homepage_data', 'homepage_data_v2', 'site_settings', 'site_shared_data',
        'site_active_notice', 'service_pillars', 'sitemap_xml',
    ];

    public const PublicSettings = [
        'homepage_data', 'homepage_data_v2', 'site_active_notice', 'site_settings',
        'site_shared_data', 'service_pillars',
    ];

    public const ContentBaseline = [
        'homepage_data', 'homepage_data_v2', 'site_settings', 'site_shared_data',
        'service_pillars', 'sitemap_xml',
    ];

    /**
     * @param  array<int, string>  $extraKeys
     * @return array<int, string>
     */
    public static function cms(array $extraKeys = []): array
    {
        return array_unique(array_merge([
            'homepage_data', 'homepage_data_v2', 'homepage_categories', 'category_counts',
            'site_active_notice', 'site_footer_faqs', 'site_faqs', self::AboutTeachers,
            self::UsedAssets, 'site_settings', 'site_active_categories',
            'sitemap_xml', self::sitemapKey(), 'site_shared_data',
        ], $extraKeys));
    }

    /** @return \Generator<int, string> */
    public static function blog(): \Generator
    {
        yield 'homepage_data';
        yield 'homepage_data_v2';
        yield 'sitemap_xml';
        yield self::sitemapKey();
    }

    /**
     * @param  array<int, string>  $keys
     * @return list<string>
     */
    public static function settings(array $keys): array
    {
        return ['site_settings', ...array_map(self::settingKey(...), $keys)];
    }

    public static function settingKey(string $key): string
    {
        return 'setting_'.$key;
    }

    public static function sitemapKey(): string
    {
        return 'sitemap_xml_'.hash('xxh128', CanonicalUrl::baseUrl());
    }
}
