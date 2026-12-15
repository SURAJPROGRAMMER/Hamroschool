<?php
require_once 'db_connection.php';
require_once __DIR__ . '/../../includes/uploads.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $education = $_POST['education'];
    $school = $_POST['school'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Handle file upload: random name, real image types only
    $profile_pic = "";
    if (upload_chosen($_FILES["profile_pic"] ?? null)) {
        [$stored, $uploadError] = save_upload($_FILES["profile_pic"], __DIR__ . '/uploads', IMAGE_EXTENSIONS);
        if ($stored === null) {
            die(htmlspecialchars($uploadError));
        }
        $profile_pic = "uploads/" . $stored;
    }

    // Insert into database
    $sql = "INSERT INTO users (fullname, email, education, school, phone, address, profile_pic, password) 
            VALUES (:fullname, :email, :education, :school, :phone, :address, :profile_pic, :password)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':fullname' => $fullname,
        ':email' => $email,
        ':education' => $education,
        ':school' => $school,
        ':phone' => $phone,
        ':address' => $address,
        ':profile_pic' => $profile_pic,
        ':password' => $password
    ]);

    echo "Registration successful! Redirecting to login page in 3 seconds...";
    echo '<meta http-equiv="refresh" content="3;url=login.html">';

}
?>
