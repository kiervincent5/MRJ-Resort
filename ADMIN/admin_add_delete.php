<?php
session_start();

// Authentication check
if(!isset($_SESSION['admin_name'])){
   header('location:../login.php');
   exit();
}

include_once '../FUNC/config.php';

$accessAll = "SELECT * FROM `rooms_form`";
$resultRoom = mysqli_query($conn,$accessAll);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms</title>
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
                <a href="admin_add_delete.php" class="active">
                    <i class="fas fa-bed"></i>
                    <span>Rooms</span>
                </a>
            </li>
            <li>
                <a href="admin_user.php">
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
    <h1>Room Management</h1>
    
    <?php if(isset($_SESSION['success'])): ?>
        <p style="color: var(--admin-success); text-align: center; padding: 1rem; background: rgba(16, 185, 129, 0.1); border-radius: var(--radius-md); margin-bottom: 1rem;">
            <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
            ?>
        </p>
    <?php endif; ?>
    
    <!-- Add New Room Button -->
    <div style="text-align: center; margin-bottom: var(--spacing-lg);">
        <a href="add_room.php" style="display: inline-block; background: var(--admin-gradient); color: white; padding: 1rem 2.5rem; border-radius: var(--radius-lg); font-weight: 600; font-size: 1.1rem; text-decoration: none; box-shadow: var(--shadow-md); transition: var(--transition-normal); font-family: var(--font-heading);">
            ➕ Add New Room
        </a>
    </div>

    <!-- Display Rooms in Table (Start) -->
    <div class="content-table">
        <table>
            <thead>
                <tr>
                  <th>Room Type</th>
                  <th>Price</th>
                  <th>Description</th>
                  <th>Commands</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if(mysqli_num_rows($resultRoom) > 0){
                    while($rows = mysqli_fetch_assoc($resultRoom)){
                        echo "<tr>
                            <td>".$rows['room_type']."</td>
                            <td>".$rows['price']."</td>
                            <td>".$rows['description']."</td>
                            <td>
                                <a href='edit_room.php?id=".$rows['id']."' class='btn' style='background: var(--admin-info); color: white; padding: 0.5rem 1rem; margin-right: 0.5rem;'>Edit</a>
                                <button onclick=\"return confirm('Are you sure you want to delete this room?')\"><a href=remove_room.php?id=".$rows['id'].">Remove</a></button>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No Available Rooms found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <!-- Display Rooms in Table (End) -->
</div>

    </div><!-- End main-content -->
</div><!-- End admin-layout -->

</body>
</html>
