<?php

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('10987654', 'Ama Mensah');
echo "Created: {$record->getName()} ({$record->studentId})\n\n";

// 1. Valid scores being added
echo "=== Valid Score Additions ===\n";
$coursesToAdd = [
    ['DCIT 201', 86.0],
    ['DCIT 203', 77.5],
    ['DCIT 205', 64.0],
    ['DCIT 207', 48.0],
];

foreach ($coursesToAdd as [$code, $score]) {
    $ok = $record->addScore($code, $score);
    echo sprintf("addScore('%s', %.1f) => %s\n", $code, $score, $ok ? 'true' : 'false');
}

// 2. Invalid scores / duplicates / malformed course codes rejected
echo "\n=== Rejected Additions ===\n";
echo 'Score > 100 (MATH 201, 102.5) => ' . ($record->addScore('MATH 201', 102.5) ? 'true' : 'false') . "\n";
echo 'Duplicate (DCIT 201, 91.0) => ' . ($record->addScore('DCIT 201', 91.0) ? 'true' : 'false') . "\n";
echo 'Bad format (dcit201, 80.0) => ' . ($record->addScore('dcit201', 80.0) ? 'true' : 'false') . "\n";

// 3. Average and grades
echo "\n=== Summary & Grades ===\n";
echo "Course count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'DCIT 203', 'DCIT 205', 'DCIT 207', 'STAT 112'] as $code) {
    $score = $record->getScore($code);
    $scoreDisplay = $score === null ? 'none' : number_format($score, 1);
    echo "{$code}: score={$scoreDisplay}, grade={$record->getGrade($code)}\n";
}

// 4. Encapsulation & immutability checks
echo "\n=== Guardrail Checks (try/catch) ===\n";

try {
    $record->setName('   ');
    echo "FAIL: Empty name was accepted.\n";
} catch (Throwable $e) {
    echo 'PASS (empty name rejected): ' . $e->getMessage() . "\n";
}

try {
    // Private property cannot be read from outside the class
    $property = 'scores';
    $scores = $record->{$property};
    echo "FAIL: \$scores was accessible.\n";
} catch (Throwable $e) {
    echo 'PASS ($scores blocked): ' . $e->getMessage() . "\n";
}

try {
    // Readonly property cannot be reassigned after construction
    $property = 'studentId';
    $record->{$property} = '87654321';
    echo "FAIL: \$studentId was modified.\n";
} catch (Throwable $e) {
    echo 'PASS ($studentId readonly): ' . $e->getMessage() . "\n";
}