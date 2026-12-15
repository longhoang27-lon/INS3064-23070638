<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - helper functions
 *             Plain functions (not classes) cannot be autoloaded, so this one
 *             file is required once in public/index.php.
 */

/**
 * Escape a value for HTML output (prevents XSS).
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
