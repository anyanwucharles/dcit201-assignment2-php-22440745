<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 1

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22440745', '  Anyanwu Charles Chisom  ');
echo "Student: {$record->getName()} (ID: {$record->studentId})\n";
echo "Initial average: {$record->getAverage()} | Count: {$record->getCourseCount()}\n\n";

// Valid scores
var_dump([
    'DCIT 201 (82.5)' => $record->addScore('DCIT 201', 82.5),
    'MATH 223 (76.0)' => $record->addScore('MATH 223', 76.0),
    'STAT 221 (44.0)' => $record->addScore('STAT 221', 44.0),
]);

// Rejected scores: > 100, duplicate, bad format
var_dump([
    'Over 100 (105.0)' => $record->addScore('DCIT 203', 105.0),
    'Duplicate (DCIT 201)' => $record->addScore('DCIT 201', 90.0),
    'Bad format (dcit201)' => $record->addScore('dcit201', 80.0),
]);

echo "\nCount: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "Grades:\n";
echo "  DCIT 201: " . $record->getGrade('DCIT 201') . "\n";
echo "  MATH 223: " . $record->getGrade('MATH 223') . "\n";
echo "  STAT 221: " . $record->getGrade('STAT 221') . "\n";
echo "  DCIT 205 (missing): " . $record->getGrade('DCIT 205') . "\n\n";

// Empty name rejected
try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

// $scores cannot be accessed from outside
try {
    $propertyName = 'scores';
    $scores = $record->{$propertyName};
} catch (Throwable $e) {
    echo "External \$scores access blocked: " . $e->getMessage() . "\n";
}

// $studentId is read-only; reassignment outside StudentRecord is blocked
try {
    $property = new ReflectionProperty($record, 'studentId');
    $property->setValue($record, '99999999');
    echo "Reassigning \$studentId unexpectedly succeeded\n";
} catch (Throwable $e) {
    echo "Reassigning \$studentId blocked: " . $e->getMessage() . "\n";
}