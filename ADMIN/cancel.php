<?php
session_start();

// Authentication check - CRITICAL SECURITY FIX
if(!isset($_SESSION['admin_name'])){
   header('location:../login.php');
   exit();
}

$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "mrj_db";
$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Use prepared statements to prevent SQL injection
    $sql = "DELETE FROM rooms_reservation WHERE id=?";
    $sql2 = "DELETE FROM payment_form WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    $stmt2 = mysqli_prepare($conn, $sql2);

    if ($stmt && $stmt2) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_bind_param($stmt2, "i", $id); 

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_execute($stmt2)) {
            $_SESSION["delete"] = "Reservation Deleted Successfully!";
            header("Location: admin_dash.php");
            exit();
        } else {
            die("Error executing the statement: " . mysqli_error($conn));
        }

        mysqli_stmt_close($stmt);
        mysqli_stmt_close($stmt2);
    } else {
        die("Error preparing the statement: " . mysqli_error($conn));
    }
} else {
    echo "Reservation does not exist";
}

mysqli_close($conn);
?>
