<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - Auth helper
 *             Secure session start, login (session_regenerate_id), remember-me
 *             cookie (random token, only its SHA-256 hash in the database),
 *             auto-login from the cookie, and logout.
 */

namespace App\Core;

use App\Models\UserModel;

class Auth
{
    public const REMEMBER_COOKIE = 'remember_me';
    public const REMEMBER_DAYS   = 30;
    private const IDLE_LIMIT     = 1800; // log out after 30 minutes without a request

    /**
     * Start the session with safe cookie settings and basic hijacking checks.
     * Called once at the top of public/index.php (every page).
     */
    public static function startSession(): void
    {
        ini_set('session.use_strict_mode', '1');   // refuse session ids the server did not create
        ini_set('session.use_only_cookies', '1');  // never accept the id from the URL

        session_set_cookie_params([
            'lifetime' => 0,               // until the browser closes
            'path'     => '/',
            'httponly' => true,            // JavaScript cannot read the cookie
            'secure'   => self::isHttps(), // false on http://localhost, true in production
            'samesite' => 'Lax',
        ]);
        session_start();

        if (!self::check()) {
            return;
        }

        // Hijacking check: the session must come from the same browser
        $agent = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        $idle  = time() - ($_SESSION['last_activity'] ?? time());

        if (($_SESSION['user_agent'] ?? '') !== $agent || $idle > self::IDLE_LIMIT) {
            $_SESSION = [];              // drop the old login
            session_regenerate_id(true); // and give this browser a fresh, empty session
            return;                      // remember-me (if any) can log the user in again
        }
        $_SESSION['last_activity'] = time();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function username(): ?string
    {
        return $_SESSION['username'] ?? null;
    }

    /**
     * Log a verified user in. $remember = the "Remember me" checkbox.
     */
    public static function login(array $user, bool $remember = false): void
    {
        session_regenerate_id(true); // new session id: stops session fixation
        Csrf::regenerate();          // and a new CSRF token for the logged-in session

        $_SESSION['user_id']       = (int) $user['id'];
        $_SESSION['username']      = $user['username'];
        $_SESSION['user_agent']    = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        $_SESSION['last_activity'] = time();

        if ($remember) {
            self::createRememberToken((int) $user['id']);
        }
    }

    /**
     * No session but a remember-me cookie: check it and log the user in.
     */
    public static function attemptRemember(): void
    {
        $token = $_COOKIE[self::REMEMBER_COOKIE] ?? '';
        if (self::check() || $token === '') {
            return;
        }

        $user = (new UserModel())->findByRememberToken(hash('sha256', $token));
        if ($user === null) {
            self::forgetCookie(); // unknown or old token
            return;
        }

        self::login($user, true); // true = rotate: a new token replaces the used one
    }

    /**
     * Logout: clear the token in the database, delete the cookie, destroy the session.
     */
    public static function logout(): void
    {
        if (self::check()) {
            (new UserModel())->setRememberToken(self::id(), null);
        }
        self::forgetCookie();
        self::clearSession();
        session_destroy();
    }

    // ---------- private helpers ----------

    private static function createRememberToken(int $userId): void
    {
        $token = bin2hex(random_bytes(32));                                   // raw token -> cookie
        (new UserModel())->setRememberToken($userId, hash('sha256', $token)); // only the hash -> database

        setcookie(self::REMEMBER_COOKIE, $token, [
            'expires'  => time() + self::REMEMBER_DAYS * 86400,
            'path'     => '/',
            'httponly' => true,
            'secure'   => self::isHttps(),
            'samesite' => 'Lax',
        ]);
    }

    private static function forgetCookie(): void
    {
        setcookie(self::REMEMBER_COOKIE, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'secure'   => self::isHttps(),
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[self::REMEMBER_COOKIE]);
    }

    private static function clearSession(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 3600,
                'path'     => $p['path'],
                'httponly' => true,
                'secure'   => $p['secure'],
                'samesite' => 'Lax',
            ]);
        }
    }

    private static function isHttps(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    }
}
