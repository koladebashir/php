<?php
declare(strict_types=1);

define('APP_PREFIX', 'CONFIG');
$key = 'APP_NAME';
$value = 'MyApp';
$line = $key . '=' . $value;

var_dump(explode('=', $line));
var_dump(trim($line));
$output = '[' . APP_PREFIX . ']' . " $key => $value" . PHP_EOL;
echo $output;

$line = ' DB_HOST = 127.0.0.1';
$line = trim($line);
echo '$line: ' . $line . PHP_EOL;
$lineArr = explode('=', $line, 2);
var_dump($lineArr);
$key = trim($lineArr[0]);
$value = trim($lineArr[1]);
$output = '[' . APP_PREFIX . ']' . " $key => $value" . PHP_EOL;
echo $output;