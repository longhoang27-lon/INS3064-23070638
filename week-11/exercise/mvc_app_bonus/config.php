<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise C - database connection (same as Exercise B)
 *             Creates the products table and sample rows if they are missing.
 */

try {
    $pdo = new PDO('mysql:host=localhost;dbname=mvc_store;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage()); // technical detail goes to the log only
    exit('Could not connect to the database. Start MySQL and import ../setup.sql first.');
}

// Create the table and seed data (only the first time)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS products (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(100)  NOT NULL,
        price      DECIMAL(10,2) NOT NULL,
        stock      INT           NOT NULL DEFAULT 0,
        created_at DATETIME      DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
    $pdo->exec("
        INSERT INTO products (name, price, stock) VALUES
        ('PHP Handbook',        29.99, 100),
        ('MySQL Guide',         34.50,  75),
        ('jQuery Quick Ref',    19.99, 200),
        ('Web Security Basics', 42.00,  30)
    ");
}
