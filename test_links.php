<?php
// Simulate a user session
session_start();
$_SESSION['user_name'] = 'TestUser';

include 'FUNC/config.php';

echo "<h1>Generated Links Test</h1>";

$query = "SELECT * FROM rooms_form ORDER BY id ASC";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $link = isset($_SESSION['user_name']) ? 'reservation.php?room_id='.$row['id'] : 'login.php';
    echo "<p>Room: " . $row['room_type'] . " | Link: " . htmlspecialchars($link) . " | ID: " . $row['id'] . "</p>";
}
?>
