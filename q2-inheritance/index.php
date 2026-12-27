<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-27'; // fixed date so the output never changes

$tomatoPaste = new FoodItem('Tin Tomato Paste', 7.50, 'FD-410', '2027-08-14');
$yoghurt = new FoodItem('Yoghurt 500ml', 14.00, 'FD-411', '2026-12-20');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-410', 24);
$phone = new SmartPhone('Tecno Camon 30', 3200.00, 'PH-410', 12, 256);

echo "== Summaries ==\n";
foreach ([$tomatoPaste, $yoghurt, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "\n== Expiry on $today ==\n";
echo $tomatoPaste->getSku() . ': ' . ($tomatoPaste->isExpired($today) ? 'EXPIRED' : 'fresh') . "\n";
echo $yoghurt->getSku() . ': ' . ($yoghurt->isExpired($today) ? 'EXPIRED' : 'fresh') . "\n";
echo 'Yoghurt on its last day (2026-12-20): '
    . ($yoghurt->isExpired('2026-12-20') ? 'EXPIRED' : 'fresh') . "\n";

echo "\n== Discount ==\n";
echo $phone->getSummary() . "\n";
$phone->applyDiscount(12.5);
echo 'after 12.5% off: ' . $phone->getSummary() . "\n";
$yoghurt->applyDiscount(50);
echo 'yoghurt at half price: GHS ' . number_format($yoghurt->getPrice(), 2) . "\n";
foreach ([-1, 101] as $bad) {
    try {
        $kettle->applyDiscount($bad);
    } catch (InvalidArgumentException $e) {
        echo "Discount of $bad%: " . $e->getMessage() . "\n";
    }
}

echo "\n== Is it a Product? ==\n";
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'SmartPhone is an ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'true' : 'false') . "\n";
echo 'SmartPhone is a FoodItem: ' . ($phone instanceof FoodItem ? 'true' : 'false') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class('ElectronicItem') . "\n";
echo 'Parent of Product: ' . var_export(get_parent_class('Product'), true) . "\n";

echo "\n== Bad input ==\n";
try {
    new FoodItem('Mystery Tin', 3.00, 'FD-499', '2027/01/31');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}
