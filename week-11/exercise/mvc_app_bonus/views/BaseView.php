<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise C - BaseView abstract class
 *             Shared escape() and page layout. It cannot be created with "new"
 *             because render() is still left to the child classes.
 */

require_once __DIR__ . '/../interfaces/Renderable.php';

abstract class BaseView implements Renderable
{
    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    // Wraps the page content in the full HTML document
    protected function renderLayout(string $title, string $content): string
    {
        $title = $this->escape($title);
        $year  = date('Y');

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title} | MVC Store</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #1e293b; }
        nav { background: #7c2d12; padding: 14px 24px; display: flex; gap: 20px; }
        nav a { color: #fff; text-decoration: none; font-weight: bold; }
        main { max-width: 900px; margin: 30px auto; padding: 0 16px; min-height: 60vh; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
        .card { background: #fff; border-radius: 8px; padding: 18px; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
        .card h2 { margin: 0 0 8px; font-size: 18px; }
        .price { color: #15803d; font-weight: bold; }
        .btn { display: inline-block; margin-top: 12px; padding: 8px 14px; background: #ea580c; color: #fff; border-radius: 6px; text-decoration: none; }
        .error { background: #fee2e2; color: #991b1b; padding: 24px; border-radius: 8px; text-align: center; }
        .error .code { font-size: 64px; font-weight: bold; margin: 0; }
        footer { text-align: center; padding: 20px; color: #64748b; font-size: 14px; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">MVC Store (view classes)</a>
        <a href="index.php?action=list">Products</a>
    </nav>
    <main>
{$content}
    </main>
    <footer>&copy; {$year} MVC Store · Pham Hoang Long (23070638)</footer>
</body>
</html>
HTML;
    }
}
