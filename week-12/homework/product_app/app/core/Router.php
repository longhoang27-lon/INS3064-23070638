<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 12 - Homework 12: Product Management - Router
 *             A route table: "products/edit" => [ProductController::class, 'edit'].
 *             Routes are registered in public/index.php; dispatch() calls the match.
 */

namespace App\Core;

class Router
{
    /** @var array<string, array{0: class-string, 1: string}> */
    private array $routes = [];

    public function add(string $route, string $controller, string $action): void
    {
        $this->routes[trim($route, '/')] = [$controller, $action];
    }

    public function dispatch(string $route): void
    {
        $route = trim($route, '/'); // "/products" and "products" mean the same

        if (!isset($this->routes[$route])) {
            (new Controller())->notFound('The page "' . $route . '" does not exist.');
            return;
        }

        [$class, $action] = $this->routes[$route];
        (new $class())->$action(); // the controller is only created when it is needed
    }
}
