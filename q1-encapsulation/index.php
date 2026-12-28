<?php
/*
Jerry Oberko
22485768
Question 1 Encapsulation
*/
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

header('Content-Type: text/plain');

function show(string $label, bool $added): void
{
    echo $label . ": " . ($added ? "added" : "rejected") . PHP_EOL;
}

$student = new StudentRecord("11012345", "  Ama Mensah  ");

echo "ID: {$student->studentId}" . PHP_EOL;
echo "Name: {$student->getName()}" . PHP_EOL . PHP_EOL;

show("DCIT 201 (85)", $student->addScore("DCIT 201", 85));
show("DCIT 203 (72.5)", $student->addScore("DCIT 203", 72.5));
show("MATH 223 (58)", $student->addScore("MATH 223", 58));
show("STAT 221 (101)", $student->addScore("STAT 221", 101));
show("DCIT 201 again (90)", $student->addScore("DCIT 201", 90));
show("dcit201 (60)", $student->addScore("dcit201", 60));

echo PHP_EOL . "Courses: {$student->getCourseCount()}" . PHP_EOL;
echo "Average: {$student->getAverage()}" . PHP_EOL;
echo "DCIT 201 score: {$student->getScore('DCIT 201')}" . PHP_EOL . PHP_EOL;

foreach (["DCIT 201", "DCIT 203", "MATH 223", "STAT 221"] as $course) {
    echo "{$course} grade: {$student->getGrade($course)}" . PHP_EOL;
}

echo PHP_EOL;

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}" . PHP_EOL;
}

try {
    $student->scores["DCIT 205"] = 100;
} catch (Error $e) {
    echo "Private access: {$e->getMessage()}" . PHP_EOL;
}

try {
    $student->studentId = "99999999";
} catch (Error $e) {
    echo "Readonly change: {$e->getMessage()}" . PHP_EOL;
}

try {
    new StudentRecord("123", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}" . PHP_EOL;
}
