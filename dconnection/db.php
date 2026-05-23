<?php
// db.php - MySQL connection using mysqli_connect()
// Configure these values for your environment
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // set your DB password
$DB_NAME = 'movie_booking';

// Create connection
$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check connection
if (!$conn) {
    die('Connection failed: (' . mysqli_connect_errno() . ') ' . mysqli_connect_error());
}

// set charset
mysqli_set_charset($conn, 'utf8mb4');

// You can now `include 'dconnection/db.php'` and use `$conn` in other scripts.

?>