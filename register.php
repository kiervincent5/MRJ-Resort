<?php

include 'FUNC/config.php';

if(isset($_POST['submit']))
{
   $name =  $_POST['name'];
   $email =  $_POST['email'];
   $pass = $_POST['password'];
   $user_type = $_POST['usertype'];

   if(!empty($email) && !empty($pass) && !is_numeric($email))
   {
      $query = "INSERT INTO user(name, email, password, user_type) VALUES('$name','$email','$pass','$user_type')";
      if(mysqli_query($conn, $query)){
         header('location:login.php');
         echo "<script type='text/javascript'>alert('Successfully Register')</script>";
      }
      else {
         echo "<script type='text/javascript'>alert('Not Register')</script>";
      }
   }
   else {
      echo "<script type='text/javascript'>alert('Not Register')</script>";
   }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register form</title>
   <link rel="stylesheet" href="stylesfolder/register.css">
</head>
<body>
   <div class="back">
      <h1>Go Back To Family Beach Resort <a class="home" href="index.php">Home</a></h1>
   </div>
<div class="form-container">

   <form action="" method="post">
      <h3>register now</h3>

      <input type="text" name="name" required placeholder="enter your name">
      <input type="email" name="email" required placeholder="enter your email">
      <input type="password" name="password" required placeholder="enter your password">
      <select name="usertype" id="usertype">
         <option value="user">User</option>
         <option value="admin">Admin</option>
      </select>
      <input type="submit" name="submit" value="register now" class="form-btn">
      <p>Already have an account? <a href="login_form.php">Login Now</a></p>
   </form>

</div>

</body>
</html>