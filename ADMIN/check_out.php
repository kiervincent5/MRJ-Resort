<?php
session_start();

// Authentication check
if(!isset($_SESSION['admin_name'])){
   header('location:../login.php');
   exit();
}

include_once '../FUNC/config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Use prepared statements
    $sql = "UPDATE rooms_reservation SET `status`='Checked Out' WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $_SESSION['success'] = "Guest checked out successfully!";
            header("Location: admin_dash.php");
            exit();
        } else {
            die("Reservation does not exist or already checked out.");
        }
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($conn);
?>
