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
?>