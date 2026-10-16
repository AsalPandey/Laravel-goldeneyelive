<?php

namespace App\Support;

use InvalidArgumentException;
use PDO;

final readonly class SharedHostingConnectionProfile
{
    private const SqlMode = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

    /**
     * Only built-in PDO scalar options and fixed session setup enter the native interval.
     *
     * @param  array<int, int|bool|string>  $options
     * @param  list<string>  $setup
     */
    private function __construct(
        private string $dsn,
        private ?string $username,
        private ?string $password,
        private array $options,
        private array $setup,
        public string $driver,
        private string $database,
        private ?string $charset = null,
        private ?string $collation = null,
    ) {}

    public function identity(): string
    {
        $options = $this->options;
        ksort($options);

        return hash('sha256', json_encode([$this->dsn, $this->username, $options, $this->setup], JSON_THROW_ON_ERROR));
    }

    /** @param array<string, mixed> $configuration */
    public static function fromConfiguration(array $configuration): self
    {
        if (! filter_var(ini_get('zend.exception_ignore_args'), FILTER_VALIDATE_BOOL)) {
            throw new InvalidArgumentException('Native CMS mutations require zend.exception_ignore_args=On.');
        }
        if (($configuration['prefix'] ?? '') !== '') {
            throw new InvalidArgumentException('The qualified native CMS schema requires an empty table prefix.');
        }

        $driver = $configuration['driver'] ?? '';
        $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_PERSISTENT => false, PDO::ATTR_STRINGIFY_FETCHES => false];
        if ($driver === 'sqlite') {
            $database = $configuration['database'] ?? '';
            if (! is_string($database) || $database === ':memory:' || ! is_file($database) || str_contains($database, "\0")) {
                throw new InvalidArgumentException('Native SQLite qualification requires an existing isolated database file.');
            }

            $database = realpath($database);

            return new self('sqlite:'.$database, null, null, $options, ['PRAGMA foreign_keys = ON', 'PRAGMA busy_timeout = 5000'], 'sqlite', $database);
        }
        if ($driver !== 'mysql' && $driver !== 'mariadb') {
            throw new InvalidArgumentException('Native CMS mutations require a qualified MySQL/MariaDB PDO profile.');
        }

        foreach (['username', 'password'] as $key) {
            if (isset($configuration[$key]) && ! is_string($configuration[$key])) {
                throw new InvalidArgumentException('The native connection profile requires a string '.$key.'.');
            }
        }
        foreach (['host', 'database', 'unix_socket', 'charset', 'collation'] as $key) {
            if (isset($configuration[$key]) && (! is_string($configuration[$key]) || preg_match('/[;\x00-\x1f]/', $configuration[$key]))) {
                throw new InvalidArgumentException('The native connection profile contains an invalid '.$key.'.');
            }
        }
        $host = $configuration['host'] ?? '127.0.0.1';
        $port = filter_var($configuration['port'] ?? 3306, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        $database = $configuration['database'] ?? '';
        if ($port === false || ! preg_match('/\A[a-zA-Z0-9_]+\z/', $database)) {
            throw new InvalidArgumentException('Invalid native database name or port.');
        }
        $charset = $configuration['charset'] ?? 'utf8mb4';
        $collation = $configuration['collation'] ?? 'utf8mb4_unicode_ci';
        if (! preg_match('/\A[a-zA-Z0-9_]+\z/', $charset) || ! preg_match('/\A[a-zA-Z0-9_]+\z/', $collation)) {
            throw new InvalidArgumentException('Invalid native connection charset or collation.');
        }
        if (isset($configuration['read']) || isset($configuration['write']) || ! empty($configuration['url'])) {
            throw new InvalidArgumentException('Resolve URL and read/write routing into one authoritative writer profile before mutation.');
        }
        $allowedOptions = [PDO::MYSQL_ATTR_SSL_CA, PDO::MYSQL_ATTR_SSL_CERT, PDO::MYSQL_ATTR_SSL_KEY, PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT];
        foreach ($configuration['options'] ?? [] as $key => $value) {
            if (! in_array($key, $allowedOptions, true) || (! is_string($value) && ! is_bool($value))) {
                throw new InvalidArgumentException('Unsupported native PDO option.');
            }
            if (is_string($value) && (! is_file($value) || str_contains($value, '://'))) {
                throw new InvalidArgumentException('Native TLS files must be existing local files.');
            }
            $options[$key] = $value;
        }
        $options[PDO::ATTR_EMULATE_PREPARES] = false;
        if (isset($configuration['timezone']) && $configuration['timezone'] !== '+00:00') {
            throw new InvalidArgumentException('Native CMS timestamp authority requires the UTC writer profile.');
        }
        $dsn = empty($configuration['unix_socket'])
            ? 'mysql:host='.$host.';port='.$port.';dbname='.$database.';charset='.$charset
            : 'mysql:unix_socket='.$configuration['unix_socket'].';dbname='.$database.';charset='.$charset;

        return new self($dsn, $configuration['username'] ?? null, $configuration['password'] ?? null, $options, [
            "SET NAMES '".$charset."' COLLATE '".$collation."'",
            "SET SESSION sql_mode='".self::SqlMode."'",
            'SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED',
            "SET SESSION time_zone='+00:00'",
            'SET SESSION foreign_key_checks=1',
        ], 'mysql', $database, $charset, $collation);
    }

    /** Called only while NativeMutationBoundary is entered; never reconnects. */
    public function open(): PDO
    {
        $this->assertCurrentRuntime();
        $connection = new PDO($this->dsn, $this->username, $this->password, $this->options);
        if ($this->driver === 'mysql' && ! str_starts_with($connection->getAttribute(PDO::ATTR_CLIENT_VERSION), 'mysqlnd 8.4.')) {
            throw new InvalidArgumentException('This PDO MySQL client has not been qualified for native CMS ownership.');
        }
        foreach ($this->setup as $statement) {
            $connection->exec($statement);
        }

        return $connection;
    }

    public function assertCurrentRuntime(): void
    {
        if (! filter_var(ini_get('zend.exception_ignore_args'), FILTER_VALIDATE_BOOL)) {
            throw new InvalidArgumentException('Native CMS mutations require zend.exception_ignore_args=On.');
        }
    }

    /** Qualify an explicitly declared caller writer before B begins; never change its attributes. */
    public function qualifyCaller(PDO $connection): void
    {
        $this->assertCurrentRuntime();
        if ($connection::class !== PDO::class || $connection->inTransaction()
            || $connection->getAttribute(PDO::ATTR_DRIVER_NAME) !== $this->driver
            || $connection->getAttribute(PDO::ATTR_ERRMODE) !== PDO::ERRMODE_EXCEPTION
            || $connection->getAttribute(PDO::ATTR_PERSISTENT)) {
            throw new InvalidArgumentException('Caller ownership requires an idle exact native PDO with the declared writer profile.');
        }
        $statementClass = $connection->getAttribute(PDO::ATTR_STATEMENT_CLASS);
        if ($statementClass !== ['PDOStatement']) {
            throw new InvalidArgumentException('Custom caller statement factories are not admitted.');
        }
        $statement = null;
        try {
            if ($this->driver === 'sqlite') {
                $statement = $connection->query('PRAGMA database_list');
                $database = null;
                foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    if ($row['name'] === 'main') {
                        $database = $row['file'];
                    }
                }
                $actual = str_replace('\\', '/', $database ?? '');
                $expected = str_replace('\\', '/', $this->database);
                if (PHP_OS_FAMILY === 'Windows') {
                    $actual = strtolower($actual);
                    $expected = strtolower($expected);
                }
                if ($actual !== $expected) {
                    throw new InvalidArgumentException('The caller PDO belongs to another database.');
                }
                $statement = null;
                if ((int) $connection->query('PRAGMA foreign_keys')->fetchColumn() !== 1) {
                    throw new InvalidArgumentException('Caller foreign key enforcement must be enabled before enrollment.');
                }
            } else {
                if ($connection->getAttribute(PDO::ATTR_EMULATE_PREPARES)
                    || ! str_starts_with($connection->getAttribute(PDO::ATTR_CLIENT_VERSION), 'mysqlnd 8.4.')) {
                    throw new InvalidArgumentException('The caller PDO client and prepare behavior are not qualified.');
                }
                $isolation = str_contains($connection->getAttribute(PDO::ATTR_SERVER_VERSION), 'MariaDB')
                    ? '@@session.tx_isolation' : '@@session.transaction_isolation';
                $statement = $connection->query('SELECT DATABASE() AS database_name, @@foreign_key_checks AS foreign_keys_enabled, '
                    .'@@character_set_client AS client_charset, @@character_set_connection AS connection_charset, '
                    .'@@character_set_results AS results_charset, @@collation_connection AS connection_collation, '
                    .'@@sql_mode AS sql_mode, @@time_zone AS time_zone, '.$isolation.' AS isolation_level');
                $identity = $statement->fetch(PDO::FETCH_ASSOC);
                if ($identity['database_name'] !== $this->database || (int) $identity['foreign_keys_enabled'] !== 1) {
                    throw new InvalidArgumentException('The caller PDO belongs to another database.');
                }
                $expectedMode = explode(',', self::SqlMode);
                $actualMode = explode(',', strtoupper($identity['sql_mode']));
                sort($expectedMode);
                sort($actualMode);
                $expectedCharset = $this->charset === 'utf8' ? 'utf8mb3' : $this->charset;
                $expectedCollation = preg_replace('/^utf8_/', 'utf8mb3_', $this->collation);
                foreach (['client_charset', 'connection_charset', 'results_charset'] as $key) {
                    $actualCharset = $identity[$key] === 'utf8' ? 'utf8mb3' : $identity[$key];
                    if ($actualCharset !== $expectedCharset) {
                        throw new InvalidArgumentException('Caller character sets must match the declared native writer profile.');
                    }
                }
                if (preg_replace('/^utf8_/', 'utf8mb3_', $identity['connection_collation']) !== $expectedCollation
                    || $actualMode !== $expectedMode || $identity['time_zone'] !== '+00:00'
                    || str_replace('_', '-', strtoupper($identity['isolation_level'])) !== 'READ-COMMITTED') {
                    throw new InvalidArgumentException('Caller collation, SQL mode, isolation and timezone must match the declared native writer profile.');
                }
            }
        } finally {
            $statement = null;
        }
    }
}
