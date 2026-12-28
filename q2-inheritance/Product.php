<?php

declare(strict_types=1);

/*
    *Dankwah Stephen offei
    *22442615
    *PHP q2 Inheritance
*/
// Note: getSummary() is kept non-final on Product so FoodItem, ElectronicItem,
// and SmartPhone can override it while getSku() and getPrice() remain final.

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {
        if (trim($this->name) === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }

        if (trim($this->sku) === '') {
            throw new InvalidArgumentException('Product SKU cannot be empty.');
        }

        if ($this->price < 0.0) {
            throw new InvalidArgumentException('Product price cannot be negative.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0.0 || $percent > 100.0) {
            throw new InvalidArgumentException('Discount percentage must be between 0 and 100.');
        }

        $this->price = round($this->price * (1.0 - ($percent / 100.0)), 2);
    }
}