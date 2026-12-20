<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Product Management - shared responsive layout
 *             Navigation (different for guests and logged-in users),
 *             one-time flash message, the page view, footer.
 *             $viewFile is the page chosen by the controller.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Product Manager') ?> | Product Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="<?= e(url()) ?>" class="brand">🛒 Product Manager</a>
        <div class="nav-links">
            <?php if (\App\Core\Auth::check()): ?>
                <a href="<?= e(url('products')) ?>">Products</a>
                <a href="<?= e(url('categories')) ?>">Categories</a>
                <a href="<?= e(url('products/create')) ?>" class="btn btn-small">+ Add Product</a>
                <a href="<?= e(url('profile')) ?>" class="user-link">👤 <?= e(\App\Core\Auth::username()) ?></a>
                <a href="<?= e(url('password')) ?>">Change password</a>
                <!-- Logout is a POST form: a plain link could be triggered by another site -->
                <form method="post" action="<?= e(url('logout')) ?>" class="inline-form">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="btn btn-small btn-grey">Log out</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('login')) ?>">Log in</a>
                <a href="<?= e(url('register')) ?>" class="btn btn-small">Register</a>
            <?php endif; ?>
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
        INS3064 &middot; Homework 14 (Secured Product Management) &middot; Pham Hoang Long (23070638)
    </footer>
</body>
</html>
