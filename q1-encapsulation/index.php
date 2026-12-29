<?php
// Name: Ingrid Affi Baah | Student ID: 22457182 | Question 1: Encapsulation
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

echo "=== Q1: Encapsulation ===\n";

// Create a valid record
$record = new StudentRecord("12345678", "  Ama Mensah  ");
echo "Student: {$record->getName()} (ID: {$record->studentId})\n";

// Valid scores
var_dump($record->addScore("DCIT 201", 85));   // true
var_dump($record->addScore("DCIT 202", 72));   // true
var_dump($record->addScore("DCIT 203", 58));   // true

// Rejections
var_dump($record->addScore("DCIT 204", 105));  // false: above 100
var_dump($record->addScore("DCIT 201", 90));   // false: duplicate
var_dump($record->addScore("dcit 201", 90));   // false: bad format
var_dump($record->addScore("DCIT201", 90));    // false: missing space

echo "Course count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "Grade DCIT 201: {$record->getGrade('DCIT 201')}\n";
echo "Grade DCIT 202: {$record->getGrade('DCIT 202')}\n";
echo "Grade DCIT 203: {$record->getGrade('DCIT 203')}\n";
echo "Grade DCIT 999: {$record->getGrade('DCIT 999')}\n"; // N/A

// Empty name is rejected
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

// Private $scores cannot be accessed from outside
try {
    echo $record->scores;
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

// Readonly $studentId cannot be changed
try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}