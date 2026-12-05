<?php
require_once __DIR__ . '/admin_bootstrap.php';

$active  = 'books';
$today   = date('Y-m-d');
$perPage = 10;

// Delete a book (POST only, CSRF checked, blocked while borrowed)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    check_csrf();
    $delId = (int)$_POST['delete_id'];

    $open = $pdo->prepare('SELECT COUNT(*) FROM borrowings WHERE book_id = ? AND returned_on IS NULL');
    $open->execute([$delId]);

    if ((int)$open->fetchColumn() > 0) {
        header('Location: book_list.php?msg=in_use');
        exit;
    }

    $pdo->prepare('DELETE FROM books WHERE id = ?')->execute([$delId]);
    header('Location: book_list.php?msg=deleted');
    exit;
}

$msg = $_GET['msg'] ?? '';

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

$stmt = $pdo->prepare(
    "SELECT b.id, b.title, b.author, b.category,
        (SELECT COUNT(*) FROM borrowings br WHERE br.book_id = b.id AND br.returned_on IS NULL) AS open_count,
        (SELECT MIN(br.due_date) FROM borrowings br WHERE br.book_id = b.id AND br.returned_on IS NULL) AS due_date
     FROM books b $where
     ORDER BY b.id ASC
     LIMIT $perPage OFFSET $offset"
);
$stmt->execute($params);
$books = $stmt->fetchAll();

$shownFrom = $matchCount ? $offset + 1 : 0;
$shownTo   = min($offset + $perPage, $matchCount);

function list_url($p, $q) {
    $params = ['page' => $p];
    if ($q !== '') {
        $params['q'] = $q;
    }
    return 'book_list.php?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books - Library Book Log</title>
    <link rel="stylesheet" href="assets/admin.css">
    <link rel="stylesheet" href="assets/pages.css">
</head>
<body>

<?php require __DIR__ . '/admin_nav.php'; ?>

<main class="wrap">
    <h1 class="page-title">Books
        <small>All books in the library catalog.</small>
    </h1>

    <?= flash_html($msg) ?>

    <section class="panel">
        <div class="panel-head">
            <a href="book_form.php" class="btn-save" style="text-decoration:none;">+ Add Book</a>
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
                    <a href="<?= e(list_url($page - 1, $q)) ?>">&lsaquo;</a>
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
                        echo '<a class="' . $cls . '" href="' . e(list_url($p, $q)) . '">' . $p . '</a>';
                        $last = $p;
                    }
                }
                ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= e(list_url($page + 1, $q)) ?>">&rsaquo;</a>
                <?php else: ?>
                    <span class="disabled">&rsaquo;</span>
                <?php endif; ?>
            </nav>
            <?php endif; ?>
        </div>
    </section>
</main>

</body>
</html>
