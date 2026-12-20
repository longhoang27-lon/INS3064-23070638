<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 12 - Exercise 12 - config: PDO connection, tables, seed data,
 *             flash helpers and the shared image upload function (Exercise B).
 */

session_start();

try {
    $pdo = new PDO('mysql:host=localhost;dbname=product_manager;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage()); // details go to the log, not the page
    exit('Could not connect to the database. Start MySQL and import ../setup.sql first.');
}

// Create the tables if they are missing (setup.sql already does this)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS categories (
        id   INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");
$pdo->exec("
    CREATE TABLE IF NOT EXISTS products (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT NOT NULL,
        name        VARCHAR(100) NOT NULL,
        price       DECIMAL(10,2) NOT NULL,
        stock       INT DEFAULT 0,
        description TEXT,
        image       VARCHAR(255) DEFAULT NULL,
        created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Exercise B: add the image column to an older table that does not have it yet
$hasImage = $pdo->query("SHOW COLUMNS FROM products LIKE 'image'")->fetch();
if (!$hasImage) {
    $pdo->exec('ALTER TABLE products ADD COLUMN image VARCHAR(255) DEFAULT NULL');
}

$pdo->exec("
    INSERT IGNORE INTO categories (id, name) VALUES
    (1, 'Books'), (2, 'Electronics'), (3, 'Clothing'), (4, 'Accessories')
");

if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
    $pdo->exec("
        INSERT INTO products (category_id, name, price, stock, description) VALUES
        (1, 'PHP Handbook',      29.99, 100, 'A comprehensive guide to PHP 8'),
        (1, 'MySQL Guide',       34.50,   8, 'Learn MySQL from scratch'),
        (2, 'Wireless Mouse',    22.00, 200, 'Ergonomic wireless mouse'),
        (2, 'USB-C Hub',         45.99,   5, '7-in-1 USB-C hub'),
        (3, 'Developer T-Shirt', 19.99, 150, '100% cotton, says \"It works on my machine\"')
    ");
}

const UPLOAD_DIR = __DIR__ . '/uploads/';
const MAX_IMAGE  = 2 * 1024 * 1024; // 2 MB
const IMAGE_TYPES = [               // real MIME type => extension to save with
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/gif'  => 'gif',
    'image/webp' => 'webp',
];

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']); // shown once only
    return $flash;
}

/**
 * Exercise B: check and save an uploaded image.
 * Returns [new file name or null, error message or null].
 */
function handleImageUpload(string $field): array
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null]; // no file chosen: not an error
    }

    $file = $_FILES[$field];
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return [null, 'The image must be 2 MB or smaller.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'The upload failed (file too big or interrupted).'];
    }
    if ($file['size'] > MAX_IMAGE) {
        return [null, 'The image must be 2 MB or smaller.'];
    }

    // Read the real type from the file content, not from the browser
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset(IMAGE_TYPES[$mime])) {
        return [null, 'Only JPG, PNG, GIF and WEBP images are allowed.'];
    }

    // Safe random name; the extension comes from the real MIME type
    $name = bin2hex(random_bytes(16)) . '.' . IMAGE_TYPES[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
        return [null, 'Could not save the image.'];
    }
    return [$name, null];
}

function deleteImage(?string $name): void
{
    if ($name && is_file(UPLOAD_DIR . basename($name))) {
        unlink(UPLOAD_DIR . basename($name));
    }
}

/**
 * Shared validation for create.php and edit.php.
 */
function validateProduct(PDO $pdo, array $input): array
{
    $old = [
        'name'        => trim((string) ($input['name'] ?? '')),
        'category_id' => trim((string) ($input['category_id'] ?? '')),
        'price'       => trim((string) ($input['price'] ?? '')),
        'stock'       => trim((string) ($input['stock'] ?? '')),
        'description' => trim((string) ($input['description'] ?? '')),
    ];
    $errors = [];

    if ($old['name'] === '') {
        $errors[] = 'Name is required.';
    }
    if (!is_numeric($old['price']) || (float) $old['price'] <= 0) {
        $errors[] = 'Price must be greater than 0.';
    }
    if (filter_var($old['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $errors[] = 'Stock must be 0 or more (whole number).';
    }
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
    $stmt->execute([':id' => (int) $old['category_id']]);
    if ((int) $stmt->fetchColumn() === 0) {
        $errors[] = 'Please choose a valid category.';
    }

    return [$old, $errors];
}
