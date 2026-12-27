<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $clean = str_replace([' ', '-'], '', $cardNumber);
        if (!preg_match('/^\d{4,}$/D', $clean)) {
            throw new InvalidArgumentException('A card number is made of digits only');
        }
        $this->cardNumber = $clean;
    }

    public function getName(): string
    {
        return 'Card ending in ' . substr($this->cardNumber, strlen($this->cardNumber) - 4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 2.5 / 100, 2);
    }
}
