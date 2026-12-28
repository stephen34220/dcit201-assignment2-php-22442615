<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q4 Abstraction
*/
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date,
    ) {
        if (trim($this->title) === '') {
            throw new InvalidArgumentException('Report title cannot be empty.');
        }

        if (trim($this->date) === '') {
            throw new InvalidArgumentException('Report date cannot be empty.');
        }
    }

    /** @param array<int, string> $columns */
    abstract protected function formatHeader(array $columns): string;

    /** @param array<string, mixed> $row */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return sprintf('Total records: %d | %s', $count, $this->stamp($this->date));
    }

    /** @param array<int, array<string, mixed>> $rows */
    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatHeader([]) . "\n" . $this->formatFooter(0) . "\n";
        }

        $columns = array_map(
            static fn(int|string $key): string => (string) $key,
            array_keys($rows[0]),
        );

        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}