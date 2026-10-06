<?php

namespace App\Support;

use PDOStatement;

final class UploadTransactionStatement extends PDOStatement
{
    protected function __construct(private readonly UploadTransactionSqlitePdo $connection) {}

    public function execute(?array $params = null): bool
    {
        $this->connection->observeStatementBoundary($this->queryString);

        return parent::execute($params);
    }
}
