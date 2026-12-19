
<?php
// Week 3 - Day 1: PHP Form Handling

$name = "";
$email = "";
$course = "";
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect and sanitise input
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $course = trim($_POST["course"] ?? "");

    // Server-side validation
    if ($name === "") {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($course === "") {
        $errors[] = "Please select a course.";
    }

    // Display success message
    if (empty($errors)) {
        $success = "Registration successful!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
</head>
<body>

    <h1>Student Registration Form</h1>

    <?php if (!empty($errors)): ?>
        <h3>Please correct these errors:</h3>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($success !== ""): ?>
        <h3><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></h3>
        <p>Name: <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Email: <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Course: <?= htmlspecialchars($course, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">Full Name:</label><br>
        <input type="text" id="name" name="name"
               value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
        <br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        <br><br>

        <label for="course">Course:</label><br>
        <select id="course" name="course">
            <option value="">Select a course</option>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="BCom">BCom</option>
        </select>
        <br><br>

        <button type="submit">Register</button>
    </form>

</body>
</html>
