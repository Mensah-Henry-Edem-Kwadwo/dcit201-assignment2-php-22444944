<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 1: Encapsulation Testing

require_once 'StudentRecord.php';

$student = new StudentRecord("22444944", "Mensah Henry Edem Kwadwo");

echo "STUDENT ACADEMIC RECORD\n";
echo "=======================\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Adding valid scores
echo "Adding Scores:\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("MATH 122", 76.0));
var_dump($student->addScore("STAT 112", 68.0));

// Testing invalid entries
echo "\nTesting Invalid Entries:\n";

var_dump($student->addScore("DCIT 104", 105.0));
var_dump($student->addScore("DCIT 201", 90.0));
var_dump($student->addScore("DCIT201", 80.0));

// Average and course count
echo "\nAverage: " . $student->getAverage() . "\n";
echo "Number of Courses: " . $student->getCourseCount() . "\n";

// Grades
echo "\nGrades:\n";
echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 122: " . $student->getGrade("MATH 122") . "\n";
echo "STAT 112: " . $student->getGrade("STAT 112") . "\n";
echo "DCIT 103: " . $student->getGrade("DCIT 103") . "\n";

// Testing empty name
echo "\nTesting Empty Name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Testing private scores
echo "\nTesting Private Scores:\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores.\n";
}

// Testing readonly student ID
echo "\nTesting Readonly Student ID:\n";

try {
    $student->studentId = "22445070";
} catch (Error $e) {
    echo "Error: Student ID cannot be changed.\n";
}
