<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 3: Mobile Money Payment

require_once 'Network.php';
require_once 'PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain exactly 10 digits and start with 0."
            );
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
