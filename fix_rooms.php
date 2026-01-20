<?php
include 'FUNC/config.php';

echo "<h1>Starting Migration...</h1>";

// 1. Add a temporary unique column to identify rows if needed, 
// but since we want to fix ID, let's just fetch and update.

$rooms = [];
$result = mysqli_query($conn, "SELECT * FROM rooms_form");
while($row = mysqli_fetch_assoc($result)) {
    $rooms[] = $row;
}

echo "<p>Found " . count($rooms) . " rooms with ID 0.</p>";

// 2. Clear the table or update IDs? Better to update.
// We'll use a trick: Add AUTO_INCREMENT to the column.
// First, we must make it a PRIMARY KEY.

// Check if it's already a primary key
$pk_check = mysqli_query($conn, "SHOW KEYS FROM rooms_form WHERE Key_name = 'PRIMARY'");
if(mysqli_num_rows($pk_check) == 0) {
    echo "<p>Adding Primary Key and Auto Increment...</p>";
    
    // We can't just add primary key if there are duplicate 0s.
    // So we'll drop the column and re-add it as AI PK, OR update them manually first.
    
    $counter = 1;
    foreach($rooms as $r) {
        $type = $r['room_type'];
        $image = $r['image'];
        // Update one by one using other unique-ish fields
        $upd = "UPDATE rooms_form SET id = $counter WHERE room_type = '" . mysqli_real_escape_string($conn, $type) . "' AND image = '" . mysqli_real_escape_string($conn, $image) . "' LIMIT 1";
        mysqli_query($conn, $upd);
        echo "<p>Updated room $type to ID $counter</p>";
        $counter++;
    }
    
    // Now add the PK and AI
    $alter = "ALTER TABLE rooms_form MODIFY id INT(100) NOT NULL AUTO_INCREMENT PRIMARY KEY";
    if(mysqli_query($conn, $alter)) {
        echo "<p style='color:green;'>SUCCESS: Table schema updated!</p>";
    } else {
        echo "<p style='color:red;'>ERROR updating schema: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p>Table already has a primary key. Just checking IDs...</p>";
}

echo "<h2>Final ID Check:</h2><ul>";
$result2 = mysqli_query($conn, "SELECT id, room_type FROM rooms_form");
while($r = mysqli_fetch_assoc($result2)) {
    echo "<li>ID: " . $r['id'] . " - Type: " . $r['room_type'] . "</li>";
}
echo "</ul>";
?>
