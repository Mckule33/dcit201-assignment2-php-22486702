<?php
declare(strict_types=1);

require_once 'Product.php';
require_once 'FoodItem.php';

class TestFoodItem extends FoodItem
{
    public function getSku(): string
    {
        return "OVERRIDE";
    }
}
