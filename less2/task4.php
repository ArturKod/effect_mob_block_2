<?php

declare(strict_types=1);

// Задача:
//  Создать интерфейс Payable, в котором есть метод pay(amount).
//  Реализовать его в классах BankAccount и CreditAccount.

interface Payable
{
    public function pay(int $amount): void;
}

class BankAccount implements Payable
{
    private int $balance;

    public function __construct(int $balance)
    {
        $this->balance = $balance;
    }

    public function pay(int $amount): void
    {
        if ($this->balance < $amount) {
            throw new Exception("Ошибка: недостаточно средств");
        }

        $this->balance -= $amount;
        echo "Баланс уменьшился на $amount. Текущий баланс: $this->balance";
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

class CreditAccount extends BankAccount implements Payable
{
    public function pay(int $amount): void
    {
        $curBalance = $this->getBalance();
        $this->withdraw($amount);

        if($this->getBalance() < 0) {
            echo "Баланс ушел в " . $this->getBalance();
        }
    }

    public function withdraw(int $sum): void
    {
        $curBalance = $this->getBalance();

        if ($curBalance > 0) {
            parent::withdraw($curBalance);
        }

        $debt = $sum - $curBalance;
        if ($debt > 0) {
            parent::deposit(-$debt);
        }
    }
}


// Проверка:
// $bank = new BankAccount(500);
// $credit = new CreditAccount(500);

// $bank->pay(200);  
// ✅ Баланс уменьшился на 200

// $credit->pay(700);  
// ✅ Баланс ушел в -200 (кредитный лимит)
