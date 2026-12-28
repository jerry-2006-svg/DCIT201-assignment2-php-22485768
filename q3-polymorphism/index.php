<?php
/*
Jerry Oberko
22485768
Question 2 Inheritance
*/
declare(strict_types=1);

require_once __DIR__ . '/payments.php';

header('Content-Type: text/plain');

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111111"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$amount = 200;
$totalFees = 0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo PHP_EOL . "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}" . PHP_EOL;
}
