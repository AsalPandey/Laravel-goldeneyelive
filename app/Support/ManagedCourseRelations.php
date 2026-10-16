<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\FAQ;
use App\Services\CourseMutation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Str;
use LogicException;

/** Prevent outer relation helpers from saving another model before rejecting a pivot write. */
final class ManagedCourseRelations extends BelongsToMany
{
    private function managedBlog(): bool
    {
        return $this->table === 'blog_course' && config('goldeneye.phase_iv_blog') === true;
    }

    public function sync(mixed $ids, mixed $detaching = true): array
    {
        if ($this->managedBlog()) {
            if ((! $this->parent instanceof BlogPost && ! $this->parent instanceof Course) || $detaching !== true || ! is_array($ids)
                || ! array_is_list($ids) || ! $this->parent->exists || $this->parent->requiresReload()
                || NativeMutationBoundary::active() || $this->parent->getConnection()->transactionLevel() !== 0) {
                throw new LogicException('Use explicit native Blog composition or a complete relationship selection.');
            }
            $selection = [];
            foreach ($ids as $id) {
                if (! is_int($id) && (! is_string($id) || ! ctype_digit($id))) {
                    throw new LogicException('Blog selections accept identities only.');
                }
                $selection[] = (int) $id;
            }
            $mutation = app(CourseMutation::class);
            $profile = SharedHostingConnectionProfile::fromConfiguration($this->parent->getConnection()->getConfig());
            if ($profile->identity() !== $mutation->profileIdentity()) {
                throw new LogicException('The Blog relationship belongs to another writer.');
            }
            $result = $this->parent instanceof BlogPost
                ? $mutation->saveBlog((string) Str::uuid(), 'application', (int) $this->parent->getKey(), [], $selection)
                : $mutation->syncCourseBlogs((string) Str::uuid(), 'application', (int) $this->parent->getKey(), $selection);

            return $result['pivots'];
        }
        if ($this->table !== 'course_faq') {
            return parent::sync($ids, $detaching);
        }
        if ((! $this->parent instanceof Course && ! $this->parent instanceof FAQ) || $detaching !== true || ! is_array($ids)
            || ! array_is_list($ids) || ($this->parent instanceof Course && $this->parent->requiresReload())
            || NativeMutationBoundary::active() || $this->parent->getConnection()->transactionLevel() !== 0) {
            throw new LogicException('Use explicit CourseCallerContext FAQ composition or a complete FAQ selection.');
        }
        $faqIds = [];
        foreach ($ids as $id) {
            if (! is_int($id) && (! is_string($id) || ! ctype_digit($id))) {
                throw new LogicException('Course FAQ selections accept identities only.');
            }
            $faqIds[] = (int) $id;
        }
        $mutation = app(CourseMutation::class);
        $profile = SharedHostingConnectionProfile::fromConfiguration($this->parent->getConnection()->getConfig());
        if ($profile->identity() !== $mutation->profileIdentity()) {
            throw new LogicException('The Course FAQ owner belongs to another writer. Use its explicit native profile.');
        }
        $result = $this->parent instanceof Course
            ? $mutation->syncFaqs((string) Str::uuid(), 'application', (int) $this->parent->getKey(), $faqIds)
            : $mutation->syncFaqCourses((string) Str::uuid(), 'application', (int) $this->parent->getKey(), $faqIds);

        return $result['pivots'];
    }

    public function syncOrFail(mixed $ids, mixed $detaching = true): array
    {
        return $this->sync($ids, $detaching);
    }

    public function getPivotClass(): string
    {
        return $this->table === 'course_faq' || $this->managedBlog() ? ReadOnlyCourseFaqPivot::class : parent::getPivotClass();
    }

    public function newPivot(array $attributes = [], mixed $exists = false): Pivot
    {
        if ($this->table !== 'course_faq' && ! $this->managedBlog()) {
            return parent::newPivot($attributes, $exists);
        }
        $attributes = array_merge(array_column($this->pivotValues, 'value', 'column'), $attributes);

        return ReadOnlyCourseFaqPivot::fromRawAttributes($this->parent, $attributes, $this->table, $exists)
            ->setPivotKeys($this->foreignPivotKey, $this->relatedPivotKey)->setRelatedModel($this->related);
    }

    public function newPivotStatement(): Builder
    {
        $connection = $this->parent->getConnection();
        if ($this->table !== 'course_faq' && ! $this->parent instanceof Course && ! $this->managedBlog()) {
            return $connection->query()->from($this->table);
        }

        return (new ManagedCourseQueryBuilder($connection, $connection->getQueryGrammar(), $connection->getPostProcessor()))->from($this->table);
    }

    public function toggle(mixed $ids, mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function toggleOrFail(mixed $ids, mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function syncWithoutDetaching(mixed $ids): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function syncWithoutDetachingOrFail(mixed $ids): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function syncWithPivotValues(mixed $ids, array $values, bool $detaching = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function syncWithPivotValuesOrFail(mixed $ids, array $values, bool $detaching = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function attach(mixed $ids, array $attributes = [], mixed $touch = true): void
    {
        if ($this->table !== 'course_faq' && ! $this->parent instanceof Course && ! $this->managedBlog()) {
            parent::attach($ids, $attributes, $touch);

            return;
        }
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function attachOrFail(mixed $ids, array $attributes = [], mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function detach(mixed $ids = null, mixed $touch = true): int
    {
        if ($this->table !== 'course_faq' && ! $this->parent instanceof Course && ! $this->managedBlog()) {
            return parent::detach($ids, $touch);
        }
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function detachOrFail(mixed $ids = null, mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function updateExistingPivot(mixed $id, array $attributes, mixed $touch = true): int
    {
        if ($this->table !== 'course_faq' && ! $this->parent instanceof Course && ! $this->managedBlog()) {
            return parent::updateExistingPivot($id, $attributes, $touch);
        }
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function updateExistingPivotOrFail(mixed $id, array $attributes, mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function save(Model $model, array $pivotAttributes = [], mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function saveQuietly(Model $model, array $pivotAttributes = [], mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function saveMany(mixed $models, array $pivotAttributes = []): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function saveManyQuietly(mixed $models, array $pivotAttributes = []): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function create(array $attributes = [], array $joining = [], mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function createQuietly(array $attributes = [], array $joining = [], mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function createMany(iterable $records, array $joinings = []): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function createManyQuietly(iterable $records, array $joinings = []): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function firstOrCreate(array $attributes = [], \Closure|array $values = [], array $joining = [], mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function createOrFirst(array $attributes = [], \Closure|array $values = [], array $joining = [], mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }

    public function updateOrCreate(array $attributes, \Closure|array $values = [], array $joining = [], mixed $touch = true): never
    {
        throw new LogicException('Use the Course mutation plan; this relation writer is not admitted.');
    }
}
