<?php
declare(strict_types=1);

$enable = true;

$reverseString = function(string $s) use ($enable) : ?string {
    if (!$enable) {
        return null;
    }
    return strrev($s);
};

echo $reverseString('Kolade') . PHP_EOL;

$revStr = fn(string $str) : ?string => $enable ? strrev($str) : null;

echo $revStr('abc') . PHP_EOL;

function transform(string $value, callable $transformer) : string {
    return $transformer($value);
}

echo transform('abcd', fn(string $s) : string => strtoupper($s)) . PHP_EOL;
echo transform('abcd', fn(string $s) : string => $revStr($s)) . PHP_EOL;

function makePrefixer(string $prefix) : Closure {
    return fn(string $s) : string => $prefix . $s;
}

$prefixWithA = makePrefixer('A');
$draftPrefixer = makePrefixer('[DRAFT COPY] ');
echo $prefixWithA(' boy') . PHP_EOL;
echo $draftPrefixer('lorem ipsum loreta evotum gradnium') . PHP_EOL;