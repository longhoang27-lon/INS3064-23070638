<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 03 - Homework 03: Registration + Survey (page 1 of 3)
 *             Registration form with server-side validation. On success the data
 *             is stored in the session and the user goes to survey.php.
 */
session_start();

$genders = ["Male", "Female", "Other"];

// Values to show in the form (passwords are never re-filled)
$fullName = "";
$email    = "";
$age      = "";
$gender   = "";
$errors   = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm_password"] ?? "";
    $age      = trim($_POST["age"] ?? "");
    $gender   = $_POST["gender"] ?? "";

    // Full name: required
    if ($fullName === "") {
        $errors["full_name"] = "Full name is required.";
    }

    // Email: required + valid format
    if ($email === "") {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    }

    // Password: at least 6 characters
    if (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters.";
    }

    // Confirm password: must match
    if ($confirm === "") {
        $errors["confirm_password"] = "Please confirm your password.";
    } elseif ($confirm !== $password) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    // Age: whole number between 10 and 100
    if ($age === "") {
        $errors["age"] = "Age is required.";
    } elseif (filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 10, "max_range" => 100]]) === false) {
        $errors["age"] = "Age must be a whole number between 10 and 100.";
    }

    // Gender: must be one of the radio values
    if (!in_array($gender, $genders, true)) {
        $errors["gender"] = "Please choose a gender.";
    }

    if (empty($errors)) {
        // Only the data we need later is stored; the password is not kept in plain text
        $_SESSION["registration"] = [
            "full_name" => $fullName,
            "email"     => $email,
            "age"       => (int) $age,
            "gender"    => $gender,
        ];
        unset($_SESSION["survey"]); // a new registration starts a new survey

        header("Location: survey.php");
        exit;
    }
} elseif (isset($_SESSION["registration"])) {
    // Coming back to this page: show what was entered before
    $fullName = $_SESSION["registration"]["full_name"];
    $email    = $_SESSION["registration"]["email"];
    $age      = (string) $_SESSION["registration"]["age"];
    $gender   = $_SESSION["registration"]["gender"];
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// Print the error under a field (if there is one)
function showError(array $errors, string $field): void
{
    if (isset($errors[$field])) {
        echo '<div class="error">' . e($errors[$field]) . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="steps"><span class="active">1. Register</span> &rarr; 2. Survey &rarr; 3. Summary</div>
        <h1>Create an account</h1>

        <form method="post" action="register.php" novalidate>
            <div class="field">
                <label class="title" for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?= e($fullName) ?>"
                       class="<?= isset($errors["full_name"]) ? "invalid" : "" ?>" required>
                <?php showError($errors, "full_name"); ?>
            </div>

            <div class="field">
                <label class="title" for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>"
                       class="<?= isset($errors["email"]) ? "invalid" : "" ?>" required>
                <?php showError($errors, "email"); ?>
            </div>

            <div class="field">
                <label class="title" for="password">Password</label>
                <input type="password" id="password" name="password" minlength="6"
                       class="<?= isset($errors["password"]) ? "invalid" : "" ?>" required>
                <?php showError($errors, "password"); ?>
            </div>

            <div class="field">
                <label class="title" for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password"
                       class="<?= isset($errors["confirm_password"]) ? "invalid" : "" ?>" required>
                <?php showError($errors, "confirm_password"); ?>
            </div>

            <div class="field">
                <label class="title" for="age">Age</label>
                <input type="number" id="age" name="age" min="10" max="100" value="<?= e($age) ?>"
                       class="<?= isset($errors["age"]) ? "invalid" : "" ?>" required>
                <?php showError($errors, "age"); ?>
            </div>

            <div class="field">
                <span class="title" style="font-weight:bold;">Gender</span>
                <div class="options">
                    <?php foreach ($genders as $option): ?>
                        <label>
                            <input type="radio" name="gender" value="<?= $option ?>"
                                <?= $gender === $option ? "checked" : "" ?>> <?= $option ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php showError($errors, "gender"); ?>
            </div>

            <button type="submit" class="btn">Next: Survey &rarr;</button>
        </form>
    </div>
</body>
</html>
