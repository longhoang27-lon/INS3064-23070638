<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 12 - Homework 12: Product Management - front controller
 *             The ONLY entry point, e.g. index.php?route=products/edit&id=3.
 *             It sets up autoloading, registers the routes and dispatches.
 */

session_start();

// Autoloader: App\Controllers\ProductController -> app/controllers/ProductController.php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return; // not one of our classes
    }

    $parts     = explode('\\', substr($class, strlen($prefix))); // ['Controllers', 'ProductController']
    $className = array_pop($parts);                                // 'ProductController'
    $folder    = strtolower(implode('/', $parts));                 // 'controllers'

    $file = __DIR__ . '/../app/' . $folder . '/' . $className . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// Plain functions (e, url, money, image_url) cannot be autoloaded
require __DIR__ . '/../app/helpers.php';

use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Core\Router;

$router = new Router();

// Products (the home page is the product list)
$router->add('',                 ProductController::class, 'index');
$router->add('products',         ProductController::class, 'index');
$router->add('products/show',    ProductController::class, 'show');
$router->add('products/create',  ProductController::class, 'create');
$router->add('products/store',   ProductController::class, 'store');
$router->add('products/edit',    ProductController::class, 'edit');
$router->add('products/update',  ProductController::class, 'update');
$router->add('products/delete',  ProductController::class, 'delete');

// Categories
$router->add('categories',        CategoryController::class, 'index');
$router->add('categories/create', CategoryController::class, 'create');
$router->add('categories/store',  CategoryController::class, 'store');
$router->add('categories/edit',   CategoryController::class, 'edit');
$router->add('categories/update', CategoryController::class, 'update');
$router->add('categories/delete', CategoryController::class, 'delete');

$router->dispatch((string) ($_GET['route'] ?? ''));
