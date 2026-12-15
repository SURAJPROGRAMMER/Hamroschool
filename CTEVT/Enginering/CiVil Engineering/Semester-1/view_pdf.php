<?php
// view_pdf.php?file=files/example.pdf  (path relative to the site root, PDFs only)
$siteRoot = realpath(__DIR__ . '/../../../..');
$requested = isset($_GET['file']) && is_string($_GET['file']) ? $_GET['file'] : '';

if ($requested === '') {
    http_response_code(400);
    exit('No file specified.');
}

$path = realpath($siteRoot . '/' . ltrim(str_replace('\\', '/', $requested), '/'));
$inside = $path !== false && strncmp($path, $siteRoot . DIRECTORY_SEPARATOR, strlen($siteRoot) + 1) === 0;

if (!$inside || !is_file($path) || strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'pdf') {
    http_response_code(404);
    exit('File not found or not a PDF.');
}

header('Content-Type: application/pdf');
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline; filename="' . rawurlencode(basename($path)) . '"');
readfile($path);
