<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Exercise 15 (B) - JSON API
 *             ?action=list (GET), action=add (POST: name, price, stock),
 *             action=delete (POST: id). Prepared statements for every query.
 */
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// add / delete change data, so they must be POST
if (in_array($action, ['add', 'delete'], true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson(['success' => false, 'error' => 'Use POST for this action'], 405);
}

switch ($action) {
    case 'list':
        $products = $pdo->query('SELECT id, name, price, stock, created_at FROM products ORDER BY id DESC')->fetchAll();
        sendJson(['success' => true, 'products' => $products]);

    case 'add':
        $name   = trim((string) ($_POST['name'] ?? ''));
        $price  = trim((string) ($_POST['price'] ?? ''));
        $stock  = trim((string) ($_POST['stock'] ?? ''));
        $errors = [];

        if ($name === '') {
            $errors[] = 'Name is required';
        } elseif (mb_strlen($name) > 100) {
            $errors[] = 'Name must be at most 100 characters';
        }
        if (!is_numeric($price) || (float) $price <= 0 || (float) $price > 99999999.99) {
            $errors[] = 'Price must be a number greater than 0';
        }
        if (filter_var($stock, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
            $errors[] = 'Stock must be a whole number (0 or more)';
        }

        if ($errors) {
            sendJson(['success' => false, 'errors' => $errors], 400);
        }

        $stmt = $pdo->prepare('INSERT INTO products (name, price, stock) VALUES (?, ?, ?)');
        $stmt->execute([$name, round((float) $price, 2), (int) $stock]);
        sendJson(['success' => true, 'id' => (int) $pdo->lastInsertId()], 201);

    case 'delete':
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            sendJson(['success' => false, 'error' => 'Invalid product id'], 400);
        }

        $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            sendJson(['success' => false, 'error' => 'Product not found (maybe already deleted)'], 404);
        }
        sendJson(['success' => true]);

    default:
        sendJson(['success' => false, 'error' => 'Unknown action'], 400);
}
