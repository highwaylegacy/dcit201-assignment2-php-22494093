<?php
declare(strict_types=1);

// Name: Osei Bonsu Theophilus
// Student ID: 22494093
// Question 2 - Inheritance (Campus Shop Products) : ElectronicItem

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}
