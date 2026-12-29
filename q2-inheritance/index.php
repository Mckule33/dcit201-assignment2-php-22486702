<?php
declare(strict_types=1);

/*
 Name: Mawulawoe Kodjo Kulekpo
 Student ID: 22486702
 Question: 2 - Inheritance Test
*/

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCTS\n";
echo "--------------------\n";

// Create two food items
$food1 = new FoodItem("Banku 10 balls", 120.00, "FD-001", "2026-01-15");
$food2 = new FoodItem("Milk", 85.00, "FD-002", "2027-06-30");

// Create an electronic item
$electronic = new ElectronicItem("Laptop", 6500.00, "EL-001", 24);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 8500.00, "SP-001", 24, 256);

// Display summaries
echo "\nPRODUCT SUMMARIES\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check food expiry
$today = "2026-12-29";

echo "\nFOOD EXPIRY CHECK\n";
echo "Banku expired: " . ($food1->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired: " . ($food2->isExpired($today) ? "Yes" : "No") . "\n";

// Apply discount to smartphone
echo "\nSMARTPHONE AFTER 10% DISCOUNT\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

// Demonstrate inheritance
echo "\nINHERITANCE CHECK\n";
echo "Is SmartPhone a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Direct parent class: " . get_parent_class($phone) . "\n";

// Demonstrate final method restriction
echo "\nFINAL METHOD CHECK\n";
echo "getSku() is final in Product and cannot be overridden by subclasses.\n";
