<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q4 Abstraction
*/
interface Exportable
{
    /** @param array<int, array<string, mixed>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}