<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise A - test page for Model and ProductModel
 *             Runs findAll, create, findById, update, delete and a failing validation.
 */

require_once __DIR__ . '/product_model.php';

try {
    $pdo = new PDO('mysql:host=localhost;dbname=mvc_store;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Could not connect to the database. Start MySQL and import setup.sql first.');
}

$model = new ProductModel($pdo);
$lines = []; // each test adds lines; the view at the bottom prints them

// 1. findAll()
$all     = $model->findAll();
$lines[] = 'All products: ' . count($all) . ' items found';
$lines[] = '';

// 2. create() + findById()
$id      = $model->create(['name' => 'Wireless Mouse', 'price' => 25.99, 'stock' => 50]);
$created = $model->findById($id);
$lines[] = "Created product #$id: {$created['name']}";
$lines[] = "  Name: {$created['name']}, Price: {$created['price']}, Stock: {$created['stock']}";
$lines[] = '';

// 3. update()
$model->update($id, ['name' => 'Wireless Mouse', 'price' => 22.50, 'stock' => 45]);
$updated = $model->findById($id);
$lines[] = "Updated product #$id: Price changed to {$updated['price']}";
$lines[] = '  Updated data: ' . json_encode([
    'name'  => $updated['name'],
    'price' => (string) $updated['price'],
    'stock' => (string) $updated['stock'],
]);
$lines[] = '';

// 4. delete()
$lines[] = "Deleted product #$id: " . ($model->delete($id) ? 'true' : 'false');
$lines[] = '';

// 5. findById() on a deleted id returns false
$lines[] = "findById($id) after delete: " . var_export($model->findById($id), true);
$lines[] = '';

// 6. Validation failure: create() throws InvalidArgumentException
try {
    $model->create(['name' => '   ', 'price' => -5, 'stock' => 3]);
} catch (InvalidArgumentException $e) {
    $lines[] = 'Validation test — errors:';
    foreach (explode("\n", $e->getMessage()) as $error) {
        $lines[] = '  - ' . $error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session 11 Exercise A — Model Test</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; margin: 0; padding: 30px; }
        pre  { background: #1e293b; color: #e2e8f0; padding: 20px; border-radius: 8px; max-width: 760px; margin: 0 auto; font-size: 15px; line-height: 1.5; white-space: pre-wrap; }
        h1   { text-align: center; color: #1e293b; }
    </style>
</head>
<body>
    <h1>Exercise A — Model &amp; ProductModel</h1>
<pre>=== Product Model Test ===

<?php foreach ($lines as $line): ?>
<?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?>

<?php endforeach; ?></pre>
</body>
</html>
