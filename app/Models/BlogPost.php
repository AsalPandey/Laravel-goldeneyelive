<?php

namespace App\Models;

use App\Support\ManagedCourseRelations;
use App\Traits\HasSlugRedirects;
use App\Traits\HasUniqueSlug;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BlogPost extends Model
{
    use HasFactory, HasSlugRedirects, HasUniqueSlug;

    protected $fillable = ['title', 'slug', 'content', 'image', 'author', 'category', 'status', 'published_at', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeScheduled(Builder $query, mixed $now = null): Builder
    {
        return $query
            ->where('status', 'published')
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->whereNotNull('published_at')
            ->where('published_at', '>', $now ?? now());
    }

    public static function nextScheduledPublication(mixed $now = null): ?CarbonInterface
    {
        $timestamp = static::query()
            ->scheduled($now)
            ->min('published_at');

        return $timestamp ? Carbon::parse($timestamp) : null;
    }

    public function courses(): BelongsToMany
    {
        if (config('goldeneye.phase_iv_courses') === true) {
            $related = new Course;

            return new ManagedCourseRelations($related->newQuery(), $this, 'blog_course', 'blog_id', 'course_id', 'id', 'id', 'courses');
        }

        return $this->belongsToMany(Course::class, 'blog_course', 'blog_id', 'course_id');
    }
}
