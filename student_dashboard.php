<?php
session_start();
require_once __DIR__ . '/db.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function sd_color($id) {
    $colors = ['#7b3f2a', '#2e4a3d', '#1f3b5c', '#8a6a2b', '#5a2e4f', '#3d4f2a', '#2b4c6f'];
    return $colors[$id % count($colors)];
}

// Must be logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, full_name, role FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$me = $stmt->fetch();

if (!$me) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Admins belong on the admin dashboard
if ($me['role'] === 'admin') {
    header('Location: admin.php');
    exit;
}

$uid   = (int)$me['id'];
$today = date('Y-m-d');
$q     = trim($_GET['q'] ?? '');

// Stat cards (this student only, plus library-wide availability)
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM borrowings WHERE user_id = ? AND returned_on IS NULL');
$countStmt->execute([$uid]);
$myBorrowed = (int)$countStmt->fetchColumn();

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM borrowings WHERE user_id = ? AND returned_on IS NULL AND due_date < CURDATE()');
$countStmt->execute([$uid]);
$myOverdue = (int)$countStmt->fetchColumn();

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM borrowings WHERE user_id = ? AND returned_on IS NOT NULL');
$countStmt->execute([$uid]);
$myReturned = (int)$countStmt->fetchColumn();

$availableBooks = (int)$pdo->query(
    'SELECT COUNT(*) FROM books b
     WHERE NOT EXISTS (SELECT 1 FROM borrowings br WHERE br.book_id = b.id AND br.returned_on IS NULL)'
)->fetchColumn();

// This student's current borrowings
$curStmt = $pdo->prepare(
    'SELECT br.borrowed_on, br.due_date, b.title, b.author
     FROM borrowings br
     JOIN books b ON b.id = br.book_id
     WHERE br.user_id = ? AND br.returned_on IS NULL
     ORDER BY br.due_date ASC'
);
$curStmt->execute([$uid]);
$current = $curStmt->fetchAll();

// This student's returned history
$histStmt = $pdo->prepare(
    'SELECT br.borrowed_on, br.returned_on, b.title, b.author
     FROM borrowings br
     JOIN books b ON b.id = br.book_id
     WHERE br.user_id = ? AND br.returned_on IS NOT NULL
     ORDER BY br.returned_on DESC, br.id DESC
     LIMIT 10'
);
$histStmt->execute([$uid]);
$history = $histStmt->fetchAll();

// Browse catalog (read-only, with search)
$catSql    = 'SELECT b.id, b.title, b.author, b.category,
                (SELECT COUNT(*) FROM borrowings br WHERE br.book_id = b.id AND br.returned_on IS NULL) AS open_count,
                (SELECT MIN(br.due_date) FROM borrowings br WHERE br.book_id = b.id AND br.returned_on IS NULL) AS due_date
              FROM books b';
$catParams = [];
if ($q !== '') {
    $catSql   .= ' WHERE b.title LIKE ? OR b.author LIKE ?';
    $catParams = ["%$q%", "%$q%"];
}
$catSql .= ' ORDER BY b.title ASC LIMIT 20';
$catStmt = $pdo->prepare($catSql);
$catStmt->execute($catParams);
$catalog = $catStmt->fetchAll();

function sd_status(array $book, string $today): array {
    if ((int)$book['open_count'] === 0) {
        return ['Available', 'available'];
    }
    if ($book['due_date'] !== null && $book['due_date'] < $today) {
        return ['Overdue', 'overdue'];
    }
    return ['Borrowed', 'borrowed'];
}

$firstName = explode(' ', trim($me['full_name']))[0];
$initial   = strtoupper(substr($me['full_name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Library Book Log</title>
    <link rel="stylesheet" href="assets/admin.css">
    <link rel="stylesheet" href="assets/pages.css">
</head>
<body>

<header class="topbar">
    <div class="brand">
        <svg viewBox="0 0 64 40" width="40" height="26" fill="none" stroke="#c9a24a" stroke-width="3" stroke-linejoin="round">
            <path d="M32 8 C22 2 12 2 4 6 V36 C12 32 22 32 32 38 C42 32 52 32 60 36 V6 C52 2 42 2 32 8 Z"/>
            <line x1="32" y1="8" x2="32" y2="38"/>
        </svg>
        Library Book Log
        <span class="brand-divider"></span>
    </div>

    <nav class="nav">
        <a href="student_dashboard.php" class="active">Dashboard</a>
        <a href="#my-books">My Books</a>
        <a href="#browse">Browse Books</a>
    </nav>

    <div class="top-right">
        <div class="avatar" title="<?= e($me['full_name']) ?>"><?= e($initial) ?></div>
        <a href="logout.php" class="logout">Log out</a>
    </div>
</header>

<section class="hero" style="background-image: url('assets/login_bg.png');">
    <div class="hero-inner">
        <p class="eyebrow">LIBRARY BOOK LOG</p>
        <h1>Welcome back, <?= e($firstName) ?></h1>
        <p>Track the books you have borrowed and find your next read.</p>
    </div>
</section>

<main class="wrap">

    <!-- Stat cards -->
    <div class="stats">
        <div class="stat">
            <svg viewBox="0 0 24 24"><path d="M2 5h7a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H2z"/><path d="M22 5h-7a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h8z"/></svg>
            <div>
                <div class="stat-label">My Borrowed</div>
                <div class="stat-value"><?= $myBorrowed ?></div>
                <div class="stat-sub">Books you have out</div>
            </div>
        </div>
        <div class="stat">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            <div>
                <div class="stat-label">Overdue</div>
                <div class="stat-value"><?= $myOverdue ?></div>
                <div class="stat-sub">Please return these</div>
            </div>
        </div>
        <div class="stat">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-6"/></svg>
            <div>
                <div class="stat-label">Returned</div>
                <div class="stat-value"><?= $myReturned ?></div>
                <div class="stat-sub">Books you returned</div>
            </div>
        </div>
        <div class="stat">
            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.3-5.5 6.5-5.5s5.7 2 6.5 5.5"/></svg>
            <div>
                <div class="stat-label">Available</div>
                <div class="stat-value"><?= $availableBooks ?></div>
                <div class="stat-sub">Books you can borrow</div>
            </div>
        </div>
    </div>

    <div class="grid">

        <!-- Browse catalog -->
        <section class="panel" id="browse">
            <div class="panel-head">
                <h2 class="panel-title">
                    <svg viewBox="0 0 24 24"><path d="M2 5h7a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H2z"/><path d="M22 5h-7a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h8z"/></svg>
                    Browse Books
                </h2>
                <form method="GET" class="search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6b6457" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search books by title or author...">
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Availability</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$catalog): ?>
                    <tr><td colspan="4" class="empty">No books found.</td></tr>
                <?php endif; ?>

                <?php foreach ($catalog as $book):
                    [$label, $class] = sd_status($book, $today);
                    $initial = strtoupper(substr($book['title'], 0, 1));
                ?>
                    <tr>
                        <td>
                            <div class="title-cell">
                                <div class="cover" style="background: <?= sd_color($book['id']) ?>"><?= e($initial) ?></div>
                                <strong><?= e($book['title']) ?></strong>
                            </div>
                        </td>
                        <td><?= e($book['author']) ?></td>
                        <td>
                            <?php if ($book['category']): ?>
                                <span class="badge cat"><?= e($book['category']) ?></span>
                            <?php else: ?>
                                &ndash;
                            <?php endif; ?>
                        </td>
                        <td><span class="badge <?= $class ?>"><?= $label ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <p class="stat-sub" style="margin-top:12px;">Ask the library desk to borrow a book.</p>
        </section>

        <!-- My books -->
        <div>
            <section class="panel" id="my-books">
                <h2 class="panel-title">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    My Current Books
                </h2>
                <table class="recent" style="margin-top:14px;">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Due</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$current): ?>
                        <tr><td colspan="3" class="empty">You have no borrowed books.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($current as $row):
                        $overdue = $row['due_date'] < $today;
                    ?>
                        <tr>
                            <td class="book"><?= e($row['title']) ?></td>
                            <td><?= e(date('M j, Y', strtotime($row['due_date']))) ?></td>
                            <td>
                                <?php if ($overdue): ?>
                                    <span class="badge overdue">Overdue</span>
                                <?php else: ?>
                                    <span class="badge borrowed">Borrowed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <section class="panel recent-panel">
                <h2 class="panel-title">
                    <svg viewBox="0 0 24 24"><path d="M9 14L4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/></svg>
                    Reading History
                </h2>
                <table class="recent" style="margin-top:14px;">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Returned</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$history): ?>
                        <tr><td colspan="2" class="empty">No returned books yet.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td class="book"><?= e($row['title']) ?></td>
                            <td><?= e(date('M j, Y', strtotime($row['returned_on']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </div>

    </div>
</main>

</body>
</html>
