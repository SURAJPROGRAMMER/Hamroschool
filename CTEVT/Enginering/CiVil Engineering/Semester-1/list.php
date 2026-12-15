<?php
include 'db.php';

$result = $conn->query("SELECT * FROM files ORDER BY uploaded_at DESC");

function h($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

echo "<h2>Uploaded Files</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr>
        <th>ID</th>
        <th>Category</th>
        <th>Grade</th>
        <th>Faculty</th>
        <th>Year/Sem</th>
        <th>Content</th>
        <th>Subject</th>
        <th>Actions</th>
      </tr>";

while ($row = $result->fetch_assoc()) {
    $id = (int) $row['id'];
    echo "<tr>
            <td>{$id}</td>
            <td>" . h($row['category']) . "</td>
            <td>" . h($row['grade']) . "</td>
            <td>" . h($row['faculty_name']) . "</td>
            <td>" . h($row['year_sem']) . "</td>
            <td>" . h($row['content_type']) . "</td>
            <td>" . h($row['subject_name']) . "</td>
            <td>
                <a href='view_file.php?file_id={$id}' target='_blank'>
                    <button>View</button>
                </a>
                <a href='view_file.php?file_id={$id}&download=1'>
                    <button>Download</button>
                </a>
            </td>
          </tr>";
}
echo "</table>";

$conn->close();
?>
