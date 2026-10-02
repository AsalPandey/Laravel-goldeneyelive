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
        static::deleting(function (Model $model): void {
            $model->slugRedirects()->delete();
        });
    }

    /**
     * Get all historical slug redirects for the model.
     */
    public function slugRedirects(): MorphMany
    {
        return $this->morphMany(SlugRedirect::class, 'redirectable');
    }
}
