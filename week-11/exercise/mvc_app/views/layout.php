<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise B - shared layout
 *             Needs $pageTitle and $view (path of the page view, or null for 404).
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | MVC Store</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #1e293b; }
        nav { background: #1e3a8a; padding: 14px 24px; display: flex; gap: 20px; align-items: center; }
        nav a { color: #fff; text-decoration: none; font-weight: bold; }
        main { max-width: 900px; margin: 30px auto; padding: 0 16px; min-height: 60vh; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
        .card { background: #fff; border-radius: 8px; padding: 18px; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
        .card h2 { margin: 0 0 8px; font-size: 18px; }
        .price { color: #15803d; font-weight: bold; }
        .btn { display: inline-block; margin-top: 12px; padding: 8px 14px; background: #2563eb; color: #fff; border-radius: 6px; text-decoration: none; }
        .notice { background: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; }
        footer { text-align: center; padding: 20px; color: #64748b; font-size: 14px; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">MVC Store</a>
        <a href="index.php?action=list">Products</a>
    </nav>
    <main>
        <?php if ($view !== null): ?>
            <?php require $view; ?>
        <?php else: ?>
            <div class="notice">
                <h1>404 — Page not found</h1>
                <p><a href="index.php">Back to the product list</a></p>
            </div>
        <?php endif; ?>
    </main>
    <footer>&copy; <?= date('Y') ?> MVC Store · Pham Hoang Long (23070638)</footer>
</body>
</html>
