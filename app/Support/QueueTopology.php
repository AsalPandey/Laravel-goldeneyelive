<?php

namespace App\Support;

use Generator;

final class QueueTopology
{
    /**
     * Preserve path-local order and emit structural evidence without qualifying leaves.
     *
     * @return Generator<int, array{kind: string, connection: string, ancestors: list<string>, reference?: array<string, mixed>, child?: mixed}, void, void>
     */
    public function walk(string $connection, bool $resolveCyclicReferences = false): Generator
    {
        yield from $this->visit($connection, [], $resolveCyclicReferences);
    }

    /**
     * @param  list<string>  $ancestors
     * @return Generator<int, array{kind: string, connection: string, ancestors: list<string>, reference?: array<string, mixed>, child?: mixed}, void, void>
     */
    private function visit(string $connection, array $ancestors, bool $resolveCyclicReferences): Generator
    {
        $node = ['connection' => $connection, 'ancestors' => $ancestors];
        $cyclic = in_array($connection, $ancestors, true);

        if ($cyclic && ! $resolveCyclicReferences) {
            yield ['kind' => 'cycle', ...$node];

            return;
        }

        $reference = app(QueueConnectionResolution::class)->resolve($connection, false);
        if (! $reference['supported']) {
            yield ['kind' => 'unresolved', ...$node, 'reference' => $reference];

            return;
        }

        if ($cyclic) {
            yield ['kind' => 'cycle', ...$node];

            return;
        }

        if ($reference['configuration']['driver'] !== 'failover') {
            yield ['kind' => 'leaf', ...$node, 'reference' => $reference];

            return;
        }

        $children = $reference['configuration']['connections'] ?? null;
        if (! is_array($children) || ! array_is_list($children) || $children === []) {
            yield ['kind' => 'malformed_children', ...$node, 'reference' => $reference];

            return;
        }

        foreach ($children as $child) {
            if (! is_string($child) || $child === '') {
                yield ['kind' => 'malformed_child', ...$node, 'child' => $child];

                continue;
            }

            yield from $this->visit($child, [...$ancestors, $connection], $resolveCyclicReferences);
        }
    }
}
