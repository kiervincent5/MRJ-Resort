<?php
session_start();
include_once "FUNC/config.php";

if (!isset($_GET['id'])) {
    header("Location: Profile.php");
    exit();
}

$reserve_id = intval($_GET['id']);

// Fetch reservation and room details for price calculation
$query = "SELECT r.*, f.price, f.room_type 
          FROM rooms_reservation r 
          JOIN rooms_form f ON r.room_id = f.id 
          WHERE r.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $reserve_id);
$stmt->execute();
$result = $stmt->get_result();
$reservation = $result->fetch_assoc();

if (!$reservation) {
    header("Location: Profile.php");
    exit();
}

// Calculate total days and amount
$check_in = new DateTime($reservation['check_in']);
$check_out = new DateTime($reservation['check_out']);
$interval = $check_in->diff($check_out);
$days = $interval->days > 0 ? $interval->days : 1;
$total_amount = $days * $reservation['price'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Payment - MRJ Resort</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        :root {
            --primary-black: #000000;
            --secondary-gray: #333333;
            --light-gray: #f4f4f4;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light-gray);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .payment-container {
            background: var(--white);
            padding: 3rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .payment-header i {
            font-size: 3rem;
            color: var(--primary-black);
            margin-bottom: 1rem;
        }

        .payment-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--primary-black);
        }

        .reservation-summary {
            background: var(--light-gray);
            padding: 1.5rem;
            border-radius: 12px;
            margin: 2rem 0;
            text-align: left;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
        }

        .summary-item.total {
            border-top: 2px solid #ddd;
            padding-top: 1rem;
            margin-top: 1rem;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary-black);
        }

        #paypal-button-container {
            margin-top: 2rem;
        }

        .other-options {
            margin-top: 1.5rem;
            border-top: 1px solid #eee;
            padding-top: 1.5rem;
        }

        .btn-on-hand {
            background: none;
            border: 2px solid var(--primary-black);
            color: var(--primary-black);
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-decoration: none;
            display: block;
        }

        .btn-on-hand:hover {
            background: var(--primary-black);
            color: var(--white);
        }

        .return-link {
            display: inline-block;
            margin-top: 1.5rem;
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .return-link:hover {
            color: var(--primary-black);
        }
    </style>
</head>
<body>

    <div class="payment-container">
        <div class="payment-header">
            <i class="fas fa-credit-card"></i>
            <h1>Checkout</h1>
            <p>Secure payment for your reservation</p>
        </div>

        <div class="reservation-summary">
            <div class="summary-item">
                <span>Room Type</span>
                <span><?php echo htmlspecialchars($reservation['room_type']); ?></span>
            </div>
            <div class="summary-item">
                <span>Stay Duration</span>
                <span><?php echo $days; ?> Night(s)</span>
            </div>
            <div class="summary-item">
                <span>Rate per Night</span>
                <span>₱ <?php echo number_format($reservation['price'], 2); ?></span>
            </div>
            <div class="summary-item total">
                <span>Total Amount</span>
                <span>₱ <?php echo number_format($total_amount, 2); ?></span>
            </div>
        </div>

        <!-- PayPal Button Container -->
        <div id="paypal-button-container"></div>

        <div class="other-options">
            <form method="POST">
                <button type="submit" name="Hand" class="btn-on-hand">
                    <i class="fas fa-hand-holding-usd"></i> Pay Face-to-Face
                </button>
            </form>
        </div>

        <a href="Profile.php" class="return-link">
            <i class="fas fa-arrow-left"></i> Back to Profile
        </a>
    </div>

    <!-- PayPal SDK -->
    <script src="https://www.paypal.com/sdk/js?client-id=ATQET0RT5W7cTCNLf1Hy6iuGQSBj3pIAa-BQy1PYk5tSZnpPBXg525CXQw5m94YDW4keHFnsblZkM2yP&currency=PHP"></script>

    <script>
        paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '<?php echo $total_amount; ?>'
                        },
                        description: 'MRJ Resort Reservation #<?php echo $reserve_id; ?>'
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    // Send transaction info to backend
                    window.location.href = 'paypal-process.php?orderID=' + data.orderID + '&id=<?php echo $reserve_id; ?>';
                });
            }
        }).render('#paypal-button-container');
    </script>

    <?php
    // Logic for On Hand Payment (kept from original)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Hand'])) {
        $paidStat = '2';
        $query = "INSERT INTO payment_form (reserve_id, status) VALUES (?, ?)";
        $stmtPay = $conn->prepare($query);
        $stmtPay->bind_param("is", $reserve_id, $paidStat);
        $stmtPay->execute();

        $updatePayStat = "UPDATE rooms_reservation SET Paid = ? WHERE id = ?";
        $stmtUpdate = $conn->prepare($updatePayStat);
        $stmtUpdate->bind_param("ii", $paidStat, $reserve_id);
        $stmtUpdate->execute();
        
        echo "<script>window.location.href='Profile.php';</script>";
        exit();
    }
    ?>
</body>
</html>