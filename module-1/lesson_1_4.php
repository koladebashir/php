<?php
declare(strict_types=1);

function toBool(string $value): bool {
    $value = strtolower($value);

    return match($value) {
        'true', '1', 'yes', 'on' => true,
        'false', '0', 'no', 'off' => false,
        default => throw new RuntimeException("Invald value: {$value}"),
    };
}

var_dump(toBool('yEs'));
var_dump(toBool('no'));
var_dump(toBool('1'));
// var_dump(toBool(''));

function toLogLevel(string $value): string {
    return match (strtolower($value)) {
        'debug', 'info', 'warning', 'error', 'critical' => strtoupper($value),
        default => throw new RuntimeException("Invalid log level: {$value}"),
    };
}

var_dump(toLogLevel('debug'));
var_dump(toLogLevel('critical'));
// var_dump(toLogLevel('inv'));