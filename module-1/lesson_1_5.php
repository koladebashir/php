<?php
declare(strict_types=1);

enum LogLevel: string
{
    case Debug = 'debug';
    case Info = 'info';
    case Warning = 'warning';
    case Error = 'error';
    case Critical = 'critical';

    public function emoji(): string {
        return match($this) {
            self::Debug => '🧪',
            self::Info => 'ℹ',
            self::Warning => '⚠️',
            self::Error => '❌',
            self::Critical => '💣',
        };
    }
}

$compilerLogLevel = LogLevel::Debug;
echo $compilerLogLevel->value . PHP_EOL;
echo $compilerLogLevel->emoji() . PHP_EOL;

function parseLogLevel(string $raw): LogLevel {
    return LogLevel::tryFrom(strtolower($raw)) ?? throw new RuntimeException("Invalid log level: {$raw}");
}

var_dump($var = parseLogLevel('debug'));
echo $var->value . PHP_EOL;
var_dump(parseLogLevel('debuG')); // should work
var_dump(parseLogLevel('invalid'));