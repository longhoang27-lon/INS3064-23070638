<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - front controller
 *             The ONLY entry point: every request comes here, e.g.
 *             index.php?route=edit&id=3. It sets up autoloading and hands
 *             the route to the Router.
 */

session_start();

// Autoloader: App\Controllers\ContactController -> app/controllers/ContactController.php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return; // not one of our classes
    }

    $parts     = explode('\\', substr($class, strlen($prefix))); // ['Controllers', 'ContactController']
    $className = array_pop($parts);                                // 'ContactController'
    $folder    = strtolower(implode('/', $parts));                 // 'controllers'

    $file = __DIR__ . '/../app/' . $folder . '/' . $className . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// e() is a plain function, and functions cannot be autoloaded
require __DIR__ . '/../app/helpers.php';

use App\Controllers\ContactController;
use App\Core\Router;

$router = new Router(new ContactController());
$router->dispatch($_GET['route'] ?? '/');
