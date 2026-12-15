<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - Router
 *             Reads ?route= from the URL and calls the matching controller method.
 *             Routes: /  /create  /store  /edit?id=  /update  /delete?id=
 */

namespace App\Core;

use App\Controllers\ContactController;

class Router
{
    private ContactController $controller;

    public function __construct(ContactController $controller)
    {
        $this->controller = $controller;
    }

    /**
     * Turn a route like "/edit" or "edit" into a controller call.
     */
    public function dispatch(string $route): void
    {
        $route = trim($route, '/'); // "/edit" and "edit" mean the same

        match ($route) {
            ''       => $this->controller->index(),
            'create' => $this->controller->create(),
            'store'  => $this->controller->store(),
            'edit'   => $this->controller->edit(),
            'update' => $this->controller->update(),
            'delete' => $this->controller->delete(),
            default  => $this->notFound($route),
        };
    }

    private function notFound(string $route): void
    {
        http_response_code(404);
        echo '<h1>404 - Page not found</h1>';
        echo '<p>The route "' . e($route) . '" does not exist. <a href="index.php">Back to contacts</a></p>';
    }
}
