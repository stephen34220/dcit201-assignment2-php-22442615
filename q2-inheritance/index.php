<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q2 Inheritance
*/
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-21';

// Two food items: one expired, one not expired
$expiredMilk = new FoodItem('Fresh Milk 1L', 28.00, 'FD-002', '2026-11-15');
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');

// One electronic item and one smartphone
$charger = new ElectronicItem('65W USB-C Charger', 250.00, 'EL-010', 12);
$phone = new SmartPhone('Spark 30C', 2400.00, 'SP-101', 24, 256);

echo "=== Product Summaries ===\n";
echo $expiredMilk->getSummary() . "\n";
echo $rice->getSummary() . "\n";
echo $charger->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "=== Expiry Checks (as of {$today}) ===\n";
echo $expiredMilk->getSku() . ' isExpired(): ' . ($expiredMilk->isExpired($today) ? 'true' : 'false') . "\n";
echo $rice->getSku() . ' isExpired(): ' . ($rice->isExpired($today) ? 'true' : 'false') . "\n\n";

echo "=== Smartphone Discount ===\n";
echo 'Before discount: ' . $phone->getSummary() . "\n";
$phone->applyDiscount(10.0);
echo 'After 10% discount: ' . $phone->getSummary() . "\n\n";

echo "=== Inheritance Checks ===\n";
echo 'phone instanceof SmartPhone: ' . ($phone instanceof SmartPhone ? 'true' : 'false') . "\n";
echo 'phone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'true' : 'false') . "\n";
echo 'phone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'get_parent_class($phone): ' . get_parent_class($phone) . "\n";
echo 'get_parent_class(ElectronicItem): ' . get_parent_class(ElectronicItem::class) . "\n";