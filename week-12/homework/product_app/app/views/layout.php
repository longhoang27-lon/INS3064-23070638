<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 12 - Homework 12: Product Management - shared responsive layout
 *             Navigation, one-time flash message, the page view, footer.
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
            <a href="<?= e(url('products')) ?>">Products</a>
            <a href="<?= e(url('categories')) ?>">Categories</a>
            <a href="<?= e(url('products/create')) ?>" class="btn btn-small">+ Add Product</a>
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
        INS3064 &middot; Homework 12 (Product Management) &middot; Pham Hoang Long (23070638)
    </footer>
</body>
</html>
