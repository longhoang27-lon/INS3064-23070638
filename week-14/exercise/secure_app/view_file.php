<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 (B) - serve an uploaded file (login required)
 *             secure_uploads/ cannot be opened by URL, so this page reads the
 *             file and sends it with the MIME type saved in the database.
 */
require_once 'config.php';
requireLogin();

$id   = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT stored_name, mime_type, file_size FROM uploaded_files WHERE id = ?');
$stmt->execute([$id]);
$file = $stmt->fetch();

if (!$file) {
    http_response_code(404);
    exit('File not found');
}

$path = UPLOAD_DIR . basename($file['stored_name']); // basename(): no "../" tricks
if (!is_file($path)) {
    http_response_code(404);
    exit('File not found on disk');
}

header('Content-Type: ' . $file['mime_type']);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline; filename="' . basename($file['stored_name']) . '"');
readfile($path);
