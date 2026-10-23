<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use LogicException;

final class BrandingSettingBuilder extends Builder
{
    /** @param array<string, mixed> $values */
    private function assertUnmanagedTargets(array $values = []): void
    {
        $this->assertUnmanagedKey($values);
        $targets = clone $this;
        if ($targets->wheres !== []) {
            $targets->wheres = [['type' => 'Nested', 'query' => clone $targets, 'boolean' => 'and']];
        }
        if ($targets->whereIn('key', BrandingFieldCatalogue::keys())->exists()) {
            throw new LogicException('Bulk Branding writes require the finite Branding mutation and setting versions.');
        }
    }

    /** @param array<string, mixed> $values */
    private function assertUnmanagedKey(array $values): void
    {
        if (array_key_exists('key', $values) && (! is_string($values['key']) || in_array($values['key'], BrandingFieldCatalogue::keys(), true))) {
            throw new LogicException('Branding keys require the finite Branding mutation.');
        }
    }

    public function update(array $values): int
    {
        $this->assertUnmanagedTargets($values);

        return parent::update($values);
    }

    public function delete(mixed $id = null): int
    {
        if ($id !== null) {
            $this->where('id', $id);
        }
        $this->assertUnmanagedTargets();

        return parent::delete();
    }

    public function upsert(array $values, mixed $uniqueBy, mixed $update = null): int
    {
        $this->assertUnmanagedRows($values);
        if (is_array($update)) {
            $this->assertUnmanagedKey($update);
        }

        return parent::upsert($values, $uniqueBy, $update);
    }

    public function increment(mixed $column, mixed $amount = 1, array $extra = []): int
    {
        $this->assertUnmanagedTargets($extra);

        return parent::increment($column, $amount, $extra);
    }

    public function decrement(mixed $column, mixed $amount = 1, array $extra = []): int
    {
        $this->assertUnmanagedTargets($extra);

        return parent::decrement($column, $amount, $extra);
    }

    /** @param array<int|string, mixed> $rows */
    private function assertUnmanagedRows(array $rows): void
    {
        foreach (isset($rows['key']) ? [$rows] : $rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $this->assertUnmanagedKey($row);
            if (isset($row['id']) && $this->newQuery()->from('site_settings')->where('id', $row['id'])->whereIn('key', BrandingFieldCatalogue::keys())->exists()) {
                throw new LogicException('Bulk Branding creation requires the finite Branding mutation.');
            }
        }
    }

    public function insert(array $values): bool
    {
        $this->assertUnmanagedRows($values);

        return parent::insert($values);
    }

    public function insertOrIgnore(array $values): int
    {
        $this->assertUnmanagedRows($values);

        return parent::insertOrIgnore($values);
    }

    public function insertGetId(array $values, mixed $sequence = null): int
    {
        $this->assertUnmanagedRows($values);

        return parent::insertGetId($values, $sequence);
    }

    public function insertOrIgnoreReturning(array $values, array $returning = ['*'], array|string|null $uniqueBy = null): array
    {
        $this->assertUnmanagedRows($values);

        return parent::insertOrIgnoreReturning($values, $returning, $uniqueBy);
    }

    public function insertUsing(array $columns, mixed $query): never
    {
        throw new LogicException('Use a finite explicit SiteSetting write.');
    }

    public function insertOrIgnoreUsing(array $columns, mixed $query): never
    {
        throw new LogicException('Use a finite explicit SiteSetting write.');
    }

    public function updateFrom(array $values): never
    {
        throw new LogicException('Use a finite explicit SiteSetting write.');
    }

    public function truncate(): never
    {
        throw new LogicException('Use a finite explicit SiteSetting write.');
    }
}
