<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class CheckImageSize
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $files = $request->allFiles();

        if (empty($files)) {
            return $next($request);
        }

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }

            $realPath = $file->getPathname();
            if ($realPath === '' || ! is_readable($realPath)) {
                continue;
            }

            $mimeType = $file->getMimeType();
            if ($mimeType !== null && str_starts_with($mimeType, 'image/')) {
                $limit = SiteSetting::getImageSizeLimit();
                if ($file->getSize() > ($limit * 1024)) {
                    Alert::error('File Too Large', '"'.$file->getClientOriginalName().'" is '.number_format($file->getSize() / 1024, 0).'KB. Maximum allowed size is '.$limit.'KB for site performance.')
                        ->footer('Please compress your image at <a href="https://tinypng.com" target="_blank">tinypng.com</a> before uploading.');

                    return back();
                }
            }
        }

        return $next($request);
    }
}
