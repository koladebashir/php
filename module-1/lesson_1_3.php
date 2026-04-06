<?php
declare(strict_types=1);

$raw = [
    'APP_NAME' => 'Smart IoT embedded device dashboard',
    'APP_ENVIRONMENT' => 'Production',
    'APP_HOST' => 'aws-east-us.102213.net',
    'APP_PORT' => '2701',
    'DEBUG' => 'false',
];

foreach ($raw as $key => $value) {
    echo "{$key} => {$value}" . PHP_EOL;
}

function getOrFail(array $data, string $key): string {
    if (!array_key_exists($key, $data)) {
        throw new RuntimeException("{$key} not in array");
    }
    return $data[$key];
}

echo getOrFail($raw, 'APP_NAME') . PHP_EOL;

$defaults = [
    'APP_NAME' => 'PHP Program',
    'APP_HOST' => 'localhost',
    'AWS_API_KEY' => 'api-key-aws',
    'DEBUG' => 'true',
];

var_dump(array_merge($raw, $defaults));
var_dump(array_merge($defaults, $raw));
var_dump(compact('raw', 'defaults'));