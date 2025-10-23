<?php
declare(strict_types=1);

// // Задание 2: Использование инкапсуляции (геттеры и сеттеры)
// Задача:
//  Добавить в класс Car геттеры и сеттеры для year, которые позволяют изменять и получать год выпуска автомобиля.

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

// Проверка:
// $car->setYear(2022);
// echo $car->getYear(); 
// ✅ 2022
