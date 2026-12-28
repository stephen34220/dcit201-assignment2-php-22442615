<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q3 Polymorphism
*/
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}