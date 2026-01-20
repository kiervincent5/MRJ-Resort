<?php
session_start(); // Start the session at the beginning of the script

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
    $sql = "UPDATE rooms_reservation SET `status`='Approved' WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id); // Bind parameters
        mysqli_stmt_execute($stmt); // Execute the update query

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            header("Location: admin_dash.php");
            exit();
        } else {
            echo "Reservation does not exist";
        }

        mysqli_stmt_close($stmt); // Close the statement
    } else {
        echo "Error in preparing the statement";
    }
}

mysqli_close($conn);
?>
