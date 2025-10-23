<?php
declare(strict_types=1);

// Задача:
//  Создать функцию renderShape(Shape $shape), которая принимает объект любого класса, реализующего Shape, и вызывает у него getArea() и draw().

interface Drawable
{
    public function draw(): void;
}

abstract class Shape
{
    abstract public function getArea(): int|float;
}

class Rectangle extends Shape implements Drawable
{
    public int $a;
    public int $b;

    public function __construct(int $a, int $b)
    {
        if ($a <= 0 || $b <= 0) {
            throw new InvalidArgumentException("Стороны должны быть положительными");
        }
        $this->a = $a;
        $this->b = $b;
    }

    public function getArea(): int|float
    {
        return $this->a * $this->b;
    }

    public function draw(): void
    {
        echo "Рисую прямоугольник шириной $this->a и высотой $this->b";
    }
}

class Circle extends Shape implements Drawable
{
    public int $r;

    public function __construct(int $r)
    {
        if ($r <= 0) {
            throw new InvalidArgumentException("Радиус должен быть положительным");
        }
        $this->r = $r;
    }

    public function getArea(): int|float
    {
        return round(M_PI * ($this->r ** 2), 2);
    }

    public function draw(): void
    {
        echo "Рисую круг радиусом $this->r";
    }
}

function renderShape(Shape $shape): void
{
    $shape->draw();
     echo PHP_EOL . "Площадь: " . $shape->getArea() . PHP_EOL;
}

renderShape(new Circle(3)); 

// Проверка:
// renderShape(new Rectangle(5, 5));  
// ✅ "Рисую прямоугольник шириной 5 и высотой 5"
// ✅ "Площадь: 25"

// renderShape(new Circle(3));  
// ✅ "Рисую круг радиусом 3"
// ✅ "Площадь: 28.27"
