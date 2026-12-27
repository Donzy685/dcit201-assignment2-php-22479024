<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::AirtelTigo, '0267001234'),
    new CardPayment('4000 1234 5678 3344'),
    new CashPayment(),
    new BankTransfer('Fidelity Bank'),
];

echo "-- Checkout for GHS 200 --\n";
$sumOfFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200) . "\n";
    $sumOfFees += $method->getFee(200);
}
echo 'Total of all the fees: GHS ' . number_format($sumOfFees, 2, '.', '') . "\n";

echo "\n-- A bigger payment, GHS 1000, on mobile money and card --\n";
echo checkout($methods[0], 1000) . "\n";
echo checkout($methods[1], 1000) . "\n";

echo "\n-- Network enum --\n";
echo implode(', ', array_map(fn (Network $n) => $n->value, Network::cases())) . "\n";

echo "\n-- These must fail --\n";
foreach (['026700123', '1267001234', '02670012ab', ''] as $badPhone) {
    try {
        new MobileMoney(Network::MTN, $badPhone);
    } catch (InvalidArgumentException $e) {
        echo $e->getMessage() . "\n";
    }
}
try {
    checkout(new CashPayment(), -5);
} catch (InvalidArgumentException $e) {
    echo 'Negative amount: ' . $e->getMessage() . "\n";
}
