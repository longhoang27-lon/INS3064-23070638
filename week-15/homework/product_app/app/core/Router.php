<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: AJAX Product Management - Router
 *             A route table: "products/edit" => [ProductController::class, 'edit', 'auth'].
 *             Every route has an access level, checked BEFORE the controller runs:
 *               auth  = only logged-in users (guests are sent to the login page)
 *               guest = only visitors who are NOT logged in (login, register)
 *             Every POST request must also carry a valid CSRF token (else 403).
 *             Homework 15: routes starting with api/ answer errors in JSON.
 */

namespace App\Core;

class Router
{
    /** @var array<string, array{0: class-string, 1: string, 2: string}> */
    private array $routes = [];

    public function add(string $route, string $controller, string $action, string $access = 'auth'): void
    {
        $this->routes[trim($route, '/')] = [$controller, $action, $access];
    }

    public function dispatch(string $route): void
    {
        $route = trim($route, '/'); // "/products" and "products" mean the same

        $isApi = str_starts_with($route, 'api/'); // api/... routes always answer in JSON

        if (!isset($this->routes[$route])) {
            if ($isApi) {
                $this->jsonError(404, 'Unknown API endpoint.');
            }
            (new Controller())->notFound('The page "' . $route . '" does not exist.');
            return;
        }

        [$class, $action, $access] = $this->routes[$route];

        // Protected route + not logged in -> login page (API: 401 JSON, JS sends the user to login)
        if ($access === 'auth' && !Auth::check()) {
            if ($isApi) {
                $this->jsonError(401, 'Your session has expired. Please log in again.');
            }
            $this->redirect('login', 'Please log in to continue.', 'warning');
        }

        // CSRF: every POST / DELETE (forms and AJAX) needs the token.
        // Checked here, in ONE place, so no controller can forget it.
        Csrf::verifyRequest($isApi);
        // Logged-in users do not need the login / register pages
        if ($access === 'guest' && Auth::check()) {
            $this->redirect('products', 'You are already logged in.', 'warning');
        }

        (new $class())->$action(); // the controller is only created when it is needed
    }

    private function jsonError(int $status, string $message): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $message]);
        exit;
    }

    private function redirect(string $route, string $message, string $type): never
    {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        header('Location: ' . url($route));
        exit;
    }
}
