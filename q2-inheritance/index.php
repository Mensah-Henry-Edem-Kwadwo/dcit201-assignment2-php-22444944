<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 2: Inheritance Testing

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "QUESTION 2: INHERITANCE\n";
echo "======================\n\n";

// Creating two food items
$food1 = new FoodItem("Milk", 25.00, "FD001", "2026-12-20");
$food2 = new FoodItem("Bread", 15.00, "FD002", "2027-01-15");

echo "FOOD ITEMS:\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";

echo "Is Milk expired? ";
echo $food1->isExpired("2026-12-27") ? "Yes\n" : "No\n";

echo "Is Bread expired? ";
echo $food2->isExpired("2026-12-27") ? "Yes\n\n" : "No\n\n";

// Creating an electronic item
$laptop = new ElectronicItem("Lenovo ThinkPad", 4500.00, "EL001", 24);

echo "ELECTRONIC ITEM:\n";
echo $laptop->getSummary() . "\n\n";

// Creating a smartphone
$phone = new SmartPhone("Samsung Galaxy S25", 8000.00, "SP001", 24, 256);

echo "SMARTPHONE:\n";
echo $phone->getSummary() . "\n";

// Applying discount
echo "\nAPPLYING DISCOUNT:\n";
echo "Original Price: GHS " . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS " . number_format($phone->getPrice(), 2) . "\n";

// Testing inheritance
echo "\nINHERITANCE TESTS:\n";

var_dump($phone instanceof SmartPhone);
var_dump($phone instanceof ElectronicItem);
var_dump($phone instanceof Product);

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

// Testing final method
echo "\nSKU: " . $phone->getSku() . "\n";
