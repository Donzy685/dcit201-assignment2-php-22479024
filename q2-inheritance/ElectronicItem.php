<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 2
declare(strict_types=1);

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Warranty: ' . $this->warrantyMonths . ' months';
    }
}
