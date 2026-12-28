<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q3 Polymorphism
*/
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total,
    );
}

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4532 0199 8877 6543'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

echo "=== Checkout Results (GHS 200.00 each) ===\n";
foreach ($methods as $method) {
    $totalFees += $method->getFee($amount);
    echo checkout($method, $amount) . "\n";
}

echo sprintf("\nTotal of all fees: GHS %.2f\n", $totalFees);

echo "\n=== Invalid Mobile Money Check ===\n";
try {
    new MobileMoney(Network::Telecel, '2412345678');
    echo "FAIL: Invalid phone number was accepted.\n";
} catch (InvalidArgumentException $e) {
    echo 'PASS (invalid mobile money number rejected): ' . $e->getMessage() . "\n";
}

