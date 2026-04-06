<?php

declare(strict_types=1);

require_once __DIR__ . '/Environment.php';
require_once __DIR__ . '/DatabaseDriver.php';
require_once __DIR__ . '/Config.php';
require_once __DIR__ . '/ParseConfig.php';

$parser = new ParseConfig();
$config = $parser->parse('.env');
var_dump($config);