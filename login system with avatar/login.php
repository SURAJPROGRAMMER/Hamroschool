<?php

include 'config.php';
require_once __DIR__ . '/../includes/uploads.php';
session_start();

if(isset($_POST['submit'])){

   $email = trim((string) ($_POST['email'] ?? ''));
   $pass = (string) ($_POST['password'] ?? '');

   $stmt = mysqli_prepare($conn, 'SELECT id, password FROM `user_form` WHERE email = ?');
   mysqli_stmt_bind_param($stmt, 's', $email);
   mysqli_stmt_execute($stmt);
   $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

   [$matches, $upgrade] = $row ? check_password($pass, $row['password']) : [false, false];

   if($matches){
      if($upgrade){
         // Replace an old md5 hash with a modern one the first time the user logs in.
         $newHash = password_hash($pass, PASSWORD_DEFAULT);
         $up = mysqli_prepare($conn, 'UPDATE `user_form` SET password = ? WHERE id = ?');
         mysqli_stmt_bind_param($up, 'si', $newHash, $row['id']);
         mysqli_stmt_execute($up);
      }
      session_regenerate_id(true);
      $_SESSION['user_id'] = (int) $row['id'];
      header('location:home.php');
      exit;
   }else{
      $message[] = 'incorrect email or password!';
   }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post" enctype="multipart/form-data">
      <h3>login now</h3>
      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="message">'.htmlspecialchars($msg).'</div>';
         }
      }
      ?>
      <input type="email" name="email" placeholder="enter email" class="box" required>
      <input type="password" name="password" placeholder="enter password" class="box" required>
      <input type="submit" name="submit" value="login now" class="btn">
      <p>don't have an account? <a href="register.php">regiser now</a></p>
   </form>

</div>

</body>
</html>