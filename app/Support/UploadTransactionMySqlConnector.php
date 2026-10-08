<?php

namespace App\Support;

use Illuminate\Database\Connectors\MySqlConnector;
use PDO;

final class UploadTransactionMySqlConnector extends MySqlConnector
{
    protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options): PDO
    {
        return new UploadTransactionMySqlPdo($dsn, $username, $password, $options);
    }
}
