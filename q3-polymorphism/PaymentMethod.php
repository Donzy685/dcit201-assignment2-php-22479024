<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
