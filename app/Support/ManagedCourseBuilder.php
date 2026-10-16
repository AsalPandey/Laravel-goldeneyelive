<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/** Reject outer writers before Laravel opens helper savepoints or applies write scopes. */
final class ManagedCourseBuilder extends Builder
{
    private bool $blogAssociation = false;

    public function forBlogAssociation(): static
    {
        $this->blogAssociation = true;

        return $this;
    }

    private function assertBlogRelatedCreationAllowed(): void
    {
        if ($this->blogAssociation) {
            throw new LogicException('Create related content separately, then use the complete Blog relationship selection.');
        }
    }

    public function create(array $attributes = []): Model
    {
        $this->assertBlogRelatedCreationAllowed();

        return parent::create($attributes);
    }

    public function createQuietly(array $attributes = []): Model
    {
        $this->assertBlogRelatedCreationAllowed();

        return parent::createQuietly($attributes);
    }

    public function forceCreate(array $attributes): Model
    {
        $this->assertBlogRelatedCreationAllowed();

        return parent::forceCreate($attributes);
    }

    public function forceCreateQuietly(array $attributes = []): Model
    {
        $this->assertBlogRelatedCreationAllowed();

        return parent::forceCreateQuietly($attributes);
    }

    public function firstOrCreate(array $attributes = [], \Closure|array $values = []): Model
    {
        $this->assertStandaloneHelper();

        return (clone $this)->where($attributes)->first() ?? $this->createOrFirst($attributes, $values);
    }

    public function createOrFirst(array $attributes = [], \Closure|array $values = []): Model
    {
        $this->assertStandaloneHelper();
        try {
            return $this->create(array_merge($attributes, value($values)));
        } catch (CourseMutationRejected $primary) {
            if ($primary->field === 'slug' && ($existing = (clone $this)->where($attributes)->first()) !== null) {
                return $existing;
            }
            throw $primary;
        }
    }

    public function updateOrCreate(array $attributes, \Closure|array $values = []): Model
    {
        $this->assertStandaloneHelper();
        $instance = $this->firstOrCreate($attributes, $values);
        if (! $instance->wasRecentlyCreated) {
            $instance->fill(value($values))->save();
        }

        return $instance;
    }

    private function assertStandaloneHelper(): void
    {
        $this->assertBlogRelatedCreationAllowed();
        if (NativeMutationBoundary::active() || $this->getModel()->getConnection()->transactionLevel() !== 0) {
            throw new LogicException('Compose Course work through the enrolled native caller context.');
        }
    }

    public function incrementOrCreate(array $attributes, string $column = 'count', mixed $default = 1, mixed $step = 1, array $extra = []): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function update(array $values): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function upsert(array $values, mixed $uniqueBy, mixed $update = null): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function touch(mixed $column = null): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function increment(mixed $column, mixed $amount = 1, array $extra = []): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function decrement(mixed $column, mixed $amount = 1, array $extra = []): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function incrementEach(array $columns, array $extra = []): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function decrementEach(array $columns, array $extra = []): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function delete(): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function forceDelete(): never
    {
        throw new LogicException('Use CourseMutation or the instance Course adapter for this write.');
    }

    public function __call(mixed $method, mixed $parameters): mixed
    {
        if (in_array($method, ['insert', 'insertOrIgnore', 'insertOrIgnoreReturning', 'insertGetId', 'insertUsing', 'insertOrIgnoreUsing', 'updateFrom', 'updateOrInsert', 'truncate'], true)) {
            throw new LogicException('Bulk Course writers require a separately admitted finite plan.');
        }

        return parent::__call($method, $parameters);
    }
}
