<?php

namespace App\Models;

use App\Traits\HasUniqueSlug;
use Database\Factories\CourseCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseCategory extends Model
{
    /** @use HasFactory<CourseCategoryFactory> */
    use HasFactory, HasUniqueSlug;

    protected $fillable = ['name', 'slug', 'image', 'status', 'order_priority', 'description', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'category_id');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query
            ->where('status', 'active')
            ->whereHas('courses', function (Builder $courseQuery): void {
                $courseQuery->where('status', 'active');
            });
    }
}
