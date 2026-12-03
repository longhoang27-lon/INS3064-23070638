<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 10 - Homework 10: Contact Manager - shared page header
 *             Prints the top of every page and the flash message (then clears it).
 *             Each page sets $pageTitle before including this file.
 */
$pageTitle = $pageTitle ?? 'Contact Manager';

// Take the flash message out of the session so it is shown only once
$flashMessage = $_SESSION['message'] ?? null;
$flashType    = $_SESSION['message_type'] ?? 'success';
unset($_SESSION['message'], $_SESSION['message_type']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Contact Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">📇 Contact Manager</a>
        <div class="nav-links">
            <a href="index.php">All contacts</a>
            <a href="add.php" class="btn btn-small">+ Add New Contact</a>
        </div>
    </nav>

    <main class="container">
        <?php if ($flashMessage !== null): ?>
            <div class="flash flash-<?= e(in_array($flashType, ['success', 'error', 'warning'], true) ? $flashType : 'success') ?>">
                <?= e($flashMessage) ?>
            </div>
        <?php endif; ?>
