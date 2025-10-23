<?php

declare(strict_types=1);

// Задание 3: Полиморфизм (переопределение методов)
// Задача:
//  Создать класс CreditAccount, который наследуется от BankAccount и разрешает уходить в минус.
//  Метод withdraw() должен работать без ошибки при недостатке средств.

class BankAccount
{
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
        if ($this->balance < $sum) {
            throw new Exception("Ошибка: недостаточно средств");
        }
        $this->balance -= $sum;
    }

    public function getBalance(): int
    {
        return $this->balance;
    }
}

class CreditAccount extends BankAccount
{
    public function withdraw(int $sum): void
    {
        $curBalance = $this->getBalance();

        if($curBalance > 0) {
            parent::withdraw($curBalance);
        }

        $debt = $sum - $curBalance;
        if($debt > 0) {
            parent::deposit(-$debt);
        }
    }
}

// Проверка:
// $credit = new CreditAccount(1000);
// $credit->withdraw(1500);
// echo $credit->getBalance();  
// ✅ -500 (допустимый минус)
