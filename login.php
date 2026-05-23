<?php
require_once 'db.php';

$error = "";

// logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {

        $stmt = $mysqli->prepare("SELECT id, name, password_hash, is_admin FROM users WHERE email = ?");

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $id, $name, $hash, $is_admin);

            $found = mysqli_stmt_fetch($stmt);

            if ($found && is_string($hash) && password_verify($password, $hash)) {

                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                $_SESSION['is_admin'] = (int)$is_admin;
                $_SESSION['user_role'] = !empty($is_admin) ? 'admin' : 'user';

                mysqli_stmt_close($stmt);

                header('Location: movie.php');
                exit();

            } else {
                $error = "Invalid email or password.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $error = "Database error. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CineVerse</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
            background:
            linear-gradient(rgba(2,6,23,0.85),rgba(2,6,23,0.92)),
            url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1974&auto=format&fit=crop');

            background-size:cover;
            background-position:center;
            position:relative;
        }

        /* Background Glow */

        .glow{
            position:absolute;
            width:400px;
            height:400px;
            border-radius:50%;
            background:rgba(59,130,246,0.25);
            filter:blur(100px);
            animation:moveGlow 8s infinite alternate;
        }

        .glow2{
            right:-100px;
            bottom:-100px;
            background:rgba(6,182,212,0.22);
        }

        @keyframes moveGlow{
            from{
                transform:translateY(-20px);
            }
            to{
                transform:translateY(20px);
            }
        }

        /* Main Container */

        .login-container{
            width:100%;
            max-width:1100px;
            display:grid;
            grid-template-columns:1fr 1fr;
            background:rgba(255,255,255,0.06);
            border:1px solid rgba(255,255,255,0.08);
            backdrop-filter:blur(18px);
            border-radius:30px;
            overflow:hidden;
            box-shadow:0 25px 50px rgba(0,0,0,0.45);
            position:relative;
            z-index:2;
        }

        /* Left Side */

        .left-side{
            padding:60px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            background:linear-gradient(135deg,#2563eb,#06b6d4);
            position:relative;
        }

        .left-side::before{
            content:'';
            position:absolute;
            width:300px;
            height:300px;
            background:rgba(255,255,255,0.08);
            border-radius:50%;
            top:-100px;
            right:-80px;
        }

        .brand{
            font-size:44px;
            font-weight:700;
            color:white;
            margin-bottom:15px;
            position:relative;
            z-index:2;
        }

        .brand span{
            color:#dbeafe;
        }

        .left-side p{
            color:#e0f2fe;
            line-height:1.8;
            margin-bottom:35px;
            position:relative;
            z-index:2;
        }

        .feature{
            display:flex;
            align-items:center;
            gap:15px;
            margin-bottom:20px;
            color:white;
            position:relative;
            z-index:2;
        }

        .feature i{
            width:45px;
            height:45px;
            border-radius:12px;
            background:rgba(255,255,255,0.15);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:18px;
        }

        /* Right Side */

        .right-side{
            padding:60px;
            background:rgba(15,23,42,0.72);
        }

        .login-title{
            color:white;
            font-size:36px;
            font-weight:700;
            margin-bottom:10px;
        }

        .login-subtitle{
            color:#cbd5e1;
            margin-bottom:35px;
        }

        .input-group{
            margin-bottom:22px;
        }

        .input-group label{
            display:block;
            margin-bottom:8px;
            color:#e2e8f0;
            font-size:14px;
        }

        .input-box{
            position:relative;
        }

        .input-box i{
            position:absolute;
            left:15px;
            top:50%;
            transform:translateY(-50%);
            color:#94a3b8;
        }

        .input-box input{
            width:100%;
            padding:15px 15px 15px 50px;
            border:none;
            border-radius:14px;
            background:rgba(255,255,255,0.08);
            color:white;
            font-size:15px;
            outline:none;
            transition:0.3s ease;
            border:1px solid transparent;
        }

        .input-box input:focus{
            border-color:#38bdf8;
            background:rgba(255,255,255,0.12);
            box-shadow:0 0 15px rgba(56,189,248,0.25);
        }

        .input-box input::placeholder{
            color:#94a3b8;
        }

        /* Error */

        .error{
            background:rgba(239,68,68,0.18);
            border:1px solid rgba(239,68,68,0.35);
            color:#fecaca;
            padding:14px;
            border-radius:12px;
            margin-bottom:20px;
            font-size:14px;
        }

        /* Button */

        .login-btn{
            width:100%;
            border:none;
            padding:16px;
            border-radius:14px;
            background:linear-gradient(135deg,#06b6d4,#2563eb);
            color:white;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:0.3s ease;
            margin-top:10px;
        }

        .login-btn:hover{
            transform:translateY(-3px);
            box-shadow:0 15px 25px rgba(37,99,235,0.35);
        }

        .bottom-text{
            text-align:center;
            color:#94a3b8;
            margin-top:25px;
            font-size:14px;
        }

        /* Mobile */

        @media(max-width:900px){

            .login-container{
                grid-template-columns:1fr;
                width:92%;
            }

            .left-side{
                display:none;
            }

            .right-side{
                padding:40px 25px;
            }

            .login-title{
                font-size:30px;
            }
        }

    </style>
</head>

<body>

    <div class="glow"></div>
    <div class="glow glow2"></div>

    <div class="login-container">

        <!-- LEFT SIDE -->

        <div class="left-side">

            <div class="brand">
                Cine<span>Verse</span>
            </div>

            <p>
                Enjoy a premium movie booking experience with modern UI,
                fast ticket reservations, and secure login access.
            </p>

            <div class="feature">
                <i class="fa-solid fa-film"></i>
                <span>Latest blockbuster movies</span>
            </div>

            <div class="feature">
                <i class="fa-solid fa-ticket"></i>
                <span>Instant online ticket booking</span>
            </div>

            <div class="feature">
                <i class="fa-solid fa-star"></i>
                <span>Premium cinema experience</span>
            </div>

        </div>

        <!-- RIGHT SIDE -->

        <div class="right-side">

            <h1 class="login-title">
                Welcome Back 👋
            </h1>

            <p class="login-subtitle">
                Login to continue your movie journey
            </p>

            <?php if (!empty($error)): ?>
                <div class="error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <div class="input-group">

                    <label>Email Address</label>

                    <div class="input-box">
                        <i class="fa-solid fa-envelope"></i>

                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >
                    </div>

                </div>

                <div class="input-group">

                    <label>Password</label>

                    <div class="input-box">
                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                </div>

                <button type="submit" class="login-btn">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Login Now
                </button>

            </form>

            <div class="bottom-text">
                © 2026 CineVerse Movie Booking System
            </div>

        </div>

    </div>

</body>
</html>