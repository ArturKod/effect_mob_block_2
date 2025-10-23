<?php
declare(strict_types=1);

// Задача:
//  Создать класс SavingsAccount, который наследуется от BankAccount и добавляет процентную ставку.
//  Добавить метод applyInterest(), который увеличивает баланс с учетом процентов.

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

class SavingsAccount extends BankAccount {
    private int $intRate;

    public function __construct(int $balance, int $intRate)
    {
        parent::__construct($balance);
        $this->intRate = $intRate;
    }

    public function applyInterest(): void
    {
        $curBalance = $this->getBalance();
        $interest = $curBalance * $this->intRate / 100;
        $this->deposit($interest);
    }
}

// Проверка:
// $savings = new SavingsAccount(1000, 5);
// $savings->applyInterest();
// echo $savings->getBalance();  
// ✅ 1050
