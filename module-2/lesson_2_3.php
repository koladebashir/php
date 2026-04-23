<?php
declare(strict_types=1);

use LDAP\Result;

class ValidationException extends RuntimeException {}

class TypeException extends ValidationException {
    public function __construct(
        public mixed $value, 
        public string $type
    ) {
        parent::__construct("{$value} is not of expected type {$type}");
    }
}

class RangeExceptionP extends ValidationException {
    public function __construct(
        public int $value,
        public int $min,
        public int $max,
    ) {
        parent::__construct("{$value} is out of range with min: {$min} and max: {$max}");
    }
}

function validateAge(mixed $age) : int {
    if (!is_int($age)) {
        throw new TypeException($age, 'int');
    }
    if ($age < 0 || $age > 150) {
        throw new RangeExceptionP($age, 0, 150);
    }
    return $age;
}

function callFunc(array $values) : int {
    foreach ($values as $value) {
        try {
            $result = validateAge($value);
        } catch (TypeException $e) {
            echo 'A TypeException occurred: ' . $e->getMessage() . PHP_EOL;
            continue;
        } catch (RangeExceptionP $e) {
            echo 'A RangeException occurred: ' . $e->getMessage() . PHP_EOL;
            continue;
        } finally {
            echo "Current input: {$value}" . PHP_EOL;
        }
        echo 'validateAge() ran successfully with input ' . $value . PHP_EOL;
    }
    return $result;
}

callFunc([21, '21', 151]);