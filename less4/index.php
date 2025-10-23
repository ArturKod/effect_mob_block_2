<?php
declare(strict_types=1);

// Задание 1: Использование namespace в классе
// require(__DIR__ . '/app/Models/User.php');

// $user = new App\Models\User("Иван");
// echo $user->getName(); 

//#################################################

// Задание 2: Автозагрузка через Composer

// require 'vendor/autoload.php';

// $user = new App\Models\User("Анна");
// echo $user->getName();  

//#################################################

// Задание 3: Использование нескольких пространств имен
// require 'vendor/autoload.php';

// $service = new App\Services\UserService();
// echo $service->getUserGreeting("Олег");

//#################################################

// Задание 4: Использование use для сокращения пути
// require 'vendor/autoload.php';

// $service = new App\Services\UserService();
// echo $service->getUserGreeting("Мария");  

//#################################################

// Задание 5: Автозагрузка интерфейсов и трейтов
// require 'vendor/autoload.php';

// $order = new App\Models\Order();
// $order->log("Заказ создан"); 
