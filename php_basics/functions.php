<?php

echo "<h1>PHP Functions</h1>";

// 1. Simple Function
function greetUser() {
    echo "Welcome to PHP Programming!<br>";
}

greetUser();

// 2. Function with Parameters
function greetStudent($name) {
    echo "Hello, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "!<br>";
}

greetStudent("Rimjhim");

// 3. Function with Return Value
function calculateTotal($price, $quantity) {
    return $price * $quantity;
}

$total = calculateTotal(250, 3);

echo "Total Amount: ₹" . $total . "<br>";

// 4. Function with Multiple Parameters
function calculateAverage($mark1, $mark2, $mark3) {
    return ($mark1 + $mark2 + $mark3) / 3;
}

$average = calculateAverage(85, 90, 80);

echo "Average Marks: " . $average . "<br>";

// 5. Function with Default Parameter
function welcomeMessage($name = "Guest") {
    echo "Welcome, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "!<br>";
}

welcomeMessage();
welcomeMessage("Rimjhim");

?>