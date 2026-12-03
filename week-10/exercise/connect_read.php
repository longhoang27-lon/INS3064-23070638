<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 10 - Exercise A: Connect & Read
 *             PDO connection inside try-catch, read all products sorted by name.
 *             Run setup.sql first.
 */

$host     = 'localhost';
$dbname   = 'store_db';
$username = 'root';
$password = '';

$products = [];
$dbError  = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // errors become exceptions
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // rows as ['column' => value]
        ]
    );

    // No user input in this query, but prepare/execute is a good habit
    $stmt = $pdo->prepare("SELECT id, name, price, stock, category FROM products ORDER BY name ASC");
    $stmt->execute();
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    // The real message goes to the PHP error log, the user sees a friendly one
    error_log('store_db connection failed: ' . $e->getMessage());
    $dbError = "Database connection failed. Please try again later.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session 10 — Product List</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 16px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #4a90d9; color: white; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        tr:hover { background-color: #e8f0fe; }
        .price { text-align: right; }
        .stock { text-align: center; }
        .error { background: #f8d7da; border: 1px solid #dc3545; padding: 15px; border-radius: 4px; }
        .count { color: #666; font-size: 0.9em; margin-top: 5px; }
    </style>
</head>
<body>
    <h1>📦 Product Catalog</h1>

    <?php if ($dbError !== ''): ?>
        <div class="error">❌ <?= htmlspecialchars($dbError) ?></div>
    <?php else: ?>
        <p class="count"><?= count($products) ?> product(s) found</p>

        <?php if (empty($products)): ?>
            <p>No products found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Category</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= (int) $product['id'] ?></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td class="price">$<?= number_format((float) $product['price'], 2) ?></td>
                            <td class="stock"><?= (int) $product['stock'] ?></td>
                            <td><?= htmlspecialchars($product['category'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
