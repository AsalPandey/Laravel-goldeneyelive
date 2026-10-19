<?php

namespace App\Models;

use App\Services\CourseMutation;
use App\Support\ManagedCourseRelations;
use App\Support\NativeMutationBoundary;
use App\Support\ReadOnlyCourseFaqPivot;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Str;
use LogicException;

class FAQ extends Model
{
    use HasFactory;

    protected $table = 'f_a_q_s';

    protected $fillable = ['question', 'answer', 'status', 'order_priority', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    /** @param array<string, mixed> $attributes */
    public function newPivot(Model $parent, array $attributes, mixed $table, mixed $exists, mixed $using = null): Pivot
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) && $table === 'course_faq') {
            $using = ReadOnlyCourseFaqPivot::class;
        }

        return parent::newPivot($parent, $attributes, $table, $exists, $using);
    }

    public function courses(): BelongsToMany
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            $related = new Course;

            return (new ManagedCourseRelations($related->newQuery(), $this, 'course_faq', 'faq_id', 'course_id', 'id', 'id', 'courses'))->using(ReadOnlyCourseFaqPivot::class);
        }

        return $this->belongsToMany(Course::class, 'course_faq', 'faq_id', 'course_id');
    }

    public function delete(): ?bool
    {
        if ((config('goldeneye.phase_iv_courses') !== true && config('goldeneye.phase_iv_categories') !== true && config('goldeneye.phase_iv_teachers') !== true && config('goldeneye.phase_iv_testimonials') !== true)) {
            return parent::delete();
        }
        if (NativeMutationBoundary::active() || $this->getConnection()->transactionLevel() !== 0) {
            throw new LogicException('FAQ membership deletion requires its qualified standalone owner.');
        }
        if (! $this->exists) {
            return null;
        }
        $mutation = app(CourseMutation::class);
        $profile = SharedHostingConnectionProfile::fromConfiguration($this->getConnection()->getConfig());
        if ($profile->identity() !== $mutation->profileIdentity()) {
            throw new LogicException('The FAQ belongs to another writer.');
        }
        $mutation->deleteFaq((string) Str::uuid(), 'application', (int) $this->getKey());
        $this->exists = false;

        return true;
    }

    public function deleteOrFail(): ?bool
    {
        return (config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) ? $this->delete() : parent::deleteOrFail();
    }
}
