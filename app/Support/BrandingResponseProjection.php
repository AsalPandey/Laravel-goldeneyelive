<?php

namespace App\Support;

use App\Models\SiteSetting;
use App\Services\ManagedCourseMedia;
use Closure;
use RuntimeException;

final class BrandingResponseProjection
{
    /** @var ?array<string, mixed> */
    private ?array $settings = null;

    /** @var array<string, array{payload: array<string, mixed>, hold: string, asset: ?string, audience: string}> */
    private array $images = [];

    public static function current(): ?self
    {
        $projection = request()->attributes->get(self::class);

        return $projection instanceof self ? $projection : null;
    }

    /**
     * Capture values before exposing them, together with committed holds for their managed images.
     * A head changing before its hold is acquired restarts only this bounded read capture.
     *
     * @param  Closure(): array{values: array<string, mixed>, images: array<string, int>}  $load
     * @return array<string, mixed>
     */
    public function values(Closure $load): array
    {
        if ($this->settings !== null) {
            return $this->settings;
        }
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $projection = $load();
            $images = [];
            foreach ($projection['images'] as $path => $id) {
                $snapshot = app(ManagedCourseMedia::class)->snapshot($id, 'public', 'branding');
                if ($snapshot === null || $snapshot['asset'] === null || ($snapshot['payload']['value'] ?? null) !== $path) {
                    continue 2;
                }
                $images[$path] = $snapshot;
            }
            $this->images = $images;
            $this->settings = $projection['values'];

            return $this->settings;
        }

        throw new RuntimeException('A coherent Branding response projection could not be captured.');
    }

    /** @return ?array{payload: array<string, mixed>, hold: string, asset: ?string, audience: string} */
    public function image(string $path): ?array
    {
        SiteSetting::publicValues();

        return $this->images[$path] ?? null;
    }
}
