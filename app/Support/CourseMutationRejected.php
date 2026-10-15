<?php

namespace App\Support;

use DomainException;

final class CourseMutationRejected extends DomainException
{
    public function __construct(public readonly string $field, string $message)
    {
        parent::__construct($message);
    }
}
