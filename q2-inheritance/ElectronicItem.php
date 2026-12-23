<?php

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        if ($this->warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }

        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . sprintf(' | Warranty: %d months', $this->warrantyMonths);
    }
}