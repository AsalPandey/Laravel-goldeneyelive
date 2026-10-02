<?php

namespace App\Services;

use App\Models\SlugRedirect;
use Illuminate\Database\Eloquent\Model;

class SlugRedirectService
{
    /**
     * Record a historical slug redirect when an entity's slug changes.
     */
    public static function recordSlugChange(Model $model, ?string $oldSlug, string $newSlug): void
    {
        $oldSlug = trim((string) $oldSlug);
        $newSlug = trim($newSlug);

        if ($oldSlug === '' || $oldSlug === $newSlug) {
            return;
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
        $dummy = new $modelClass;
        $morphClass = $dummy->getMorphClass();

        return SlugRedirect::where('redirectable_type', $morphClass)
            ->where('old_slug', $slug)
            ->when($ignoreModelId, fn ($query) => $query->where('redirectable_id', '!=', $ignoreModelId))
            ->exists();
    }

    /**
     * Resolve a historical slug to its current owning model.
     * Prunes orphan or self-referential records safely.
     */
    public static function resolveRedirect(string $modelClass, string $slug): ?Model
    {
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
            $redirect->delete();

            return null;
        }

        // If the entity's current slug is the requested slug, this history entry is obsolete
        if ((string) $entity->slug === (string) $slug) {
            $redirect->delete();

            return null;
        }

        return $entity;
    }
}
