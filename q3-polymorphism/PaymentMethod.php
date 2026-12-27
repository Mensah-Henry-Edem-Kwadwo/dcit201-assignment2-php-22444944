<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 3: Payment Method Interface

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
