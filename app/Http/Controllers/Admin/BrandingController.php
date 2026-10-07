<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BrandingRequest;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Support\CmsPublicContent;
use App\Traits\InteractsWithAssets;
use Illuminate\Database\Connection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;
use RuntimeException;

class BrandingController extends Controller
{
    use InteractsWithAssets;

    const IMAGE_KEYS = [
        'about_image',
        'popup_image',
        'hero_image',
        'homepage_social_image',
        'external_review_screenshot',
        'site_logo',
        'site_favicon',
        'audience_students_image',
        'audience_parents_image',
        'audience_study_abroad_image',
        'audience_job_computer_skills_image',
    ];

    const REMOVABLE_IMAGE_KEYS = [
        'about_image',
        'popup_image',
        'homepage_social_image',
        'external_review_screenshot',
        'audience_students_image',
        'audience_parents_image',
        'audience_study_abroad_image',
        'audience_job_computer_skills_image',
    ];

    const TEXT_KEYS = [
        'about_content',
        'about_content_title',
        'about_feat_1_desc',
        'about_feat_1_title',
        'about_feat_2_desc',
        'about_feat_2_title',
        'about_feat_3_desc',
        'about_feat_3_title',
        'about_feat_4_desc',
        'about_feat_4_title',
        'about_header_title',
        'about_page_content',
        'about_point_1',
        'about_point_2',
        'about_point_3',
        'about_point_4',
        'about_point_5',
        'about_point_6',
        'about_point_7',
        'about_point_8',
        'about_point_9',
        'aeo_facts_title',
        'aeo_summary',
        'bing_webmaster_id',
        'blog_cta_btn',
        'blog_cta_desc',
        'blog_cta_title',
        'blog_header_title',
        'blog_section_title',
        'blog_subtitle',
        'blog_tagline',
        'blog_title',
        'career_highlight_1',
        'career_highlight_2',
        'career_highlight_3',
        'career_highlight_4',
        'category_header_badge',
        'category_tagline',
        'category_title_prefix',
        'catalogue_badge',
        'catalogue_categories_tagline',
        'catalogue_categories_title',
        'catalogue_courses_tagline',
        'catalogue_courses_title',
        'catalogue_description',
        'catalogue_final_description',
        'catalogue_final_title',
        'catalogue_meta_description',
        'catalogue_meta_title',
        'catalogue_services_tagline',
        'catalogue_services_title',
        'catalogue_title',
        'contact_form_title',
        'contact_header_title',
        'contact_header_subtitle',
        'contact_intro_title',
        'contact_page_content',
        'contact_success_message',
        'course_confirmation_note',
        'courses_all_tagline',
        'courses_all_title',
        'courses_header_title',
        'courses_subtitle',
        'courses_title',
        'enroll_header_title',
        'enroll_section_title',
        'enroll_success_message',
        'facebook_url',
        'faq_btn_text',
        'faq_btn_text_expanded',
        'faq_header_title',
        'faq_lead_title',
        'faq_page_content',
        'footer_about_text',
        'footer_contact_title',
        'footer_faq_title',
        'footer_newsletter_desc',
        'footer_quick_link_title',
        'footer_social_title',
        'external_review_proof_note',
        'geo_latitude',
        'geo_longitude',
        'google_analytics_id',
        'google_business_profile_url',
        'google_maps_embed',
        'google_search_console_id',
        'hero_badge_text',
        'hero_cta_1_text',
        'hero_cta_2_text',
        'hero_subtitle',
        'hero_title',
        'image_size_limit',
        'inquiry_subtitle',
        'inquiry_tab_text',
        'inquiry_title',
        'instagram_url',
        'linkedin_url',
        'logo_subtitle',
        'meta_description',
        'meta_keywords',
        'meta_title',
        'navbar_menu_label',
        'newsletter_success_message',
        'notice_badge_text',
        'notice_dismiss_text',
        'opening_hours',
        'pathway_tagline',
        'pathway_title',
        'popup_button_text',
        'popup_register_link',
        'popup_status',
        'popup_subtitle',
        'popup_title',
        'privacy_header_title',
        'privacy_policy_content',
        'recent_posts_title',
        'site_address',
        'site_email',
        'site_name',
        'site_name_suffix',
        'site_phone',
        'stat_1_lab',
        'stat_1_val',
        'stat_2_lab',
        'stat_2_val',
        'stat_3_lab',
        'stat_3_val',
        'stat_4_lab',
        'stat_4_val',
        'sticky_cta_badge',
        'sticky_cta_desc',
        'sticky_cta_text',
        'terms_and_conditions_content',
        'terms_header_title',
        'tiktok_url',
        'whatsapp_button_text',
        'whatsapp_cta_subtext',
        'whatsapp_cta_text',
        'whatsapp_number',
        'whatsapp_prefill_message',
        'youtube_url',
    ];

    /**
     * Settings that only Admins can modify (Security & SEO Infrastructure)
     */
    const SENSITIVE_KEYS = [
        'bing_webmaster_id', 'google_analytics_id', 'google_maps_embed', 'google_search_console_id',
        'image_size_limit', 'geo_latitude', 'geo_longitude',
        'aeo_summary', 'site_name', 'site_name_suffix',
    ];

    /**
     * Unified Branding Hub (Tabs: Homepage, Asset Vault, Marketing, Contact)
     */
    public function index(): View|JsonResponse
    {
        // 1. Fetch Text/Image Settings
        $settings = SiteSetting::all()->pluck('value', 'key');
        $isAdmin = auth()->user()->hasRole('Admin');

        // 2. Fetch Assets for the Vault (Optimized: Check usage in bulk)
        $usedAssets = $this->getUsedAssets();

        $path = public_path('site/img');
        if (! File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }
        $files = File::allFiles($path);

        $images = [];
        foreach ($files as $file) {
            try {
                $realPath = $file->getRealPath();
                $size = $file->getSize();
            } catch (RuntimeException) {
                continue;
            }

            if ($realPath === false) {
                continue;
            }

            $relativePath = str_replace(public_path().DIRECTORY_SEPARATOR, '', $realPath);
            $relativePath = str_replace('\\', '/', $relativePath);
            $filename = $file->getFilename();
            $images[] = [
                'name' => $filename,
                'path' => $relativePath,
                'size' => number_format($size / 1024, 2).' KB',
                'is_unused' => ! isset($usedAssets[$filename]) && ! isset($usedAssets[$relativePath]),
            ];
        }

        // 3. Calculate Brand Completeness (Dynamic Analytics)
        $expectedKeys = [
            'hero_title', 'hero_subtitle', 'hero_cta_1_text', 'hero_image',
            'site_logo', 'site_favicon', 'site_email', 'site_phone', 'site_address',
            'about_content_title', 'about_content', 'about_image',
            'facebook_url', 'instagram_url', 'meta_title', 'meta_description',
        ];
        $filledCount = 0;
        foreach ($expectedKeys as $key) {
            if ($settings->has($key) && ! empty($settings[$key])) {
                $filledCount++;
            }
        }
        $brandCompleteness = count($expectedKeys) > 0 ? round(($filledCount / count($expectedKeys)) * 100) : 0;

        if (request()->has('json')) {
            return response()->json([
                'images' => $images,
                'usedAssets' => $usedAssets,
            ]);
        }

        $activeNoticePopup = Notice::query()
            ->where('status', 'active')
            ->whereIn('display_type', ['popup', 'standard'])
            ->where(function ($query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->orderByDesc('is_urgent')
            ->orderByRaw('CASE WHEN starts_at IS NOT NULL THEN 1 ELSE 0 END DESC')
            ->latest('starts_at')
            ->latest('updated_at')
            ->first();
        $isAdmin = auth()->user()->hasRole('Admin');
        $settingsArray = $settings->toArray();
        $homepageContent = CmsPublicContent::homepage($settingsArray);
        $homepageSectionDefinitions = CmsPublicContent::homepageSectionDefinitions();
        $audiencePages = CmsPublicContent::audiencePages($settingsArray);

        return view('admin.branding.index', compact(
            'settings',
            'images',
            'brandCompleteness',
            'usedAssets',
            'activeNoticePopup',
            'isAdmin',
            'homepageContent',
            'homepageSectionDefinitions',
            'audiencePages',
        ));
    }

    /**
     * Save Branding Settings (Text + Images)
     */
    public function update(BrandingRequest $request): RedirectResponse
    {
        $owner = DB::connection();
        $imageKeys = self::IMAGE_KEYS;
        $isAdmin = auth()->user()->hasRole('Admin');

        // Validation handled by BrandingRequest
        $validated = $request->validated();

        $textKeys = array_values(array_filter(
            array_merge(self::TEXT_KEYS, CmsPublicContent::textKeys()),
            fn (string $key): bool => $isAdmin || ! in_array($key, self::SENSITIVE_KEYS, true),
        ));

        // Optimize: Batch prepare text settings
        $settingsData = [];
        foreach ($textKeys as $key) {
            if (array_key_exists($key, $validated)) {
                // Security Check: Skip sensitive keys for non-admins
                if (! $isAdmin && in_array($key, self::SENSITIVE_KEYS, true)) {
                    continue;
                }

                // BrandingRequest safely extracts and validates Google Maps iframe URLs.
                $value = $validated[$key] ?? '';
                if ($key === 'image_size_limit') {
                    $value = (string) (is_numeric($value) ? (int) $value : SiteSetting::DEFAULT_IMAGE_SIZE_LIMIT);
                }

                $settingsData[] = [
                    'key' => $key,
                    'value' => $value,
                    'type' => 'text',
                ];
            }
        }

        // Batch prepare image settings
        $replacedImages = [];
        $uploadedImages = [];
        try {
            foreach ($imageKeys as $imageKey) {
                $hasUploadedFile = $request->hasFile($imageKey);
                $pathKey = $imageKey.'_path';
                $removeKey = 'remove_'.$imageKey;
                $isRemovable = in_array($imageKey, self::REMOVABLE_IMAGE_KEYS, true);
                $hasExplicitRemoval = $isRemovable && $request->boolean($removeKey);
                $hasSelectedPath = filled($validated[$pathKey] ?? null);

                if (! $hasUploadedFile && ! $hasExplicitRemoval && ! $hasSelectedPath) {
                    continue;
                }

                $oldPath = SiteSetting::query()->where('key', $imageKey)->value('value');
                $newPath = $this->resolveAssetUpdate(
                    $request,
                    $imageKey,
                    'site/img',
                    $oldPath,
                    $isRemovable ? $removeKey : null,
                );

                $settingsData[] = [
                    'key' => $imageKey,
                    'value' => $newPath ?? '',
                    'type' => 'image',
                ];

                if ($oldPath !== $newPath) {
                    $replacedImages[] = ['old' => $oldPath, 'new' => $newPath];
                }

                if ($hasUploadedFile && $newPath) {
                    $uploadedImages[] = $newPath;
                }
            }
        } catch (\Throwable $exception) {
            $this->compensateUploadedAssets($uploadedImages);

            throw $exception;
        }

        if (! empty($settingsData)) {
            $this->persistWithUploadedAssets(fn (Connection $connection): int => SiteSetting::on($connection->getName())->upsert($settingsData, ['key'], ['value', 'type']), $uploadedImages, $owner);
        }

        $this->afterAssetCommit($owner, function () use ($owner, $replacedImages): void {
            foreach ($replacedImages as $replacement) {
                $this->deleteReplacedAsset($replacement['old'], $replacement['new'], $owner);
            }
        });

        // Cache clear for site settings, asset vault, and homepage
        cache()->forget('site_settings');

        // Clear granular 'setting_{key}' caches for all whitelisted keys
        foreach (array_merge($textKeys, $imageKeys) as $key) {
            cache()->forget("setting_{$key}");
        }
        cache()->forget(SiteSetting::IMAGE_SIZE_LIMIT_CACHE_KEY);

        $this->clearSiteCache();

        // Audit Log: Track administrative changes
        logger()->info('Branding Updated by '.auth()->user()->email, [
            'ip' => request()->ip(),
            'keys_updated' => array_keys($validated),
        ]);

        Alert::success('Website Content Updated', 'Public website content and settings were saved successfully.');

        return back();
    }

    /**
     * Asset Vault Management (Upload/Replace/Delete)
     */
    public function storeAsset(Request $request)
    {
        $owner = DB::connection();
        $imageLimit = SiteSetting::getImageSizeLimit();
        $request->validate(['image' => "required|image|mimes:jpeg,png,jpg,gif|max:{$imageLimit}"]);
        $file = $request->file('image');

        if ($request->has('replace_path') && $request->replace_path) {
            abort_unless(auth()->user()->hasRole('Admin'), 403);

            $oldPath = $request->replace_path;
            $wasReferenced = $this->isAssetInUse($oldPath);
            $newPath = $this->uploadAsset($file, 'site/img');

            $this->persistWithUploadedAssets(function (Connection $connection) use ($oldPath, $newPath, $wasReferenced): void {
                SiteSetting::on($connection->getName())->where('value', $oldPath)->update(['value' => $newPath]);
                Course::on($connection->getName())->where('photo', $oldPath)->update(['photo' => $newPath]);
                Teacher::on($connection->getName())->where('photo', $oldPath)->update(['photo' => $newPath]);
                BlogPost::on($connection->getName())->where('image', $oldPath)->update(['image' => $newPath]);
                Testimonial::on($connection->getName())->where('photo', $oldPath)->update(['photo' => $newPath]);
                Notice::on($connection->getName())->where('image', $oldPath)->update(['image' => $newPath]);
                CourseCategory::on($connection->getName())->where('image', $oldPath)->update(['image' => $newPath]);
                $this->afterAssetCommit($connection, function () use ($connection, $oldPath, $newPath, $wasReferenced): void {
                    if (! $wasReferenced) {
                        $this->deleteReplacedAsset($oldPath, $newPath, $connection);
                    }
                });
            }, [$newPath], $owner);

            $this->clearSiteCache();
            Alert::success('Asset Replaced', 'The resource has been updated site-wide across all related modules and settings.');

            return back();
        }

        $this->uploadAsset($file);

        $this->clearSiteCache();
        Alert::success('Asset Added', 'New branding resource is now available in the vault.');

        return back();
    }

    public function destroyAsset(Request $request)
    {
        $owner = DB::connection();
        $requestedPath = $request->path;

        // Security: Prevent path traversal by ensuring the path is within site/img
        if (str_contains($requestedPath, '..') || ! str_starts_with($requestedPath, 'site/img/')) {
            Alert::error('Security Warning', 'Invalid asset path provided.');

            return back();
        }

        // Safety: Prevent deleting assets currently in use by core site settings
        $inUse = SiteSetting::on($owner->getName())->whereIn('key', ['site_logo', 'site_favicon', 'hero_image', 'homepage_social_image', 'about_image'])
            ->where('value', $requestedPath)
            ->exists();

        if ($inUse) {
            Alert::error('Protected Asset', 'Cannot delete this file. It is currently set as an active Branding asset (Logo, Hero, or About image). Change the setting before deleting.');

            return back();
        }

        if ($this->deleteAsset($requestedPath, $owner)) {
            $this->clearSiteCache();
            Alert::success('Asset Removed', 'The file was deleted from the server.');

            return back();
        }

        return back()->with('error', 'File not found or protected.');
    }

    public function purgeAssets(Request $request)
    {
        $owner = DB::connection();
        $this->clearSiteCache();
        $usedAssets = $this->getUsedAssets();
        $path = public_path('site/img');
        $files = File::allFiles($path);
        $purgedCount = 0;

        foreach ($files as $file) {
            // Get the full relative path from the public directory to support recursive structures
            $fullPath = $file->getRealPath();
            $publicPath = public_path();
            $relativePath = ltrim(str_replace($publicPath, '', $fullPath), DIRECTORY_SEPARATOR);
            $relativePath = str_replace('\\', '/', $relativePath); // Normalize to web paths

            $filename = $file->getFilename();

            if (! isset($usedAssets[$filename]) && ! isset($usedAssets[$relativePath]) && ! $this->isProtectedAsset($relativePath)) {
                if ($this->deleteAsset($relativePath, $owner)) {
                    $purgedCount++;
                }
            }
        }

        cache()->forget('site_used_assets');
        Alert::success('Purge Complete', "Successfully removed {$purgedCount} unused assets from the server.");

        return back();
    }

    /**
     * Optimized: Batch check asset usage across all models
     */
    private function getUsedAssets()
    {
        return cache()->remember('site_used_assets', 300, function () {
            $allPaths = [];

            // 1. Site Branding Settings
            $allPaths = array_merge($allPaths, SiteSetting::pluck('value')->toArray());

            // 2. Primary Asset Fields
            $allPaths = array_merge($allPaths, Course::pluck('photo')->toArray());
            $allPaths = array_merge($allPaths, Teacher::pluck('photo')->toArray());
            $allPaths = array_merge($allPaths, BlogPost::pluck('image')->toArray());
            $allPaths = array_merge($allPaths, Testimonial::pluck('photo')->toArray());
            $allPaths = array_merge($allPaths, Notice::pluck('image')->toArray());
            $allPaths = array_merge($allPaths, CourseCategory::pluck('image')->toArray());

            $filenames = [];
            foreach ($allPaths as $path) {
                if ($path) {
                    $filenames[ltrim($path, '/')] = true;
                }
            }

            // 3. Scan rich text fields for embedded images
            $richTextFields = [
                'Course' => ['description', 'course_outline'],
                'BlogPost' => ['content'],
                'FAQ' => ['answer'],
                'CourseCategory' => ['description'],
                'Notice' => ['subtitle'],
                'Teacher' => ['bio'],
                'SiteSetting' => ['value'],
            ];

            foreach ($richTextFields as $modelName => $fields) {
                $modelClass = 'App\\Models\\'.$modelName;
                if (! class_exists($modelClass)) {
                    continue;
                }

                foreach ($fields as $field) {
                    // Use cursor to process large HTML contents memory-efficiently
                    foreach ($modelClass::select($field)->cursor() as $record) {
                        $content = $record->{$field};
                        if ($content) {
                            if (str_contains($content, '<') && str_contains($content, '>')) {
                                preg_match_all('/site\/img\/[a-zA-Z0-9_\-\.\/]+/', $content, $matches);
                                if (! empty($matches[0])) {
                                    foreach ($matches[0] as $match) {
                                        $filenames[ltrim($match, '/')] = true;
                                    }
                                }
                            } else {
                                $filenames[ltrim($content, '/')] = true;
                            }
                        }
                    }
                }
            }

            return $filenames;
        });
    }
}
