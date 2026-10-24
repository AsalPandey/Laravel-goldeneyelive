<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\Expression;
use InvalidArgumentException;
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
        foreach ($values as $column => $value) {
            if (strtolower(last(explode('.', (string) $column))) === 'key'
                && (! is_string($value) || $this->isManagedKey($value))) {
                throw new LogicException('Branding keys require the finite Branding mutation.');
            }
        }
    }

    /** Compare incoming and storage-converted identities using the actual unique column. */
    private function isManagedKey(string $key): bool
    {
        $keys = BrandingFieldCatalogue::keys();
        if (in_array($key, $keys, true)) {
            return true;
        }
        if (! in_array($this->connection->getDriverName(), ['mysql', 'mariadb'], true)) {
            return false;
        }
        $column = $this->connection->selectOne(
            'SELECT CHARACTER_MAXIMUM_LENGTH AS max_length, CHARACTER_SET_NAME AS charset, COLLATION_NAME AS collation FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?',
            ['site_settings', 'key'],
            false,
        );
        $length = filter_var($column?->max_length, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($column === null || $length === false || ! is_string($column->charset) || ! is_string($column->collation)
            || preg_match('/\A[a-zA-Z0-9_]+\z/', $column->charset) !== 1 || preg_match('/\A[a-zA-Z0-9_]+\z/', $column->collation) !== 1) {
            throw new LogicException('The SiteSetting key comparison could not be qualified.');
        }
        $converted = 'CONVERT(? USING '.$column->charset.')';
        $membership = ' COLLATE '.$column->collation.' IN ('.implode(', ', array_fill(0, count($keys), '?')).')';
        $comparison = $this->connection->selectOne(
            'SELECT '.$converted.$membership.' OR LEFT('.$converted.', ?)'.$membership.' AS protected_key',
            [$key, ...$keys, $key, $length, ...$keys],
            false,
        );

        return (int) $comparison->protected_key === 1;
    }

    public function update(array $values): int
    {
        $this->applyBeforeQueryCallbacks();
        $write = clone $this;
        $write->assertUnmanagedTargets($values);
        $write->excludeManagedTargets();

        return $write->updateUnmanaged($values);
    }

    /** @param array<string, mixed> $values */
    private function updateUnmanaged(array $values): int
    {
        return parent::update($values);
    }

    public function delete(mixed $id = null): int
    {
        $this->applyBeforeQueryCallbacks();
        $write = clone $this;
        if ($id !== null) {
            $write->where('id', $id);
        }
        $write->assertUnmanagedTargets();
        $write->excludeManagedTargets();

        return $write->deleteUnmanaged();
    }

    private function deleteUnmanaged(): int
    {
        return parent::delete();
    }

    public function upsert(array $values, mixed $uniqueBy, mixed $update = null): int
    {
        $this->applyBeforeQueryCallbacks();
        $this->assertUnmanagedRows($values);
        if (is_array($update)) {
            $this->assertUnmanagedKey($update);
        }

        if ($uniqueBy === [] || $uniqueBy === '') {
            throw new InvalidArgumentException('The unique columns must not be empty.');
        }
        if ($values === []) {
            return 0;
        }
        if ($update === []) {
            return (int) $this->insert($values);
        }
        $rows = is_array(array_first($values)) ? $values : [$values];
        foreach ($rows as &$row) {
            ksort($row);
        }
        unset($row);
        $update ??= array_keys($rows[0]);
        $existingKey = $this->grammar->wrap('site_settings.key');
        $protectedKeys = implode(', ', array_map(fn (string $key): string => $this->connection->escape($key), BrandingFieldCatalogue::keys()));
        $assignments = [];
        $bindings = [];
        foreach ($update as $key => $value) {
            $column = is_int($key) ? $value : $key;
            $existing = $this->grammar->wrap(str_contains($column, '.') ? $column : 'site_settings.'.$column);
            if (is_int($key)) {
                $incoming = $this->connection->getDriverName() === 'sqlite'
                    ? $this->grammar->wrap('excluded.'.$column)
                    : ($this->connection->getConfig('use_upsert_alias')
                        ? $this->grammar->wrap('laravel_upsert_alias.'.$column)
                        : 'values('.$this->grammar->wrap($column).')');
            } elseif ($this->grammar->isExpression($value)) {
                $incoming = $this->grammar->getValue($value);
            } else {
                $incoming = '?';
                $bindings[] = $value;
            }
            $assignments[$column] = new Expression('case when '.$existingKey.' not in ('.$protectedKeys.') then '.$incoming.' else '.$existing.' end');
        }

        return $this->connection->affectingStatement(
            $this->grammar->compileUpsert($this, $rows, (array) $uniqueBy, $assignments),
            $this->cleanBindings([...array_merge(...array_map('array_values', $rows)), ...$bindings]),
        );
    }

    /** The exclusion belongs to the DML statement, including every original OR branch. */
    private function excludeManagedTargets(): void
    {
        if ($this->wheres !== []) {
            $this->wheres = [['type' => 'Nested', 'query' => clone $this, 'boolean' => 'and']];
        }
        $this->whereNotIn('site_settings.key', BrandingFieldCatalogue::keys());
    }

    public function increment(mixed $column, mixed $amount = 1, array $extra = []): int
    {
        return parent::increment($column, $amount, $extra);
    }

    public function decrement(mixed $column, mixed $amount = 1, array $extra = []): int
    {
        return parent::decrement($column, $amount, $extra);
    }

    /** @param array<int|string, mixed> $rows */
    private function assertUnmanagedRows(array $rows): void
    {
        foreach (! is_array(array_first($rows)) ? [$rows] : $rows as $row) {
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
