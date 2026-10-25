<?php

namespace App\Console\Commands;

use App\Services\CourseCacheInvalidation;
use App\Services\ManagedCourseMedia;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('courses:recover {--limit=25 : Maximum managed assets to inspect}')]
#[Description('Retry committed Course cache work and safely collect unused managed Course images')]
class RecoverCourseMedia extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (config('goldeneye.phase_iv_courses') !== true && config('goldeneye.phase_iv_blog') !== true && config('goldeneye.phase_iv_categories') !== true && config('goldeneye.phase_iv_teachers') !== true && config('goldeneye.phase_iv_testimonials') !== true && config('goldeneye.phase_iv_notices') !== true && config('goldeneye.phase_iv_branding') !== true && config('goldeneye.phase_iv_media_vault') !== true) {
            $this->error('The Phase IV Course implementation is not enabled.');

            return self::FAILURE;
        }
        $cache = app(CourseCacheInvalidation::class);
        $media = app(ManagedCourseMedia::class);
        $cacheResult = $cache->flush();
        $blogCacheResult = config('goldeneye.phase_iv_blog') === true ? $cache->flush(true) : null;
        $categoryCacheResult = config('goldeneye.phase_iv_categories') === true ? $cache->flush('category') : null;
        $teacherCacheResult = config('goldeneye.phase_iv_teachers') === true ? $cache->flush('teacher') : null;
        $noticeCacheResult = config('goldeneye.phase_iv_notices') === true ? $cache->flush('notice') : null;
        $testimonialCacheResult = config('goldeneye.phase_iv_testimonials') === true ? $cache->flush('testimonial') : null;
        $brandingCacheResult = config('goldeneye.phase_iv_branding') === true ? $cache->flush('branding') : null;
        $vaultCacheResult = config('goldeneye.phase_iv_media_vault') === true ? $cache->flush('vault') : null;
        $mediaResult = $media->collect((int) $this->option('limit'));
        $this->line(json_encode(['vault_cache' => $vaultCacheResult, 'branding_cache' => $brandingCacheResult, 'notice_cache' => $noticeCacheResult, 'testimonial_cache' => $testimonialCacheResult, 'teacher_cache' => $teacherCacheResult, 'category_cache' => $categoryCacheResult, 'cache' => $cacheResult, 'media' => $mediaResult, ...($blogCacheResult === null ? [] : ['blog_cache' => $blogCacheResult])], JSON_THROW_ON_ERROR));

        return ($vaultCacheResult['pending'] ?? false) || ($brandingCacheResult['pending'] ?? false) || ($noticeCacheResult['pending'] ?? false) || ($testimonialCacheResult['pending'] ?? false) || ($teacherCacheResult['pending'] ?? false) || ($categoryCacheResult['pending'] ?? false) || $cacheResult['pending'] || ($blogCacheResult['pending'] ?? false) || $mediaResult['failed'] ? self::FAILURE : self::SUCCESS;
    }
}
