<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 12 - Exercise 12 - edit.php: edit product (Update), optional image replacement
 */

require_once __DIR__ . '/config.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

$errors = [];
$old    = $product ?: [];

if ($product && $_SERVER['REQUEST_METHOD'] === 'POST') {
    [$old, $errors] = validateProduct($pdo, $_POST);

    $image = $product['image']; // keep the old image by default
    if (!$errors) {
        [$newImage, $uploadError] = handleImageUpload('image');
        if ($uploadError) {
            $errors[] = $uploadError;
        } elseif ($newImage) {
            deleteImage($product['image']); // replace: remove the old file
            $image = $newImage;
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE products
             SET category_id = :category_id, name = :name, price = :price,
                 stock = :stock, description = :description, image = :image
             WHERE id = :id'
        );
        $stmt->execute([
            ':category_id' => (int) $old['category_id'],
            ':name'        => $old['name'],
            ':price'       => $old['price'],
            ':stock'       => (int) $old['stock'],
            ':description' => $old['description'],
            ':image'       => $image,
            ':id'          => $id,
        ]);
        setFlash('success', 'Product "' . $old['name'] . '" was updated.');
        header('Location: index.php');
        exit;
    }
}

$categories   = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$currentImage = $product['image'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require __DIR__ . '/_nav.php'; ?>
<main>
    <h1>✏️ Edit Product</h1>
    <a href="index.php">← Back to list</a>

    <?php if (!$product): ?>
        <div class="flash flash-error">Product not found. <a href="index.php">Back to the list</a></div>
    <?php else: ?>
        <?php if ($errors): ?>
            <div class="flash flash-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?= (int) $id ?>" enctype="multipart/form-data" class="form">
            <?php require __DIR__ . '/_form.php'; ?>
            <button type="submit" class="btn btn-primary">Update Product</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
