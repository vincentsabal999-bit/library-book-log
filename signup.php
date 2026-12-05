<?php
require_once __DIR__ . '/db.php';

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $confirm === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'That email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);

            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Library Book Log</title>
    <link rel="stylesheet" href="assets/auth.css">
    <style>
        body { background-image: url('assets/signup_bg.png'); }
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
        <a href="about.php">About</a>
        <a href="login.php" class="btn-outline">Log In</a>
        <a href="signup.php" class="btn-gold active">Sign Up</a>
    </nav>
</header>

<main class="stage">
    <section class="hero">
        <p class="eyebrow">LIBRARY BOOK LOG</p>
        <h2>Track Your Reading Journey</h2>
        <p>Log books, build your personal library, and keep a record of what you read, all in one place.</p>
    </section>

    <div class="card">
        <svg viewBox="0 0 64 40" width="70" height="44" fill="none" stroke="#c9a24a" stroke-width="2.5" stroke-linejoin="round">
            <path d="M32 8 C22 2 12 2 4 6 V36 C12 32 22 32 32 38 C42 32 52 32 60 36 V6 C52 2 42 2 32 8 Z"/>
            <line x1="32" y1="8" x2="32" y2="38"/>
        </svg>
        <h1>Create an Account</h1>
        <p class="tagline">Join Library Book Log and start tracking your reading today.</p>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="signup.php">
            <div class="field">
                <label for="full_name">Full Name</label>
                <div class="input-wrap">
                    <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg>
                    <input id="full_name" type="text" name="full_name" value="<?= htmlspecialchars($name) ?>" placeholder="Enter your full name" required>
                </div>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <svg class="icon" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 6l9 7 9-7"/></svg>
                    <input id="email" type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="Enter your email address" required>
                </div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <svg class="icon" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="1"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    <input id="password" type="password" name="password" placeholder="Create a password" required>
                    <button type="button" class="eye-btn" onclick="togglePw('password', this)" aria-label="Show password">
                        <svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <div class="field">
                <label for="confirm_password">Confirm Password</label>
                <div class="input-wrap">
                    <svg class="icon" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="1"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    <input id="confirm_password" type="password" name="confirm_password" placeholder="Confirm your password" required>
                    <button type="button" class="eye-btn" onclick="togglePw('confirm_password', this)" aria-label="Show password">
                        <svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary gold">Sign Up</button>
        </form>

        <p class="footer-text">Already have an account? <a href="login.php">Log In</a></p>
    </div>
</main>

<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>
