<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q4 Abstraction
*/
require_once __DIR__ . '/ReportExporter.php';

final class MarkdownExporter extends ReportExporter
{
    /** @var array<int, string> */
    private array $currentColumns = [];

    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $this->currentColumns = array_values($columns);

        $heading = '# ' . $this->title;

        if ($this->currentColumns === []) {
            return $heading;
        }

        $headerRow = '| ' . implode(' | ', $this->currentColumns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($this->currentColumns), '---')) . ' |';

        return $heading . "\n\n" . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($this->currentColumns as $col) {
            $val = str_replace('|', '\\|', (string) ($row[$col] ?? ''));
            $cells[] = $val;
        }

        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . '*';
    }
}