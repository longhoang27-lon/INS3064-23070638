<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: AJAX Product Management - front controller
 *             The ONLY entry point, e.g. index.php?route=products/edit&id=3.
 *             Security headers, autoloading, secure session + remember-me auto-login,
 *             routes, dispatch (the Router checks CSRF on every POST).
 */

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

// Security first: hide PHP errors from visitors, send the security headers
\App\Core\Security::hideErrors();
\App\Core\Security::sendHeaders();

// Plain functions (e, url, money, image_url) cannot be autoloaded
require __DIR__ . '/../app/helpers.php';

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\UserController;
use App\Core\Auth;
use App\Core\Router;

// Every page: start the session safely, then try the remember-me cookie
Auth::startSession();
Auth::attemptRemember();

$router = new Router();

// Guest-only pages (logged-in users are sent to the products)
$router->add('login',           AuthController::class, 'showLogin',    'guest');
$router->add('login/submit',    AuthController::class, 'login',        'guest');
$router->add('register',        AuthController::class, 'showRegister', 'guest');
$router->add('register/submit', AuthController::class, 'register',     'guest');

// Logged-in user pages
$router->add('logout',          AuthController::class, 'logout');
$router->add('profile',         UserController::class, 'profile');
$router->add('profile/update',  UserController::class, 'updateEmail');
$router->add('password',        UserController::class, 'showChangePassword');
$router->add('password/update', UserController::class, 'changePassword');

// Products and categories: every route needs a login (default access 'auth')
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

// JSON API for jQuery AJAX (Homework 15). The method (GET / POST / DELETE) chooses the action.
$router->add('api/products',   ApiController::class, 'products');
$router->add('api/categories', ApiController::class, 'categories');

$router->dispatch((string) ($_GET['route'] ?? ''));
