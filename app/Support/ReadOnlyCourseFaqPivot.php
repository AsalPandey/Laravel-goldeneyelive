<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Relations\Pivot;
use LogicException;

final class ReadOnlyCourseFaqPivot extends Pivot
{
    /** @param array<string,mixed> $options */
    public function save(array $options = []): never
    {
        throw new LogicException('Use the qualified Course/FAQ membership mutation path.');
    }

    /** @param array<string,mixed> $options */
    public function saveOrFail(array $options = []): never
    {
        throw new LogicException('Use the qualified Course/FAQ membership mutation path.');
    }

    /** @param array<string,mixed> $options */
    public function saveOrIgnore(array $options = [], array|string|null $uniqueBy = null): never
    {
        throw new LogicException('Use the qualified Course/FAQ membership mutation path.');
    }

    protected function incrementOrDecrement(mixed $column, mixed $amount, mixed $extra, mixed $method): never
    {
        throw new LogicException('Use the qualified Course/FAQ membership mutation path.');
    }

    public function delete(): never
    {
        throw new LogicException('Use the qualified Course/FAQ membership mutation path.');
    }

    public function deleteOrFail(): never
    {
        throw new LogicException('Use the qualified Course/FAQ membership mutation path.');
    }

    public function newEloquentBuilder(mixed $query): ManagedCourseBuilder
    {
        return new ManagedCourseBuilder($query);
    }

    protected function newBaseQueryBuilder(): ManagedCourseQueryBuilder
    {
        $connection = $this->getConnection();

        return new ManagedCourseQueryBuilder($connection, $connection->getQueryGrammar(), $connection->getPostProcessor());
    }
}
