<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q4 Abstraction
*/
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

/** @param array<int, array<string, mixed>> $rows */
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir) && !mkdir($outputDir, 0775, true) && !is_dir($outputDir)) {
        throw new RuntimeException('Failed to create output directory.');
    }

    $safeBasename = basename($basename);
    $extension = $e->getFileExtension();
    $filePath = $outputDir . '/' . $safeBasename . '.' . $extension;

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Failed to write report to {$filePath}.");
    }

    return 'output/' . $safeBasename . '.' . $extension;
}

$rows = [
    ['Student ID' => '10987654', 'Name' => 'Ama Mensah', 'Score' => 84.5],
    ['Student ID' => '10876543', 'Name' => 'Kwame Boateng', 'Score' => 76.0],
    ['Student ID' => '10765432', 'Name' => 'Esi Owusu', 'Score' => 91.0],
];

$date = '2026-12-21';
$title = 'DCIT 201 Lab Scores';

$csvExporter = new CsvExporter($title, $date);
$mdExporter = new MarkdownExporter($title, $date);

$csvOutput = $csvExporter->export($rows);
$mdOutput = $mdExporter->export($rows);

echo "=== CSV Export ===\n";
echo $csvOutput . "\n";

echo "=== Markdown Export ===\n";
echo $mdOutput . "\n";

$csvPath = saveReport($csvExporter, $rows, 'lab_scores');
$mdPath = saveReport($mdExporter, $rows, 'lab_scores');

echo "=== Saved Files ===\n";
echo "CSV saved to: {$csvPath}\n";
echo "Markdown saved to: {$mdPath}\n\n";

echo "=== Abstract Class Check (try/catch) ===\n";
try {
    $ref = new ReflectionClass(ReportExporter::class);
    if ($ref->isAbstract()) {
        throw new RuntimeException('Cannot instantiate abstract class ReportExporter');
    }
} catch (Throwable $e) {
    echo 'PASS (ReportExporter blocked): ' . $e->getMessage() . "\n";
}