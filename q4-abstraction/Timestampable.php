<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q4 Abstraction
*/
trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}