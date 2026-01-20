<?php
session_start();
include_once "FUNC/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Enable error reporting for debugging
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    $check_in = isset($_POST['check_in']) ? $_POST['check_in'] : '';
    $check_out = isset($_POST['check_out']) ? $_POST['check_out'] : '';
    $messages = isset($_POST['messages']) ? $_POST['messages'] : '';
    $stat = "Pending";
    $Paystat = 0;

    // Check session
    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    $IDofUser = $_SESSION['id'];

    // Get Users Information using Prepared Statement
    $userStmt = $conn->prepare("SELECT name, email FROM user WHERE id = ?");
    $userStmt->bind_param("i", $IDofUser);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    $dataUsers = $userResult->fetch_assoc();

    if (!$dataUsers) {
        die("User profile not found. Please log in again.");
    }

    $fullname = $dataUsers['name'];
    $email = $dataUsers['email'];

    if(isset($_GET['room_id'])){
        $roomID = intval($_GET['room_id']);
    } else {
        $roomID = 0;
    }

    if ($roomID <= 0) {
        die("Invalid Room ID.");
    }

    // Check if dates overlap with existing reservations (ignoring cancelled ones)
    $checkStmt = $conn->prepare("SELECT id FROM rooms_reservation WHERE room_id = ? AND status != 'Cancelled' AND (check_in < ? AND check_out > ?) LIMIT 1");
    $checkStmt->bind_param("iss", $roomID, $check_out, $check_in);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $alert = urlencode("These dates are already taken. Please choose another stay period.");
        header("Location: reservation.php?message={$alert}&room_id={$roomID}");
        exit();
    } else {
        $checkStmt->close();
        
        $insertStmt = $conn->prepare("INSERT INTO rooms_reservation (user_id, room_id, fullname, email, check_in, check_out, message, status, paid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $insertStmt->bind_param("iisssssss", $IDofUser, $roomID, $fullname, $email, $check_in, $check_out, $messages, $stat, $Paystat);

        if ($insertStmt->execute()) {
            $new_id = $insertStmt->insert_id;
            header("Location: payment.php?id=$new_id");
            exit();
        } else {
            die("Error processing reservation: " . $insertStmt->error);
        }

        $insertStmt->close();
    }

    
}
?>
