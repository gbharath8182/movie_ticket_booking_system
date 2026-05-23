<?php
require_once 'db.php';

if (!function_exists('isLoggedIn')) {
    die("Auth functions missing in db.php");
}

if (!isLoggedIn()) {
    redirect('login.php');
}

$movieId = isset($_GET['movie_id']) ? (int)$_GET['movie_id'] : 0;
$movie = null;
$error = '';
$bookedSeats = [];

if ($movieId > 0) {
    $stmt = $mysqli->prepare("SELECT id, title, genre, show_time FROM movies WHERE id = ?");
    $stmt->bind_param("i", $movieId);
    $stmt->execute();
    $result = $stmt->get_result();
    $movie = $result->fetch_assoc();
    $stmt->close();
}

if (!$movie) {
    header("Location: movie.php");
    exit();
}

$stmt = $mysqli->prepare("SELECT seats FROM bookings WHERE movie_id = ?");
$stmt->bind_param("i", $movieId);
$stmt->execute();
$stmt->bind_result($seatList);

while ($stmt->fetch()) {
    if (!empty($seatList)) {
        $bookedSeats = array_merge($bookedSeats, explode(',', $seatList));
    }
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Seats</title>

    <style>
        body{
            margin:0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color:#fff;
        }

        .container{
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .card{
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }

        .topbar{
            display:flex;
            justify-content: space-between;
            margin-bottom:20px;
        }

        .btn{
            padding:10px 15px;
            border-radius:10px;
            text-decoration:none;
            color:white;
            font-weight:500;
        }

        .btn-back{ background:#334155; }
        .btn-logout{ background:#ef4444; }

        h2{
            margin-bottom:5px;
        }

        .subtitle{
            color:#94a3b8;
            margin-bottom:20px;
        }

        .meta{
            display:flex;
            justify-content:space-between;
            flex-wrap:wrap;
            margin-bottom:20px;
            gap:10px;
        }

        .meta div{
            background:#0f172a;
            padding:10px 15px;
            border-radius:10px;
        }

        .legend{
            display:flex;
            gap:15px;
            margin-bottom:15px;
            color:#cbd5e1;
        }

        .dot{
            width:12px;
            height:12px;
            display:inline-block;
            border-radius:50%;
            margin-right:5px;
        }

        .available{ background:#22c55e; }
        .selected{ background:#facc15; }
        .booked{ background:#ef4444; }

        .seat-grid{
            display:grid;
            grid-template-columns: repeat(5, 1fr);
            gap:15px;
            margin:20px 0;
        }

        .seat-box{
            background:#1e293b;
            padding:15px;
            border-radius:12px;
            text-align:center;
            cursor:pointer;
            transition:0.3s;
            border:2px solid transparent;
        }

        .seat-box:hover{
            transform:scale(1.05);
            border-color:#38bdf8;
        }

        .seat-box input{
            display:none;
        }

        .seat-box.booked{
            background:#7f1d1d;
            cursor:not-allowed;
            opacity:0.6;
        }

        .seat-box input:checked + .seat-code{
            background:#facc15;
            color:#000;
            padding:5px 10px;
            border-radius:8px;
        }

        .seat-code{
            font-weight:bold;
        }

        .submit-btn{
            width:100%;
            padding:12px;
            border:none;
            border-radius:12px;
            background: linear-gradient(90deg,#22c55e,#16a34a);
            color:white;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        .submit-btn:hover{
            transform:scale(1.02);
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <div class="topbar">
            <a href="movie.php" class="btn btn-back">⬅ Back</a>
            <a href="login.php?action=logout" class="btn btn-logout">Logout</a>
        </div>

        <h2>🎬 <?php echo htmlspecialchars($movie['title']); ?></h2>
        <p class="subtitle">Select your seats and proceed to payment</p>

        <div class="meta">
            <div>🎭 <?php echo htmlspecialchars($movie['genre']); ?></div>
            <div>⏰ <?php echo htmlspecialchars($movie['show_time']); ?></div>
            <div>Selected: <span id="selectedCount">0</span></div>
        </div>

        <div class="legend">
            <div><span class="dot available"></span>Available</div>
            <div><span class="dot selected"></span>Selected</div>
            <div><span class="dot booked"></span>Booked</div>
        </div>

        <form method="post" action="payment.php">

            <input type="hidden" name="movie_id" value="<?php echo $movieId; ?>">

            <div class="seat-grid">

                <?php for ($seat = 1; $seat <= 20; $seat++):
                    $seatCode = 'S' . $seat;
                    $disabled = in_array($seatCode, $bookedSeats);
                ?>

                <label class="seat-box <?php echo $disabled ? 'booked' : ''; ?>">
                    <input type="checkbox" name="seat[]" value="<?php echo $seatCode; ?>" <?php echo $disabled ? 'disabled' : ''; ?>>
                    <div class="seat-code"><?php echo $seatCode; ?></div>
                </label>

                <?php endfor; ?>

            </div>

            <button type="submit" class="submit-btn">Proceed to Payment 💳</button>

        </form>

    </div>
</div>

<script src="script.js"></script>
</body>
</html>