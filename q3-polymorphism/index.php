<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 3

declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111222233334444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal Fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '244123456');
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money rejected: " . $e->getMessage() . "\n";
}