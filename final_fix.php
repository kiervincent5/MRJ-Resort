<?php
include 'FUNC/config.php';

echo "<h1>Fixing Database Schemas...</h1>";

// 1. Fix rooms_reservation
$pk_check = mysqli_query($conn, "SHOW KEYS FROM rooms_reservation WHERE Key_name = 'PRIMARY'");
if(mysqli_num_rows($pk_check) == 0) {
    echo "<p>Updating rooms_reservation table...</p>";
    
    // Assign unique IDs first to avoid duplicate primary key errors
    $res = mysqli_query($conn, "SELECT * FROM rooms_reservation");
    $counter = 1;
    while($row = mysqli_fetch_assoc($res)) {
        $id_to_upd = $row['id'];
        // Use a temporary unique-ish check for update
        $upd = "UPDATE rooms_reservation SET id = $counter WHERE fullname = '" . mysqli_real_escape_string($conn, $row['fullname']) . "' AND date = '" . $row['date'] . "' LIMIT 1";
        mysqli_query($conn, $upd);
        $counter++;
    }
    
    $alter = "ALTER TABLE rooms_reservation MODIFY id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY";
    if(mysqli_query($conn, $alter)) {
        echo "<p style='color:green;'>SUCCESS: rooms_reservation updated!</p>";
    } else {
        echo "<p style='color:red;'>ERROR: " . mysqli_error($conn) . "</p>";
    }
}

echo "<p>Checking rooms_form once more...</p>";
$res2 = mysqli_query($conn, "SHOW CREATE TABLE rooms_form");
$row2 = mysqli_fetch_array($res2);
echo "<pre>" . htmlspecialchars($row2[1]) . "</pre>";

echo "<h1>All Fixed!</h1>";
?>
