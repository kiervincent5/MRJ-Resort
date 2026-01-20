<?php
@include 'config.php';
session_start();

if(!isset($_SESSION['admin_name'])){
   header('location:../login.php');
   exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard - MRJ Resort</title>

   <!-- Font Awesome CDN link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
   <!-- custom css file link  -->
  <link rel="stylesheet" href="admin.css"> 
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
                <a href="admin_dash.php" class="active">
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

<div class="box2">
   <h1>Reservation Database</h1>
   
   <?php if(isset($_SESSION['success'])): ?>
       <p style="color: var(--admin-success); text-align: center; padding: 1rem; background: rgba(16, 185, 129, 0.1); border-radius: var(--radius-md); margin-bottom: 1rem;">
           <?php 
               echo $_SESSION['success']; 
               unset($_SESSION['success']);
           ?>
       </p>
   <?php endif; ?>

   <!-- Search and Filter Form -->
   <div style="background: var(--gray-50); padding: var(--spacing-md); border-radius: var(--radius-lg); margin-bottom: var(--spacing-lg);">
       <form method="GET" action="" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: end;">
           <div style="flex: 1; min-width: 250px;">
               <label for="search" style="display: block; font-weight: 600; color: var(--gray-700); margin-bottom: 0.5rem;">Search by Name or Email</label>
               <input type="text" name="search" id="search" placeholder="Enter name or email..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="width: 100%; padding: 0.75rem; border: 2px solid var(--gray-300); border-radius: var(--radius-md); font-family: var(--font-body);">
           </div>
           
           <div style="min-width: 200px;">
               <label for="status" style="display: block; font-weight: 600; color: var(--gray-700); margin-bottom: 0.5rem;">Filter by Status</label>
               <select name="status" id="status" style="width: 100%; padding: 0.75rem; border: 2px solid var(--gray-300); border-radius: var(--radius-md); font-family: var(--font-body);">
                   <option value="All" <?php echo (!isset($_GET['status']) || $_GET['status'] == 'All') ? 'selected' : ''; ?>>All Status</option>
                   <option value="Pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                   <option value="Approved" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Approved') ? 'selected' : ''; ?>>Approved</option>
                   <option value="Checked In" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Checked In') ? 'selected' : ''; ?>>Checked In</option>
                   <option value="Checked Out" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Checked Out') ? 'selected' : ''; ?>>Checked Out</option>
                   <option value="Cancelled" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
               </select>
           </div>
           
           <div>
               <button type="submit" style="background: var(--admin-gradient); color: white; padding: 0.75rem 2rem; border: none; border-radius: var(--radius-md); font-weight: 600; cursor: pointer; font-family: var(--font-heading);">
                   🔍 Search
               </button>
               <a href="admin_dash.php" style="display: inline-block; background: var(--gray-600); color: white; padding: 0.75rem 1.5rem; border-radius: var(--radius-md); font-weight: 600; margin-left: 0.5rem; text-decoration: none;">
                   Clear
               </a>
           </div>
       </form>
   </div>
   
   <h1>Reservations</h1>
   <table class="content-table">
      <thead>
         <tr>
            <th>ID</th>
            <th>Fullname</th>
            <th>Email</th>
            <th>Room Type</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Messages</th>
            <th>Status</th>
            <th>Action</th>
            <th>Payment Status</th>
         </tr>
      </thead>

      <tbody>
         <?php
         include_once '../FUNC/config.php';
         
         // Build dynamic SQL query based on filters
         $sql = "SELECT * FROM rooms_reservation WHERE 1=1";
         $params = array();
         $types = "";
         
         // Search filter
         if(isset($_GET['search']) && !empty($_GET['search'])){
             $search = "%" . $_GET['search'] . "%";
             $sql .= " AND (fullname LIKE ? OR email LIKE ?)";
             $params[] = $search;
             $params[] = $search;
             $types .= "ss";
         }
         
         // Status filter
         if(isset($_GET['status']) && $_GET['status'] != 'All'){
             $sql .= " AND status = ?";
             $params[] = $_GET['status'];
             $types .= "s";
         }
         
         $sql .= " ORDER BY id DESC";
         
         // Execute query with filters
         if(!empty($params)){
             $stmt = $conn->prepare($sql);
             $stmt->bind_param($types, ...$params);
             $stmt->execute();
             $result = $stmt->get_result();
         } else {
             $result = $conn->query($sql);
         }

         if (!$result) {
            echo "<tr><td colspan='10' style='text-align:center;'>Error fetching reservations: " . htmlspecialchars($conn->error) . "</td></tr>";
         } else {
            while ($row = $result->fetch_assoc()) {
                $roomId = $row['room_id'];
                $stmtRoom = $conn->prepare("SELECT room_type FROM rooms_form WHERE id = ?");
                $stmtRoom->bind_param("i", $roomId);
                $stmtRoom->execute();
                $stmtRoom->bind_result($roomType);
                $stmtRoom->fetch();
                $stmtRoom->close();
                
                $statusClass = strtolower(str_replace(' ', '', $row['status']));
                ?>
                <tr>
                   <td><?php echo $row["id"]; ?></td>
                   <td><?php echo htmlspecialchars($row["fullname"]); ?></td>
                   <td><?php echo htmlspecialchars($row["email"]); ?></td>
                   <td><?php echo htmlspecialchars($roomType); ?></td>
                   <td><?php echo $row["check_in"]; ?></td>
                   <td><?php echo $row["check_out"]; ?></td>
                   <td><?php echo htmlspecialchars($row["message"]); ?></td>
                   <td>
                      <span class="status-badge status-<?php echo $statusClass; ?>">
                         <?php echo $row['status']; ?>
                      </span>
                   </td>
                   <td>
                      <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                         <a href="edit_reservation.php?id=<?php echo $row['id']; ?>" class="btn" style="background: var(--admin-info); color: white; padding: 0.4rem 0.8rem;">Edit</a>
                         
                         <?php if($row['status'] == 'Pending'): ?>
                            <a href="approve.php?id=<?php echo $row['id']; ?>" class="action-approve" onclick="return confirm('Approve this reservation?')">Approve</a>
                            <a href="cancel.php?id=<?php echo $row['id']; ?>" class="action-cancel" onclick="return confirm('Cancel this reservation?')">Cancel</a>
                         <?php elseif($row['status'] == 'Approved'): ?>
                            <a href="check_in.php?id=<?php echo $row['id']; ?>" class="action-approve" style="background: var(--admin-primary);">Check In</a>
                            <a href="cancel.php?id=<?php echo $row['id']; ?>" class="action-cancel" onclick="return confirm('Cancel this reservation?')">Cancel</a>
                         <?php elseif($row['status'] == 'Checked In'): ?>
                            <a href="check_out.php?id=<?php echo $row['id']; ?>" class="action-approve" style="background: var(--admin-secondary);">Check Out</a>
                         <?php endif; ?>
                      </div>
                   </td>
                   <td>
                      <?php
                      if($row['paid'] == 1) echo "Paid";
                      elseif($row['paid'] == 2) echo "<a href='paymentInformation.php?id=".$row["id"]."' target='_blank'>On hand Payment</a>";
                      else echo "Unpaid";
                      ?>
                   </td>
                </tr>
                <?php
            }
         }
         ?>
      </tbody>
   </table>
</div>

    </div><!-- End main-content -->
</div><!-- End admin-layout -->

</body>
</html>