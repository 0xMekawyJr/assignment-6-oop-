<?php
declare(strict_types=1);

class BankAccount
{
    private string $accountNumber;
    private float $balance;

    public function __construct(string $accountNumber, float $balance = 0.0)
    {
        if ($balance < 0) {
            throw new InvalidArgumentException('Initial balance cannot be negative.');
        }
        $this->accountNumber = $accountNumber;
        $this->balance = $balance;
    }

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Deposit amount must be greater than 0.');
        }
        $this->balance += $amount;
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Withdrawal amount must be greater than 0.');
        }
        if ($amount > $this->balance) {
            throw new RuntimeException('Insufficient funds.');
        }
        $this->balance -= $amount;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }
}
