<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 12 - Exercise 12 - delete.php: GET = confirmation page, POST = delete (Delete)
 */

require_once __DIR__ . '/config.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, image FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if ($product && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    deleteImage($product['image']);
    setFlash('success', 'Product "' . $product['name'] . '" was deleted.');
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require __DIR__ . '/_nav.php'; ?>
<main>
    <h1>🗑️ Delete Product</h1>
    <?php if (!$product): ?>
        <div class="flash flash-error">Product not found. <a href="index.php">Back to the list</a></div>
    <?php else: ?>
        <div class="confirm">
            <p>Are you sure you want to delete <strong><?= e($product['name']) ?></strong>?</p>
            <form method="POST" action="delete.php?id=<?= (int) $id ?>">
                <button type="submit" class="btn btn-danger">Confirm Delete</button>
                <a href="index.php" class="btn">Cancel</a>
            </form>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
