<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Exercise 13 - shared header (nav shows the username when logged in)
 *             Needs $pageTitle.
 */
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Auth App') ?> | Auth App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
    <a href="dashboard.php" class="brand">🔐 Auth App</a>
    <div>
        <?php if (isLoggedIn()): ?>
            <span>👤 <?= e($_SESSION['username']) ?> (<?= e($_SESSION['role']) ?>)</span>
            <?php if ($_SESSION['role'] === 'admin'): ?><a href="admin_dashboard.php">Admin</a><?php endif; ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a> | <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>
<main>
<?php if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
