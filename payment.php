<?php
require_once 'db.php';
if (!isLoggedIn()) {
    redirect('login.php');
}

$movieId = intval($_POST['movie_id'] ?? 0);
$selectedSeats = $_POST['seat'] ?? [];
$error = '';
$bookingId = null;
$paymentSuccess = false;

if ($movieId <= 0 || !is_array($selectedSeats) || count($selectedSeats) === 0) {
    redirect('movie.php');
}

$movie = null;
$stmt = $mysqli->prepare('SELECT id, title, genre, show_time FROM movies WHERE id = ?');
$stmt->bind_param('i', $movieId);
$stmt->execute();
$result = $stmt->get_result();
$movie = $result->fetch_assoc();
$stmt->close();

if (!$movie) {
    redirect('movie.php');
}

$selectedSeats = array_map('trim', $selectedSeats);
$seatText = implode(',', $selectedSeats);
$seatCount = count($selectedSeats);
$seatPrice = 100.00;
$totalAmount = $seatPrice * $seatCount;
$paymentStatus = 'pending';
$bookingDate = date('Y-m-d H:i:s');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $paymentStatus = 'success';
    $stmt = $mysqli->prepare(
        'INSERT INTO bookings (user_id, movie_id, movie_name, show_time, seats, total_amount, payment_status, booking_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $movieName = $movie['title'];
    $showTime = $movie['show_time'];
    $stmt->bind_param(
        'iisssdss',
        $_SESSION['user_id'],
        $movieId,
        $movieName,
        $showTime,
        $seatText,
        $totalAmount,
        $paymentStatus,
        $bookingDate
    );

    if ($stmt->execute()) {
        $bookingId = $mysqli->insert_id;
        $paymentSuccess = true;
    } else {
        $error = 'Payment succeeded, but booking failed. Please try again.';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment - Movie Booking</title>

<style>
    body{
        margin:0;
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color:#fff;
    }

    .container{
        max-width: 900px;
        margin: 50px auto;
        padding: 20px;
    }

    .card{
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(12px);
        border-radius: 22px;
        padding: 30px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.4);
    }

    h2{
        margin-bottom: 15px;
    }

    .summary{
        background: rgba(255,255,255,0.08);
        padding: 20px;
        border-radius: 16px;
        margin: 20px 0;
    }

    .summary p{
        margin: 10px 0;
        color:#e2e8f0;
    }

    .btn{
        display:inline-block;
        padding:12px 18px;
        border-radius:12px;
        text-decoration:none;
        font-weight:500;
        transition:0.3s;
        border:none;
        cursor:pointer;
    }

    .btn-primary{
        background: linear-gradient(90deg,#22c55e,#16a34a);
        color:white;
    }

    .btn-primary:hover{
        transform:scale(1.05);
    }

    .btn-secondary{
        background:#334155;
        color:white;
    }

    .btn-secondary:hover{
        background:#475569;
    }

    .success{
        background: linear-gradient(135deg,#10b981,#059669);
        padding:25px;
        border-radius:18px;
        color:white;
    }

    .success h2{
        margin-top:0;
    }

    .badge{
        display:inline-block;
        padding:5px 10px;
        background:#0f172a;
        border-radius:8px;
        font-size:14px;
        margin-top:5px;
    }

    .actions{
        display:flex;
        gap:12px;
        margin-top:20px;
        flex-wrap:wrap;
    }
</style>
</head>

<body>

<div class="container">
    <div class="card">

        <?php if ($paymentSuccess): ?>

            <div class="success">
                <h2>🎉 Payment Successful</h2>
                <p>Your booking is confirmed!</p>

                <p><strong>Booking ID:</strong> 
                    <span class="badge"><?php echo htmlspecialchars($bookingId); ?></span>
                </p>

                <p><strong>Movie:</strong> <?php echo htmlspecialchars($movie['title']); ?></p>
                <p><strong>Seats:</strong> <?php echo htmlspecialchars($seatText); ?></p>
                <p><strong>Total Paid:</strong> ₹<?php echo number_format($totalAmount, 2); ?></p>
            </div>

            <div class="actions">
                <a href="movie.php" class="btn btn-secondary">⬅ Back to Movies</a>
                <a href="profile.php" class="btn btn-primary">🎟 View Ticket</a>
            </div>

        <?php else: ?>

            <h2>💳 Payment Checkout</h2>

            <?php if ($error): ?>
                <p style="color:#f87171;"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <div class="summary">
                <p>🎬 <strong>Movie:</strong> <?php echo htmlspecialchars($movie['title']); ?></p>
                <p>⏰ <strong>Show Time:</strong> <?php echo htmlspecialchars($movie['show_time']); ?></p>
                <p>💺 <strong>Seats:</strong> <?php echo htmlspecialchars($seatText); ?></p>
                <p>🔢 <strong>Seat Count:</strong> <?php echo $seatCount; ?></p>
                <p>💰 <strong>Total Amount:</strong> ₹<?php echo number_format($totalAmount, 2); ?></p>
            </div>

            <form method="post" action="payment.php">
                <input type="hidden" name="movie_id" value="<?php echo $movieId; ?>">

                <?php foreach ($selectedSeats as $seat): ?>
                    <input type="hidden" name="seat[]" value="<?php echo htmlspecialchars($seat); ?>">
                <?php endforeach; ?>

                <input type="hidden" name="confirm" value="1">

                <button type="submit" class="btn btn-primary">Pay Now 🚀</button>
                <a href="booking.php?movie_id=<?php echo $movieId; ?>" class="btn btn-secondary">Modify Seats</a>
            </form>

        <?php endif; ?>

    </div>
</div>

</body>
</html>
