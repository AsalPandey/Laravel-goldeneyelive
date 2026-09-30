<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\Notice;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class PublicSiteCache
{
    public const MaximumSeconds = 3600;

    public const MaximumSitemapSeconds = 86400;

    /**
     * Seconds until the next scheduled notice transition (start or expiry).
     * Preserved for backward compatibility with Phase 4 security infrastructure.
     */
    public static function secondsUntilNoticeTransition(): int
    {
        try {
            if (! Schema::hasTable('notices')) {
                return self::MaximumSeconds;
            }

            $now = now();
            $nextStart = Notice::query()
                ->where('status', 'active')
                ->where('starts_at', '>', $now)
                ->min('starts_at');
            $nextExpiry = Notice::query()
                ->where('status', 'active')
                ->where('expires_at', '>=', $now)
                ->min('expires_at');
            $transitions = collect([$nextStart, $nextExpiry])
                ->filter()
                ->map(fn (mixed $transition): int => max(1, (int) ceil($now->diffInSeconds($transition, false)) + 1))
                ->filter(fn (int $seconds): bool => $seconds > 0);

            return min(self::MaximumSeconds, $transitions->min() ?? self::MaximumSeconds);
        } catch (Throwable) {
            return 60;
        }
    }

    /**
     * Seconds until the next scheduled blog publication.
     */
    public static function secondsUntilBlogTransition(int $maximumSeconds = self::MaximumSeconds): int
    {
        try {
            if (! Schema::hasTable('blog_posts')) {
                return $maximumSeconds;
            }

            $now = now();
            $nextPublication = BlogPost::nextScheduledPublication($now);

            if (! $nextPublication) {
                return $maximumSeconds;
            }

            $diffSeconds = (int) ceil($now->diffInSeconds($nextPublication, false)) + 1;

            return min($maximumSeconds, max(1, $diffSeconds));
        } catch (Throwable) {
            return 60;
        }
    }

    /**
     * Seconds until homepage cache expires, considering notices and scheduled blogs.
     */
    public static function secondsUntilHomepageTransition(): int
    {
        return min(
            self::secondsUntilNoticeTransition(),
            self::secondsUntilBlogTransition(self::MaximumSeconds)
        );
    }

    /**
     * Seconds until XML sitemap cache expires, considering scheduled blogs.
     */
    public static function secondsUntilSitemapTransition(): int
    {
        return self::secondsUntilBlogTransition(self::MaximumSitemapSeconds);
    }

    /**
     * Invalidate cached public surfaces that contain blog data.
     */
    public static function clearBlogCaches(): void
    {
        cache()->forget('homepage_data');
        cache()->forget('homepage_data_v2');
        cache()->forget('sitemap_xml');
        cache()->forget('sitemap_xml_'.hash('xxh128', CanonicalUrl::baseUrl()));
    }
}
