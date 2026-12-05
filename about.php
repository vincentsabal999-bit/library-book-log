<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Library Book Log</title>
    <link rel="stylesheet" href="assets/auth.css">
    <style>
        body { background-image: url('assets/signup_bg.png'); }
        .card { text-align: left; }
        .card ul { padding-left: 20px; line-height: 1.7; }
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
        <a href="home.php">Home</a>
        <a href="student_dashboard.php">My Books</a>
        <a href="student_dashboard.php">Reading Log</a>
        <a href="about.php" class="active">About</a>
        <a href="login.php" class="btn-outline">Log In</a>
        <a href="signup.php" class="btn-gold">Sign Up</a>
    </nav>
</header>

<main class="stage center">
    <div class="card">
        <h1>About Library Book Log</h1>
        <div class="divider"></div>

        <p>Library Book Log is a web-based system for tracking library books. It keeps one shared catalog of books and records who borrowed each one, when it is due, and when it was returned.</p>

        <h2>For students</h2>
        <ul>
            <li>Create an account and log in</li>
            <li>Browse the library catalog and check availability</li>
            <li>See the books you currently have and their due dates</li>
            <li>Review the books you have returned</li>
        </ul>

        <h2>For librarians</h2>
        <ul>
            <li>Add, edit, and remove books</li>
            <li>Record borrows and returns</li>
            <li>See overdue books and library statistics on the dashboard</li>
        </ul>

        <h2>Built with</h2>
        <p>Ubuntu Server, Apache, MariaDB, and PHP, with code hosted on GitHub.</p>
    </div>
</main>

</body>
</html>
