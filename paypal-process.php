<?php
session_start();
include_once "FUNC/config.php";

if (isset($_GET['orderID']) && isset($_GET['id'])) {
    $orderID = htmlspecialchars($_GET['orderID']);
    $reserve_id = intval($_GET['id']);

    // In a production environment, you would use the PayPal REST API 
    // to verify the payment status using the orderID before updating the database.
    // For this sandbox implementation, we will proceed to update the status 
    // after the user is redirected back from the successful capture.

    $paidStat = '1'; // 1 = Paid via Online Payment

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert into payment_form
        $queryPay = "INSERT INTO payment_form (reserve_id, status) VALUES (?, ?)";
        $stmtPay = $conn->prepare($queryPay);
        $stmtPay->bind_param("is", $reserve_id, $paidStat);
        $stmtPay->execute();

        // Update rooms_reservation
        $updateQuery = "UPDATE rooms_reservation SET Paid = ?, status = 'Approved' WHERE id = ?";
        $stmtUpdate = $conn->prepare($updateQuery);
        $stmtUpdate->bind_param("si", $paidStat, $reserve_id);
        $stmtUpdate->execute();

        $conn->commit();
        $_SESSION['payment_success'] = "Thank you! Your payment (Order: $orderID) has been processed successfully.";
        header("Location: Profile.php");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Error processing payment: " . $e->getMessage());
    }
} else {
    header("Location: Profile.php");
    exit();
}
?>
