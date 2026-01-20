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
    $sql = "DELETE FROM `rooms_form` WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id); // Assuming 'id' is an integer

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["delete"] = "Room Deleted Successfully!";
            header("Location: ../ADMIN/admin_add_delete.php");
            exit();
        } else {
            die("Error executing the statement: " . mysqli_error($conn));
        }

        mysqli_stmt_close($stmt);
    } else {
        die("Error preparing the statement: " . mysqli_error($conn));
    }
} else {
    echo "reservation does not exist";
}

mysqli_close($conn);
?>