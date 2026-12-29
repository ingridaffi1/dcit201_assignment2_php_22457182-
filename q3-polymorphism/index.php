<?php
// Name: Ingrid Affi Baah  | Student ID:22457182 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

// checkout() receives any PaymentMethod and never checks which class it is.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee   = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount, $method->getName(), $fee, $total
    );
}

echo "=== Q3: Polymorphism ===\n";

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("Ecobank"),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.00) . "\n";
    $totalFees += $method->getFee(200.00);
}
echo sprintf("Total of all fees: GHS %.2f\n", $totalFees);

// Invalid mobile money number is rejected
try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}