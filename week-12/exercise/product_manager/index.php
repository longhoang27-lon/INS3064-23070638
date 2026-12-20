<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 12 - Exercise 12 - index.php: product list (Read) with thumbnails
 */

require_once __DIR__ . '/config.php';

$stmt = $pdo->prepare(
    'SELECT p.id, p.name, p.price, p.stock, p.image, c.name AS category
     FROM products p
     JOIN categories c ON c.id = p.category_id
     ORDER BY p.id'
);
$stmt->execute();
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require __DIR__ . '/_nav.php'; ?>
<main>
    <h1>Products</h1>
    <p>Total products: <strong><?= count($products) ?></strong></p>
    <a href="create.php" class="btn btn-primary">+ Add New Product</a>

    <table>
        <thead>
            <tr><th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php if (!$products): ?>
            <tr><td colspan="7">No products yet. Add one!</td></tr>
        <?php endif; ?>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td>
                    <?php if ($p['image']): ?>
                        <img src="uploads/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="thumb">
                    <?php else: ?>
                        <span class="thumb placeholder">No image</span>
                    <?php endif; ?>
                </td>
                <td><?= e($p['name']) ?></td>
                <td><?= e($p['category']) ?></td>
                <td>$<?= number_format((float) $p['price'], 2) ?></td>
                <td><?= (int) $p['stock'] ?></td>
                <td>
                    <a href="edit.php?id=<?= (int) $p['id'] ?>" class="btn">Edit</a>
                    <a href="delete.php?id=<?= (int) $p['id'] ?>" class="btn btn-danger">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
