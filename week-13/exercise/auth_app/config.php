<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Exercise 13 - config: session, PDO, tables, seed users,
 *             helpers (login check, roles, remember-me tokens, auto-login).
 */

session_start();

try {
    $pdo = new PDO('mysql:host=localhost;dbname=auth_app;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Could not connect to the database. Start MySQL and import ../setup.sql first.');
}

$pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
        id            INT AUTO_INCREMENT PRIMARY KEY,
        username      VARCHAR(30)  NOT NULL UNIQUE,
        email         VARCHAR(100) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role          ENUM('user', 'admin') NOT NULL DEFAULT 'user',
        created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Exercise B: one row per remembered browser; only the token HASH is stored
$pdo->exec("
    CREATE TABLE IF NOT EXISTS remember_tokens (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        user_id    INT NOT NULL,
        token_hash VARCHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        INDEX (token_hash),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Seed users (only when they do not exist yet)
$seed = $pdo->prepare(
    'INSERT IGNORE INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)'
);
if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
    $seed->execute([':u' => 'admin',   ':e' => 'admin@example.com',   ':p' => password_hash('admin123', PASSWORD_DEFAULT),   ':r' => 'admin']);
    $seed->execute([':u' => 'student', ':e' => 'student@example.com', ':p' => password_hash('student123', PASSWORD_DEFAULT), ':r' => 'user']);
}

const REMEMBER_COOKIE = 'remember_me';
const REMEMBER_DAYS   = 30;

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please log in first.');
        header('Location: login.php');
        exit;
    }
}

// Exercise C
function requireRole(string $role): void
{
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header('Location: unauthorized.php');
        exit;
    }
}

function loginUser(array $user): void
{
    session_regenerate_id(true); // new session id after login
    $_SESSION['user_id']  = (int) $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];
}

function cookieOptions(int $expires): array
{
    return [
        'expires'  => $expires,
        'path'     => '/',
        'httponly' => true,                                               // JavaScript cannot read it
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', // true on HTTPS only
        'samesite' => 'Lax',
    ];
}

// Exercise B: create a token, store its hash, send the raw token in the cookie
function issueRememberToken(PDO $pdo, int $userId): void
{
    $token = bin2hex(random_bytes(32));
    $stmt  = $pdo->prepare(
        'INSERT INTO remember_tokens (user_id, token_hash, expires_at)
         VALUES (:user_id, :hash, DATE_ADD(NOW(), INTERVAL ' . REMEMBER_DAYS . ' DAY))'
    );
    $stmt->execute([':user_id' => $userId, ':hash' => hash('sha256', $token)]);
    setcookie(REMEMBER_COOKIE, $token, cookieOptions(time() + REMEMBER_DAYS * 86400));
}

function forgetRememberToken(PDO $pdo): void
{
    if (!empty($_COOKIE[REMEMBER_COOKIE])) {
        $stmt = $pdo->prepare('DELETE FROM remember_tokens WHERE token_hash = :hash');
        $stmt->execute([':hash' => hash('sha256', $_COOKIE[REMEMBER_COOKIE])]);
    }
    setcookie(REMEMBER_COOKIE, '', cookieOptions(time() - 3600));
    unset($_COOKIE[REMEMBER_COOKIE]);
}

// Exercise B: auto-login from the cookie (runs on every page)
if (!isLoggedIn() && !empty($_COOKIE[REMEMBER_COOKIE])) {
    $stmt = $pdo->prepare(
        'SELECT u.id, u.username, u.role
         FROM remember_tokens t JOIN users u ON u.id = t.user_id
         WHERE t.token_hash = :hash AND t.expires_at > NOW()'
    );
    $stmt->execute([':hash' => hash('sha256', $_COOKIE[REMEMBER_COOKIE])]);
    $user = $stmt->fetch();

    forgetRememberToken($pdo);              // the used token is deleted either way
    if ($user) {
        loginUser($user);
        issueRememberToken($pdo, (int) $user['id']); // token rotation
    }
}
