<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 03 - Exercise C (bonus): "Login Form"
 *             Hard-coded login with a session counter that locks after 3 failures.
 */
session_start();

$validUser   = "admin";
$validPass   = "123456";
$maxAttempts = 3;

// First visit: start the counter at 0
if (!isset($_SESSION["attempts"])) {
    $_SESSION["attempts"] = 0;
}

// "Reset Attempts" link: ?reset=1
if (isset($_GET["reset"])) {
    $_SESSION["attempts"] = 0;
    unset($_SESSION["logged_in_user"]);
    header("Location: login.php");
    exit;
}

$message     = "";
$messageType = "";
$username    = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($_SESSION["attempts"] >= $maxAttempts) {
        // Already locked: do not even check the password
        $message     = "Account locked after $maxAttempts failed attempts.";
        $messageType = "error";
    } elseif ($username === $validUser && $password === $validPass) {
        $_SESSION["attempts"]       = 0;
        $_SESSION["logged_in_user"] = $username;
        $message     = "Login successful. Welcome, $username!";
        $messageType = "success";
    } else {
        $_SESSION["attempts"]++;
        $remaining = $maxAttempts - $_SESSION["attempts"];

        if ($remaining > 0) {
            $message = "Wrong username or password. You have $remaining attempt(s) left.";
        } else {
            $message = "Account locked after $maxAttempts failed attempts.";
        }
        $messageType = "error";
    }
}

$locked = $_SESSION["attempts"] >= $maxAttempts;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f3f5; margin: 0; padding: 60px 16px; }
        .card { max-width: 360px; margin: 0 auto; background: #fff; padding: 24px 28px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; margin-top: 4px; }
        input:disabled, button:disabled { background: #e9ecef; cursor: not-allowed; }
        button { width: 100%; margin-top: 18px; padding: 10px; background: #1c7ed6; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        .msg { padding: 10px 14px; border-radius: 4px; margin-bottom: 12px; }
        .success { background: #d3f9d8; color: #2b8a3e; }
        .error   { background: #ffe3e3; color: #c92a2a; }
        .info { font-size: 0.85em; color: #666; margin-top: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Login</h1>

        <?php if ($message !== ""): ?>
            <div class="msg <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?= htmlspecialchars($username) ?>" <?= $locked ? "disabled" : "" ?>>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" <?= $locked ? "disabled" : "" ?>>

            <button type="submit" <?= $locked ? "disabled" : "" ?>>Log in</button>
        </form>

        <p class="info">
            Failed attempts: <?= $_SESSION["attempts"] ?> / <?= $maxAttempts ?>
            &middot; <a href="login.php?reset=1">Reset Attempts</a>
        </p>
    </div>
</body>
</html>
