<?php
require __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/uploads.php';

// Retrieve inputs
$board_id = intval($_POST['board_id'] ?? 0);
$level_id = intval($_POST['level_id'] ?? 0);
$sub_level_id = intval($_POST['sub_level_id'] ?? 0);
$content_type = $_POST['content_type'] ?? '';
$subject_name = trim($_POST['subject_name'] ?? '');

// Validate minimal
if (!$board_id || !$level_id || empty($content_type) || empty($subject_name) || empty($_FILES['file'])) {
    die("Missing required fields.");
}

// Handle upload: random name, allowed document/image types only
[$stored, $uploadError] = save_upload(
    $_FILES['file'],
    __DIR__ . '/uploads/resources',
    array_merge(DOCUMENT_EXTENSIONS, IMAGE_EXTENSIONS),
    25 * 1024 * 1024
);
if ($stored === null) {
    http_response_code(400);
    die(htmlspecialchars($uploadError));
}
$file_path = 'uploads/resources/' . $stored;

// Insert into resources
$stmt = $conn->prepare("INSERT INTO resources (levels_id, type, name, link, image, file_path) VALUES (?, ?, ?, ?, ?, ?)");
$type = $content_type;
$name = $subject_name;
$link = ''; // if you want separate link, leave empty or set
$image = ''; // optional thumbnail
$stmt->bind_param("isssss", $level_id, $type, $name, $link, $image, $file_path);
if ($stmt->execute()) {
    echo "Upload successful. <a href='display_resources.php'>View resources</a>";
} else {
    error_log('fatch/upload.php: ' . $stmt->error);
    echo "Could not save the resource. Please try again.";
}
$stmt->close();
?>
