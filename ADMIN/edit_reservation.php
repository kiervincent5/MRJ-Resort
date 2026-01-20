<?php
session_start();

// Authentication check
if(!isset($_SESSION['admin_name'])){
   header('location:../login.php');
   exit();
}

include_once '../FUNC/config.php';

$reservation = null;
$room_type = '';

// Fetch reservation details
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM rooms_reservation WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $reservation = $result->fetch_assoc();
    $stmt->close();
    
    // Get room type
    if($reservation){
        $stmt2 = $conn->prepare("SELECT room_type FROM rooms_form WHERE id = ?");
        $stmt2->bind_param("i", $reservation['room_id']);
        $stmt2->execute();
        $stmt2->bind_result($room_type);
        $stmt2->fetch();
        $stmt2->close();
    }
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])){
    $id = $_POST['id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $message = $_POST['message'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE rooms_reservation SET check_in = ?, check_out = ?, message = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $check_in, $check_out, $message, $status, $id);
    
    if($stmt->execute()){
        $_SESSION['success'] = "Reservation updated successfully!";
        header('location: admin_dash.php');
        exit();
    } else {
        $error = "Error updating reservation: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reservation</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <nav>
        <ul>
            <div class="container">
                <div class="content">
                    <h1><?php echo $_SESSION['admin_name']; ?></h1>
                </div>
            </div>
        </ul>
    </nav>

    <div class="box">
        <h1>Edit Reservation</h1>
        
        <?php if(isset($error)): ?>
            <p style="color: var(--admin-danger); text-align: center; padding: 1rem; background: rgba(239, 68, 68, 0.1); border-radius: var(--radius-md); margin-bottom: 1rem;">
                <?php echo $error; ?>
            </p>
        <?php endif; ?>
        
        <?php if($reservation): ?>
            <form class="contain" method="post">
                <input type="hidden" name="id" value="<?php echo $reservation['id']; ?>">
                
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" value="<?php echo htmlspecialchars($reservation['fullname']); ?>" disabled>
                
                <label for="email">Email</label>
                <input type="text" id="email" value="<?php echo htmlspecialchars($reservation['email']); ?>" disabled>
                
                <label for="room_type">Room Type</label>
                <input type="text" id="room_type" value="<?php echo htmlspecialchars($room_type); ?>" disabled>
                
                <label for="check_in">Reserve From</label>
                <input type="date" name="check_in" id="check_in" value="<?php echo $reservation['check_in']; ?>" required>
                
                <label for="check_out">Reserve To</label>
                <input type="date" name="check_out" id="check_out" value="<?php echo $reservation['check_out']; ?>" required>
                
                <label for="message">Message/Special Requests</label>
                <textarea name="message" id="message" rows="4" style="width: 100%; padding: 0.75rem; border: 2px solid var(--gray-300); border-radius: var(--radius-md); font-family: var(--font-body); font-size: 1rem; margin-bottom: var(--spacing-md);"><?php echo htmlspecialchars($reservation['message']); ?></textarea>
                
                <label for="status">Status</label>
                <select name="status" id="status" style="width: 100%; padding: 0.75rem; border: 2px solid var(--gray-300); border-radius: var(--radius-md); font-family: var(--font-body); font-size: 1rem; margin-bottom: var(--spacing-md);">
                    <option value="Pending" <?php echo $reservation['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Approved" <?php echo $reservation['status'] == 'Approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="Checked In" <?php echo $reservation['status'] == 'Checked In' ? 'selected' : ''; ?>>Checked In</option>
                    <option value="Checked Out" <?php echo $reservation['status'] == 'Checked Out' ? 'selected' : ''; ?>>Checked Out</option>
                    <option value="Cancelled" <?php echo $reservation['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
                
                <input type="submit" name="update" value="Update Reservation">
                <br>
                <a href="admin_dash.php" class="btns">Cancel</a>
            </form>
        <?php else: ?>
            <p style="text-align: center; color: var(--admin-danger);">Reservation not found.</p>
            <a href="admin_dash.php" class="btns" style="display: block; text-align: center; margin-top: 1rem;">Back to Dashboard</a>
        <?php endif; ?>
    </div>
</body>
</html>
