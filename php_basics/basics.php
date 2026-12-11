
<?php
// Week 3 - Day 1: PHP Fundamentals

echo "<h1>PHP Fundamentals</h1>";

// 1. Variables and Data Types
$name = "Rimjhim";
$age = 20;
$course = "BCA";
$percentage = 85.5;
$isStudent = true;

echo "<h2>1. Variables</h2>";
echo "Name: " . $name . "<br>";
echo "Age: " . $age . "<br>";
echo "Course: " . $course . "<br>";
echo "Percentage: " . $percentage . "%<br>";
echo "Student: " . ($isStudent ? "Yes" : "No") . "<br>";

// 2. Arrays
$skills = ["HTML", "CSS", "JavaScript", "PHP"];

echo "<h2>2. Arrays</h2>";
foreach ($skills as $skill) {
    echo htmlspecialchars($skill, ENT_QUOTES, 'UTF-8') . "<br>";
}

// Associative Array
$student = [
    "name" => "Rimjhim",
    "course" => "BCA",
    "semester" => 3
];

echo "<h2>3. Associative Array</h2>";
foreach ($student as $key => $value) {
    echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8')
        . ": "
        . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8')
        . "<br>";
}

// 4. Conditional Statements
$marks = 85;

echo "<h2>4. Conditional Statements</h2>";

if ($marks >= 90) {
    echo "Grade: A+";
} elseif ($marks >= 75) {
    echo "Grade: A";
} elseif ($marks >= 50) {
    echo "Grade: B";
} else {
    echo "Needs Improvement";
}

// 5. Loops
echo "<h2>5. For Loop</h2>";

for ($i = 1; $i <= 5; $i++) {
    echo "Number: $i<br>";
}

echo "<h2>6. While Loop</h2>";

$count = 1;

while ($count <= 3) {
    echo "Count: $count<br>";
    $count++;
}

?>
