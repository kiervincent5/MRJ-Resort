<?php
include 'FUNC/config.php';
$result = mysqli_query($conn, "SHOW COLUMNS FROM rooms_form");
echo "<h1>Rooms Form Columns:</h1><pre>";
while($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
echo "</pre>";

$result2 = mysqli_query($conn, "SELECT * FROM rooms_form LIMIT 1");
echo "<h1>First Room Data:</h1><pre>";
print_r(mysqli_fetch_assoc($result2));
echo "</pre>";
?>
