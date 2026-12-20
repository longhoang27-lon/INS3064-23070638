<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 - config: secure session, PDO, tables,
 *             security headers and helpers (CSRF, escaping, login check, flash).
 *             Every page starts with: require_once 'config.php';
 */

// ---------- 1. Errors and security headers ----------
ini_set('display_errors', '0'); // never show PHP errors (paths, SQL) to visitors
ini_set('log_errors', '1');

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'");

// ---------- 2. Secure session (settings BEFORE session_start) ----------
ini_set('session.cookie_httponly', '1');  // JavaScript cannot read the session cookie
ini_set('session.cookie_samesite', 'Lax'); // other sites' POST forms do not get the cookie
ini_set('session.use_strict_mode', '1');  // refuse session ids the server did not create
ini_set('session.use_only_cookies', '1'); // never take the id from the URL
session_start();

// ---------- 3. Database (PDO, real prepared statements) ----------
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=secure_app;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // real prepared statements
        ]
    );
} catch (PDOException $e) {
    error_log('DB Error: ' . $e->getMessage()); // details go to the log only
    http_response_code(500);
    die('A database error occurred. Please try again later.');
}

// ---------- 4. Tables (created on the first run) ----------
$pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
        id            INT AUTO_INCREMENT PRIMARY KEY,
        username      VARCHAR(30)  NOT NULL UNIQUE,
        email         VARCHAR(150) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        bio           TEXT NULL,
        created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");
$pdo->exec("
    CREATE TABLE IF NOT EXISTS uploaded_files (
        id            INT AUTO_INCREMENT PRIMARY KEY,
        original_name VARCHAR(255) NOT NULL,
        stored_name   VARCHAR(255) NOT NULL,
        mime_type     VARCHAR(50)  NOT NULL,
        file_size     INT NOT NULL,
        uploaded_at   DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Seed a test user: testuser / password123
$check = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
$check->execute(['testuser']);
if ((int) $check->fetchColumn() === 0) {
    $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
    $stmt->execute(['testuser', 'test@example.com', password_hash('password123', PASSWORD_DEFAULT)]);
}

// ---------- 5. Upload settings ----------
const MAX_UPLOAD_SIZE = 2 * 1024 * 1024; // 2 MB
const UPLOAD_DIR      = __DIR__ . '/secure_uploads/';
// real MIME type => allowed original extensions and the extension we save with
const ALLOWED_IMAGES  = [
    'image/jpeg' => ['ext' => ['jpg', 'jpeg'], 'save' => '.jpg'],
    'image/png'  => ['ext' => ['png'],         'save' => '.png'],
    'image/gif'  => ['ext' => ['gif'],         'save' => '.gif'],
    'image/webp' => ['ext' => ['webp'],        'save' => '.webp'],
];

// ---------- 6. Helpers ----------

/** Escape output for HTML (prevents XSS). */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** The CSRF token of this session (created on first use). */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // 64 hex characters
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input with the token: printed inside every POST form. */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/** Is the submitted token the same as the session token? */
function verifyCSRF(): bool
{
    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !is_string($_POST['csrf_token'])) {
        return false;
    }
    // hash_equals: constant-time comparison, no timing hints
    return hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/** Protected pages call this first. */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please log in first.');
        header('Location: login.php');
        exit;
    }
}

/** One-time message for the next page (Post/Redirect/Get). */
function setFlash(string $type, string $message, array $extra = []): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message, 'extra' => $extra];
}

function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/** 1258291 -> "1.2 MB" */
function formatSize(int $bytes): string
{
    return $bytes >= 1048576
        ? round($bytes / 1048576, 1) . ' MB'
        : round($bytes / 1024, 1) . ' KB';
}
