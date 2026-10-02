<?php

namespace App\Services;

use App\Models\SlugRedirect;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class SlugRedirectService
{
    /**
     * Record a historical slug redirect when an entity's slug changes.
     *
     * @throws RuntimeException if the required slug_redirects table does not exist.
     */
    public static function recordSlugChange(Model $model, ?string $oldSlug, string $newSlug): void
    {
        $oldSlug = trim((string) $oldSlug);
        $newSlug = trim($newSlug);

        if ($oldSlug === '' || $oldSlug === $newSlug) {
            return;
        }

        if (! Schema::hasTable('slug_redirects')) {
            throw new RuntimeException("Cannot record slug redirect: required database table 'slug_redirects' is missing. Please ensure all migrations have run.");
        }

        $morphClass = $model->getMorphClass();
        $modelId = $model->getKey();

        // 1. Remove any historical record for this model matching the new slug (e.g., A -> B -> A reversion)
        SlugRedirect::where('redirectable_type', $morphClass)
            ->where('redirectable_id', $modelId)
            ->where('old_slug', $newSlug)
            ->delete();

        // 2. Persist the old slug pointing to this model
        SlugRedirect::updateOrCreate(
            [
                'redirectable_type' => $morphClass,
                'old_slug' => $oldSlug,
            ],
            [
                'redirectable_id' => $modelId,
            ]
        );
    }

    /**
     * Determine if a slug conflicts with another entity's historical slug.
     */
    public static function hasConflict(string $modelClass, string $slug, ?int $ignoreModelId = null): bool
    {
        if (! Schema::hasTable('slug_redirects')) {
            Log::warning("SlugRedirectService::hasConflict: 'slug_redirects' table is missing from schema. Historical slug conflict check was bypassed.", [
                'model' => $modelClass,
                'slug' => $slug,
            ]);

            return false;
        }

        $dummy = new $modelClass;
        $morphClass = $dummy->getMorphClass();

        return SlugRedirect::where('redirectable_type', $morphClass)
            ->where('old_slug', $slug)
            ->when($ignoreModelId, fn ($query) => $query->where('redirectable_id', '!=', $ignoreModelId))
            ->exists();
    }

    /**
     * Resolve a historical slug to its current owning model.
     * Purely read-only; performs no persistence mutation on public requests.
     */
    public static function resolveRedirect(string $modelClass, string $slug): ?Model
    {
        if (! Schema::hasTable('slug_redirects')) {
            return null;
        }

        $dummy = new $modelClass;
        $morphClass = $dummy->getMorphClass();

        $redirect = SlugRedirect::where('redirectable_type', $morphClass)
            ->where('old_slug', $slug)
            ->first();

        if (! $redirect) {
            return null;
        }

        $entity = $redirect->redirectable;

        if (! $entity) {
            return null;
        }

        // If the entity's current slug is the requested slug, do not redirect
        if ((string) $entity->slug === (string) $slug) {
            return null;
        }

        return $entity;
    }
}
