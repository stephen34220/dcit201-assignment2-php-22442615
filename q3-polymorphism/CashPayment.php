<?php

declare(strict_types=1);

/**
    *Dankwah Stephen offei
    *22442615
    *PHP q3 Polymorphism
*/
require_once __DIR__ . '/PaymentMethod.php';

final class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}