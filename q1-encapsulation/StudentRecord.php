<?php

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/D', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode)
            || $score < 0 || $score > 100
            || isset($this->scores[$courseCode])) {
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
        if (!$this->scores) {
            return 0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        return match (true) {
            $score === null => 'N/A',
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}

$record = new StudentRecord('10123456', 'Ama Mensah');

$attempts = [
    ['DCIT 201', 85],
    ['STAT 112', 72.5],
    ['ECON 102', 64],
    ['UGBS 104', 120],
    ['DCIT 201', 90],
    ['dcit201', 50],
];

foreach ($attempts as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "Name: {$record->getName()}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'STAT 112', 'ECON 102', 'MATH 101'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
