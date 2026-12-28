Campus Shop Products

Run it with:
php index.php


Why SmartPhone can use $this->name but not $this->sku

$name is protected, so it is visible inside Product and every class that extends it, directly or indirectly. SmartPhone extends ElectronicItem, which extends Product, so it can use $this->name.

$sku is private, so only code written inside Product can access it. A SmartPhone object still holds a SKU, but its own code cannot reach it directly. Reading $this->sku there gives an "Undefined property" warning. It has to call $this->getSku().

Overriding getSku() in FoodItem

I added this method to FoodItem:


public function getSku(): string
{
    return "X";
}


PHP gave this error:


PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 24


getSku() is declared final in Product, which means no subclass is allowed to override it. PHP checks this when it loads FoodItem, so the script stops before any of the test output, even if getSku() is never called. This guarantees that every product reports its SKU the same way.
