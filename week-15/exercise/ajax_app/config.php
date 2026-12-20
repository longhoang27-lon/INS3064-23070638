<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Exercise 15 (B) - database connection, products table, 4 samples
 */

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=ajax_store;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // real prepared statements, numbers stay numbers
        ]
    );
} catch (PDOException $e) {
    error_log('ajax_store: ' . $e->getMessage()); // details only in the log
    http_response_code(500);
    header('Content-Type: application/json');
    die(json_encode(['success' => false, 'error' => 'Database connection failed']));
}

$pdo->exec("
    CREATE TABLE IF NOT EXISTS products (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(100) NOT NULL,
        price      DECIMAL(10,2) NOT NULL,
        stock      INT DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Seed 4 products the first time (fixed values, no user input)
if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
    $pdo->exec("
        INSERT INTO products (name, price, stock) VALUES
        ('PHP Handbook',   29.99, 100),
        ('MySQL Guide',    34.50,  75),
        ('Wireless Mouse', 22.00, 200),
        ('USB-C Hub',      45.99,  50)
    ");
}

/**
 * Send a JSON answer and stop.
 */
function sendJson(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
