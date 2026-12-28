<?php
declare(strict_types=1);
// Ahmed Vida | 22480524 | Q2
require __DIR__ . '/FoodItem.php';
require __DIR__ . '/SmartPhone.php';

$milk = new FoodItem('Milk', 16, 'FD-101', '2026-01-01');
$bread = new FoodItem('Bread', 22, 'FD-102', '2027-01-15');
$radio = new ElectronicItem('Radio', 180, 'EL-101', 12);
$phone = new SmartPhone('Smartphone', 1200, 'EL-102', 24, 256);

foreach ([$milk, $bread, $radio, $phone] as $item) {
    echo $item->getSummary() . PHP_EOL;
}
$today = '2026-12-25';
foreach ([$milk, $bread] as $food) {
    echo $food->getSku() . ' expired: ' . ($food->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
}
$phone->applyDiscount(15);
echo 'After discount: ' . $phone->getSummary() . PHP_EOL;
echo 'Phone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'Phone parent: ' . get_parent_class($phone) . PHP_EOL;
