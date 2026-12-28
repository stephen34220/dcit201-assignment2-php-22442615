<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q3 Polymorphism
*/
require_once __DIR__ . '/PaymentMethod.php';

final class BankTransfer implements PaymentMethod
{
    private const FLAT_FEE = 3.50;

    public function __construct(
        private readonly string $bankName,
    ) {
        if (trim($this->bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . trim($this->bankName) . ')';
    }

    public function getFee(float $amount): float
    {
        return self::FLAT_FEE;
    }
}