<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise C - front controller and router
 *             Same routes as Exercise B; the views are now classes.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/Product.php';
require_once __DIR__ . '/views/ProductListView.php';
require_once __DIR__ . '/views/ProductDetailView.php';
require_once __DIR__ . '/views/ErrorView.php';
require_once __DIR__ . '/controllers/ProductController.php';

$action     = $_GET['action'] ?? 'list';
$controller = new ProductController($pdo);

switch ($action) {
    case 'list':
        $controller->list();
        break;
    case 'detail':
        $controller->detail((int) ($_GET['id'] ?? 0));
        break;
    default:
        $controller->notFound();
}
