<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Exercise 13 (A + B) - logout: delete the remember token and
 *             cookie, destroy the session, go back to the login page.
 */

require_once __DIR__ . '/config.php';

forgetRememberToken($pdo);

$_SESSION = [];
setcookie(session_name(), '', cookieOptions(time() - 3600));
session_destroy();

session_start(); // fresh session only for the message
setFlash('success', 'You have been logged out.');
header('Location: login.php');
exit;
