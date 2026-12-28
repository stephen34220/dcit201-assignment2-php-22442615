<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q4 Abstraction
*/
require_once __DIR__ . '/ReportExporter.php';

final class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(
            static fn(string $col): string => self::escapeCsv((string) $col),
            $columns,
        ));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            static fn(mixed $value): string => self::escapeCsv((string) $value),
            array_values($row),
        ));
    }

    private static function escapeCsv(string $value): string
    {
        if (strpbrk($value, ",\"\n\r") !== false) {
            return '"' . str_replace('"', '""', $value) . '"';
        }

        return $value;
    }
}