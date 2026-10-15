<?php

namespace App\Models;

use App\Support\ManagedCourseRelations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FAQ extends Model
{
    use HasFactory;

    protected $table = 'f_a_q_s';

    protected $fillable = ['question', 'answer', 'status', 'order_priority', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    public function courses(): BelongsToMany
    {
        if (config('goldeneye.phase_iv_courses') === true) {
            $related = new Course;

            return new ManagedCourseRelations($related->newQuery(), $this, 'course_faq', 'faq_id', 'course_id', 'id', 'id', 'courses');
        }

        return $this->belongsToMany(Course::class, 'course_faq', 'faq_id', 'course_id');
    }
}
