<?php
session_start();
include 'FUNC/config.php';

// Fetch all rooms from database
$query = "SELECT * FROM rooms_form ORDER BY id ASC";
$result = mysqli_query($conn, $query);

// Check for errors
if (!$result) {
    die("Database query failed: " . mysqli_error($conn));
}

// Fetch all results into an array to avoid pointer issues
$rooms = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rooms[] = $row;
}
$room_count = count($rooms);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Rooms - MRJ Resort</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
</head>
<body>

<!-- NAVIGATION -->
<nav>
    <div class="container">
        <label class="logo">MRJ Resort</label>
        <ul>
            <li><a href="index.php">HOME</a></li>
            <li><a href="rooms.php">ROOM</a></li>
            <li><a href="index.php#contact">ABOUT</a></li>
            <?php if(isset($_SESSION['user_name'])): ?>
                <li class="btnLogin"><a href="profile.php">MY PROFILE</a></li>
            <?php else: ?>
                <li class="btnLogin"><a href="login.php">LOG IN</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- ROOMS PAGE HEADER -->
<section class="rooms-header">
    <div class="rooms-header-content">
        <h1>Our Accommodations</h1>
        <p>Discover the perfect room for your perfect getaway</p>
    </div>
</section>

<!-- ROOMS SECTION -->
<section class="container" id="room">
    <h1 class="heading">OUR ROOMS</h1>
    <p style="text-align: center; color: var(--text-light); margin-bottom: 3rem;">Showing <?php echo $room_count; ?> available room(s)</p>
    
    <div class="containerRoom">
        <?php if($room_count > 0): ?>
            <?php foreach($rooms as $row): ?>
                <div class="box">
                    <div class="image">
                        <span class="price"><?php echo htmlspecialchars($row['price']); ?>php/night</span>
                        <img style="height: 300px; width: 100%; object-fit: cover;" src="ADMIN/UPLOADS/<?php echo htmlspecialchars($row['image']); ?>" alt="">
                    </div>

                    <div class="content">
                        <h3><?php echo htmlspecialchars($row['room_type']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>

                        <div class="stars">
                            <?php 
                            $stars = isset($row['stars']) ? intval($row['stars']) : 5;
                            for($i = 0; $i < $stars; $i++): ?>
                                <i class="fas fa-star" style="color: #000;"></i>
                            <?php endfor; ?>
                        </div>

                        <a href="<?php echo isset($_SESSION['user_name']) ? 'reservation.php?room_id='.$row['id'] : 'login.php'; ?>" class="bbtn">Reserve now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-rooms" style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                <p>No rooms available in the database. Please add them in the Admin Panel.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-content">
        <h4>Events</h4>
        <ul>
            <li><a href="#">Beach Parties</a></li>
            <li><a href="#">Birthday Parties</a></li>
            <li><a href="#">Wedding Parties</a></li>
        </ul>
    </div>

    <div class="footer-content">
        <h4>Contact Details</h4>
        <ul>
            <li><a href="#">+63 917 845 0230</a></li>
            <li><a href="#">Purok Makiangayon-1, Gimangpang, Philippines</a></li>
        </ul>
    </div>

    <div class="footer-content">
        <h4>Socials</h4>
        <div class="links">
            <a href="https://www.facebook.com/ilovejdresort"><i class="fab fa-facebook-f"></i></a>
        </div>                   
    </div>
</footer>

</body>
</html>
