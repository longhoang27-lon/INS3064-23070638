<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: AJAX Product Management - CSRF protection
 *             One random token per session. Every POST form carries it in a
 *             hidden field; the Router checks it before ANY POST action runs.
 *             Another website cannot read the token, so it cannot forge a form.
 *             Homework 15: AJAX requests may send it in the X-CSRF-Token header.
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
     * Called by the Router: a POST / DELETE without a valid token gets 403 Forbidden.
     * Normal forms send the token in the hidden field; jQuery AJAX sends it in
     * the X-CSRF-Token header (set once with $.ajaxSetup in public/js/app.js).
     */
    public static function verifyRequest(bool $json = false): void
    {
        if (in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
            return; // reading pages never changes data
        }
        $submitted = $_POST[self::FIELD] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (self::isValid($submitted)) {
            return;
        }
        $message = 'Invalid or missing security token (CSRF). Please reload the page and try again.';
        if ($json) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => $message]);
        } else {
            (new Controller())->forbidden($message);
        }
        exit;
    }
}
