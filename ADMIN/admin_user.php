<?php
session_start();

// Authentication check
if(!isset($_SESSION['admin_name'])){
   header('location:../login.php');
   exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
</head>
<body>
    
<div class="admin-layout">
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>MRJ Resort</h2>
            <p>Admin Panel</p>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="admin_dash.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="admin_add_delete.php">
                    <i class="fas fa-bed"></i>
                    <span>Rooms</span>
                </a>
            </li>
            <li>
                <a href="admin_user.php" class="active">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer">
            <a href="../logout.php" class="btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
    
<div class="box">
   <h1 class="user"> User Database</h1>
   <br>
   <table class="content-table">
      <thread>
         <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>User_type</th>
         </tr>
      </thread>

      <tbody>
         <?php
         $servername = "localhost";
         $username = "root";
         $password = "";
         $database = "mrj_db";
         
         // Create connection
         $conn = new mysqli($servername, $username, $password, $database);
         
         // Check connection
         if ($conn->connect_error) {
             die("Connection failed: " . $conn->connect_error);
         }
         
         // Fetch data from the database
         $sql = "SELECT * FROM user";
         $result = $conn->query($sql);

         if (!$result) {
            die("Invalid users: " . $conn->connect_error);
        }
         
        while($row = $result->fetch_assoc()){
         echo"<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["name"] . "</td>
            <td>" . $row["email"] . "</td>
            <td>••••••••</td>
            <td>" . $row["user_type"] . "</td>
            <td>
            <a href='deleteuser.php?id=" . $row["id"] . "'>Delete</a>
            </td>
         </tr>";
        }

         ?>
        
      </tbody>
   </table>
</div>

    </div><!-- End main-content -->
</div><!-- End admin-layout -->

</body>
</html>