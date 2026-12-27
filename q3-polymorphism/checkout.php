<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

// checkout() works with the PaymentMethod interface only. Which class it is never matters:
// the object being passed in supplies its own name and fee.
function checkout(PaymentMethod $method, float $amount): string
{
    if ($amount <= 0) {
        throw new InvalidArgumentException('The amount must be above zero');
    }

    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return 'Amount: GHS ' . number_format($amount, 2, '.', '')
        . ' | Method: ' . $method->getName()
        . ' | Fee: GHS ' . number_format($fee, 2, '.', '')
        . ' | Total: GHS ' . number_format($total, 2, '.', '');
}
