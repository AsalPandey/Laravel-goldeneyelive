<?php

namespace App\Support;

use Illuminate\Database\Connectors\SQLiteConnector;
use PDO;

final class UploadTransactionSqliteConnector extends SQLiteConnector
{
    /** Instrument the real handle before application code can retain it. */
    protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options): PDO
    {
        return new UploadTransactionSqlitePdo($dsn, $username, $password, $options);
    }
}
