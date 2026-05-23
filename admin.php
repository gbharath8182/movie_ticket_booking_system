<?php
require_once 'db.php';
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$movies = $mysqli->query('SELECT id, title, genre, show_time FROM movies ORDER BY id');
$bookings = $mysqli->query(
    'SELECT b.id, u.name AS user_name, m.title AS movie_title, b.seats, b.created_at
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN movies m ON b.movie_id = m.id
    ORDER BY b.created_at DESC'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Movie Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-center">
        <div class="card">
            <div class="navbar">
                <div><strong>Admin Panel</strong></div>
                <div>
                    <a class="button button-secondary" href="movie.php">Movie List</a>
                    <a class="button button-secondary" href="login.php?action=logout">Logout</a>
                </div>
            </div>
            <h2>All Movies</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Title</th><th>Genre</th><th>Show Time</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($movie = $movies->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $movie['id']; ?></td>
                                <td><?php echo htmlspecialchars($movie['title']); ?></td>
                                <td><?php echo htmlspecialchars($movie['genre']); ?></td>
                                <td><?php echo htmlspecialchars($movie['show_time']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <h2>Bookings</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>User</th><th>Movie</th><th>Seats</th><th>Booked At</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = $bookings->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['movie_title']); ?></td>
                                <td><?php echo htmlspecialchars($booking['seats']); ?></td>
                                <td><?php echo htmlspecialchars($booking['created_at']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
