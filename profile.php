<?php
session_start();
include_once 'FUNC/config.php';

if (!isset($_SESSION['user_email']) || !isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM rooms_reservation WHERE email = ?");
$stmt->bind_param("s", $_SESSION['user_email']);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Invalid reservation: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="ADMIN/admin.css">
</head>
<body>
    <div class="container">
        <div class="box1">
            <ul>
                <li><?php echo htmlspecialchars($_SESSION['user_name']); ?></li>
                <li><a href="user.php" class="btns">Home</a></li>
                <li><a href="logout.php" class="btns">Logout</a></li>
            </ul>
        </div>
        <div class="About">
            <?php if(isset($_GET['reservation']) && $_GET['reservation'] == 'success'): ?>
                <div style="background: #e6fffa; color: #2c7a7b; padding: 1rem; border-radius: 8px; border: 1px solid #b2f5ea; margin-bottom: 2rem; text-align: center; font-weight: 600;">
                    <i class="fas fa-check-circle"></i> Reservation submitted successfully! We will review it shortly.
                </div>
                <script>
                    setTimeout(() => {
                        window.history.replaceState({}, document.title, window.location.pathname);
                    }, 3000);
                </script>
            <?php endif; ?>

            <?php if(isset($_SESSION['payment_success'])): ?>
                <div style="background: #e6fffa; color: #2c7a7b; padding: 1rem; border-radius: 8px; border: 1px solid #b2f5ea; margin-bottom: 2rem; text-align: center; font-weight: 600;">
                    <i class="fas fa-check-circle"></i> <?php echo $_SESSION['payment_success']; unset($_SESSION['payment_success']); ?>
                </div>
            <?php endif; ?>
            <div class="box">
                <h1 class="user">My Reservations</h1>
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>ID</th>
                            <th>Fullname</th>
                            <th>Email</th>
                            <th>Room Type</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if ($row["paid"] == 0): ?>
                                        <a href="payment.php?id=<?php echo $row['id']; ?>" target="_blank">Pay</a>
                                    <?php elseif ($row["paid"] == 2): ?>
                                        <a href="paymentInformation.php?id=<?php echo $row['id']; ?>" target="_blank">On Hand Payment</a>
                                    <?php else: ?>
                                        <a href="paymentInformation.php?id=<?php echo $row['id']; ?>">Paid</a>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row["id"]); ?></td>
                                <td><?php echo htmlspecialchars($row["fullname"]); ?></td>
                                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                <td>
                                    <?php
                                    $stmtRoom = $conn->prepare("SELECT room_type FROM rooms_form WHERE id = ?");
                                    $stmtRoom->bind_param("i", $row['room_id']);
                                    $stmtRoom->execute();
                                    $stmtRoom->bind_result($roomType);
                                    $stmtRoom->fetch();
                                    $stmtRoom->close();
                                    echo htmlspecialchars($roomType);
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($row["check_in"]); ?></td>
                                <td><?php echo htmlspecialchars($row["check_out"]); ?></td>
                                <td><?php echo htmlspecialchars($row["message"]); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $row['status'])); ?>">
                                        <?php echo htmlspecialchars($row["status"]); ?>
                                    </span>
                                </td>
                                <td><a href="cancel_user.php?id=<?php echo $row['id']; ?>">Cancel</a></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
