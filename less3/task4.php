<?php
declare(strict_types=1);

// Задача:
//  Создать абстрактный класс Vehicle с методом move().
//  Создать интерфейс Fuelable с методом refuel().
//  Создать классы Car и Bike, которые наследуют Vehicle и реализуют Fuelable (только Car).

abstract class Vehicle {
    abstract public function move(): void;
}

interface Fuelable {
    public function refuel(): void;
}

class Car extends Vehicle implements Fuelable {
    public function move(): void
    {
        echo "Машина едет";
    }

    public function refuel(): void
    {
        echo "Машина заправлена";
    }
}

class Bike extends Vehicle {
    public function move(): void
    {
        echo "Велосипед едет";
    }
}

// Проверка:
// $car = new Car();
// $car->move();  
// ✅ "Машина едет"

// $car->refuel();  
// ✅ "Машина заправлена"

// $bike = new Bike();
// $bike->move();  
// ✅ "Велосипед едет"
