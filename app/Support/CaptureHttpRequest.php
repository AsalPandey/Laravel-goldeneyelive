<?php

namespace App\Support;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\File\Exception\FileNotFoundException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CaptureHttpRequest
{
    public static function capture(): Request|Response
    {
        try {
            return Request::capture();
        } catch (FileNotFoundException) {
            $message = 'The uploaded file is no longer available. Please choose the file again.';
            $headers = new Request(server: $_SERVER);

            if ($headers->expectsJson()) {
                return new JsonResponse([
                    'message' => $message,
                    'errors' => ['upload' => [$message]],
                ], Response::HTTP_UNPROCESSABLE_ENTITY, ['Cache-Control' => 'no-store']);
            }

            return new Response($message, Response::HTTP_UNPROCESSABLE_ENTITY, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Cache-Control' => 'no-store',
            ]);
        }
    }
}
