<?php
include 'FUNC/config.php';
$res = mysqli_query($conn, 'SHOW CREATE TABLE rooms_reservation');
$row = mysqli_fetch_array($res);
echo $row[1];
?>
