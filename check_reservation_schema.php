<?php
include 'FUNC/config.php';
$res = mysqli_query($conn, 'DESCRIBE rooms_reservation');
echo "<h1>Rooms Reservation Table:</h1><table border='1'><tr><th>Field</th><th>Type</th></tr>";
while($row = mysqli_fetch_assoc($res)) {
    echo "<tr><td>".$row['Field']."</td><td>".$row['Type']."</td></tr>";
}
echo "</table>";
?>
