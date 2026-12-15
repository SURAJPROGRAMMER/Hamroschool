<?php

include 'config.php';
require_once __DIR__ . '/../includes/uploads.php';

if(isset($_POST['submit'])){

   $name = trim((string) ($_POST['name'] ?? ''));
   $email = trim((string) ($_POST['email'] ?? ''));
   $pass = (string) ($_POST['password'] ?? '');
   $cpass = (string) ($_POST['cpassword'] ?? '');

   $stmt = mysqli_prepare($conn, 'SELECT id FROM `user_form` WHERE email = ?');
   mysqli_stmt_bind_param($stmt, 's', $email);
   mysqli_stmt_execute($stmt);
   $exists = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

   $image = '';
   if($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)){
      $message[] = 'please enter a name and a valid email!';
   }elseif($exists){
      $message[] = 'user already exist';
   }elseif(strlen($pass) < 8){
      $message[] = 'password must be at least 8 characters!';
   }elseif($pass !== $cpass){
      $message[] = 'confirm password not matched!';
   }else{
      if(upload_chosen($_FILES['image'] ?? null)){
         [$image, $uploadError] = save_upload($_FILES['image'], __DIR__ . '/uploaded_img', IMAGE_EXTENSIONS);
         if($image === null){
            $message[] = $uploadError;
         }
      }

      if(!isset($message)){
         $hash = password_hash($pass, PASSWORD_DEFAULT);
         $insert = mysqli_prepare($conn, 'INSERT INTO `user_form`(name, email, password, image) VALUES(?, ?, ?, ?)');
         mysqli_stmt_bind_param($insert, 'ssss', $name, $email, $hash, $image);

         if(mysqli_stmt_execute($insert)){
            header('location:login.php');
            exit;
         }else{
            $message[] = 'registeration failed!';
         }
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
   <title>register</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post" enctype="multipart/form-data">
      <h3>register now</h3>
      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="message">'.htmlspecialchars($msg).'</div>';
         }
      }
      ?>
      <input type="text" name="name" placeholder="enter username" class="box" required>
      <input type="email" name="email" placeholder="enter email" class="box" required>
      <input type="password" name="password" placeholder="enter password" class="box" required>
      <input type="password" name="cpassword" placeholder="confirm password" class="box" required>
      <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png">
      <input type="submit" name="submit" value="register now" class="btn">
      <p>already have an account? <a href="login.php">login now</a></p>
   </form>

</div>

</body>
</html>