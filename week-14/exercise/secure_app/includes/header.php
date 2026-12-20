<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 - shared header (nav + one-time flash message)
 *             Needs $pageTitle. Logout is a POST form with a CSRF token.
 */
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Secure App') ?> | Secure App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
    <a href="dashboard.php" class="brand">🛡️ Secure App</a>
    <div class="nav-links">
        <?php if (isLoggedIn()): ?>
            <span>👤 <?= e($_SESSION['username']) ?></span>
            <a href="dashboard.php">Dashboard</a>
            <a href="uploads_form.php">Upload</a>
            <a href="audit/secure_version.php">Audit (C)</a>
            <form method="POST" action="logout.php" class="inline-form">
                <?= csrfField() ?>
                <button type="submit" class="link-button">Logout</button>
            </form>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>
<main>
<?php if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
        <?= e($flash['message']) ?>
        <?php if (!empty($flash['extra'])): ?>
            <ul>
                <?php foreach ($flash['extra'] as $line): ?>
                    <li><?= e($line) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php endif; ?>
