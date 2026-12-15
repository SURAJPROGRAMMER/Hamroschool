<?php
include 'db.php'; // make sure db.php connects to your hamro_school DB
require_once __DIR__ . '/../../includes/uploads.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'] ?? '';
    $grade = $_POST['grade'] ?? '';
    $faculty_category = $_POST['faculty_category'] ?? '';
    $faculty_name = $_POST['faculty_name'] ?? '';
    $year_sem = $_POST['year_sem'] ?? '';
    $content_type = $_POST['content_type'] ?? '';
    $subject_name = $_POST['subject_name'] ?? '';

    // Documents go to the site's files/ folder under a random name.
    [$stored, $uploadError] = save_upload(
        $_FILES['file'] ?? [],
        __DIR__ . '/../../files',
        array_merge(DOCUMENT_EXTENSIONS, IMAGE_EXTENSIONS),
        25 * 1024 * 1024
    );
    if ($stored === null) {
        http_response_code(400);
        exit('❌ ' . htmlspecialchars($uploadError));
    }
    $targetFilePath = 'files/' . $stored; // relative to the site root

    $stmt = $conn->prepare("INSERT INTO files 
        (category, grade, faculty_category, faculty_name, year_sem, content_type, subject_name, file_path) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $category, $grade, $faculty_category, $faculty_name, $year_sem, $content_type, $subject_name, $targetFilePath);

    if ($stmt->execute()) {
        echo "✅ File uploaded successfully!<br>";
        echo "<a href='../../CTEVT/Enginering/CiVil Engineering/Semester-1/list.php'>View Uploaded Files</a>";
    } else {
        error_log('upload.php: ' . $stmt->error);
        echo "❌ Database error. Please try again.";
    }
}
?>
