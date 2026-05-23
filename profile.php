<?php
require_once 'db.php';
if (!isLoggedIn()) {
    redirect('login.php');
}

$userId = $_SESSION['user_id'];
$stmt = $mysqli->prepare('SELECT movie_name, show_time, seats, total_amount, booking_date FROM bookings WHERE user_id = ? ORDER BY booking_date DESC');
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Booking History</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
        body{min-height:100vh;background:#0f172a;color:#e2e8f0;padding:24px;}
        .container{max-width:1100px;margin:0 auto;background:rgba(15,23,42,0.95);border:1px solid rgba(148,163,184,0.12);border-radius:20px;box-shadow:0 18px 45px rgba(15,23,42,0.35);overflow:hidden;}
        .header{display:flex;justify-content:space-between;align-items:center;padding:28px 32px;border-bottom:1px solid rgba(148,163,184,0.12);}
        .header h1{font-size:28px;color:#f8fafc;}
        .header .subtext{color:#94a3b8;font-size:15px;}
        .buttons{display:flex;gap:12px;}
        .btn{padding:12px 18px;border-radius:12px;text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:8px;transition:transform .18s ease,background .18s ease;}
        .btn.primary{background:#2563eb;color:white;}
        .btn.secondary{background:rgba(255,255,255,0.08);color:#e2e8f0;}
        .btn:hover{transform:translateY(-2px);}
        .content{padding:32px;}
        .card{background:rgba(15,23,42,0.9);border:1px solid rgba(148,163,184,0.08);border-radius:20px;padding:24px;}
        table{width:100%;border-collapse:collapse;min-width:680px;}
        th,td{padding:16px 14px;text-align:left;border-bottom:1px solid rgba(148,163,184,0.12);}
        th{color:#93c5fd;font-size:14px;font-weight:600;text-transform:uppercase;letter-spacing:0.02em;}
        td{color:#cbd5e1;font-size:15px;}
        .empty{padding:40px;text-align:center;color:#94a3b8;font-size:16px;}
        .amount{color:#38bdf8;font-weight:700;}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>My Booking History</h1>
                <div class="subtext">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</div>
            </div>
            <div class="buttons">
                <a class="btn secondary" href="movie.php">Back to Movies</a>
                <a class="btn primary" href="login.php?action=logout">Logout</a>
            </div>
        </div>
        <div class="content">
            <div class="card">
                <?php if (count($bookings) === 0): ?>
                    <div class="empty">You have no past bookings yet. Book a ticket to see it here.</div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Movie</th>
                                <th>Show Time</th>
                                <th>Seats</th>
                                <th>Total</th>
                                <th>Booked On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['movie_name']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['show_time']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['seats']); ?></td>
                                    <td class="amount">$<?php echo number_format((float)$booking['total_amount'], 2); ?></td>
                                    <td><?php echo date('M j, Y H:i', strtotime($booking['booking_date'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
