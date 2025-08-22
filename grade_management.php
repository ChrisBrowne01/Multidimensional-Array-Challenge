<?php
/**
 * Project Name: Multidimensional Array Challenge
 * Description: This activity demonstrates working with multidimensional arrays in PHP 
 * by creating a simple grade management system for a class.
 */

// 1. Define the multidimensional array with at least 5 students
$studentGrades = [
    'Alice' => [
        'Math' => 85,
        'English' => 92,
        'Science' => 78
    ],
    'Bob' => [
        'Math' => 75,
        'English' => 88,
        'Science' => 95
    ],
    'Charlie' => [
        'Math' => 95,
        'English' => 80,
        'Science' => 88
    ],
    'Diana' => [
        'Math' => 65,
        'English' => 75,
        'Science' => 82
    ],
    'Eve' => [
        'Math' => 90,
        'English' => 85,
        'Science' => 91
    ]
];

// 2. Implement the functions

/**
 * Calculates the average grade for a specific student.
 *
 * @param array $grades The multidimensional array of student grades.
 * @param string $studentName The name of the student.
 * @return float|null The average grade, or null if the student is not found.
 */
function calculateAverage($grades, $studentName) {
    if (isset($grades[$studentName])) {
        $studentScores = $grades[$studentName];
        $total = array_sum($studentScores);
        $count = count($studentScores);
        return $total / $count;
    }
    return null;
}

/**
 * Finds the name of the student with the highest grade in a specific subject.
 *
 * @param array $grades The multidimensional array of student grades.
 * @param string $subject The name of the subject.
 * @return string|null The name of the top student, or null if the subject is not found.
 */
function findTopStudent($grades, $subject) {
    $topScore = -1;
    $topStudent = null;

    foreach ($grades as $studentName => $subjects) {
        if (isset($subjects[$subject])) {
            $score = $subjects[$subject];
            if ($score > $topScore) {
                $topScore = $score;
                $topStudent = $studentName;
            }
        }
    }
    return $topStudent;
}

/**
 * Calculates the class average for a specific subject.
 *
 * @param array $grades The multidimensional array of student grades.
 * @param string $subject The name of the subject.
 * @return float|null The class average, or null if the subject is not found.
 */
function classAverage($grades, $subject) {
    $subjectScores = [];
    foreach ($grades as $studentName => $subjects) {
        if (isset($subjects[$subject])) {
            $subjectScores[] = $subjects[$subject];
        }
    }

    if (count($subjectScores) > 0) {
        $total = array_sum($subjectScores);
        $count = count($subjectScores);
        return $total / $count;
    }
    return null;
}

/**
 * Sorts students by their overall average grade in descending order.
 *
 * @param array $grades The multidimensional array of student grades.
 * @return array The sorted array of students and their grades.
 */
function sortStudentsByOverallAverage($grades) {
    $averages = [];
    foreach ($grades as $studentName => $subjects) {
        $total = array_sum($subjects);
        $count = count($subjects);
        $averages[$studentName] = $total / $count;
    }
    
    // Sort the averages in descending order
    arsort($averages);
    
    // Rebuild the studentGrades array based on the sorted averages
    $sortedGrades = [];
    foreach ($averages as $studentName => $average) {
        $sortedGrades[$studentName] = $grades[$studentName];
    }

    return $sortedGrades;
}

// 3. Display the results of each function call and test with different inputs

echo "<h2>Student Grade Management System</h2>";
echo "<h3>Initial Grades:</h3>";
echo "<pre>";
print_r($studentGrades);
echo "</pre>";

echo "<hr>";

// Test calculateAverage()
$student = 'Bob';
$average = calculateAverage($studentGrades, $student);
echo "<h3>1. Calculate Average</h3>";
if ($average !== null) {
    echo "The average grade for " . $student . " is: " . number_format($average, 2) . "<br>";
} else {
    echo "Student " . $student . " not found.<br>";
}

echo "<hr>";

// Test findTopStudent()
$subject = 'Math';
$topStudent = findTopStudent($studentGrades, $subject);
echo "<h3>2. Find Top Student</h3>";
if ($topStudent !== null) {
    echo "The top student in " . $subject . " is: " . $topStudent . "<br>";
} else {
    echo "Subject " . $subject . " not found.<br>";
}

echo "<hr>";

// Test classAverage()
$subject = 'Science';
$classAvg = classAverage($studentGrades, $subject);
echo "<h3>3. Class Average</h3>";
if ($classAvg !== null) {
    echo "The class average for " . $subject . " is: " . number_format($classAvg, 2) . "<br>";
} else {
    echo "Subject " . $subject . " not found.<br>";
}

echo "<hr>";

// Test sortStudentsByOverallAverage()
$sortedStudents = sortStudentsByOverallAverage($studentGrades);
echo "<h3>4. Sort Students by Overall Average</h3>";
echo "Students sorted by overall average (highest to lowest):<br>";
echo "<pre>";
print_r($sortedStudents);
echo "</pre>";

?>