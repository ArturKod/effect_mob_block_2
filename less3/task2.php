<?php

declare(strict_types=1);

// Задача:
//  Создать интерфейс Drawable с методом draw(), который выводит текстовое представление фигуры.
//  Реализовать этот интерфейс в классах Rectangle и Circle.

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

// Проверка:
// $rect->draw();  
// ✅ "Рисую прямоугольник шириной 10 и высотой 5"

// $circle->draw();  
// ✅ "Рисую круг радиусом 7"
