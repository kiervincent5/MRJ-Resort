<?php
session_start();
include_once "FUNC/config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Beach Resort Reservation System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">

    <script>
        // Function to check login status
        function checkLoginStatus() {
            // Check if the user is logged in by looking at the "isLoggedIn" JavaScript variable
            if (typeof isLoggedIn === 'undefined' || !isLoggedIn) {
                window.location.href = "login.php"; // Redirect to login.php if not logged in
            }
        }

        // Set the login status as a JavaScript variable based on the PHP session
        var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

        // Scroll Animation Observer
        document.addEventListener('DOMContentLoaded', function() {
            // Intersection Observer for fade-in animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            // Observe room cards
            const roomCards = document.querySelectorAll('.containerRoom .box');
            roomCards.forEach(card => {
                card.classList.add('fade-in');
                observer.observe(card);
            });

            // Sticky navigation effect
            const nav = document.querySelector('nav');
            let lastScroll = 0;

            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset;
                
                if (currentScroll > 100) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
                
                lastScroll = currentScroll;
            });

            // Smooth scroll for navigation links
            document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
</head>
<body>

<!-- NAVIGATIONS -->
    <nav>
        <div class="container">
            <label class="logo">MRJ Resort</label>
            <ul>
                <li><a href="index.php">HOME</a></li>
                <li><a href="rooms.php">ROOM</a></li>
                <li><a href="#contact">ABOUT</a></li>
                <?php if(isset($_SESSION['user_name'])): ?>
                    <li class="btnLogin"><a href="profile.php">MY PROFILE</a></li>
                <?php else: ?>
                    <li class="btnLogin"><a href="login.php">LOG IN</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

<!-- HOME PAGE -->

    <div class="main-background" id="home">
        <div class="main-text">
            <h2>Welcome to </h2>
            <h1><span>MRJ</span> Resort</h1>
            <div class="pg"><br><br><br>
                <P>A Resort, where the sun meets the sea in perfect harmony.</P>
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
                                echo '<i class="fas fa-star"></i>';
                            }
                            ?>
                        </div>

                        <a href="<?php echo isset($_SESSION['user_name']) ? 'reservation.php?room_id='.$row['id'] : 'login.php'; ?>" class="bbtn">Reserve now</a>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center; padding: 2rem;'>No available rooms found. Please add them in the Admin Panel.</p>";
            }
            ?>
        </div>
    </section>

<!-- ABOUT SECTION -->
<section class="about-section" id="contact">
    <div class="about-container">
        <div class="about-content">
            <h2>About MRJ Resort</h2>
            <p class="about-intro">Welcome to MRJ Resort, where luxury meets nature in perfect harmony. Nestled along the pristine coastline, our resort offers an unforgettable escape from the everyday.</p>
            
            <div class="about-features">
                <div class="feature-box">
                    <i class="fas fa-umbrella-beach"></i>
                    <h3>Beachfront Paradise</h3>
                    <p>Direct access to white sandy beaches and crystal-clear waters</p>
                </div>
                
                <div class="feature-box">
                    <i class="fas fa-concierge-bell"></i>
                    <h3>Premium Service</h3>
                    <p>24/7 dedicated staff ensuring your comfort and satisfaction</p>
                </div>
                
                <div class="feature-box">
                    <i class="fas fa-utensils"></i>
                    <h3>Fine Dining</h3>
                    <p>Exquisite cuisine featuring local and international flavors</p>
                </div>
            </div>

            <div class="about-info">
                <div class="info-item">
                    <h4>Our Location</h4>
                    <p>Purok Makiangayon-1, Gimangpang, Philippines</p>
                </div>
                <div class="info-item">
                    <h4>Contact Us</h4>
                    <p>+63 917 845 0230</p>
                </div>
                <div class="info-item">
                    <h4>Follow Us</h4>
                    <a href="https://www.facebook.com/ilovejdresort" class="social-link">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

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
