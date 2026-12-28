<?php
declare(strict_types=1);

// Name: Osei Bonsu Theophilus
// Student ID: 22494093
// Question 2 - Inheritance (Campus Shop Products) test program

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Evaporated Milk', 18.50, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 250.00, 'EL-010', 12);
$phone = new SmartPhone('Samsung Galaxy A35', 3200.00, 'SP-101', 24, 128);

echo "=== Product Summaries ===\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = '2026-12-27';
echo "\n=== Expiry Checks (today: $today) ===\n";
echo $rice->getSku() . " expired? " . ($rice->isExpired($today) ? 'Yes' : 'No') . "\n";
echo $milk->getSku() . " expired? " . ($milk->isExpired($today) ? 'Yes' : 'No') . "\n";

echo "\n=== Applying 10% discount to SmartPhone ===\n";
$phone->applyDiscount(10.0);
echo $phone->getSummary() . "\n";

echo "\n=== Inheritance Checks ===\n";
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'Parent of SmartPhone         : ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem     : ' . get_parent_class(ElectronicItem::class) . "\n";
