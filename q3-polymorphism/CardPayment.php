<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 3: Card Payment

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        if (!preg_match('/^[0-9]{16}$/', $cardNumber)) {
            throw new InvalidArgumentException("Card number must contain exactly 16 digits.");
        }

        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        return "Card Payment ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
