<?php

include 'config.php';
require_once __DIR__ . '/../includes/uploads.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
if(!$user_id){
   header('location:login.php');
   exit;
}

// Current user, or back to the login page.
$stmt = mysqli_prepare($conn, 'SELECT * FROM `user_form` WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$fetch = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$fetch) {
   session_destroy();
   header('location:login.php');
   exit;
}

if(isset($_POST['update_profile'])){

   $update_name = trim((string) ($_POST['update_name'] ?? ''));
   $update_email = trim((string) ($_POST['update_email'] ?? ''));

   $taken = mysqli_prepare($conn, 'SELECT id FROM `user_form` WHERE email = ? AND id <> ?');
   mysqli_stmt_bind_param($taken, 'si', $update_email, $user_id);
   mysqli_stmt_execute($taken);

   if($update_name === '' || !filter_var($update_email, FILTER_VALIDATE_EMAIL)){
      $message[] = 'please enter a name and a valid email!';
   }elseif(mysqli_fetch_assoc(mysqli_stmt_get_result($taken))){
      $message[] = 'that email is already used!';
   }else{
      $upd = mysqli_prepare($conn, 'UPDATE `user_form` SET name = ?, email = ? WHERE id = ?');
      mysqli_stmt_bind_param($upd, 'ssi', $update_name, $update_email, $user_id);
      mysqli_stmt_execute($upd);
      $fetch['name'] = $update_name;
      $fetch['email'] = $update_email;
   }

   $old_pass = (string) ($_POST['update_pass'] ?? '');
   $new_pass = (string) ($_POST['new_pass'] ?? '');
   $confirm_pass = (string) ($_POST['confirm_pass'] ?? '');

   if($old_pass !== '' || $new_pass !== '' || $confirm_pass !== ''){
      [$oldOk] = check_password($old_pass, $fetch['password']);
      if(!$oldOk){
         $message[] = 'old password not matched!';
      }elseif(strlen($new_pass) < 8){
         $message[] = 'new password must be at least 8 characters!';
      }elseif($new_pass !== $confirm_pass){
         $message[] = 'confirm password not matched!';
      }else{
         $hash = password_hash($new_pass, PASSWORD_DEFAULT);
         $pw = mysqli_prepare($conn, 'UPDATE `user_form` SET password = ? WHERE id = ?');
         mysqli_stmt_bind_param($pw, 'si', $hash, $user_id);
         mysqli_stmt_execute($pw);
         $message[] = 'password updated successfully!';
      }
   }

   if(upload_chosen($_FILES['update_image'] ?? null)){
      [$stored, $uploadError] = save_upload($_FILES['update_image'], __DIR__ . '/uploaded_img', IMAGE_EXTENSIONS);
      if($stored === null){
         $message[] = $uploadError;
      }else{
         $img = mysqli_prepare($conn, 'UPDATE `user_form` SET image = ? WHERE id = ?');
         mysqli_stmt_bind_param($img, 'si', $stored, $user_id);
         mysqli_stmt_execute($img);
         $fetch['image'] = $stored;
         $message[] = 'image updated succssfully!';
      }
   }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>update profile</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<div class="update-profile">

   <form action="" method="post" enctype="multipart/form-data">
      <?php
         if($fetch['image'] == ''){
            echo '<img src="images/default-avatar.png">';
         }else{
            echo '<img src="uploaded_img/'.htmlspecialchars($fetch['image']).'">';
         }
         if(isset($message)){
            foreach($message as $msg){
               echo '<div class="message">'.htmlspecialchars($msg).'</div>';
            }
         }
      ?>
      <div class="flex">
         <div class="inputBox">
            <span>username :</span>
            <input type="text" name="update_name" value="<?php echo htmlspecialchars($fetch['name']); ?>" class="box">
            <span>your email :</span>
            <input type="email" name="update_email" value="<?php echo htmlspecialchars($fetch['email']); ?>" class="box">
            <span>update your pic :</span>
            <input type="file" name="update_image" accept="image/jpg, image/jpeg, image/png" class="box">
         </div>
         <div class="inputBox">
            <span>old password :</span>
            <input type="password" name="update_pass" placeholder="enter previous password" class="box">
            <span>new password :</span>
            <input type="password" name="new_pass" placeholder="enter new password" class="box">
            <span>confirm password :</span>
            <input type="password" name="confirm_pass" placeholder="confirm new password" class="box">
         </div>
      </div>
      <input type="submit" value="update profile" name="update_profile" class="btn">
      <a href="home.php" class="delete-btn">go back</a>
   </form>

</div>

</body>
</html>