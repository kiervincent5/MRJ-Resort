<?php
include 'FUNC/config.php';

echo "<h1>Updating rooms_reservation schema...</h1>";

// 1. Rename 'date' to 'check_in' if it's not already renamed
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM rooms_reservation LIKE 'check_in'");
if(mysqli_num_rows($check_column) == 0) {
    $alter = "ALTER TABLE rooms_reservation CHANGE COLUMN `date` `check_in` DATE NOT NULL";
    if(mysqli_query($conn, $alter)) {
        echo "<p style='color:green;'>SUCCESS: Renamed 'date' to 'check_in'.</p>";
    } else {
        echo "<p style='color:red;'>ERROR renaming column: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p>Column 'check_in' already exists.</p>";
}

// 2. Add 'check_out' column
$check_column2 = mysqli_query($conn, "SHOW COLUMNS FROM rooms_reservation LIKE 'check_out'");
if(mysqli_num_rows($check_column2) == 0) {
    $alter2 = "ALTER TABLE rooms_reservation ADD COLUMN `check_out` DATE NOT NULL AFTER `check_in`";
    if(mysqli_query($conn, $alter2)) {
        echo "<p style='color:green;'>SUCCESS: Added 'check_out' column.</p>";
        
        // Populate check_out for existing records (default to check_in + 1 day)
        $update = "UPDATE rooms_reservation SET check_out = DATE_ADD(check_in, INTERVAL 1 DAY) WHERE check_out = '0000-00-00'";
        mysqli_query($conn, $update);
    } else {
        echo "<p style='color:red;'>ERROR adding column: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p>Column 'check_out' already exists.</p>";
}

echo "<h1>Migration Complete!</h1>";
?>
