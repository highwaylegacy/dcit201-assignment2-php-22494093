<?php
declare(strict_types=1);

// Name: Osei Bonsu Theophilus
// Student ID: 22494093
// Question 3 - Polymorphism (Checkout Payment Methods) : BankTransfer

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
