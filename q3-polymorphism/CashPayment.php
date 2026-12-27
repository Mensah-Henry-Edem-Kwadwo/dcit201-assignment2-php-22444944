<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 3: Cash Payment

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
