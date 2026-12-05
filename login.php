<?php
session_start();
require_once __DIR__ . '/db.php';

$error = '';
$email = '';
$success = isset($_GET['registered']) ? 'Account created. Please log in.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];

            // Admins go to the admin dashboard; students have no dashboard yet
            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: student_dashboard.php');
            }
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - Library Book Log</title>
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
        <a href="#">Home</a>
        <a href="#">My Books</a>
        <a href="#">Reading Log</a>
        <a href="#">About</a>
        <a href="login.php" class="btn-outline active">Log In</a>
        <a href="signup.php" class="btn-gold">Sign Up</a>
    </nav>
</header>

<main class="stage login">
    <div class="card">
        <svg viewBox="0 0 64 40" width="70" height="44" fill="none" stroke="#c9a24a" stroke-width="2.5" stroke-linejoin="round">
            <path d="M32 8 C22 2 12 2 4 6 V36 C12 32 22 32 32 38 C42 32 52 32 60 36 V6 C52 2 42 2 32 8 Z"/>
            <line x1="32" y1="8" x2="32" y2="38"/>
        </svg>
        <h1>Library Book Log</h1>
        <p class="tagline italic">Track what you read, discover new books,<br>and build your reading history.</p>
        <div class="divider"></div>

        <h2>Log In to Your Account</h2>

        <?php if ($success): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="field">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <svg class="icon" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 6l9 7 9-7"/></svg>
                    <input id="email" type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="Enter your email" required>
                </div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <svg class="icon" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="1"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    <input id="password" type="password" name="password" placeholder="Enter your password" required>
                    <button type="button" class="eye-btn" onclick="togglePw('password', this)" aria-label="Show password">
                        <svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <div class="row">
                <label class="remember"><input type="checkbox" name="remember"> Remember me</label>
                <a href="forgot.php">Forgot your password?</a>
            </div>

            <button type="submit" class="btn-primary navy">Log In</button>
        </form>

        <p class="footer-text">New to Library Book Log? <a href="signup.php">Sign Up for an Account</a></p>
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
