<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'movie_booking';

$mysqli = new mysqli($host, $username, $password, $database);
if ($mysqli->connect_errno) {
    die('MySQL connection failed: ' . $mysqli->connect_error);
}

session_start();

function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

function isAdmin() {
    return !empty($_SESSION['is_admin']);
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function initializeDatabase($db) {
    $db->query("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        is_admin TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $db->query("CREATE TABLE IF NOT EXISTS movies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        genre VARCHAR(100) NOT NULL,
        show_time VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB");

    $db->query("CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        movie_id INT NOT NULL,
        movie_name VARCHAR(255) NOT NULL,
        show_time VARCHAR(100) NOT NULL,
        seats VARCHAR(255) NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        payment_status VARCHAR(20) NOT NULL DEFAULT 'pending',
        booking_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    $currentDb = null;
    $resultDb = $db->query("SELECT DATABASE() AS db");
    if ($resultDb) {
        $rowDb = $resultDb->fetch_assoc();
        $currentDb = $rowDb['db'];
        $resultDb->close();
    }

    if ($currentDb) {
        $columns = [
            'password_hash' => "VARCHAR(255) NOT NULL DEFAULT '' AFTER email",
            'movie_name' => "VARCHAR(255) NOT NULL DEFAULT '' AFTER movie_id",
            'show_time' => "VARCHAR(100) NOT NULL DEFAULT '' AFTER movie_name",
            'total_amount' => "DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER seats",
            'payment_status' => "VARCHAR(20) NOT NULL DEFAULT 'pending' AFTER total_amount",
            'booking_date' => "TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER payment_status",
            'created_at' => "TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER booking_date",
        ];

        foreach ($columns as $column => $definition) {
            $check = $db->query("SELECT COUNT(*) AS count FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = '" . $db->real_escape_string($currentDb) . "' AND TABLE_NAME = '" . ($column === 'password_hash' ? 'users' : 'bookings') . "' AND COLUMN_NAME = '" . $db->real_escape_string($column) . "'");
            if ($check) {
                $rowCheck = $check->fetch_assoc();
                if ($rowCheck['count'] == 0) {
                    if ($column === 'password_hash') {
                        $db->query("ALTER TABLE users ADD COLUMN $column $definition");
                    } else {
                        $db->query("ALTER TABLE bookings ADD COLUMN $column $definition");
                    }
                }
                $check->close();
            }
        }

        // Migrate existing password values into password_hash when present.
        $passwordCheck = $db->query("SELECT COUNT(*) AS count FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = '" . $db->real_escape_string($currentDb) . "' AND TABLE_NAME = 'users' AND COLUMN_NAME = 'password'");
        if ($passwordCheck) {
            $rowPasswordCheck = $passwordCheck->fetch_assoc();
            if ($rowPasswordCheck['count'] > 0) {
                $db->query("UPDATE users SET password_hash = password WHERE password_hash = '' AND password <> ''");
            }
            $passwordCheck->close();
        }
    }

    $result = $db->query("SELECT COUNT(*) AS count FROM users WHERE email = 'admin@example.com'");
    $row = $result->fetch_assoc();
    if ($row['count'] == 0) {
        $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $db->prepare('INSERT INTO users (name, email, password_hash, is_admin) VALUES (?, ?, ?, ?)');
        $adminName = 'Admin User';
        $adminEmail = 'admin@example.com';
        $isAdmin = 1;
        $stmt->bind_param('sssi', $adminName, $adminEmail, $passwordHash, $isAdmin);
        $stmt->execute();
        $stmt->close();
    }

    $result = $db->query('SELECT COUNT(*) AS count FROM movies');
    $row = $result->fetch_assoc();
    if ($row['count'] == 0) {
        $db->query("INSERT INTO movies (title, genre, show_time) VALUES
            ('The Great Adventure', 'Action', '6:00 PM'),
            ('Romance in the City', 'Romance', '8:00 PM'),
            ('Mystery Manor', 'Thriller', '9:30 PM')");
    }
}

initializeDatabase($mysqli);
