<?php
declare(strict_types=1);

class Shape {
    public function __construct(
        protected string $name
    ) {}

    public function area() : float {
        return 0.0;
    }

    final public function describe() : string {
        return "{$this->name} with area {$this->area()}";
    }
}

class Rectangle extends Shape {
    public function __construct(
        string $name,
        private float $width,
        private float $length
    ) {
        parent::__construct($name);
    }

    public function area() : float {
        return $this->width * $this->length;
    }
}

class Circle extends Shape
{
    public function __construct(
        string $name,
        private float $radius
    ) {
        parent::__construct($name);
    }

    public function area(): float
    {
        return (22/7) * ($this->radius) ** 2;
    }
}


$shapes = [new Rectangle('rectA', 2.1, 4.3), new Circle('circA', 5.2), new Circle('circB', 3.2), new Rectangle('rectB', 12, 23.6)];
foreach ($shapes as $shape) {
    echo $shape->describe() . PHP_EOL;
}

try {
    $shapes[0]->name; // will fail
} catch (\Throwable $e) {
    echo $e->getMessage() . PHP_EOL;
}
class Trapezium extends Shape {
    public function __construct(string $name) {
        parent::__construct($name);
    }
    public function getName() : string {
        return $this->name;
    }
}
$trapezium = new Trapezium('trappy0');
echo $trapezium->getName() . PHP_EOL;