<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 (A) - logout
 *             POST + CSRF token only, so another site cannot log the user out.
 *             Empties and destroys the session, deletes the cookie, back to login.
 */
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCSRF()) {
    header('Location: dashboard.php');
    exit;
}

$_SESSION = [];
$p = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => $p['path'],
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_destroy();

session_start(); // a new, empty session only to carry the message
setFlash('success', 'You have been logged out.');
header('Location: login.php');
exit;
