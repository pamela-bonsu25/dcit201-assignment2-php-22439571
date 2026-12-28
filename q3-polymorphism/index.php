<?php
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    return sprintf('%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f', $method->getName(), $amount, $fee, $amount + $fee);
}
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111114242'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];
$amount = 200.00;
$totalFees = 0.0;
foreach ($methods as $m) {
    echo checkout($m, $amount) . "\n";
    $totalFees += $m->getFee($amount);
}
echo sprintf("\nTotal fees: GHS %.2f\n", $totalFees);
try { new MobileMoney(Network::Telecel, '201234567'); } catch (InvalidArgumentException $e) { echo "Invalid MoMo caught: {$e->getMessage()}\n"; }

