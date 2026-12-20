<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 12 - Exercise 12 - dashboard.php (bonus C): aggregate statistics with SQL
 */

require_once __DIR__ . '/config.php';

// One prepared statement per statistic
$q = function (string $sql) use ($pdo) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt;
};

$summary = $q(
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(price * stock), 0) AS inventory_value,
            COALESCE(AVG(price), 0) AS avg_price,
            SUM(stock < 10) AS low_stock
     FROM products'
)->fetch();

$perCategory = $q(
    'SELECT c.name, COUNT(p.id) AS total
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY total DESC, c.name'
)->fetchAll();

$lowStock = $q(
    'SELECT p.name, c.name AS category, p.stock
     FROM products p JOIN categories c ON c.id = p.category_id
     WHERE p.stock < 10
     ORDER BY p.stock'
)->fetchAll();

$mostExpensive = $q(
    'SELECT p.name, p.price, c.name AS category
     FROM products p JOIN categories c ON c.id = p.category_id
     WHERE p.price = (SELECT MAX(price) FROM products)
     LIMIT 1'
)->fetch();

$maxCount = max(1, ...array_map(fn($r) => (int) $r['total'], $perCategory ?: [['total' => 1]]));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require __DIR__ . '/_nav.php'; ?>
<main>
    <h1>📊 Inventory Dashboard</h1>

    <div class="cards">
        <div class="card"><span>Total products</span><strong><?= (int) $summary['total'] ?></strong></div>
        <div class="card"><span>Inventory value</span><strong>$<?= number_format((float) $summary['inventory_value'], 2) ?></strong></div>
        <div class="card"><span>Average price</span><strong>$<?= number_format((float) $summary['avg_price'], 2) ?></strong></div>
        <div class="card card-warn"><span>Low stock (&lt; 10)</span><strong><?= (int) $summary['low_stock'] ?></strong></div>
    </div>

    <?php if ($mostExpensive): ?>
        <div class="highlight">
            💎 Most expensive: <strong><?= e($mostExpensive['name']) ?></strong>
            (<?= e($mostExpensive['category']) ?>) — $<?= number_format((float) $mostExpensive['price'], 2) ?>
        </div>
    <?php endif; ?>

    <h2>Products per category</h2>
    <table>
        <thead><tr><th>Category</th><th>Products</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($perCategory as $row): ?>
            <tr>
                <td><?= e($row['name']) ?></td>
                <td><?= (int) $row['total'] ?></td>
                <td><progress max="<?= $maxCount ?>" value="<?= (int) $row['total'] ?>"></progress></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>⚠️ Low stock alert</h2>
    <?php if (!$lowStock): ?>
        <p>All products have 10 or more in stock.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Product</th><th>Category</th><th>Stock</th></tr></thead>
            <tbody>
            <?php foreach ($lowStock as $row): ?>
                <tr class="low"><td><?= e($row['name']) ?></td><td><?= e($row['category']) ?></td><td><?= (int) $row['stock'] ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
</body>
</html>
