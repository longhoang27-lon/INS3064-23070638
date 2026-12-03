<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 10 - Homework 10: Contact Manager - configuration
 *             PDO connection (one shared $pdo), session start, flash messages
 *             and small helper functions used by every page.
 */

// Connection settings as constants (XAMPP default: root with no password)
define('DB_HOST', 'localhost');
define('DB_NAME', 'contact_manager');
define('DB_USER', 'root');
define('DB_PASS', '');

// Groups allowed in the dropdown (also used for validation)
const CONTACT_GROUPS = ['Family', 'Friends', 'Work', 'Other', 'General'];

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Log the technical message, show a friendly one
    error_log('contact_manager connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Could not connect to the database. Please start MySQL in XAMPP and import setup.sql.');
}

/**
 * Escape a value for HTML output.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Save a one-time message (success, error or warning) for the next page.
 */
function setFlash(string $message, string $type = 'success'): void
{
    $_SESSION['message']      = $message;
    $_SESSION['message_type'] = $type;
}

/**
 * Save a flash message and redirect. Nothing is printed before header().
 */
function redirect(string $url, ?string $message = null, string $type = 'success'): void
{
    if ($message !== null) {
        setFlash($message, $type);
    }
    header('Location: ' . $url);
    exit;
}

/**
 * Read an id from the query string; returns null if it is not a positive integer.
 */
function getIdFromQuery(): ?int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return ($id === false || $id === null) ? null : $id;
}

/**
 * Load one contact by id, or null if it does not exist.
 */
function findContact(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, name, email, phone, group_name, notes, created_at, updated_at
                           FROM contacts WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $contact = $stmt->fetch();
    return $contact === false ? null : $contact;
}

/**
 * Validate the add/edit form. $ignoreId skips the current contact
 * when checking that the email is unique (needed on edit).
 * Returns [cleanData, errors].
 */
function validateContact(PDO $pdo, array $input, ?int $ignoreId = null): array
{
    $data = [
        'name'       => trim($input['name'] ?? ''),
        'email'      => trim($input['email'] ?? ''),
        'phone'      => trim($input['phone'] ?? ''),
        'group_name' => $input['group_name'] ?? 'General',
        'notes'      => trim($input['notes'] ?? ''),
    ];
    $errors = [];

    // Name
    if ($data['name'] === '') {
        $errors['name'] = 'Name is required.';
    } elseif (mb_strlen($data['name']) > 100) {
        $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    // Email: required, valid format, unique
    if ($data['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif (mb_strlen($data['email']) > 150) {
        $errors['email'] = 'Email must be 150 characters or fewer.';
    } else {
        $sql    = 'SELECT COUNT(*) FROM contacts WHERE email = :email';
        $params = [':email' => $data['email']];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $ignoreId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ((int) $stmt->fetchColumn() > 0) {
            $errors['email'] = 'This email is already used by another contact.';
        }
    }

    // Phone: optional; digits, spaces, +, -, ( ) only
    if ($data['phone'] !== '' && !preg_match('/^[0-9 +().-]{8,20}$/', $data['phone'])) {
        $errors['phone'] = 'Phone may only contain digits, spaces, +, -, ( ) and must be 8-20 characters.';
    }

    // Group must come from the dropdown list
    if (!in_array($data['group_name'], CONTACT_GROUPS, true)) {
        $errors['group_name'] = 'Please choose a group from the list.';
        $data['group_name']   = 'General';
    }

    return [$data, $errors];
}
