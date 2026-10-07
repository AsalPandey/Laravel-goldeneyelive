<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Site\SiteController;
use App\Http\Requests\Admin\NoticeRequest;
use App\Models\Notice;
use App\Support\CmsDateTime;
use App\Traits\InteractsWithAssets;
use Illuminate\Database\Connection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class NoticeController extends Controller
{
    use InteractsWithAssets;

    public function index(Request $request)
    {
        $search = $request->input('search');

        $visibleNoticeIds = Notice::query()
            ->currentlyEligible()
            ->inPublicPriority()
            ->get(['id', 'display_type'])
            ->unique(fn (Notice $notice): string => $notice->display_type === 'bar' ? 'bar' : 'popup')
            ->pluck('id')
            ->all();

        $notices = Notice::query()
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.notices.index', compact('notices', 'visibleNoticeIds'));
    }

    public function create()
    {
        return view('admin.notices.create');
    }

    public function store(NoticeRequest $request)
    {
        $connection = DB::connection();
        $validated = $request->validated();
        $validated['display_type'] ??= 'popup';
        $validated['display_version'] = 1;
        $validated['trigger_mode'] = $validated['trigger_mode'] ?? 'delay_or_scroll';
        $validated['delay_seconds'] = isset($validated['delay_seconds']) ? (int) $validated['delay_seconds'] : 10;
        $validated['scroll_threshold'] = isset($validated['scroll_threshold']) ? (int) $validated['scroll_threshold'] : 25;
        $validated['dismissal_hours'] = isset($validated['dismissal_hours']) ? (int) $validated['dismissal_hours'] : 12;
        $validated['excluded_paths'] = $validated['excluded_paths'] ?? '/join-now';
        $validated['starts_at'] = CmsDateTime::fromStaffInput($validated['starts_at'] ?? null);
        $validated['expires_at'] = CmsDateTime::fromStaffInput($validated['expires_at'] ?? null);

        $validated['image'] = $this->resolveAssetUpdate($request, 'image', 'site/img/notices', null, 'remove_image');
        unset($validated['image_path'], $validated['remove_image'], $validated['reset_dismissal']);
        $uploadedImage = $request->hasFile('image') ? $validated['image'] : null;

        try {
            $this->withPublicationLock(function () use ($connection, $validated): void {
                $connection->transaction(function () use ($connection, $validated): void {
                    DB::usingConnection($connection->getName(), fn () => $this->deactivateCurrentNoticeFor($validated));
                    Notice::on($connection->getName())->create($validated);

                    DB::afterCommit(fn () => $this->clearSiteCache());
                });
            });
        } catch (\Throwable $exception) {
            if ($uploadedImage) {
                DB::usingConnection($connection->getName(), fn (): bool => $this->secureAssetDeletion($uploadedImage, $connection));
            }

            throw $exception;
        }

        Alert::success('Success', 'Notice posted successfully.');

        return redirect()->route('admin.notices.index');
    }

    public function show($id)
    {
        if (! auth()->user()->hasRole('Admin')) {
            return redirect()->route('admin.notices.index');
        }

        return redirect()->route('admin.notices.edit', $id);
    }

    public function preview(Notice $notice, SiteController $siteController): Response
    {
        view()->share('isPreview', true);
        view()->share('previewNotice', $notice);

        if ($notice->display_type === 'bar') {
            view()->share('activeNoticeBar', (object) $notice->toArray());
        } else {
            view()->share('activeNoticePopup', (object) $notice->toArray());
        }

        $view = $siteController->index();

        return response($view)
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    public function edit($id)
    {
        $notice = Notice::findOrFail($id);

        return view('admin.notices.edit', compact('notice'));
    }

    public function update(NoticeRequest $request, int|string $id): RedirectResponse
    {
        $owner = Notice::findOrFail($id)->getConnection();

        $validated = $request->validated();
        $image = $this->resolveAssetUpdate($request, 'image', 'site/img/notices', null, 'remove_image');
        $removeImage = ! $request->hasFile('image') && $request->boolean('remove_image');
        $resetDismissalRequested = ! empty($request->input('reset_dismissal'));
        unset($validated['image_path'], $validated['remove_image'], $validated['reset_dismissal']);
        $uploadedImage = $request->hasFile('image') ? $image : null;
        $persistenceStarted = false;

        try {
            $this->withPublicationLock(function () use ($owner, $id, $validated, $image, $removeImage, $resetDismissalRequested, $uploadedImage, &$persistenceStarted): void {
                $persistenceStarted = true;
                $this->persistWithUploadedAssets(function (Connection $connection) use ($id, $validated, $image, $removeImage, $resetDismissalRequested): void {
                    $notice = Notice::on($connection->getName())->lockForUpdate()->findOrFail($id);
                    $oldImage = $notice->image;
                    $validated['display_type'] = $validated['display_type'] ?? $notice->display_type ?? 'popup';
                    $validated['trigger_mode'] = $validated['trigger_mode'] ?? $notice->trigger_mode ?? 'delay_or_scroll';
                    $validated['delay_seconds'] = isset($validated['delay_seconds']) ? (int) $validated['delay_seconds'] : ($notice->delay_seconds ?? 10);
                    $validated['scroll_threshold'] = isset($validated['scroll_threshold']) ? (int) $validated['scroll_threshold'] : ($notice->scroll_threshold ?? 25);
                    $validated['dismissal_hours'] = isset($validated['dismissal_hours']) ? (int) $validated['dismissal_hours'] : ($notice->dismissal_hours ?? 12);
                    $validated['excluded_paths'] = array_key_exists('excluded_paths', $validated) ? $validated['excluded_paths'] : ($notice->excluded_paths ?? '/join-now');

                    $validated['starts_at'] = CmsDateTime::fromStaffInput(
                        $validated['starts_at'] ?? null,
                        $notice->starts_at,
                    );
                    $validated['expires_at'] = CmsDateTime::fromStaffInput(
                        $validated['expires_at'] ?? null,
                        $notice->expires_at,
                    );

                    $validated['image'] = $removeImage ? null : ($image ?? $oldImage);

                    $isDisplayTypeChanged = array_key_exists('display_type', $validated) && $validated['display_type'] !== $notice->display_type;
                    $isExplicitActivation = ($notice->status !== 'active' && ($validated['status'] ?? null) === 'active')
                        || (($validated['status'] ?? $notice->status) === 'active' && $isDisplayTypeChanged);

                    $hasPublicContentChanged = false;
                    $publicAttributes = ['title', 'subtitle', 'badge', 'image', 'link', 'button_text', 'display_type'];
                    foreach ($publicAttributes as $attr) {
                        if (array_key_exists($attr, $validated) && (string) $validated[$attr] !== (string) $notice->{$attr}) {
                            $hasPublicContentChanged = true;
                            break;
                        }
                    }

                    if ($hasPublicContentChanged || $isExplicitActivation || $resetDismissalRequested) {
                        $validated['display_version'] = ($notice->display_version ?? 1) + 1;
                    } else {
                        $validated['display_version'] = $notice->display_version ?? 1;
                    }

                    if ($isExplicitActivation) {
                        DB::usingConnection($connection->getName(), fn () => $this->deactivateCurrentNoticeFor($validated, $notice->getKey()));
                    }
                    $notice->update($validated);

                    $this->afterAssetCommit($connection, function () use ($connection, $oldImage, $notice): void {
                        $this->deleteReplacedAsset($oldImage, $notice->image, $connection);
                        $this->clearSiteCache();
                    });
                }, [$uploadedImage], $owner);
            });
        } catch (\Throwable $exception) {
            if (! $persistenceStarted) {
                $this->compensateUploadedAssets([$uploadedImage], $owner);
            }

            throw $exception;
        }

        Alert::success('Success', 'Notice updated successfully.');

        return redirect()->route('admin.notices.index');
    }

    /**
     * Quick Toggle for Notice Status
     */
    public function toggleStatus(int|string $id): RedirectResponse
    {
        $newStatus = $this->withPublicationLock(function () use ($id): string {
            return DB::transaction(function () use ($id): string {
                $notice = Notice::query()->lockForUpdate()->findOrFail($id);
                $newStatus = $notice->status === 'active' ? 'inactive' : 'active';
                $updateData = ['status' => $newStatus];

                if ($newStatus === 'active') {
                    $activation = [
                        'status' => $newStatus,
                        'display_type' => $notice->display_type,
                        'starts_at' => $notice->starts_at,
                        'expires_at' => $notice->expires_at,
                    ];

                    $this->deactivateCurrentNoticeFor($activation, $notice->getKey());
                    $updateData['display_version'] = ($notice->display_version ?? 1) + 1;
                }

                $notice->update($updateData);

                DB::afterCommit(fn () => $this->clearSiteCache());

                return $newStatus;
            });
        });

        Alert::success('Success', "Notice marked as {$newStatus}.");

        return back();
    }

    public function destroy($id)
    {
        $notice = Notice::findOrFail($id);
        $image = $notice->image;

        $owner = $notice->getConnection();
        $notice->delete();

        if ($image) {
            $this->secureAssetDeletion($image, $owner);
        }

        $this->clearSiteCache();

        Alert::success('Success', 'Notice permanently deleted.');

        return back();
    }

    /**
     * Deactivate only notices competing on the same surface right now.
     * Future scheduled notices must not displace the current live notice.
     *
     * @param  array{status?: string, display_type?: string, starts_at?: mixed, expires_at?: mixed}  $activation
     */
    private function deactivateCurrentNoticeFor(array $activation, int|string|null $exceptId = null): void
    {
        if (($activation['status'] ?? null) !== 'active') {
            return;
        }

        $startsAt = $activation['starts_at'] ?? null;
        $expiresAt = $activation['expires_at'] ?? null;

        if (($startsAt && $startsAt->isFuture()) || ($expiresAt && $expiresAt->isPast())) {
            return;
        }

        $displayType = $activation['display_type'] ?? 'popup';
        $competingDisplayTypes = $displayType === 'bar' ? ['bar'] : ['popup', 'standard'];

        Notice::query()
            ->where('status', 'active')
            ->whereIn('display_type', $competingDisplayTypes)
            ->when($exceptId !== null, fn ($query) => $query->whereKeyNot($exceptId))
            ->where(function ($query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->update(['status' => 'inactive']);
    }

    private function withPublicationLock(callable $callback): mixed
    {
        return Cache::lock('notices:publication', 10)->block(5, $callback);
    }
}
