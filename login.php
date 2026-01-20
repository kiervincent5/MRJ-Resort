<?php

include 'FUNC/config.php';
include 'FUNC/function.php';

session_start();

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    if (!empty($email) && !empty($pass) && !is_numeric($email)) {
        $query = "SELECT * FROM user WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_array($result);

            if ($row['user_type'] == 'admin' && $row['password'] == $pass) {
                $_SESSION['admin_name'] = $row['name'];
                header('location: ADMIN/admin_dash.php');
            } elseif ($row['user_type'] == 'user' && $row['password'] == $pass)      {
                $_SESSION['id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $row['email'];


                header('location: user.php');
            } else {
                echo "<script type='text/javascript'> alert('Wrong password')</script>";
            }
        } else {
            echo "<script type='text/javascript'> alert('User not found')</script>";
        }
    } else {
        echo "<script type='text/javascript'> alert('Invalid input')</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login form</title>
   <link rel="stylesheet" href="stylesfolder/register.css">
</head>
<body>
   <div class="back">
      <h1>Go Back To MRJ Resort <a  class="home" href="index.php">Home</a></h1>
   </div>
<div class="form-container">

   <form action="" method="post">
      <h3>login now</h3>
      <input type="email" name="email" required placeholder="enter your email">
      <input type="password" name="password" required placeholder="enter your password">
      <input type="submit" name="submit" value="login now" class="form-btn">
      <p>Don't have an account? <a href="register.php">Register Now</a></p>
   </form>

</div>

</body>
</html>