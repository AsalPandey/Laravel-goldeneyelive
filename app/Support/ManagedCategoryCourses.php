<?php

namespace App\Support;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Services\CourseMutation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

/** Single Course writes use its native model adapter; reject partial multi-owner helpers. */
final class ManagedCategoryCourses extends HasMany
{
    public function save(Model $model): Model|false
    {
        $this->assertStandalone();
        if (($this->parent instanceof Course ? ! $model instanceof Testimonial : ! $model instanceof Course) || SharedHostingConnectionProfile::fromConfiguration($model->getConnection()->getConfig())->identity() !== app(CourseMutation::class)->profileIdentity()) {
            throw new LogicException('The related Course belongs to another writer.');
        }

        return parent::save($model);
    }

    public function saveQuietly(Model $model): Model|false
    {
        return $this->save($model);
    }

    public function create(array $attributes = []): Model
    {
        $this->assertStandalone();

        return parent::create($attributes);
    }

    public function createQuietly(array $attributes = []): Model
    {
        return $this->create($attributes);
    }

    public function forceCreate(array $attributes = []): Model
    {
        $this->assertStandalone();

        return parent::forceCreate($attributes);
    }

    public function forceCreateQuietly(array $attributes = []): Model
    {
        return $this->forceCreate($attributes);
    }

    public function saveMany(mixed $models): never
    {
        throw new LogicException('Save each Course through its qualified owner or explicit caller composition.');
    }

    public function saveManyQuietly(mixed $models): never
    {
        $this->saveMany($models);
    }

    public function createMany(iterable $records): never
    {
        throw new LogicException('Create each Course through its qualified owner or explicit caller composition.');
    }

    public function createManyQuietly(iterable $records): never
    {
        $this->createMany($records);
    }

    public function forceCreateMany(iterable $records): never
    {
        $this->createMany($records);
    }

    public function forceCreateManyQuietly(iterable $records): never
    {
        $this->createMany($records);
    }

    public function firstOrCreate(array $attributes = [], \Closure|array $values = []): Model
    {
        $this->assertStandalone();

        return (clone $this)->where($attributes)->first() ?? $this->createOrFirst($attributes, $values);
    }

    public function createOrFirst(array $attributes = [], \Closure|array $values = []): Model
    {
        $this->assertStandalone();
        try {
            return $this->create(array_merge($attributes, value($values)));
        } catch (CourseMutationRejected $primary) {
            if ($primary->field === 'slug' && ($existing = (clone $this)->where($attributes)->first()) !== null) {
                return $existing;
            }
            throw $primary;
        }
    }

    private function assertStandalone(): void
    {
        if ((! $this->parent instanceof CourseCategory && ! $this->parent instanceof Teacher && ! $this->parent instanceof Course) || $this->parent->requiresReload() || NativeMutationBoundary::active() || $this->parent->getConnection()->transactionLevel() !== 0) {
            throw new LogicException('Use explicit caller composition while a root is active.');
        }
        if (SharedHostingConnectionProfile::fromConfiguration($this->parent->getConnection()->getConfig())->identity() !== app(CourseMutation::class)->profileIdentity()) {
            throw new LogicException('The Category relationship belongs to another writer.');
        }
    }
}
