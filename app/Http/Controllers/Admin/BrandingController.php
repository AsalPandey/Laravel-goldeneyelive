<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BrandingRequest;
use App\Http\Requests\Admin\MediaVaultRequest;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Services\MediaVault;
use App\Support\BrandingFieldCatalogue;
use App\Support\CmsPublicContent;
use App\Support\CourseMutationRejected;
use App\Support\PublicCacheDependencies;
use App\Traits\InteractsWithAssets;
use Illuminate\Database\Connection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;
use RuntimeException;

class BrandingController extends Controller
{
    use InteractsWithAssets;

    public const IMAGE_KEYS = BrandingFieldCatalogue::IMAGE_KEYS;

    public const REMOVABLE_IMAGE_KEYS = BrandingFieldCatalogue::REMOVABLE_IMAGE_KEYS;

    public const TEXT_KEYS = BrandingFieldCatalogue::TEXT_KEYS;

    /**
     * Settings that only Admins can modify (Security & SEO Infrastructure)
     */
    public const SENSITIVE_KEYS = BrandingFieldCatalogue::SENSITIVE_KEYS;

    /**
     * Unified Branding Hub (Tabs: Homepage, Asset Vault, Marketing, Contact)
     */
    public function index(): View|JsonResponse
    {
        // 1. Fetch Text/Image Settings
        $settingRows = SiteSetting::all();
        $settings = $settingRows->pluck('value', 'key');
        $brandingVersions = [];
        if (config('goldeneye.phase_iv_branding') === true) {
            $rows = $settingRows->whereIn('key', BrandingFieldCatalogue::keys())->keyBy('key');
            foreach (BrandingFieldCatalogue::keys() as $key) {
                $brandingVersions[$key] = BrandingFieldCatalogue::version($rows->get($key)?->getAttributes());
            }
        }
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
        if (config('goldeneye.phase_iv_media_vault') === true) {
            $images = app(MediaVault::class)->images((int) request()->user()->getAuthIdentifier(), false, true);
        }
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
            'brandingVersions',
        ));
    }

    /**
     * Save Branding Settings (Text + Images)
     */
    public function update(BrandingRequest $request): RedirectResponse
    {
        if (config('goldeneye.phase_iv_branding') === true) {
            return $this->saveNativeBranding($request);
        }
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
        foreach (PublicCacheDependencies::settings(array_merge($textKeys, $imageKeys)) as $key) {
            cache()->forget($key);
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

    private function saveNativeBranding(BrandingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $versions = json_decode($validated['branding_versions'], true, flags: JSON_THROW_ON_ERROR);
        $receipt = $validated['mutation_id'];
        $actor = 'user:'.$request->user()->getAuthIdentifier();
        $changes = [];
        foreach (array_unique([...self::TEXT_KEYS, ...CmsPublicContent::textKeys()]) as $key) {
            if (array_key_exists($key, $validated)) {
                $changes[$key] = ['value' => (string) ($validated[$key] ?? ''), 'expected' => $versions[$key] ?? ''];
            }
        }
        try {
            foreach (self::IMAGE_KEYS as $key) {
                $remove = in_array($key, self::REMOVABLE_IMAGE_KEYS, true) && $request->boolean('remove_'.$key);
                $path = $validated[$key.'_path'] ?? null;
                if (! $request->hasFile($key) && ! $remove && blank($path)) {
                    continue;
                }
                $asset = null;
                if ($request->hasFile($key)) {
                    $media = app(ManagedCourseMedia::class);
                    $asset = app(CourseMutation::class)->replayCandidate($receipt, $actor, 'branding') !== null
                        ? $media->replayImage($request->file($key), $receipt, $actor, 'branding:'.$key)
                        : $media->stage($request->file($key), $receipt, $actor, 'branding:'.$key);
                }
                $changes[$key] = ['value' => $asset !== null || $remove ? '' : $this->normalizePublicAssetPath($path), 'expected' => $versions[$key] ?? '', 'asset' => $asset];
                if ($asset === null && ! $remove && filled($path)) {
                    $selected = $this->managedLibrarySelection($path, $key.'_path');
                    if ($selected !== null) {
                        $changes[$key]['asset'] = $selected;
                        $changes[$key]['value'] = '';
                    }
                }
            }
            if ($changes !== []) {
                app(CourseMutation::class)->saveBranding($receipt, $actor, $changes);
            }
        } catch (CourseMutationRejected $exception) {
            throw ValidationException::withMessages([$exception->field => $exception->getMessage()]);
        }
        $pending = app(CourseCacheInvalidation::class)->flush('branding')['pending'];
        $message = 'Public website content and settings were saved successfully.'.($pending ? ' The public cache refresh is pending.' : '');
        Alert::success('Website Content Updated', $message);

        return back()->with('status', $message);
    }

    /**
     * Asset Vault Management (Upload/Replace/Delete)
     */
    public function storeAsset(MediaVaultRequest $request): RedirectResponse
    {
        if (config('goldeneye.phase_iv_media_vault') === true) {
            return app(MediaController::class)->store($request);
        }
        $owner = DB::connection();
        $file = $request->file('image');
        $oldPath = $request->validated('replace_path');

        if ($oldPath) {
            abort_unless(auth()->user()->hasRole('Admin'), 403);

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

    public function destroyAsset(MediaVaultRequest $request): RedirectResponse
    {
        if (config('goldeneye.phase_iv_media_vault') === true) {
            return $this->changeVaultLibrary($request, 'remove');
        }
        $owner = DB::connection();
        $requestedPath = $request->validated('path');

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

    public function purgeAssets(MediaVaultRequest $request)
    {
        if (config('goldeneye.phase_iv_media_vault') === true) {
            return $this->changeVaultLibrary($request, 'purge');
        }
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

        cache()->forget(PublicCacheDependencies::UsedAssets);
        Alert::success('Purge Complete', "Successfully removed {$purgedCount} unused assets from the server.");

        return back();
    }

    private function changeVaultLibrary(MediaVaultRequest $request, string $operation): RedirectResponse
    {
        $input = $request->validated();
        try {
            $result = app(CourseMutation::class)->vault($input['mutation_id'], 'user:'.$request->user()->getAuthIdentifier(), $operation, $operation === 'purge' ? ['versions' => $input['versions']] : ['path' => $input['path'], 'expected' => $input['expected']]);
        } catch (CourseMutationRejected $error) {
            throw ValidationException::withMessages([$error->field => $error->getMessage()]);
        } catch (\Throwable $error) {
            report($error);

            return back()->withInput()->withErrors(['media' => 'The library change could not be confirmed. Reload and retry the same form.']);
        }
        $cache = app(CourseCacheInvalidation::class)->flush('vault');
        $message = $result['removed'].' image(s) removed from library selection. '.$result['protected'].' image(s) remain protected. Referenced and held bytes remain available; legacy public files are retained.';
        if ($cache['pending']) {
            $message .= ' The cache refresh is pending.';
        }

        return back()->with('success', $message);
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
