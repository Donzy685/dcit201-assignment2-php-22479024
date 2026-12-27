<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 2
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2F', $this->name, $this->sku, $this->price);
    }

    final public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be from 0 to 100 percent');
        }
        $saving = $this->price * ($percent / 100);
        $this->price = round($this->price - $saving, 2);
    }
}
