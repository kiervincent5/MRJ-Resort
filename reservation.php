<?php 
    session_start(); 
    include 'FUNC/config.php';

    // Get room_id from the URL
    $roomID = isset($_GET['room_id']) ? intval($_GET['room_id']) : 0;

    // Redirect if no room ID
    if ($roomID <= 0) {
        header("Location: rooms.php");
        exit();
    }

    // Get and decode message from the URL
    $message = isset($_GET['message']) ? htmlspecialchars(urldecode($_GET['message'])) : null;

    // Fetch room details
    $stmt = $conn->prepare("SELECT * FROM rooms_form WHERE id = ?");
    $stmt->bind_param("i", $roomID);
    $stmt->execute();
    $result = $stmt->get_result();
    $room = $result->fetch_assoc();

    if (!$room) {
        header("Location: rooms.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation - MRJ Resort</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="stylesfolder/reservation.css">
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

    <div class="rf-container">
        <div class="rf-card">
            <div class="rf-header">
                <h1>Complete Your Reservation</h1>
                <p>Experience paradise at MRJ Resort</p>
            </div>

            <div class="rf-grid">
                <!-- Room Details Column -->
                <div class="rf-room-info">
                    <div class="room-image-preview">
                        <img src="ADMIN/UPLOADS/<?php echo $room['image']; ?>" alt="<?php echo $room['room_type']; ?>">
                        <div class="room-price-badge"><?php echo $room['price']; ?> php/night</div>
                    </div>
                    <div class="room-details">
                        <h2><?php echo $room['room_type']; ?></h2>
                        <p><?php echo $room['description']; ?></p>
                        <div class="room-stars">
                            <?php 
                            $stars = isset($room['stars']) ? intval($room['stars']) : 5;
                            for($i = 0; $i < $stars; $i++): ?>
                                <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <!-- Form Column -->
                <div class="rf-form-container">
                    <form action="reservation-process.php?room_id=<?php echo $roomID?>" method="post">
                        <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label for="check_in"><i class="far fa-calendar-alt"></i> Reserve From</label>
                                <input type="date" name="check_in" id="check_in" required min="<?php echo date('Y-m-d'); ?>" onchange="updateMinCheckOut()">
                            </div>

                            <div class="form-group">
                                <label for="check_out"><i class="far fa-calendar-check"></i> Reserve To</label>
                                <input type="date" name="check_out" id="check_out" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                            </div>
                        </div>

                        <script>
                            function updateMinCheckOut() {
                                const checkIn = document.getElementById('check_in');
                                const checkOut = document.getElementById('check_out');
                                
                                // Reset check-out if it's before or equal to check-in
                                if (checkOut.value && checkOut.value <= checkIn.value) {
                                    checkOut.value = '';
                                }
                                
                                // Set minimum check-out date to check-in + 1 day
                                if (checkIn.value) {
                                    const date = new Date(checkIn.value);
                                    date.setDate(date.getDate() + 1);
                                    checkOut.min = date.toISOString().split('T')[0];
                                }
                            }
                        </script>

                        <div class="form-group">
                            <label for="messages"><i class="far fa-comment-dots"></i> Special Requests</label>
                            <textarea name="messages" id="messages" rows="5" placeholder="Tell us about additional cottages or special needs..."></textarea>
                        </div>

                        <?php if($message): ?>
                            <div class="form-message" style="background: #fff5f5; color: #c53030; border-color: #feb2b2;">
                                <i class="fas fa-exclamation-circle"></i> <?php echo $message; ?>
                            </div>
                            <script>
                                // Also show as alert for maximum visibility
                                alert("<?php echo addslashes($message); ?>");
                            </script>
                        <?php endif; ?>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit">Confirm Reservation</button>
                            <a href="rooms.php" class="btn-back">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <h4>Contact Details</h4>
            <ul>
                <li><a href="#"><i class="fas fa-phone"></i> +63 917 845 0230</a></li>
                <li><a href="#"><i class="fas fa-map-marker-alt"></i> Gimangpang, Philippines</a></li>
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


