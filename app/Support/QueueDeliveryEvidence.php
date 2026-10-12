<?php

namespace App\Support;

final readonly class QueueDeliveryEvidence
{
    /**
     * @param  array{status: string, transports: list<string>, detail: string}  $qualification
     * @param  array{status: string, detail: string, store: ?array{database: string, table: string, queue: string}}  $coverage
     */
    public function __construct(
        public array $qualification,
        public mixed $connection,
        public string $strategy,
        public array $coverage,
        public bool $scheduled,
        public ?int $pending,
        public ?int $failed,
    ) {}
}
