<?php
// Name: Ingrid Affi Baah | Student ID: 22457182 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Q2: Inheritance ===\n";

$today = "2026-11-15";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-03-10");
$milk = new FoodItem("Peak Milk Tin", 25.50, "FD-002", "2026-10-01");
$tv   = new ElectronicItem("Samsung 43\" TV", 3200.00, "EL-001", 24);
$phone = new SmartPhone("Tecno Spark 10", 1850.00, "EL-002", 12, 128);

// Print each summary
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Expiry checks
echo "Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

// Discount inherited from Product (not rewritten anywhere)
$phone->applyDiscount(10);
echo "Phone after 10% discount:\n" . $phone->getSummary() . "\n";

// instanceof and get_parent_class
echo "phone instanceof Product: " . ($phone instanceof Product ? "true" : "false") . "\n";
echo "phone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? "true" : "false") . "\n";
echo "get_parent_class(SmartPhone): " . get_parent_class(SmartPhone::class) . "\n";
echo "get_parent_class(ElectronicItem): " . get_parent_class(ElectronicItem::class) . "\n";