<?php
declare(strict_types=1);

enum DatabaseDriver: string {
    case MySql = 'mysql';
    case MsSql = 'mssql';
    case Postgresql = 'postgresql';
    case MongoDB = 'mongodb';
}

readonly class DatabaseConfig {
    public function __construct(
        public string $host,
        public int $port,
        public DatabaseDriver $driver,
        public string $name,
    ) {}

    public function getDescription() : string {
        return <<<EOT
        db_name: $this->name
        db_connection: {$this->host}@{$this->port}
        db_driver: {$this->driver->value}
        EOT;
    }
}

$dbConfig = new DatabaseConfig(
    host: 'localhost',
    port: 3306,
    driver: DatabaseDriver::MySql,
    name: 'mango_staging',
);

echo $dbConfig->getDescription() . PHP_EOL;

// $dbConfig->port = 3307;

function createDatabaseConfig(array $raw) : DatabaseConfig {
    return new DatabaseConfig(
        host: $raw['host'],
        port: is_numeric($raw['port']) ? (int) $raw['port'] : throw new RuntimeException('Invalid port'),
        driver: DatabaseDriver::tryFrom($raw['driver']) ?? throw new RuntimeException('Invalid driver'),
        name: $raw['name'],
    );
}

var_dump(createDatabaseConfig([
    'host' => '127.0.0.1',
    'port' => 'thirty',
    'driver' => 'mysql',
    'name' => 'cortex_production_db'
]));