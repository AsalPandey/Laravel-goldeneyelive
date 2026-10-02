<?php

namespace App\Traits;

use App\Models\SlugRedirect;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasSlugRedirects
{
    /**
     * Boot the slug redirects trait for a model.
     */
    public static function bootHasSlugRedirects(): void
    {
        static::deleted(function (Model $model): void {
            $model->slugRedirects()->delete();
        });
    }

    /**
     * Keep owner SQL, cascades, model events, and slug history in one transaction.
     */
    public function delete(): ?bool
    {
        return $this->getConnection()->transaction(fn (): ?bool => parent::delete());
    }

    /**
     * Get all historical slug redirects for the model.
     */
    public function slugRedirects(): MorphMany
    {
        return $this->morphMany(SlugRedirect::class, 'redirectable');
    }
}
