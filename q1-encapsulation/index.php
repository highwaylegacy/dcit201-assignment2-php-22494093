<?php
declare(strict_types=1);

// Name: Osei Bonsu Theophilus
// Student ID: 22494093
// Question 1 - Encapsulation (Student Academic Record) test program

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22494093', 'Osei Bonsu Theophilus');
echo "Student: {$record->getName()} (ID: {$record->studentId})\n\n";

echo "--- Adding valid scores ---\n";
var_dump($record->addScore('DCIT 201', 85.5));
var_dump($record->addScore('DCIT 203', 72.0));
var_dump($record->addScore('MATH 223', 64.0));

echo "\n--- Rejecting invalid scores ---\n";
echo "Score > 100        : ";
var_dump($record->addScore('DCIT 205', 105.0));
echo "Duplicate course   : ";
var_dump($record->addScore('DCIT 201', 90.0));
echo "Bad course format  : ";
var_dump($record->addScore('dcit201', 80.0));

echo "\n--- Summary ---\n";
echo "Course count : " . $record->getCourseCount() . "\n";
echo "Average      : " . $record->getAverage() . "\n";
echo "DCIT 201     : " . $record->getScore('DCIT 201') . " -> Grade " . $record->getGrade('DCIT 201') . "\n";
echo "DCIT 203     : " . $record->getScore('DCIT 203') . " -> Grade " . $record->getGrade('DCIT 203') . "\n";
echo "MATH 223     : " . $record->getScore('MATH 223') . " -> Grade " . $record->getGrade('MATH 223') . "\n";
echo "DCIT 999     : Grade " . $record->getGrade('DCIT 999') . "\n";

echo "\n--- Encapsulation checks (try/catch) ---\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name caught: " . $e->getMessage() . "\n";
}

try {
    $scores = $record->scores;
} catch (Error $e) {
    echo "Private \$scores access caught: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Readonly \$studentId modification caught: " . $e->getMessage() . "\n";
}
