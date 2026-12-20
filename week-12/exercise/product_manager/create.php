<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 12 - Exercise 12 - create.php: add product (Create) with image upload
 */

require_once __DIR__ . '/config.php';

$errors = [];
$old    = ['name' => '', 'category_id' => '', 'price' => '', 'stock' => '', 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$old, $errors] = validateProduct($pdo, $_POST);

    $image = null;
    if (!$errors) {
        [$image, $uploadError] = handleImageUpload('image'); // only saved when the rest is valid
        if ($uploadError) {
            $errors[] = $uploadError;
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO products (category_id, name, price, stock, description, image)
             VALUES (:category_id, :name, :price, :stock, :description, :image)'
        );
        $stmt->execute([
            ':category_id' => (int) $old['category_id'],
            ':name'        => $old['name'],
            ':price'       => $old['price'],
            ':stock'       => (int) $old['stock'],
            ':description' => $old['description'],
            ':image'       => $image,
        ]);
        setFlash('success', 'Product "' . $old['name'] . '" was added.');
        header('Location: index.php'); // Post/Redirect/Get
        exit;
    }
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require __DIR__ . '/_nav.php'; ?>
<main>
    <h1>➕ Add New Product</h1>
    <a href="index.php">← Back to list</a>

    <?php if ($errors): ?>
        <div class="flash flash-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="POST" action="create.php" enctype="multipart/form-data" class="form">
        <?php require __DIR__ . '/_form.php'; ?>
        <button type="submit" class="btn btn-primary">Save Product</button>
    </form>
</main>
</body>
</html>
