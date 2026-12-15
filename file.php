<?php
declare(strict_types=1);

/**
 * Serves an uploaded resource file by id, instead of exposing raw paths.
 *
 *   file.php?id=12              open in the browser when the type allows it
 *   file.php?id=12&download=1   force a download
 *
 * The path comes from the resources table, is resolved inside the site folder
 * and only the file types listed in SERVABLE_TYPES (bootstrap.php) are served.
 */

require __DIR__ . '/includes/bootstrap.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    not_found('No file was specified.');
}

$row = db_row('SELECT name, file_path FROM resources WHERE id = ?', 'i', [$id]);
$file = $row ? servable_file($row['file_path']) : null;
if ($file === null) {
    not_found('That file could not be found.');
}

['absolute' => $absolute, 'ext' => $ext, 'type' => $contentType, 'inline' => $inlineOk] = $file;

$asDownload = !$inlineOk || filter_input(INPUT_GET, 'download', FILTER_VALIDATE_BOOLEAN);

// A readable download name from the resource title, falling back to the stored name.
$base = trim((string) preg_replace('/[^\p{L}\p{N} ._-]+/u', '', (string) $row['name']));
$downloadName = ($base !== '' ? $base : pathinfo($absolute, PATHINFO_FILENAME)) . '.' . $ext;

header('Content-Type: ' . $contentType);
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . filesize($absolute));
header(
    'Content-Disposition: ' . ($asDownload ? 'attachment' : 'inline')
    . '; filename="' . addcslashes(preg_replace('/[^\x20-\x7E]/', '_', $downloadName), '"\\') . '"'
    . "; filename*=UTF-8''" . rawurlencode($downloadName)
);
header('Cache-Control: public, max-age=3600');

readfile($absolute);
exit;
