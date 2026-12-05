<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Library Book Log</title>
    <link rel="stylesheet" href="assets/auth.css">
    <style>
        :root {
            --navy: #1b2a41;
            --gold: #c9a24a;
        }

        body {
            background: #f8f1e4;
        }

        /* The section is as tall as the image (16:9), so the whole picture scrolls into view */
        .home-stage {
            position: relative;
            min-height: max(56.25vw, 600px);
            background: url('assets/home_bg.png') center top / cover no-repeat;
            display: flex;
            align-items: flex-start;
            padding: 40px 6%;
        }

        .home-card {
            background: rgba(248, 241, 228, 0.95);
            width: 100%;
            max-width: 500px;
            padding: 36px 40px;
            border-radius: 12px;
            border: 1px solid var(--gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .home-card h1 {
            font-family: Georgia, serif;
            color: var(--navy);
            font-size: 22px;
            font-weight: normal;
            margin: 6px 0 0;
        }

        .home-card h2 {
            font-family: Georgia, serif;
            color: var(--navy);
            font-size: 38px;
            margin: 0;
            line-height: 1.15;
        }

        .home-card .desc {
            color: #333;
            font-size: 16px;
            line-height: 1.6;
            margin: 18px 0 0;
        }

        .btn-row {
            display: flex;
            gap: 16px;
            margin-top: 28px;
        }

        .btn-row a {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 56px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 17px;
        }

        .btn-signup {
            background: var(--gold);
            color: var(--navy);
        }

        .btn-login {
            background: var(--navy);
            color: #fff;
        }

        .btn-row a:hover { opacity: 0.92; }

        @media (max-width: 700px) {
            .home-stage { padding: 24px 16px; }
            .home-card { padding: 26px 22px; }
            .home-card h2 { font-size: 30px; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">
        <svg viewBox="0 0 64 40" width="40" height="26" fill="none" stroke="#c9a24a" stroke-width="3" stroke-linejoin="round">
            <path d="M32 8 C22 2 12 2 4 6 V36 C12 32 22 32 32 38 C42 32 52 32 60 36 V6 C52 2 42 2 32 8 Z"/>
            <line x1="32" y1="8" x2="32" y2="38"/>
        </svg>
        Library Book Log
    </div>
    <nav class="nav-links">
        <a href="home.php" class="active">Home</a>
        <a href="about.php">About</a>
        <a href="login.php" class="btn-outline">Log In</a>
        <a href="signup.php" class="btn-gold">Sign Up</a>
    </nav>
</header>

<main class="home-stage">
    <div class="home-card">
        <svg viewBox="0 0 64 40" width="90" height="56" fill="none" stroke="#c9a24a" stroke-width="2.2" stroke-linejoin="round">
            <path d="M32 8 C22 2 12 2 4 6 V36 C12 32 22 32 32 38 C42 32 52 32 60 36 V6 C52 2 42 2 32 8 Z"/>
            <line x1="32" y1="8" x2="32" y2="38"/>
        </svg>
        <h1>Welcome to</h1>
        <h2>Library Book Log</h2>
        <p class="desc">A simple and organized system for managing library books, borrowing records, and reading activities.</p>

        <div class="btn-row">
            <a href="signup.php" class="btn-signup">Sign Up</a>
            <a href="login.php" class="btn-login">Log In</a>
        </div>
    </div>
</main>

</body>
</html>
