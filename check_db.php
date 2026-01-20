<?php
include 'FUNC/config.php';
$result = mysqli_query($conn, "DESCRIBE rooms_form");
echo "<table border='1'><tr><th>Field</th><th>Type</th></tr>";
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>".$row['Field']."</td><td>".$row['Type']."</td></tr>";
}
echo "</table>";

$result2 = mysqli_query($conn, "SELECT * FROM rooms_form LIMIT 5");
echo "<h2>Room Data Samples:</h2><pre>";
while($row = mysqli_fetch_assoc($result2)) {
    print_r($row);
}
echo "</pre>";
?>
