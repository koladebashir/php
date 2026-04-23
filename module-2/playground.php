<?php
declare(strict_types=1);

// play around with array_reduce()

$words = ['PHP', 'is', 'cool'];
echo array_reduce($words, fn(string $carry, string $word) : string => $carry === '' ? $word : "{$carry} {$word}", '') . PHP_EOL;

$students = [
    ['name' => 'Florence Nightingale', 'age' => 24, 'sex' => 'female'],
    ['name' => 'Mitch Herrier', 'age' => 32, 'sex' => 'male'],
    ['name' => 'Rodney Sheldren', 'age' => 16, 'sex' => 'male']
];

usort($students, fn(array $a, array $b) : int => $b['age'] <=> $a['age']);
var_dump($students);