<?php
declare(strict_types=1);

// Name: Osei Bonsu Theophilus
// Student ID: 22494093
// Question 3 - Polymorphism (Checkout Payment Methods) : PaymentMethod interface

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
