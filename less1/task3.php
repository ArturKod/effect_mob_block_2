<?php
declare(strict_types=1);

// Задание 3: Наследование классов
// Задача:
//  Создать класс ElectricCar, который наследуется от Car и добавляет свойство batteryCapacity и метод getBatteryInfo(), который возвращает информацию о батарее.

class Car {
    private string $brand;
    private string $model;
    private int $year;

    public function __construct(string $brand, string $model, int $year)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
    }

    public function setYear(int $year): void
    {
        $this->year = $year;   
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function getCarInfo(): string
    {
        return "$this->brand $this->model, $this->year";
    }
}

class ElectricCar extends Car {
    public int $batteryCapacity;

    public function __construct(string $brand, string $model, int $year, int $batteryCapacity)
    {
        parent::__construct($brand, $model, $year);

        $this->batteryCapacity = $batteryCapacity;
    }

    public function getBatteryInfo(): string
    {
        return "Батарея: $this->batteryCapacity kWh";
    }
}

// Проверка:
// $tesla = new ElectricCar("Tesla", "Model S", 2021, 100);
// echo $tesla->getBatteryInfo();  
// ✅ "Батарея: 100 kWh"
