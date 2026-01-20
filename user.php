<?php
include 'FUNC/config.php';

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_name'])) {
    header('location:login.php');
    exit();
}

// Retrieve user name from session
$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MRJ Resort Reservation System</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
</head>

<body>

<!-- NAVIGATION -->
    <nav>
        <div class="container">
            <label class="logo">MRJ Resort</label>
            <ul>
                <li><a href="#home">HOME</a></li>
                <li><a href="rooms.php">ROOM</a></li>
                <li><a href="#contact">ABOUT</a></li>
                <li class="btnLogin"><a href="profile.php">MY PROFILE</a></li>
            </ul>
        </div>
    </nav>

<!-- HOME PAGE -->
    <div class="main-background" id="home">
        <div class="main-text">
            <h2>Welcome to </h2>
            <h1><span>MRJ</span> Resort</h1>
            <div class="pg"><br><br><br>
                <p>A Resort, where the sun meets the sea in perfect harmony.</p>
                <p>Whether you're seeking relaxation, adventure, or quality time</p>
                <p>with loved ones, our resort offers something for everyone.</p>
            </div>
        </div>
    </div>

<!-- ACCOMMODATIONS -->
    <section class="container" id="room">
        <h1 class="heading">OUR ROOMS</h1>
        <div class="containerRoom">
            <?php
            // Query to fetch rooms from database
            $query = "SELECT * FROM `rooms_form` ORDER BY id ASC";
            $query_run = mysqli_query($conn, $query);

            if ($query_run && mysqli_num_rows($query_run) > 0) {
                while ($row = mysqli_fetch_assoc($query_run)) {
            ?>
                <div class="box">
                    <div class="image">
                        <span class="price"><?php echo htmlspecialchars($row['price']); ?>php/night</span>
                        <img style="height: 300px; width: 100%; object-fit: cover;" 
                             src="ADMIN/UPLOADS/<?php echo htmlspecialchars($row['image']); ?>" 
                             alt="Room Image">
                    </div>

                    <div class="content">
                        <h3><?php echo htmlspecialchars($row['room_type']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>

                        <div class="stars">
                            <?php
                            $stars = isset($row['stars']) ? intval($row['stars']) : 5;
                            for ($i = 0; $i < $stars; $i++) {
                                echo '<i class="fas fa-star" style="color:#000;"></i>';
                            }
                            ?>
                        </div>

                        <a href="reservation.php?room_id=<?php echo $row['id']; ?>" class="bbtn">Reserve now</a>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center; padding: 2rem;'>No available rooms found.</p>";
            }
            ?>
        </div>
    </section>

<!-- ABOUT -->
    <footer id="contact">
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
