<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - base Controller
 *             Shared helpers for every controller: render a view in the layout,
 *             redirect with a flash message (Post/Redirect/Get), read ids, 404.
 */

namespace App\Core;

class Controller
{
    /**
     * Load app/views/{$view}.php inside the layout. Each key of $data becomes a variable.
     */
    protected function render(string $view, array $data = []): void
    {
        // The flash message is shown once, then removed from the session
        $data['flash'] = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Save a one-time message and send the browser to another page.
     */
    protected function redirect(string $route, string $message = '', string $type = 'success'): never
    {
        if ($message !== '') {
            $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        }
        header('Location: ' . url($route));
        exit;
    }

    /**
     * A positive integer id from $_GET or $_POST, or null.
     */
    protected function idFrom(array $source): ?int
    {
        $id = filter_var($source['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? null : $id;
    }

    /**
     * store / update / delete only accept POST.
     */
    protected function requirePost(string $backRoute): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect($backRoute, 'Please use the form.', 'warning');
        }
    }

    /**
     * 403 page: used by CSRF failures.
     */
    public function forbidden(string $message = 'You are not allowed to do this.'): void
    {
        http_response_code(403);
        $this->render('forbidden', ['pageTitle' => 'Forbidden', 'message' => $message]);
    }

    public function notFound(string $message = 'Page not found.'): void
    {
        http_response_code(404);
        $this->render('not_found', ['pageTitle' => 'Not found', 'message' => $message]);
    }
}
