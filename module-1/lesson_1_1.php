<?php
declare(strict_types=1);

function area(float $width, float $height) : float {
    return $width * $height;
}

function isEligible(int $age) : bool {
    return $age >= 18;
}

function greet(?string $name) : string {
    if ($name !== null) {
        return "Hello, {$name}";
    } else {
        return "Hello, stranger";
    }
}

echo 'area(2, 12): ' . area(2, 12) . PHP_EOL;
echo 'isEligible(17): ' . isEligible(17) . PHP_EOL;
echo 'isEligible(21): ' . isEligible(21) . PHP_EOL;
echo 'greet("Shawn"): ' . greet('Shawn') . PHP_EOL;
echo 'greet(null): ' . greet(null) . PHP_EOL;
// echo 'area("1.0", "3.5"): ' . area("1.0", "3.5") . PHP_EOL; <- Will throw a TypeError