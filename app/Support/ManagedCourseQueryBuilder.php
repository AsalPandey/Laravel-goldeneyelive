<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use LogicException;

/** Read queries remain ordinary; bulk writes must use the finite Course mutation path. */
final class ManagedCourseQueryBuilder extends Builder
{
    public function insert(array $values): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function insertOrIgnore(array $values): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function insertOrIgnoreReturning(array $values, array $returning = ['*'], array|string|null $uniqueBy = null): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function insertGetId(array $values, mixed $sequence = null): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function insertUsing(array $columns, mixed $query): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function insertOrIgnoreUsing(array $columns, mixed $query): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function update(array $values): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function updateFrom(array $values): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function updateOrInsert(array $attributes, array|callable $values = []): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function upsert(array $values, array|string $uniqueBy, ?array $update = null): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function increment(mixed $column, mixed $amount = 1, array $extra = []): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function incrementEach(array $columns, array $extra = []): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function decrement(mixed $column, mixed $amount = 1, array $extra = []): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function decrementEach(array $columns, array $extra = []): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function delete(mixed $id = null): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }

    public function truncate(): never
    {
        throw new LogicException('Use CourseMutation for Course or Course/FAQ writes.');
    }
}
