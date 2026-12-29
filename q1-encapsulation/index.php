<?php
declare(strict_types=1);

/*
 Name: Mawulawoe Kodjo Kulekpo
 Student ID: 22486702
 Question: 1 - Encapsulation Test
*/

require_once 'StudentRecord.php';

// Create a student record
$student = new StudentRecord("22486702", "Mawulawoe Kodjo Kulekpo");

echo "STUDENT ACADEMIC RECORD\n";
echo "-----------------------\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Test valid scores
echo "ADDING SCORES\n";
echo "DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85.0));

echo "MATH 223: ";
var_dump($student->addScore("MATH 223", 94.0));

echo "DCIT 203: ";
var_dump($student->addScore("DCIT 203", 89.0));

// Test invalid score
echo "\nTESTING INVALID ENTRIES\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 207", 105.0));

// Test duplicate course
echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90.0));

// Test invalid course code
echo "Invalid course code: ";
var_dump($student->addScore("dcit201", 80.0));

// Display record information
echo "\nACADEMIC SUMMARY\n";
echo "----------------\n";

echo "Number of courses: " . $student->getCourseCount() . "\n";
echo "Average score: " . $student->getAverage() . "\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 223 Grade: " . $student->getGrade("MATH 223") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "Unknown course Grade: " . $student->getGrade("DCIT 209") . "\n";

// Test empty name rejection
echo "\nTESTING ENCAPSULATION\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

// Test private scores access
try {
    $student->scores = [];
} catch (Error $e) {
    echo "Private scores protected: " . $e->getMessage() . "\n";
}

// Test readonly student ID
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly student ID protected: " . $e->getMessage() . "\n";
}

// Test invalid student ID
try {
    $invalidStudent = new StudentRecord("12345", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Invalid student ID rejected: " . $e->getMessage() . "\n";
}