<?php

declare(strict_types=1);
/**
    *Dankwah Stephen offei
    *22442615
    *PHP q1 Encapsulation
*/
final class StudentRecord
{
    /** @var array<string, float> */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        if (preg_match('/^\d{8}$/', $this->studentId) !== 1) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($this->name);
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);

        if ($trimmed === '') {
            throw new InvalidArgumentException('Student name cannot be empty.');
        }

        $this->name = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1) {
            return false;
        }

        if ($score < 0.0 || $score > 100.0) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }

        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80.0 => 'A',
            $score >= 75.0 => 'B+',
            $score >= 70.0 => 'B',
            $score >= 65.0 => 'C+',
            $score >= 60.0 => 'C',
            $score >= 55.0 => 'D+',
            $score >= 50.0 => 'D',
            $score >= 45.0 => 'E',
            default => 'F',
        };
    }
}

// --- CLI Demo / Verification ---
$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Initial average: {$record->getAverage()}, count: {$record->getCourseCount()}\n";

var_dump($record->addScore('DCIT 201', 84.5));   // true
var_dump($record->addScore('DCIT 203', 76.0));   // true
var_dump($record->addScore('DCIT 205', 44.0));   // true
var_dump($record->addScore('DCIT 201', 90.0));   // false (duplicate)
var_dump($record->addScore('dcit 201', 80.0));   // false (invalid format)
var_dump($record->addScore('DCIT 207', 105.0));  // false (out of range)

echo 'DCIT 201: ' . ($record->getScore('DCIT 201') ?? 'N/A') . ' (' . $record->getGrade('DCIT 201') . ")\n";
echo 'DCIT 203: ' . ($record->getScore('DCIT 203') ?? 'N/A') . ' (' . $record->getGrade('DCIT 203') . ")\n";
echo 'DCIT 205: ' . ($record->getScore('DCIT 205') ?? 'N/A') . ' (' . $record->getGrade('DCIT 205') . ")\n";
echo 'DCIT 999: ' . ($record->getScore('DCIT 999') ?? 'N/A') . ' (' . $record->getGrade('DCIT 999') . ")\n";
echo "Courses: {$record->getCourseCount()}, Average: {$record->getAverage()}\n";

try {
    new StudentRecord('12345', 'Invalid ID Student');
} catch (InvalidArgumentException $e) {
    echo 'Expected error: ' . $e->getMessage() . "\n";
}