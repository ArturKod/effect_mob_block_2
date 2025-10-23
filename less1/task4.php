<?php
declare(strict_types=1);

// Задание 4: Реализация интерфейса
// Задача:
//  Создать интерфейс Movable с методом move(), а затем реализовать его в классах Car и Bicycle.

interface Movable {
    public function move(): string;
}

class Car implements Movable {
    private string $brand;
    private string $model;
    private int $year;

    public function __construct(string $brand, string $model, int $year)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
    }

    public function move(): string
    {
        return "Машина едет";
    }
}

class Bicycle implements Movable {
    public function move(): string 
    {
        return "Велосипед движется";
    }
}


// Проверка:
// $car = new Car("Ford", "Focus", 2019);
// echo $car->move();  
// ✅ "Машина едет"

// $bike = new Bicycle();
// echo $bike->move();  
// ✅ "Велосипед движется"
