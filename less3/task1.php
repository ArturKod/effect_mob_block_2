<?php
declare(strict_types=1);

// Задача:
//  Создать абстрактный класс Shape с методом getArea(), который должен быть реализован в дочерних классах.
//  Создать классы Rectangle и Circle, которые наследуют Shape и реализуют расчет площади.

abstract class Shape {
    abstract public function getArea(): int|float;
}

class Rectangle extends Shape {
    public int $a;
    public int $b;

    public function __construct($a, $b)
    {
        $this->a = $a;
        $this->b = $b;
    }

    public function getArea(): int|float
    {
        return $this->a * $this->b;
    }
}

class Circle extends Shape {
    public int $r;

    public function __construct($r)
    {
        $this->r = $r;
    }

    public function getArea(): int|float
    {
        return round(M_PI * ($this->r ** 2), 2);
    }
}

// Проверка:
// $rect = new Rectangle(10, 5);
// echo $rect->getArea();  
// ✅ 50

// $circle = new Circle(7);
// echo $circle->getArea();  
// ✅ 153.94 (пример для π * r²)
