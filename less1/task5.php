<?php
declare(strict_types=1);

// Задание 5: Использование трейтов
// Задача:
//  Создать трейт Loggable, который добавляет метод log($message), выводящий сообщение в консоль. Использовать этот трейт в классе Car.

trait Loggable {
    public function log(string $message): void {
        echo "[LOG]: $message";
    }
}

class Car {
    use Loggable;
}

// Проверка:
// $car = new Car();
// $car->log("Запущен двигатель"); 
// ✅ "[LOG]: Запущен двигатель"