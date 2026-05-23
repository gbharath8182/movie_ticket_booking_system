<?php
require_once 'db.php';
if (!isLoggedIn()) {
    redirect('login.php');
}

$result = $mysqli->query('SELECT id, title, genre, show_time FROM movies ORDER BY id');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Listing - Movie Booking</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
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
            background:
            linear-gradient(rgba(5,10,25,0.82),rgba(5,10,25,0.88)),
            url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1974&auto=format&fit=crop');
            background-size:cover;
            background-position:center;
            color:white;
            overflow-x:hidden;
        }

        /* NAVBAR */

        .navbar{
            width:100%;
            padding:20px 7%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            backdrop-filter:blur(14px);
            background:rgba(255,255,255,0.05);
            border-bottom:1px solid rgba(255,255,255,0.08);
            position:sticky;
            top:0;
            z-index:100;
        }

        .logo{
            font-size:28px;
            font-weight:700;
            color:#ffffff;
            letter-spacing:1px;
        }

        .logo span{
            color:#00c6ff;
        }

        .nav-right{
            display:flex;
            gap:15px;
            align-items:center;
        }

        .welcome{
            font-size:15px;
            color:#dbeafe;
            font-weight:500;
        }

        /* BUTTONS */

        .btn{
            padding:11px 22px;
            border:none;
            border-radius:12px;
            text-decoration:none;
            color:white;
            font-weight:600;
            transition:0.3s ease;
            display:inline-flex;
            align-items:center;
            gap:8px;
        }

        .logout-btn{
            background:rgba(255,255,255,0.1);
            border:1px solid rgba(255,255,255,0.15);
        }

        .logout-btn:hover{
            background:#ef4444;
            transform:translateY(-2px);
        }

        .admin-btn{
            background:linear-gradient(135deg,#2563eb,#06b6d4);
        }

        .admin-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 8px 20px rgba(37,99,235,0.4);
        }

        /* HERO */

        .hero{
            text-align:center;
            padding:70px 20px 40px;
        }

        .hero h1{
            font-size:58px;
            font-weight:700;
            margin-bottom:15px;
            background:linear-gradient(to right,#ffffff,#60a5fa);
            -webkit-background-clip:text;
            background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .hero p{
            color:#d1d5db;
            max-width:700px;
            margin:auto;
            font-size:17px;
            line-height:1.7;
        }

        /* MOVIE CARDS TOP */

        .top-cards{
            width:90%;
            margin:30px auto 50px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:25px;
        }

        .top-card{
            height:260px;
            border-radius:24px;
            overflow:hidden;
            position:relative;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(14px);
            border:1px solid rgba(255,255,255,0.08);
            transition:0.4s ease;
        }

        .top-card:hover{
            transform:translateY(-10px) scale(1.03);
            box-shadow:0 20px 35px rgba(0,0,0,0.4);
        }

        .top-card img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .overlay{
            position:absolute;
            inset:0;
            background:linear-gradient(to top,rgba(0,0,0,0.95),rgba(0,0,0,0.1));
        }

        .movie-info{
            position:absolute;
            bottom:20px;
            left:20px;
            z-index:2;
        }

        .movie-info h3{
            font-size:22px;
            margin-bottom:6px;
        }

        .movie-info p{
            color:#cbd5e1;
            font-size:14px;
        }

        /* TABLE SECTION */

        .container{
            width:92%;
            max-width:1300px;
            margin:auto;
            padding-bottom:60px;
        }

        .glass{
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(18px);
            border-radius:30px;
            padding:35px;
            border:1px solid rgba(255,255,255,0.08);
            box-shadow:0 20px 40px rgba(0,0,0,0.3);
        }

        .section-title{
            font-size:30px;
            margin-bottom:25px;
            font-weight:700;
        }

        .table-wrap{
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:rgba(255,255,255,0.08);
        }

        th{
            padding:20px;
            text-align:left;
            color:#93c5fd;
            font-size:15px;
        }

        td{
            padding:22px 20px;
            border-bottom:1px solid rgba(255,255,255,0.06);
            color:#f8fafc;
            font-size:15px;
        }

        tr{
            transition:0.3s ease;
        }

        tr:hover{
            background:rgba(255,255,255,0.05);
        }

        .genre{
            padding:7px 14px;
            border-radius:30px;
            background:rgba(59,130,246,0.18);
            color:#93c5fd;
            font-size:13px;
            display:inline-block;
        }

        .book-btn{
            background:linear-gradient(135deg,#06b6d4,#2563eb);
            padding:12px 20px;
            border-radius:12px;
            text-decoration:none;
            color:white;
            font-weight:600;
            transition:0.3s ease;
            display:inline-block;
        }

        .book-btn:hover{
            transform:scale(1.06);
            box-shadow:0 10px 20px rgba(37,99,235,0.35);
        }

        /* FOOTER */

        .footer{
            text-align:center;
            padding:25px;
            color:#cbd5e1;
            font-size:14px;
        }

        /* MOBILE */

        @media(max-width:768px){

            .navbar{
                flex-direction:column;
                gap:15px;
                padding:18px;
            }

            .hero h1{
                font-size:38px;
            }

            .hero p{
                font-size:15px;
            }

            .glass{
                padding:20px;
            }

            th,td{
                padding:15px 10px;
            }

        }

    </style>
</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            Cine<span>Verse</span>
        </div>

        <div class="nav-right">

            <div class="welcome">
                <i class="fa-solid fa-user"></i>
                Welcome,
                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </div>

            <a class="btn logout-btn" href="login.php?action=logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>

            <?php if (isAdmin()): ?>
                <a class="btn admin-btn" href="admin.php">
                    <i class="fa-solid fa-shield"></i>
                    Admin
                </a>
            <?php endif; ?>

        </div>

    </div>

    <!-- HERO -->

    <section class="hero">

        <h1>Book Your Favorite Movies</h1>

        <p>
            Experience blockbuster entertainment with a premium modern movie
            booking platform. Choose your favorite movie and reserve your seat instantly.
        </p>

    </section>

    <!-- TOP MOVIE CARDS -->

    <div class="top-cards">

        <div class="top-card">

            <img src="https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=1170&auto=format&fit=crop">

            <div class="overlay"></div>

            <div class="movie-info">
                <h3>Avengers</h3>
                <p>Action • Adventure</p>
            </div>

        </div>

        <div class="top-card">

            <img src="https://images.unsplash.com/photo-1478720568477-152d9b164e26?q=80&w=1170&auto=format&fit=crop">

            <div class="overlay"></div>

            <div class="movie-info">
                <h3>Interstellar</h3>
                <p>Sci-Fi • Drama</p>
            </div>

        </div>

        <div class="top-card">

            <img src="https://images.unsplash.com/photo-1513106580091-1d82408b8cd6?q=80&w=1170&auto=format&fit=crop">

            <div class="overlay"></div>

            <div class="movie-info">
                <h3>Batman</h3>
                <p>Thriller • Crime</p>
            </div>

        </div>

    </div>

    <!-- MOVIE TABLE -->

    <div class="container">

        <div class="glass">

            <h2 class="section-title">
                <i class="fa-solid fa-film"></i>
                Now Showing
            </h2>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Movie</th>
                            <th>Genre</th>
                            <th>Show Time</th>
                            <th>Book Ticket</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while ($movie = $result->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($movie['title']); ?>
                                </strong>
                            </td>

                            <td>
                                <span class="genre">
                                    <?php echo htmlspecialchars($movie['genre']); ?>
                                </span>
                            </td>

                            <td>
                                <i class="fa-regular fa-clock"></i>
                                <?php echo htmlspecialchars($movie['show_time']); ?>
                            </td>

                            <td>
                                <a class="book-btn"
                                   href="booking.php?movie_id=<?php echo $movie['id']; ?>">
                                    <i class="fa-solid fa-ticket"></i>
                                    Book Now
                                </a>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="footer">
        © 2026 CineVerse • Premium Movie Booking Experience
    </div>

</body>
</html>