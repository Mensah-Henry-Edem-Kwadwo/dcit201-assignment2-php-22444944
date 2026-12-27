<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 2: SmartPhone Inheritance

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    private int $storageSizeGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageSizeGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        $this->storageSizeGB = $storageSizeGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", Storage: " . $this->storageSizeGB . "GB";
    }
}
