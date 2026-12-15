<?php
declare(strict_types=1);

/**
 * Safe handling of uploaded files, shared by every upload form on the site.
 *
 * The visitor's file name is never used: the stored name is random and its
 * extension comes from a fixed allowlist (and, for images, from the real file
 * type). The upload folder also gets an .htaccess that stops scripts running.
 */

const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
const DOCUMENT_EXTENSIONS = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip', 'txt'];

/**
 * Save one uploaded file.
 *
 * @param array    $file       an entry of $_FILES
 * @param string   $directory  folder to store it in (created if missing)
 * @param string[] $allowed    allowed lowercase extensions
 * @param int      $maxBytes   size limit
 * @return array{0: ?string, 1: ?string} [stored file name, error message]; exactly one is null
 */
function save_upload(array $file, string $directory, array $allowed, int $maxBytes = 2000000): array
{
    $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE) {
        return [null, 'The file is too large.'];
    }
    if ($code !== UPLOAD_ERR_OK || !is_uploaded_file((string) $file['tmp_name'])) {
        return [null, 'The file could not be uploaded.'];
    }
    if ((int) $file['size'] > $maxBytes) {
        return [null, 'The file is too large.'];
    }

    $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed, true)) {
        return [null, 'This file type is not allowed.'];
    }

    // Images must really be images, and the type decides the extension.
    if (array_intersect($allowed, IMAGE_EXTENSIONS) && in_array($extension, IMAGE_EXTENSIONS, true)) {
        $info = @getimagesize($file['tmp_name']);
        $byType = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
        if ($info === false || !isset($byType[$info[2]])) {
            return [null, 'The file is not a valid image.'];
        }
        $extension = $byType[$info[2]];
    }

    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        return [null, 'The upload folder could not be created.'];
    }
    $guard = rtrim($directory, '/\\') . '/.htaccess';
    if (!is_file($guard)) {
        @file_put_contents($guard, "<FilesMatch \"\\.(php|phtml|phar|php[0-9])$\">\n    Require all denied\n</FilesMatch>\n");
    }

    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], rtrim($directory, '/\\') . '/' . $name)) {
        return [null, 'The file could not be saved.'];
    }
    return [$name, null];
}

/** True when the visitor chose a file in this $_FILES entry. */
function upload_chosen(?array $file): bool
{
    return $file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
}

/**
 * Check a password against a stored hash. Accepts the old unsalted md5 hashes
 * the first version stored, and says when the hash should be upgraded.
 *
 * @return array{0: bool, 1: bool} [password matches, hash should be replaced]
 */
function check_password(string $password, string $stored): array
{
    if (password_verify($password, $stored)) {
        return [true, password_needs_rehash($stored, PASSWORD_DEFAULT)];
    }
    if (strlen($stored) === 32 && ctype_xdigit($stored) && hash_equals(strtolower($stored), md5($password))) {
        return [true, true];
    }
    return [false, false];
}
