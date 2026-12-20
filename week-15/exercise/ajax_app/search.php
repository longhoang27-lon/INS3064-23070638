<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Exercise 15 (C) - live search API
 *             GET search.php?q=usb -> {"success":true,"products":[...],"count":N,"total":T,"query":"usb"}
 *             Empty q returns all products. The client highlights the matches.
 */
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$query = trim((string) ($_GET['q'] ?? ''));
$total = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();

if ($query === '') {
    $products = $pdo->query('SELECT id, name, price, stock FROM products ORDER BY name')->fetchAll();
} else {
    // % and _ typed by the user are matched literally
    $stmt = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE name LIKE :q ORDER BY name');
    $stmt->execute(['q' => '%' . addcslashes($query, '%_\\') . '%']);
    $products = $stmt->fetchAll();
}

sendJson([
    'success'  => true,
    'products' => $products,
    'count'    => count($products),
    'total'    => $total,
    'query'    => $query,
]);
