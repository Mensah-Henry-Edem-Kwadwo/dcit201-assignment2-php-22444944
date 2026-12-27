<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 3: Polymorphism Testing

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . "\n"
        . "Amount: GHS " . number_format($amount, 2) . "\n"
        . "Fee: GHS " . number_format($fee, 2) . "\n"
        . "Total: GHS " . number_format($total, 2) . "\n";
}

echo "QUESTION 3: POLYMORPHISM\n";
echo "========================\n\n";

// Creating different payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("Ghana Commercial Bank")
];

// Processing payments
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);
    echo "------------------------\n";

    $totalFees += $payment->getFee(200.00);
}

// Displaying total fees
echo "\nTOTAL TRANSACTION FEES\n";
echo "GHS " . number_format($totalFees, 2) . "\n";

// Testing invalid mobile money number
echo "\nTESTING INVALID MOBILE MONEY NUMBER:\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
