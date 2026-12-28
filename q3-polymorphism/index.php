<?php
declare(strict_types=1);
// Ahmed Vida | 22480524 | Q3
require __DIR__ . '/Payments.php';

$payments = [
    new MobileMoney(Network::Telecel, '0201234567'),
    new CardPayment('1111222233334444'),
    new CashPayment(),
    new BankTransfer('Example Bank'),
];
$fees = 0.0;
foreach ($payments as $payment) {
    echo checkout($payment, 200.0) . PHP_EOL;
    $fees += $payment->getFee(200.0);
}
printf("Combined fees: GHS %.2f\n", $fees);

try {
    new MobileMoney(Network::MTN, '24123');
} catch (InvalidArgumentException $error) {
    echo 'Mobile Money rejected: ' . $error->getMessage() . PHP_EOL;
}
