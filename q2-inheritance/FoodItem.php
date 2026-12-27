<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 2
declare(strict_types=1);

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate,
    ) {
        parent::__construct($name, $price, $sku);
        $this->assertDate($expiryDate);
    }

    private function assertDate(string $date): void
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("'$date' is not a Y-m-d date");
        }
    }

    public function isExpired(string $today): bool
    {
        $this->assertDate($today);

        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Expires: ' . $this->expiryDate;
    }
}
