<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise C - ErrorView (styled error page with HTTP code)
 */

require_once __DIR__ . '/BaseView.php';

class ErrorView extends BaseView
{
    public function render(array $data): string
    {
        $code    = (int) ($data['code'] ?? 500);
        $message = $this->escape($data['message'] ?? 'Something went wrong.');

        $content = <<<HTML
<div class="error">
    <p class="code">{$code}</p>
    <h1>{$message}</h1>
    <a class="btn" href="index.php">Back to the product list</a>
</div>
HTML;

        return $this->renderLayout("Error $code", $content);
    }
}
