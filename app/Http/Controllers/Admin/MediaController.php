<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MediaVaultRequest;
use App\Models\SiteSetting;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\MediaVault;
use App\Support\CourseMutationRejected;
use App\Support\PublicCacheDependencies;
use App\Traits\InteractsWithAssets;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class MediaController extends Controller
{
    use InteractsWithAssets;

    public function index(): JsonResponse
    {
        if (config('goldeneye.phase_iv_media_vault') === true) {
            return response()->json(['images' => app(MediaVault::class)->images((int) request()->user()->getAuthIdentifier(), request()->boolean('legacy'))]);
        }
        $path = public_path('site/img');
        $images = [];

        if (File::isDirectory($path)) {
            foreach (File::allFiles($path) as $file) {
                if (! $file->isFile()) {
                    continue;
                }

                if (str_starts_with($file->getFilename(), '.')) {
                    continue;
                }

                try {
                    $size = $file->getSize();
                } catch (RuntimeException) {
                    continue;
                }

                $realPath = $file->getRealPath() ?: $file->getPathname();
                $relativePath = str_replace(public_path().DIRECTORY_SEPARATOR, '', $realPath);

                $images[] = [
                    'name' => $file->getFilename(),
                    'path' => str_replace('\\', '/', $relativePath),
                    'size' => number_format($size / 1024, 2).' KB',
                ];
            }
        }

        usort($images, fn (array $left, array $right): int => strcasecmp($left['name'], $right['name']));

        return response()->json(['images' => $images]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (config('goldeneye.phase_iv_media_vault') === true) {
            $request = $request instanceof MediaVaultRequest ? $request : app(MediaVaultRequest::class);
            $data = $request->validated();
            try {
                $result = app(MediaVault::class)->upload($request->file('image'), $data['mutation_id'], 'user:'.$request->user()->getAuthIdentifier(), $data['replace_path'] ?? null, $data['expected'] ?? null);
            } catch (CourseMutationRejected $error) {
                throw ValidationException::withMessages([$error->field === 'photo' ? 'image' : $error->field => $error->getMessage()]);
            } catch (ValidationException $error) {
                throw $error;
            } catch (Throwable $error) {
                report($error);

                return back()->withInput($request->except('image'))->withErrors(['media' => 'The media change could not be confirmed. Reload and retry the same form.']);
            }
            $pending = app(CourseCacheInvalidation::class)->flush('vault')['pending'];
            $message = filled($data['replace_path'] ?? null) ? 'Image replaced across '.$result['affected'].' selected website references.' : 'The image is now available in the media library.';

            return back()->with('success', $message.($pending ? ' The cache refresh is pending.' : ''));
        }
        $imageLimit = SiteSetting::getImageSizeLimit();

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', "max:{$imageLimit}"],
        ]);

        $this->uploadAsset($request->file('image'));

        cache()->forget(PublicCacheDependencies::UsedAssets);

        return back()->with('success', 'The image is now available in the media library.');
    }

    public function selection(Request $request): JsonResponse
    {
        abort_unless(config('goldeneye.phase_iv_media_vault') === true && $request->user()?->hasRole('Admin'), 404);
        $input = $request->validate(['path' => ['required', 'string', 'max:512']]);

        return response()->json(['version' => app(CourseMutation::class)->vaultVersion($input['path'])]);
    }
}
