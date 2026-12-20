<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - CSRF protection
 *             One random token per session. Every POST form carries it in a
 *             hidden field; the Router checks it before ANY POST action runs.
 *             Another website cannot read the token, so it cannot forge a form.
 */

namespace App\Core;

class Csrf
{
    public const FIELD = 'csrf_token';

    /**
     * The token of this session (created on first use).
     */
    public static function token(): string
    {
        if (empty($_SESSION[self::FIELD])) {
            $_SESSION[self::FIELD] = bin2hex(random_bytes(32)); // 64 hex characters
        }
        return $_SESSION[self::FIELD];
    }

    /**
     * The hidden input that every POST form prints.
     */
    public static function field(): string
    {
        return '<input type="hidden" name="' . self::FIELD . '" value="' . e(self::token()) . '">';
    }

    /**
     * New token after login, so a token seen before login is useless.
     */
    public static function regenerate(): void
    {
        $_SESSION[self::FIELD] = bin2hex(random_bytes(32));
    }

    /**
     * Is the submitted token the same as the session token?
     */
    public static function isValid(mixed $submitted): bool
    {
        $expected = $_SESSION[self::FIELD] ?? '';
        // hash_equals: constant-time comparison (no timing hints)
        return is_string($submitted) && $expected !== '' && hash_equals($expected, $submitted);
    }

    /**
     * Called by the Router: a POST without a valid token gets 403 Forbidden.
     */
    public static function verifyRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return; // GET pages never change data
        }
        if (!self::isValid($_POST[self::FIELD] ?? null)) {
            (new Controller())->forbidden(
                'Invalid or missing security token (CSRF). Please go back, reload the page and try again.'
            );
            exit;
        }
    }
}
