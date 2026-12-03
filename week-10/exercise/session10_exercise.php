<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 10 - Exercise B: Full CRUD (single file, routed by ?action=)
 *             + Exercise C (bonus): pagination (10 per page) and search by name.
 *             Every query uses a prepared statement. Run setup.sql first.
 *
 * Routes:
 *   ?action=list    list + search + pagination (default)
 *   ?action=add     GET = empty form, POST = insert
 *   ?action=edit    GET = filled form, POST = update   (needs &id=)
 *   ?action=delete  POST only
 */
session_start();

// ---------------------------------------------------------------
// Database connection
// ---------------------------------------------------------------
$host     = 'localhost';
$dbname   = 'store_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // real prepared statements, also makes LIMIT params work as ints
        ]
    );
} catch (PDOException $e) {
    error_log('store_db connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please make sure MySQL is running and setup.sql has been imported.');
}

// ---------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Store a one-time message and go back to the list (Post/Redirect/Get)
function redirectWithMessage(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    header('Location: session10_exercise.php?action=list');
    exit;
}

// Check the product form; returns [cleanData, errors]
function validateProduct(array $input): array
{
    $data = [
        'name'        => trim($input['name'] ?? ''),
        'description' => trim($input['description'] ?? ''),
        'price'       => trim($input['price'] ?? ''),
        'stock'       => trim($input['stock'] ?? ''),
        'category'    => trim($input['category'] ?? ''),
    ];
    $errors = [];

    if ($data['name'] === '') {
        $errors['name'] = 'Name is required.';
    } elseif (mb_strlen($data['name']) > 100) {
        $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    if ($data['price'] === '' || !is_numeric($data['price']) || (float) $data['price'] < 0) {
        $errors['price'] = 'Price must be a number of 0 or more.';
    }

    if ($data['stock'] === '' || filter_var($data['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $errors['stock'] = 'Stock must be a whole number of 0 or more.';
    }

    if (mb_strlen($data['category']) > 50) {
        $errors['category'] = 'Category must be 50 characters or fewer.';
    }

    return [$data, $errors];
}

function findProduct(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, name, description, price, stock, category FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

// ---------------------------------------------------------------
// Router
// ---------------------------------------------------------------
$action  = $_GET['action'] ?? 'list';
$allowed = ['list', 'add', 'edit', 'delete'];
if (!in_array($action, $allowed, true)) {
    $action = 'list';
}

$errors  = [];
$product = ['id' => null, 'name' => '', 'description' => '', 'price' => '', 'stock' => '0', 'category' => ''];

// ----- ADD -----
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    [$product, $errors] = validateProduct($_POST);

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO products (name, description, price, stock, category)
             VALUES (:name, :description, :price, :stock, :category)'
        );
        $stmt->execute([
            ':name'        => $product['name'],
            ':description' => $product['description'],
            ':price'       => $product['price'],
            ':stock'       => (int) $product['stock'],
            ':category'    => $product['category'] === '' ? null : $product['category'],
        ]);
        redirectWithMessage("Product \"{$product['name']}\" was added.");
    }
}

// ----- EDIT -----
if ($action === 'edit') {
    $id       = (int) ($_GET['id'] ?? 0);
    $existing = findProduct($pdo, $id);

    if ($existing === null) {
        redirectWithMessage('Product not found.', 'error');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$product, $errors] = validateProduct($_POST);
        $product['id'] = $id;

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'UPDATE products
                 SET name = :name, description = :description, price = :price,
                     stock = :stock, category = :category
                 WHERE id = :id'
            );
            $stmt->execute([
                ':name'        => $product['name'],
                ':description' => $product['description'],
                ':price'       => $product['price'],
                ':stock'       => (int) $product['stock'],
                ':category'    => $product['category'] === '' ? null : $product['category'],
                ':id'          => $id,
            ]);
            redirectWithMessage("Product \"{$product['name']}\" was updated.");
        }
    } else {
        $product = $existing; // pre-fill the form
    }
}

// ----- DELETE (POST only, so a link or a crawler cannot delete data) -----
if ($action === 'delete') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectWithMessage('Delete must be sent with the Delete button (POST).', 'error');
    }

    $id   = (int) ($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 1) {
        redirectWithMessage('Product deleted.');
    }
    redirectWithMessage('Product not found.', 'error');
}

// ----- LIST + SEARCH + PAGINATION (Exercise C) -----
$perPage       = 10;
$currentPage   = max(1, (int) ($_GET['page'] ?? 1));
$search        = trim($_GET['search'] ?? '');
$products      = [];
$totalProducts = 0;
$totalPages    = 1;

if ($action === 'list') {
    // The search term is a parameter, never glued into the SQL string
    $where  = '';
    $params = [];
    if ($search !== '') {
        $where = 'WHERE name LIKE :search';
        $params[':search'] = '%' . $search . '%';
    }

    // 1) how many rows match
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products $where");
    $countStmt->execute($params);
    $totalProducts = (int) $countStmt->fetchColumn();
    $totalPages    = max(1, (int) ceil($totalProducts / $perPage));

    // a page number past the end shows the last page instead of an empty table
    $currentPage = min($currentPage, $totalPages);
    $offset      = ($currentPage - 1) * $perPage;

    // 2) only the rows for this page
    $stmt = $pdo->prepare(
        "SELECT id, name, description, price, stock, category
         FROM products $where
         ORDER BY name ASC
         LIMIT :offset, :perPage"
    );
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
    $stmt->execute();
    $products = $stmt->fetchAll();
}

// Link to another page that keeps the search term
function buildUrl(int $page, string $search): string
{
    $query = ['action' => 'list', 'page' => $page];
    if ($search !== '') {
        $query['search'] = $search;
    }
    return '?' . http_build_query($query);
}

// Read and clear the flash message
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session 10 — Product CRUD</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; max-width: 960px; margin: 40px auto; padding: 0 16px; color: #333; }
        a { color: #1c64b8; }
        .top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .btn { display: inline-block; padding: 7px 14px; border: 0; border-radius: 4px; background: #4a90d9; color: #fff; text-decoration: none; cursor: pointer; font-size: 0.9em; }
        .btn.grey { background: #868e96; }
        .btn.red  { background: #dc3545; }
        .flash { padding: 12px 16px; border-radius: 4px; margin: 15px 0; }
        .flash.success { background: #d4edda; border: 1px solid #28a745; }
        .flash.error   { background: #f8d7da; border: 1px solid #dc3545; }
        .search-bar { margin: 20px 0 5px; display: flex; gap: 10px; }
        .search-bar input { padding: 8px; flex: 1; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 9px 10px; border: 1px solid #ddd; text-align: left; vertical-align: top; }
        th { background: #4a90d9; color: #fff; }
        tr:nth-child(even) { background: #f8f9fa; }
        .price { text-align: right; white-space: nowrap; }
        .actions { white-space: nowrap; }
        .actions form { display: inline; }
        .info { color: #666; }
        .pagination { margin-top: 20px; display: flex; gap: 5px; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 6px 12px; border: 1px solid #ddd; text-decoration: none; border-radius: 3px; }
        .pagination .active { background: #4a90d9; color: #fff; border-color: #4a90d9; }
        .pagination .disabled { color: #aaa; }
        form.product label { display: block; font-weight: bold; margin-top: 12px; }
        form.product input, form.product textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        form.product textarea { height: 90px; }
        .field-error { color: #dc3545; font-size: 0.85em; }
        .form-buttons { margin-top: 16px; display: flex; gap: 8px; }
    </style>
</head>
<body>
    <div class="top">
        <h1>📦 Product Catalog</h1>
        <?php if ($action === 'list'): ?>
            <a class="btn" href="?action=add">+ Add product</a>
        <?php endif; ?>
    </div>

    <?php if ($flash): ?>
        <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php if ($action === 'list'): ?>

        <form method="GET" class="search-bar">
            <input type="hidden" name="action" value="list">
            <input type="text" name="search" placeholder="Search by name..." value="<?= e($search) ?>">
            <button type="submit" class="btn">🔍 Search</button>
            <?php if ($search !== ''): ?>
                <a href="?action=list" class="btn grey">Clear</a>
            <?php endif; ?>
        </form>

        <p class="info">
            <?php if ($totalProducts === 0): ?>
                No products found<?= $search !== '' ? ' for "' . e($search) . '"' : '' ?>.
            <?php else: ?>
                Showing <?= $offset + 1 ?>–<?= min($offset + $perPage, $totalProducts) ?> of <?= $totalProducts ?> products
                <?= $search !== '' ? 'matching "' . e($search) . '"' : '' ?>
            <?php endif; ?>
        </p>

        <?php if ($totalProducts > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td><?= (int) $p['id'] ?></td>
                                <td><?= e($p['name']) ?></td>
                                <td><?= e($p['description'] ?? '') ?></td>
                                <td class="price">$<?= number_format((float) $p['price'], 2) ?></td>
                                <td><?= (int) $p['stock'] ?></td>
                                <td><?= e($p['category'] ?? '') ?></td>
                                <td class="actions">
                                    <a class="btn grey" href="?action=edit&amp;id=<?= (int) $p['id'] ?>">Edit</a>
                                    <!-- Delete is a small POST form, not a link -->
                                    <form method="POST" action="?action=delete"
                                          onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="btn red">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="<?= e(buildUrl($currentPage - 1, $search)) ?>">← Previous</a>
                <?php else: ?>
                    <span class="disabled">← Previous</span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $currentPage): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="<?= e(buildUrl($i, $search)) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= e(buildUrl($currentPage + 1, $search)) ?>">Next →</a>
                <?php else: ?>
                    <span class="disabled">Next →</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    <?php else: /* add or edit form */ ?>

        <h2><?= $action === 'add' ? 'Add a product' : 'Edit product #' . (int) $product['id'] ?></h2>

        <form method="POST" class="product"
              action="?action=<?= $action ?><?= $action === 'edit' ? '&amp;id=' . (int) $product['id'] : '' ?>">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" value="<?= e($product['name']) ?>">
            <?php if (isset($errors['name'])): ?><div class="field-error"><?= e($errors['name']) ?></div><?php endif; ?>

            <label for="description">Description</label>
            <textarea id="description" name="description"><?= e($product['description'] ?? '') ?></textarea>

            <label for="price">Price (USD) *</label>
            <input type="text" id="price" name="price" value="<?= e($product['price']) ?>">
            <?php if (isset($errors['price'])): ?><div class="field-error"><?= e($errors['price']) ?></div><?php endif; ?>

            <label for="stock">Stock *</label>
            <input type="text" id="stock" name="stock" value="<?= e($product['stock']) ?>">
            <?php if (isset($errors['stock'])): ?><div class="field-error"><?= e($errors['stock']) ?></div><?php endif; ?>

            <label for="category">Category</label>
            <input type="text" id="category" name="category" value="<?= e($product['category'] ?? '') ?>">
            <?php if (isset($errors['category'])): ?><div class="field-error"><?= e($errors['category']) ?></div><?php endif; ?>

            <div class="form-buttons">
                <button type="submit" class="btn"><?= $action === 'add' ? 'Add product' : 'Save changes' ?></button>
                <a href="?action=list" class="btn grey">Cancel</a>
            </div>
        </form>

    <?php endif; ?>
</body>
</html>
