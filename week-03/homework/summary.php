<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 03 - Homework 03: Registration + Survey (page 3 of 3)
 *             Shows everything stored in the session. "Start Over" destroys
 *             the session and returns to register.php.
 */
session_start();

// "Start Over" is a POST so the session is not destroyed by just visiting a link
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["start_over"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: register.php");
    exit;
}

// Guard: both parts of the data must exist
if (!isset($_SESSION["registration"], $_SESSION["survey"])) {
    header("Location: register.php");
    exit;
}

$registration = $_SESSION["registration"];
$survey       = $_SESSION["survey"];

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="steps">1. Register &rarr; 2. Survey &rarr; <span class="active">3. Summary</span></div>

        <p class="thanks">Thank you, <strong><?= e($registration["full_name"]) ?></strong>! Here is everything you told us.</p>

        <h2>Registration</h2>
        <table>
            <tr><th>Full Name</th><td><?= e($registration["full_name"]) ?></td></tr>
            <tr><th>Email</th><td><?= e($registration["email"]) ?></td></tr>
            <tr><th>Age</th><td><?= e($registration["age"]) ?></td></tr>
            <tr><th>Gender</th><td><?= e($registration["gender"]) ?></td></tr>
        </table>

        <h2>Survey</h2>
        <table>
            <tr><th>Favorite Language</th><td><?= e($survey["language"]) ?></td></tr>
            <tr><th>Experience Level</th><td><?= e($survey["level"]) ?></td></tr>
            <tr>
                <th>Interests</th>
                <td>
                    <ul style="margin:0;padding-left:18px;">
                        <?php foreach ($survey["interests"] as $interest): ?>
                            <li><?= e($interest) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </td>
            </tr>
        </table>

        <form method="post" action="summary.php">
            <button type="submit" name="start_over" value="1" class="btn">Start Over</button>
        </form>
    </div>
</body>
</html>
