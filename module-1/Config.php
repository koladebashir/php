<?php
declare(strict_types=1);

readonly class Config {
    public function __construct(
        public string $appName,
        public Environment $environment,
        public string $host,
        public int $port,
        public bool $debug,
        public DatabaseDriver $driver,
    ) {}
}