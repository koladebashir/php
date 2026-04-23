<?php
declare(strict_types=1);

class MyObject {
    public function __construct(
        private string $name,
    ) {}

    public function __toString() : string {
        return "[Object] ({$this->name})";
    }
}

// echo new MyObject('object') . PHP_EOL;

class DynamicConfig {
    private array $data = [];

    public function __get(string $name) : string {
        return $this->data[$name] ?? throw new RuntimeException("Unknown property: {$name}");
    }

    public function __set(string $name, mixed $value) : void {
        $this->data[$name] = $value;
    }
}

$objects = new DynamicConfig();


class QueryBuilder {
    private $conditions = [];

    public function __call(string $method, array $args) : static {
        if (str_starts_with($method, 'where')) {
            $this->conditions[strtolower(substr($method, 5))] = $args[0];
            return $this;
        } else {
            throw new BadMethodCallException("Method {$method} does not exist");
        }
    }

    public function getConditions() : array {
        return $this->conditions;
    }
}

class QueryBuilderSql extends QueryBuilder {}


$var = new QueryBuilderSql();
$var->whereName('John')->whereAge(24);
var_dump($var->getConditions());