<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Product Management - helper functions
 *             Functions cannot be autoloaded, so public/index.php requires this file.
 */

/**
 * Escape a value for HTML output (prevents XSS).
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Build a link to a route: url('products/edit', ['id' => 3])
 * gives "index.php?route=products%2Fedit&id=3" style links ("&" is escaped later by e()).
 */
function url(string $route = '', array $params = []): string
{
    $query = $route === '' ? $params : ['route' => $route] + $params;
    return 'index.php' . ($query ? '?' . http_build_query($query) : '');
}

/**
 * Format a price: 1234.5 -> "$1,234.50"
 */
function money($value): string
{
    return '$' . number_format((float) $value, 2);
}

/**
 * Public path of a product image, or null when there is none.
 */
function image_url(?string $name): ?string
{
    return ($name !== null && $name !== '') ? 'uploads/' . rawurlencode(basename($name)) : null;
}
