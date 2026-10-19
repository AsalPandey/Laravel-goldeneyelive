<?php

namespace App\Support;

use App\Models\Course;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Services\CourseMutation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/** Qualify Teacher selections on Courses and Course selections on Testimonials. */
final class ManagedCourseTeacher extends BelongsTo
{
    public function associate(mixed $model): Model
    {
        $identity = app(CourseMutation::class)->profileIdentity();
        if (SharedHostingConnectionProfile::fromConfiguration($this->child->getConnection()->getConfig())->identity() !== $identity
            || ($model instanceof Model && ((($this->child instanceof Testimonial) ? ! $model instanceof Course : ! $model instanceof Teacher) || $model->requiresReload() || SharedHostingConnectionProfile::fromConfiguration($model->getConnection()->getConfig())->identity() !== $identity))) {
            throw new LogicException('The Teacher selection belongs to another writer or requires reload.');
        }

        return parent::associate($model);
    }
}
