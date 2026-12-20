<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Product Management - safe image upload
 *             JPEG / PNG / GIF only, max 2 MB. Both the extension AND the real
 *             MIME type (read from the file content) must match. Files get a
 *             random name, so a user can never choose or overwrite a file name.
 *             Homework 14: 4 checks = extension, size, finfo MIME, getimagesize().
 */

namespace App\Core;

use finfo;

class ImageUpload
{
    public const MAX_SIZE = 2 * 1024 * 1024; // 2 MB

    // extension => the MIME type the file content must have
    private const ALLOWED = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
    ];

    private const DIR = __DIR__ . '/../../public/uploads/';

    /**
     * Did the user choose a file in this field?
     */
    public static function hasFile(string $field): bool
    {
        return isset($_FILES[$field]) && $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE;
    }

    /**
     * Returns an error message, or null when the file is a valid image.
     */
    public static function validate(array $file): ?string
    {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            return 'The image is larger than 2 MB.';
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return 'The upload failed. Please try again.';
        }
        if ($file['size'] > self::MAX_SIZE) {
            return 'The image is larger than 2 MB.';
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!isset(self::ALLOWED[$ext])) {
            return 'Only JPG, PNG and GIF images are allowed.';
        }

        // The browser's type can be faked, so read the real type from the file itself
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if ($mime !== self::ALLOWED[$ext]) {
            return 'The file content is not a real ' . strtoupper($ext) . ' image.';
        }

        // Last check: PHP must be able to read the picture's width and height
        $info = @getimagesize($file['tmp_name']);
        if ($info === false || $info[0] < 1 || $info[1] < 1) {
            return 'The file is not a valid image.';
        }

        return null;
    }

    /**
     * Move a validated file into public/uploads/ and return its new name.
     */
    public static function save(array $file): string
    {
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $name = bin2hex(random_bytes(16)) . '.' . $ext; // e.g. 9f86d081...a3.png

        if (!move_uploaded_file($file['tmp_name'], self::DIR . $name)) {
            throw new \RuntimeException('Could not save the uploaded image.');
        }
        return $name;
    }

    /**
     * Remove an old image file (used on replace and on delete).
     */
    public static function delete(?string $name): void
    {
        // basename() stops paths like "../config/database.php"
        if ($name !== null && $name !== '' && is_file(self::DIR . basename($name))) {
            unlink(self::DIR . basename($name));
        }
    }
}
