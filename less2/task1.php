<?php
declare(strict_types=1);

// 2. Задания
// Задание 1: Инкапсуляция (геттеры и сеттеры)
// Задача:
//  Создать класс BankAccount, который хранит баланс (private).
//  Добавить методы deposit() и withdraw(), которые изменяют баланс.

class BankAccount {
    private int $balance;

    public function __construct(int $balance)
    {
        $this->balance = $balance;        
    }

    public function deposit(int $sum): void
    {
        $this->balance += $sum;
    }

    public function withdraw(int $sum): void
    {
        if($this->balance < $sum) {
            throw new Exception("Ошибка: недостаточно средств");
        }
        $this->balance -= $sum;
    }

    public function getBalance(): int
    {
        return $this->balance;
    }
}

// $account = new BankAccount(1000);
// $account->deposit(500);

// echo $account->getBalance();  
// ✅ 1500

// $account->withdraw(300);
// echo $account->getBalance();  
// ✅ 1200

// $account->withdraw(5000);
// ❌ Ошибка: недостаточно средств

