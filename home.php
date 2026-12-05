<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Library Book Log</title>
    <link rel="stylesheet" href="assets/auth.css">
    <style>
        body { background-image: url('assets/login_bg.png'); }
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
        <a href="student_dashboard.php">My Books</a>
        <a href="student_dashboard.php">Reading Log</a>
        <a href="about.php">About</a>
        <a href="login.php" class="btn-outline">Log In</a>
        <a href="signup.php" class="btn-gold">Sign Up</a>
    </nav>
</header>

<main class="stage center">
    <div class="card">
        <svg viewBox="0 0 64 40" width="70" height="44" fill="none" stroke="#c9a24a" stroke-width="2.5" stroke-linejoin="round">
            <path d="M32 8 C22 2 12 2 4 6 V36 C12 32 22 32 32 38 C42 32 52 32 60 36 V6 C52 2 42 2 32 8 Z"/>
            <line x1="32" y1="8" x2="32" y2="38"/>
        </svg>
        <h1>Welcome</h1>
        <p class="tagline italic">Borrow, return, and track the books of your library<br>all in one place.</p>
        <div class="divider"></div>

        <p>Students can browse the catalog, see the books they currently have out, and review their reading history. Librarians manage the book catalog and record every borrow and return.</p>

        <a href="signup.php" class="btn-primary gold" style="display:block;text-decoration:none;text-align:center;margin-top:22px;">Create an Account</a>
        <p class="footer-text">Already a member? <a href="login.php">Log In</a></p>
    </div>
</main>

</body>
</html>
