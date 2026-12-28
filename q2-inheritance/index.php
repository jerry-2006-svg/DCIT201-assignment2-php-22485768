<?php
/*
Jerry Oberko
22485768
Question 2 Inheritance
*/
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

header('Content-Type: text/plain');

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18.50, "FD-002", "2026-11-15");
$kettle = new ElectronicItem("Electric Kettle", 150, "EL-001", 12);
$phone = new SmartPhone("Tecno Spark", 1800, "EL-002", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');

echo PHP_EOL . "Today: {$today}" . PHP_EOL;

foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()}: " . ($food->isExpired($today) ? "expired" : "not expired") . PHP_EOL;
}

$phone->applyDiscount(10);

echo PHP_EOL . "After 10% discount:" . PHP_EOL;
echo $phone->getSummary() . PHP_EOL . PHP_EOL;

echo "SmartPhone is a Product: " . ($phone instanceof Product ? "yes" : "no") . PHP_EOL;

$class = get_class($phone);

while ($class = get_parent_class($class)) {
    echo "Parent: {$class}" . PHP_EOL;
}
