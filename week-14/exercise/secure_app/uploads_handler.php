<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 (B) - upload handler
 *             CSRF -> upload error -> size <= 2 MB -> real MIME with finfo ->
 *             extension must match the MIME -> random name -> secure_uploads/ ->
 *             metadata in uploaded_files -> redirect with a message.
 */
require_once 'config.php';
requireLogin();

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: uploads_form.php');
    exit;
}

/** Send the user back to the form with an error. */
function fail(string $message, array $extra = []): never
{
    setFlash('error', $message, $extra);
    header('Location: uploads_form.php');
    exit;
}

// A file bigger than post_max_size empties $_POST and $_FILES completely
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    fail('The file is far too large. The limit is 2 MB.');
}

// Step 1: CSRF
if (!verifyCSRF()) {
    fail('Invalid form submission. Please try again.');
}

$file = $_FILES['product_image'] ?? null;

// Step 2: upload errors
if (!$file || !is_array($file['error'])) {
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        fail('Please choose an image.');
    }
}
if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
    fail('File size exceeds the 2 MB limit.');
}
if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
    fail('The upload failed. Please try again.');
}

// Step 3: size
if ($file['size'] > MAX_UPLOAD_SIZE) {
    fail('File size (' . formatSize((int) $file['size']) . ') exceeds the 2 MB limit.');
}

// Step 4: the REAL type, read from the file content ($_FILES['type'] can be faked)
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
if (!isset(ALLOWED_IMAGES[$mime])) {
    fail('Only JPEG, PNG, GIF, and WebP images are allowed.', ['Detected type: ' . $mime]);
}

// Step 5: the extension the user gave must match the real type
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, ALLOWED_IMAGES[$mime]['ext'], true)) {
    fail('The file extension does not match its content.', ['Extension: .' . $ext, 'Detected type: ' . $mime]);
}

// Step 6: random name; the extension comes from OUR list, not from the user
$safeName    = bin2hex(random_bytes(16)) . ALLOWED_IMAGES[$mime]['save'];
$destination = UPLOAD_DIR . $safeName;

// Step 7: move the file, then save its metadata
if (!move_uploaded_file($file['tmp_name'], $destination)) {
    fail('Could not save the file. Please try again.');
}

$originalName = mb_substr(basename($file['name']), 0, 255); // only for display, never used as a path
$stmt = $pdo->prepare(
    'INSERT INTO uploaded_files (original_name, stored_name, mime_type, file_size) VALUES (?, ?, ?, ?)'
);
$stmt->execute([$originalName, $safeName, $mime, (int) $file['size']]);

setFlash('success', 'Image "' . $originalName . '" uploaded successfully!', [
    'Stored as: ' . $safeName,
    'Size: ' . formatSize((int) $file['size']) . ' | Type: ' . $mime,
]);
header('Location: uploads_form.php');
exit;
