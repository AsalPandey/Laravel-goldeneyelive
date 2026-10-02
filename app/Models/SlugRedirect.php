<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SlugRedirect extends Model
{
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'redirectable_type',
        'redirectable_id',
        'old_slug',
    ];

    /**
     * Get the owning redirectable model.
     */
    public function redirectable(): MorphTo
    {
        return $this->morphTo();
    }
}
