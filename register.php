<?php
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($name && $email && $password) {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $mysqli->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');

        $stmt->bind_param('sss', $name, $email, $hash);

        if ($stmt->execute()) {

            redirect('login.php');

        } else {

            $error = 'Could not register. Email may already be used.';
        }

        $stmt->close();

    } else {

        $error = 'Please fill in all fields.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - CineVerse</title>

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

            padding:30px;

            overflow:auto;

            background:
            linear-gradient(135deg,#dfe3e8,#f8fafc,#cbd5e1);

            background-size:400% 400%;

            animation:bgMove 10s ease infinite;
        }

        /* Background Animation */

        @keyframes bgMove{

            0%{
                background-position:0% 50%;
            }

            50%{
                background-position:100% 50%;
            }

            100%{
                background-position:0% 50%;
            }
        }

        /* Main Container */

        .register-container{

            width:100%;

            max-width:1100px;

            display:grid;

            grid-template-columns:1fr 1fr;

            background:rgba(255,255,255,0.45);

            backdrop-filter:blur(20px);

            border-radius:30px;

            overflow:hidden;

            border:1px solid rgba(255,255,255,0.5);

            box-shadow:0 20px 40px rgba(0,0,0,0.12);
        }

        /* LEFT SIDE */

        .left-side{

            padding:60px;

            background:
            linear-gradient(135deg,#e2e8f0,#cbd5e1);

            position:relative;
        }

        .logo{

            font-size:46px;

            font-weight:700;

            color:#0f172a;

            margin-bottom:20px;
        }

        .logo span{
            color:#64748b;
        }

        .left-side p{

            color:#334155;

            line-height:1.8;

            margin-bottom:35px;
        }

        .feature{

            display:flex;

            align-items:center;

            gap:15px;

            margin-bottom:22px;
        }

        .feature i{

            width:52px;

            height:52px;

            display:flex;

            align-items:center;

            justify-content:center;

            border-radius:14px;

            background:white;

            color:#475569;

            box-shadow:0 6px 18px rgba(148,163,184,0.18);
        }

        .feature span{

            color:#1e293b;

            font-weight:500;
        }

        /* RIGHT SIDE */

        .right-side{

            padding:60px;

            background:rgba(255,255,255,0.65);
        }

        .title{

            font-size:40px;

            color:#111827;

            margin-bottom:10px;
        }

        .subtitle{

            color:#64748b;

            margin-bottom:35px;
        }

        /* FORM */

        .form-group{
            margin-bottom:22px;
        }

        .form-group label{

            display:block;

            margin-bottom:8px;

            color:#334155;

            font-weight:500;
        }

        .input-box{
            position:relative;
        }

        .input-box i{

            position:absolute;

            left:18px;

            top:50%;

            transform:translateY(-50%);

            color:#64748b;
        }

        .input-box input{

            width:100%;

            padding:16px 16px 16px 52px;

            border:none;

            border-radius:15px;

            background:white;

            font-size:15px;

            color:#0f172a;

            outline:none;

            border:1px solid #dbe2ea;

            transition:0.3s;
        }

        .input-box input:focus{

            border-color:#94a3b8;

            box-shadow:0 0 12px rgba(148,163,184,0.25);
        }

        /* BUTTON */

        .register-btn{

            width:100%;

            padding:16px;

            border:none;

            border-radius:16px;

            background:
            linear-gradient(135deg,#64748b,#475569);

            color:white;

            font-size:16px;

            font-weight:600;

            cursor:pointer;

            transition:0.3s;
        }

        .register-btn:hover{

            transform:translateY(-3px);

            box-shadow:0 12px 24px rgba(71,85,105,0.25);
        }

        /* ERROR */

        .error{

            background:#fee2e2;

            color:#b91c1c;

            padding:14px;

            border-radius:12px;

            margin-bottom:20px;
        }

        /* LOGIN LINK */

        .login-link{

            text-align:center;

            margin-top:22px;

            color:#475569;
        }

        .login-link a{

            color:#334155;

            text-decoration:none;

            font-weight:600;
        }

        .login-link a:hover{
            text-decoration:underline;
        }

        .terms{

            text-align:center;

            margin-top:16px;

            color:#64748b;

            font-size:12px;
        }

        /* MOBILE */

        @media(max-width:900px){

            .register-container{
                grid-template-columns:1fr;
            }

            .left-side{
                display:none;
            }

            .right-side{
                padding:40px 25px;
            }

            .title{
                font-size:32px;
            }
        }

    </style>

</head>

<body>

    <div class="register-container">

        <!-- LEFT SIDE -->

        <div class="left-side">

            <div class="logo">
                Cine<span>Verse</span>
            </div>

            <p>
                Create your account and unlock a premium cinema experience
                with instant booking and trending movies.
            </p>

            <div class="feature">
                <i class="fa-solid fa-film"></i>
                <span>Latest blockbuster movies</span>
            </div>

            <div class="feature">
                <i class="fa-solid fa-ticket"></i>
                <span>Instant ticket booking</span>
            </div>

            <div class="feature">
                <i class="fa-solid fa-star"></i>
                <span>Premium cinema experience</span>
            </div>

        </div>

        <!-- RIGHT SIDE -->

        <div class="right-side">

            <h1 class="title">
                Create Account 🚀
            </h1>

            <p class="subtitle">
                Register now and start booking your favorite movies
            </p>

            <?php if ($error): ?>

                <div class="error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>

            <form method="post" action="register.php">

                <!-- NAME -->

                <div class="form-group">

                    <label>Full Name</label>

                    <div class="input-box">

                        <i class="fa-solid fa-user"></i>

                        <input
                            type="text"
                            name="name"
                            placeholder="Enter your full name"
                            required
                        >

                    </div>

                </div>

                <!-- EMAIL -->

                <div class="form-group">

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

                <!-- PASSWORD -->

                <div class="form-group">

                    <label>Password</label>

                    <div class="input-box">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            name="password"
                            placeholder="Create secure password"
                            required
                        >

                    </div>

                </div>

                <!-- BUTTON -->

                <button type="submit" class="register-btn">

                    <i class="fa-solid fa-user-plus"></i>

                    Create Account

                </button>

            </form>

            <div class="login-link">

                Already have an account?

                <a href="login.php">
                    Login Here
                </a>

            </div>

            <div class="terms">
                By creating an account you agree to our Terms & Privacy Policy
            </div>

        </div>

    </div>

</body>
</html>