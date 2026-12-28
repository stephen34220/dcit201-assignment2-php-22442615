<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q2 Inheritance
*/
require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb,
    ) {
        if ($this->storageGb <= 0) {
            throw new InvalidArgumentException('Storage size must be greater than 0 GB.');
        }

        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . sprintf(' | Storage: %dGB', $this->storageGb);
    }
}