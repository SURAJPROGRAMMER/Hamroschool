<?php
// Serves a file from the `files` table by id: view_file.php?file_id=3 (add &download=1 to download)
// Only PDFs and images stored inside the site folder are served.
include 'db.php';

$siteRoot = realpath(__DIR__ . '/../../../..');
$types = [
    'pdf'  => 'application/pdf',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'gif'  => 'image/gif',
    'webp' => 'image/webp',
];

$fileId = filter_input(INPUT_GET, 'file_id', FILTER_VALIDATE_INT);
if (!$fileId) {
    http_response_code(400);
    exit('No file specified!');
}

$stmt = $conn->prepare("SELECT file_path FROM files WHERE id = ?");
$stmt->bind_param("i", $fileId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) {
    http_response_code(404);
    exit('File not found in database!');
}

// Paths are stored relative to the site root (older rows may start with "../").
$stored = ltrim(str_replace('\\', '/', (string) $row['file_path']), './');
$path = realpath($siteRoot . '/' . $stored);
if ($path === false || strncmp($path, $siteRoot . DIRECTORY_SEPARATOR, strlen($siteRoot) + 1) !== 0 || !is_file($path)) {
    http_response_code(404);
    exit('File not found on server!');
}

$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
if (!isset($types[$ext])) {
    http_response_code(403);
    exit('Cannot view this file type. Use Download.');
}

header('Content-Type: ' . $types[$ext]);
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . filesize($path));
$disposition = filter_input(INPUT_GET, 'download', FILTER_VALIDATE_BOOLEAN) ? 'attachment' : 'inline';
header('Content-Disposition: ' . $disposition . '; filename="' . rawurlencode(basename($path)) . '"');
readfile($path);
