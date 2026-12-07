<?php
session_start();

if (!isset($_SESSION["username"])) {
    $_SESSION["username"] = "Rimjhim";
}

echo "<h1>PHP Session Example</h1>";

if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();

    echo "<p>You have been logged out.</p>";
    echo '<a href="session.php">Start a new session</a>';
} else {
    echo "<p>Welcome, "
        . htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8')
        . "!</p>";

    echo "<p>Your session is active.</p>";
    echo '<a href="session.php?logout=1">Logout</a>';
}