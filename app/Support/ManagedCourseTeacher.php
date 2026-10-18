<?php

namespace App\Support;

use App\Models\Teacher;
use App\Services\CourseMutation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/** Qualify materialized Teacher selections before copying their key into a Course. */
final class ManagedCourseTeacher extends BelongsTo
{
    public function associate(mixed $model): Model
    {
        $identity = app(CourseMutation::class)->profileIdentity();
        if (SharedHostingConnectionProfile::fromConfiguration($this->child->getConnection()->getConfig())->identity() !== $identity
            || ($model instanceof Model && (! $model instanceof Teacher || $model->requiresReload() || SharedHostingConnectionProfile::fromConfiguration($model->getConnection()->getConfig())->identity() !== $identity))) {
            throw new LogicException('The Teacher selection belongs to another writer or requires reload.');
        }

        return parent::associate($model);
    }
}
