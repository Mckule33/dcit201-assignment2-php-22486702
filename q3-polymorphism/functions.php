<?php
declare(strict_types=1);

/*
 Name: Mawulawoe Kodjo Kulekpo
 Student ID: 22486702
 Question: 3 - Polymorphism
*/

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}
