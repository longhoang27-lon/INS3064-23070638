<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 09 - Exercise A: Safe Form Processing with try-catch-finally
 *             Every check throws an Exception; one catch block shows the message,
 *             and finally always records that the attempt finished.
 */
date_default_timezone_set('Asia/Ho_Chi_Minh');

$success        = false;
$successMessage = '';
$errorMessage   = '';
$processingLog  = '';
$username       = '';
$email          = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Keep the submitted values so the form can be filled again
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    try {
        // Step 1: nothing may be empty
        if ($username === '' || $email === '' || $password === '' || $confirm === '') {
            throw new Exception("All fields are required.");
        }

        // Step 2: email format
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new Exception("Please enter a valid email address.");
        }

        // Step 3: password length
        if (strlen($password) < 8) {
            throw new Exception("Password must be at least 8 characters.");
        }

        // Step 4: both passwords must match
        if ($password !== $confirm) {
            throw new Exception("Passwords do not match.");
        }

        // Step 5: pretend "admin" already exists in the database
        if ($username === 'admin') {
            throw new Exception("Username 'admin' is already taken.");
        }

        // Step 6: pretend the database save fails for usernames starting with "error_"
        if (str_starts_with($username, 'error_')) {
            throw new Exception("Failed to save user to database.");
        }

        // Step 7: no exception was thrown, so registration worked
        $success        = true;
        $successMessage = "User '$username' registered successfully!";
    } catch (Exception $e) {
        // One place to turn any problem into a friendly message
        $errorMessage = $e->getMessage();
    } finally {
        // Runs after try OR catch, so it is always shown
        $processingLog = "Processing attempt completed at " . date('H:i:s');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session 09 — Safe Form Processing</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 0 16px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 9px 20px; }
        .success-panel { background: #d4edda; border: 1px solid #28a745; padding: 15px; border-radius: 4px; margin-bottom: 15px; }
        .error-panel   { background: #f8d7da; border: 1px solid #dc3545; padding: 15px; border-radius: 4px; margin-bottom: 15px; }
        .log-panel     { background: #e2e3e5; border: 1px solid #6c757d; padding: 10px; border-radius: 4px; margin-top: 15px; font-size: 0.85em; color: #555; }
        .hint { font-size: 0.85em; color: #666; }
    </style>
</head>
<body>
    <h1>🔐 Safe Registration</h1>

    <?php if ($success): ?>
        <div class="success-panel">✅ <?= htmlspecialchars($successMessage) ?></div>
    <?php endif; ?>

    <?php if ($errorMessage !== ''): ?>
        <div class="error-panel">❌ <?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password">
        </div>
        <button type="submit">Register</button>
    </form>

    <?php if ($processingLog !== ''): ?>
        <div class="log-panel">📋 <?= htmlspecialchars($processingLog) ?></div>
    <?php endif; ?>

    <p class="hint">Try: empty form, password "123", username "admin", username "error_test".</p>
</body>
</html>
