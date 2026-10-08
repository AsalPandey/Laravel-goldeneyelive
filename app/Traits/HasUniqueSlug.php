<?php

namespace App\Traits;

use App\Models\SlugRedirect;
use Illuminate\Support\Str;

trait HasUniqueSlug
{
    /**
     * Generate a unique slug for the model.
     */
    public function generateUniqueSlug(string $title, int|string|null $id = null): string
    {
        $slug = Str::slug($title);
        if (blank($slug)) {
            $slug = strtolower(class_basename($this)) ?: 'item';
        }
        $maximumLength = 255;
        $slug = rtrim(mb_strcut($slug, 0, $maximumLength, 'UTF-8'), '-');
        $prefix = mb_strcut($slug, 0, $maximumLength - strlen((string) PHP_INT_MAX) - 1, 'UTF-8');
        $connection = $this->getConnection();

        // Fetch all matching patterns in a single query
        $existingSlugs = $this->newQuery()->where('slug', 'like', $prefix.'%')
            ->where('id', '!=', $id)
            ->pluck('slug')
            ->toArray();

        $historicalSlugs = [];
        if ($connection->getSchemaBuilder()->hasTable('slug_redirects')) {
            $historicalSlugs = SlugRedirect::on($connection->getName())->where('redirectable_type', $this->getMorphClass())
                ->where('old_slug', 'like', $prefix.'%')
                ->when($id, fn ($query) => $query->where('redirectable_id', '!=', $id))
                ->pluck('old_slug')
                ->toArray();
        }

        $allTaken = array_values(array_unique(array_merge($existingSlugs, $historicalSlugs)));
        $isTaken = function (string $candidate) use ($connection, $allTaken, $id): bool {
            if (! in_array($connection->getDriverName(), ['mysql', 'mariadb'], true)) {
                return in_array($candidate, $allTaken, true);
            }

            if ($this->newQuery()->where('slug', $candidate)->where('id', '!=', $id)->exists()) {
                return true;
            }

            return $connection->getSchemaBuilder()->hasTable('slug_redirects')
                && SlugRedirect::on($connection->getName())->where('redirectable_type', $this->getMorphClass())
                    ->where('old_slug', $candidate)
                    ->when($id, fn ($query) => $query->where('redirectable_id', '!=', $id))
                    ->exists();
        };

        if (! $isTaken($slug)) {
            return $slug;
        }

        // Extract suffixes and find the next available number
        $max = 0;
        foreach ($allTaken as $existing) {
            if ($existing === $slug) {
                continue;
            }

            if (preg_match('/^(.*)-([0-9]+)$/', $existing, $matches)) {
                $suffix = '-'.$matches[2];
                if ($matches[1] === rtrim(mb_strcut($slug, 0, $maximumLength - strlen($suffix), 'UTF-8'), '-')) {
                    $max = max($max, (int) $matches[2]);
                }
            }
        }

        $number = $max === PHP_INT_MAX ? 1 : $max + 1;
        do {
            $suffix = '-'.$number;
            $candidate = rtrim(mb_strcut($slug, 0, $maximumLength - strlen($suffix), 'UTF-8'), '-').$suffix;
            $number = $number === PHP_INT_MAX ? 1 : $number + 1;
        } while ($isTaken($candidate));

        return $candidate;
    }
}
