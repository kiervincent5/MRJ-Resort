<?php
include 'FUNC/config.php';
$result = mysqli_query($conn, "SHOW CREATE TABLE rooms_form");
$row = mysqli_fetch_array($result);
echo "<h1>Table Schema:</h1><pre>";
echo htmlspecialchars($row[1]);
echo "</pre>";

$result2 = mysqli_query($conn, "SELECT id, room_type FROM rooms_form");
echo "<h1>All Room IDs:</h1><ul>";
while($r = mysqli_fetch_assoc($result2)) {
    echo "<li>ID: " . $r['id'] . " - Type: " . $r['room_type'] . "</li>";
}
echo "</ul>";
?>
