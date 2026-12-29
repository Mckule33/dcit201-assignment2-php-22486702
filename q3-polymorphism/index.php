<?php
declare(strict_types=1);

/*
 Name: Mawulawoe Kodjo Kulekpo
 Student ID: 22486702
 Question: 3 - Polymorphism Test
*/

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'functions.php';

$payments = [
    new MobileMoney(Network::MTN, "0530581073"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$amount = 200.00;
$totalFees = 0.0;

echo "ONLINE CHECKOUT\n";
echo "---------------\n";

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
    $totalFees += $payment->getFee($amount);
}

echo "\nTOTAL PAYMENT FEES: GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\nINVALID MOBILE MONEY TEST\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid phone number rejected: " . $e->getMessage() . "\n";
}
