<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2026-10-01');
$freshFood = new FoodItem('Fresh Milk 1L', 28.50, 'FD-002', '2027-02-15');
$laptop = new ElectronicItem('Campus Laptop Stand', 210.00, 'EL-101', 12);
$phone = new SmartPhone('Pixel 9a', 4500.00, 'PH-301', 24, 256);

echo "Summaries:\n";
echo "  " . $expiredFood->getSummary() . "\n";
echo "  " . $freshFood->getSummary() . "\n";
echo "  " . $laptop->getSummary() . "\n";
echo "  " . $phone->getSummary() . "\n\n";

echo "Expiry checks (as of {$today}):\n";
echo "  Jasmine Rice expired? " . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "  Fresh Milk expired? " . ($freshFood->isExpired($today) ? 'Yes' : 'No') . "\n\n";

$phone->applyDiscount(10.0);
echo "Phone after 10% discount:\n";
echo "  " . $phone->getSummary() . "\n\n";

echo "Inheritance checks for SmartPhone:\n";
echo "  instanceof Product: " . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo "  get_parent_class(\$phone): " . get_parent_class($phone) . "\n";
echo "  get_parent_class(ElectronicItem): " . get_parent_class(ElectronicItem::class) . "\n";