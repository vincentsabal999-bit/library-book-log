<?php
require_once __DIR__ . '/admin_bootstrap.php';

$active  = 'dashboard';
$today   = date('Y-m-d');
$perPage = 10;

// Delete a book (POST only, CSRF checked, blocked while borrowed)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    check_csrf();
    $delId = (int)$_POST['delete_id'];

    $open = $pdo->prepare('SELECT COUNT(*) FROM borrowings WHERE book_id = ? AND returned_on IS NULL');
    $open->execute([$delId]);

    if ((int)$open->fetchColumn() > 0) {
        header('Location: admin.php?msg=in_use');
        exit;
    }

    $pdo->prepare('DELETE FROM books WHERE id = ?')->execute([$delId]);
    header('Location: admin.php?msg=deleted');
    exit;
}

$msg = $_GET['msg'] ?? '';

// Stat cards
$totalBooks    = (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$borrowedBooks = (int)$pdo->query('SELECT COUNT(*) FROM borrowings WHERE returned_on IS NULL')->fetchColumn();
$returnedBooks = (int)$pdo->query('SELECT COUNT(*) FROM borrowings WHERE returned_on IS NOT NULL')->fetchColumn();
$totalStudents = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

// Search and pagination
$q      = trim($_GET['q'] ?? '');
$where  = '';
$params = [];
if ($q !== '') {
    $where  = 'WHERE b.title LIKE ? OR b.author LIKE ?';
    $params = ["%$q%", "%$q%"];
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM books b $where");
$countStmt->execute($params);
$matchCount = (int)$countStmt->fetchColumn();

$totalPages = max(1, (int)ceil($matchCount / $perPage));
$page       = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
$offset     = ($page - 1) * $perPage;

$bookStmt = $pdo->prepare(
    "SELECT b.id, b.title, b.author, b.category,
        (SELECT COUNT(*) FROM borrowings br WHERE br.book_id = b.id AND br.returned_on IS NULL) AS open_count,
        (SELECT MIN(br.due_date) FROM borrowings br WHERE br.book_id = b.id AND br.returned_on IS NULL) AS due_date
     FROM books b $where
     ORDER BY b.id ASC
     LIMIT $perPage OFFSET $offset"
);
$bookStmt->execute($params);
$books = $bookStmt->fetchAll();

$shownFrom = $matchCount ? $offset + 1 : 0;
$shownTo   = min($offset + $perPage, $matchCount);

// Recent borrowing records
$recent = $pdo->query(
    'SELECT br.borrowed_on, b.title, u.full_name
     FROM borrowings br
     JOIN books b ON b.id = br.book_id
     JOIN users u ON u.id = br.user_id
     ORDER BY br.id DESC
     LIMIT 4'
)->fetchAll();

$firstName = explode(' ', trim($me['full_name']))[0];

function page_url($p, $q) {
    $params = ['page' => $p];
    if ($q !== '') {
        $params['q'] = $q;
    }
    return 'admin.php?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Library Book Log</title>
    <link rel="stylesheet" href="assets/admin.css">
    <link rel="stylesheet" href="assets/pages.css">
</head>
<body>

<?php require __DIR__ . '/admin_nav.php'; ?>

<section class="hero" style="background-image: url('assets/signup_bg.png');">
    <div class="hero-inner">
        <p class="eyebrow">LIBRARY BOOK LOG</p>
        <h1>Welcome back, <?= e($firstName) ?></h1>
        <p>Manage books, borrowing and return records,<br>and student accounts for your library.</p>
    </div>
</section>

<main class="wrap">

    <?= flash_html($msg) ?>

    <!-- Stat cards -->
    <div class="stats">
        <div class="stat">
            <svg viewBox="0 0 24 24"><path d="M2 5h7a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H2z"/><path d="M22 5h-7a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h8z"/></svg>
            <div>
                <div class="stat-label">Total Books</div>
                <div class="stat-value"><?= $totalBooks ?></div>
                <div class="stat-sub">Books in Library</div>
            </div>
        </div>
        <div class="stat">
            <svg viewBox="0 0 24 24"><rect x="4" y="14" width="16" height="6" rx="1"/><rect x="6" y="9" width="14" height="5" rx="1"/><rect x="8" y="4" width="12" height="5" rx="1"/></svg>
            <div>
                <div class="stat-label">Borrowed Books</div>
                <div class="stat-value"><?= $borrowedBooks ?></div>
                <div class="stat-sub">Currently Borrowed</div>
            </div>
        </div>
        <div class="stat">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-6"/></svg>
            <div>
                <div class="stat-label">Returned Books</div>
                <div class="stat-value"><?= $returnedBooks ?></div>
                <div class="stat-sub">Total Returned</div>
            </div>
        </div>
        <div class="stat">
            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.3-5.5 6.5-5.5s5.7 2 6.5 5.5"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.5c2.6 0 4.5 1.6 5 4.5"/></svg>
            <div>
                <div class="stat-label">Total Students</div>
                <div class="stat-value"><?= $totalStudents ?></div>
                <div class="stat-sub">Registered Students</div>
            </div>
        </div>
    </div>

    <div class="grid">

        <!-- Books management -->
        <section class="panel">
            <div class="panel-head">
                <h2 class="panel-title">
                    <svg viewBox="0 0 24 24"><path d="M2 5h7a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H2z"/><path d="M22 5h-7a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h8z"/></svg>
                    Books Management
                </h2>
                <form method="GET" class="search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6b6457" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search books by title or author...">
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Availability</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$books): ?>
                    <tr><td colspan="6" class="empty">No books found.</td></tr>
                <?php endif; ?>

                <?php foreach ($books as $i => $book):
                    [$label, $class] = availability($book, $today);
                    $num     = $offset + $i + 1;
                    $initial = strtoupper(substr($book['title'], 0, 1));
                ?>
                    <tr>
                        <td class="num"><?= $num ?></td>
                        <td>
                            <div class="title-cell">
                                <div class="cover" style="background: <?= cover_color($book['id']) ?>"><?= e($initial) ?></div>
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
                        <td>
                            <div class="actions">
                                <a href="book_form.php?id=<?= (int)$book['id'] ?>" class="btn-small btn-edit">Edit</a>
                                <form method="POST" onsubmit="return confirm('Delete this book?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="delete_id" value="<?= (int)$book['id'] ?>">
                                    <button type="submit" class="btn-small btn-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="panel-foot">
                <p class="stat-sub" style="margin:0;">
                    Showing <?= $shownFrom ?>&ndash;<?= $shownTo ?> of <?= $matchCount ?> books
                </p>

                <?php if ($totalPages > 1): ?>
                <nav class="pager">
                    <?php if ($page > 1): ?>
                        <a href="<?= e(page_url($page - 1, $q)) ?>">&lsaquo;</a>
                    <?php else: ?>
                        <span class="disabled">&lsaquo;</span>
                    <?php endif; ?>

                    <?php
                    $last = 0;
                    for ($p = 1; $p <= $totalPages; $p++) {
                        if ($p === 1 || $p === $totalPages || abs($p - $page) <= 1) {
                            if ($p - $last > 1) {
                                echo '<span class="gap">&hellip;</span>';
                            }
                            $cls = $p === $page ? 'current' : '';
                            echo '<a class="' . $cls . '" href="' . e(page_url($p, $q)) . '">' . $p . '</a>';
                            $last = $p;
                        }
                    }
                    ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="<?= e(page_url($page + 1, $q)) ?>">&rsaquo;</a>
                    <?php else: ?>
                        <span class="disabled">&rsaquo;</span>
                    <?php endif; ?>
                </nav>
                <?php endif; ?>
            </div>
        </section>

        <!-- Right column -->
        <div>
            <section class="panel">
                <h2 class="panel-title">
                    <svg viewBox="0 0 24 24"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></svg>
                    Quick Actions
                </h2>
                <div class="quick-actions">
                    <a href="book_form.php" class="qa-btn">
                        <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                        Add Book
                    </a>
                    <a href="borrow.php" class="qa-btn">
                        <svg viewBox="0 0 24 24"><path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/></svg>
                        Record Borrow
                    </a>
                    <a href="return.php" class="qa-btn">
                        <svg viewBox="0 0 24 24"><path d="M9 14L4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/></svg>
                        Record Return
                    </a>
                </div>
            </section>

            <section class="panel recent-panel">
                <div class="panel-head">
                    <h2 class="panel-title">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        Recent Borrowing
                    </h2>
                    <a href="return.php" class="view-all">View All &rarr;</a>
                </div>

                <table class="recent">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Book Title</th>
                            <th>Borrowed On</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$recent): ?>
                        <tr><td colspan="3" class="empty">No borrowing records yet.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($recent as $r): ?>
                        <tr>
                            <td class="student"><?= e($r['full_name']) ?></td>
                            <td class="book"><?= e($r['title']) ?></td>
                            <td><?= e(date('M j', strtotime($r['borrowed_on']))) ?></td>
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
