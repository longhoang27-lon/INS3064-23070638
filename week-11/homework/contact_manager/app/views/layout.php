<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - shared layout
 *             Top bar, flash message and footer around every page.
 *             $viewFile is the page view chosen by the controller.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Contact Manager') ?> | Contact Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">📇 Contact Manager</a>
        <div class="nav-links">
            <a href="index.php">All contacts</a>
            <a href="index.php?route=create" class="btn btn-small">+ Add New Contact</a>
        </div>
    </nav>

    <main class="container">
        <?php if (!empty($flash)): ?>
            <div class="flash flash-<?= e(in_array($flash['type'], ['success', 'error', 'warning'], true) ? $flash['type'] : 'success') ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php require $viewFile; ?>
    </main>

    <footer class="footer">
        INS3064 &middot; Homework 11 (OOP + MVC) &middot; Pham Hoang Long (23070638)
    </footer>
</body>
</html>
