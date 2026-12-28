<?php
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';
$today = '2026-12-28';
$milk = new FoodItem('Peak Evaporated Milk', 18.50, 'FD-001', '2026-11-15');
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-002', '2027-06-30');
$fan = new ElectronicItem('Binatone Standing Fan', 450.00, 'EL-010', 12);
$phone = new SmartPhone('Samsung Galaxy A16', 2400.00, 'SP-101', 24, 128);
echo $milk->getSummary() . "\nExpired: " . ($milk->isExpired($today) ? 'Yes' : 'No') . "\n\n";
echo $rice->getSummary() . "\nExpired: " . ($rice->isExpired($today) ? 'Yes' : 'No') . "\n\n";
echo $fan->getSummary() . "\n\n";
echo "Before discount: " . $phone->getSummary() . "\n";
$phone->applyDiscount(15.0);
echo "After 15% discount: " . $phone->getSummary() . "\n\n";
echo 'instanceof Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
echo 'get_parent_class(SmartPhone): ' . get_parent_class($phone) . "\n";

