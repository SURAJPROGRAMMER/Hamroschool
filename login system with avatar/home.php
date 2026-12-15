<?php

include 'config.php';
session_start();

if(isset($_GET['logout'])){
   $_SESSION = [];
   session_destroy();
   header('location:login.php');
   exit;
}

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

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<div class="container">

   <div class="profile">
      <h3><?php echo htmlspecialchars($fetch['name']); ?></h3>
      <a href="update_profile.php" class="btn">update profile</a>
      <a href="home.php?logout=<?php echo $user_id; ?>" class="delete-btn">logout</a>
      <p>new <a href="login.php">login</a> or <a href="register.php">register</a></p>
   </div>

</div>

</body>
</html>