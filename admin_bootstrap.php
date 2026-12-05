<?php
session_start();
require_once __DIR__ . '/db.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Must be logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Must be an admin (checked against the database on every page load)
$stmt = $pdo->prepare('SELECT id, full_name, role FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$me = $stmt->fetch();

if (!$me || $me['role'] !== 'admin') {
    http_response_code(403);
    die('Access denied. Admins only. <a href="login.php">Back to login</a>');
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

function check_csrf() {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(400);
        die('Invalid request. Please go back and try again.');
    }
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function valid_date($value) {
    $d = DateTime::createFromFormat('Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value;
}

function cover_color($id) {
    $colors = ['#7b3f2a', '#2e4a3d', '#1f3b5c', '#8a6a2b', '#5a2e4f', '#3d4f2a', '#2b4c6f'];
    return $colors[$id % count($colors)];
}

// $book needs: open_count, due_date
function availability(array $book, string $today): array {
    if ((int)$book['open_count'] === 0) {
        return ['Available', 'available'];
    }
    if ($book['due_date'] !== null && $book['due_date'] < $today) {
        return ['Overdue', 'overdue'];
    }
    return ['Borrowed', 'borrowed'];
}

function flash_html($msg) {
    $messages = [
        'added'       => 'Book added.',
        'updated'     => 'Book updated.',
        'deleted'     => 'Book deleted.',
        'borrowed'    => 'Borrow recorded.',
        'returned'    => 'Return recorded.',
        'in_use'      => 'That book is currently borrowed and cannot be deleted.',
        'unavailable' => 'That book is already borrowed.',
    ];
    if (!isset($messages[$msg])) {
        return '';
    }
    $class = in_array($msg, ['in_use', 'unavailable'], true) ? 'flash error' : 'flash';
    return '<div class="' . $class . '">' . e($messages[$msg]) . '</div>';
}
