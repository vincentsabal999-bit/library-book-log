<?php
require_once __DIR__ . '/admin_bootstrap.php';

$active = 'return';
$today  = date('Y-m-d');

// Mark a borrowing as returned today (POST only)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $borrowingId = (int)($_POST['borrowing_id'] ?? 0);

    $pdo->prepare('UPDATE borrowings SET returned_on = CURDATE() WHERE id = ? AND returned_on IS NULL')
        ->execute([$borrowingId]);

    header('Location: return.php?msg=returned');
    exit;
}

$msg = $_GET['msg'] ?? '';

// Books currently out, earliest due first
$open = $pdo->query(
    'SELECT br.id, br.borrowed_on, br.due_date, b.title, u.full_name
     FROM borrowings br
     JOIN books b ON b.id = br.book_id
     JOIN users u ON u.id = br.user_id
     WHERE br.returned_on IS NULL
     ORDER BY br.due_date ASC'
)->fetchAll();

// Returned books, most recent first
$returned = $pdo->query(
    'SELECT br.borrowed_on, br.returned_on, b.title, u.full_name
     FROM borrowings br
     JOIN books b ON b.id = br.book_id
     JOIN users u ON u.id = br.user_id
     WHERE br.returned_on IS NOT NULL
     ORDER BY br.returned_on DESC, br.id DESC
     LIMIT 50'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Records - Library Book Log</title>
    <link rel="stylesheet" href="assets/admin.css">
    <link rel="stylesheet" href="assets/pages.css">
</head>
<body>

<?php require __DIR__ . '/admin_nav.php'; ?>

<main class="wrap">
    <h1 class="page-title">Return Records
        <small>Books currently out on loan, and books already returned.</small>
    </h1>

    <?= flash_html($msg) ?>

    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">Currently Borrowed</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Book Title</th>
                    <th>Student</th>
                    <th>Borrowed On</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$open): ?>
                <tr><td colspan="7" class="empty">No books are currently borrowed.</td></tr>
            <?php endif; ?>

            <?php foreach ($open as $i => $row):
                $overdue = $row['due_date'] < $today;
            ?>
                <tr>
                    <td class="num"><?= $i + 1 ?></td>
                    <td><strong><?= e($row['title']) ?></strong></td>
                    <td><?= e($row['full_name']) ?></td>
                    <td><?= e(date('M j, Y', strtotime($row['borrowed_on']))) ?></td>
                    <td><?= e(date('M j, Y', strtotime($row['due_date']))) ?></td>
                    <td>
                        <?php if ($overdue): ?>
                            <span class="badge overdue">Overdue</span>
                        <?php else: ?>
                            <span class="badge borrowed">Borrowed</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" style="margin:0;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="borrowing_id" value="<?= (int)$row['id'] ?>">
                            <button type="submit" class="btn-small btn-return">Return</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="panel" style="margin-top:20px;">
        <div class="panel-head">
            <h2 class="panel-title">Returned Books</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Book Title</th>
                    <th>Student</th>
                    <th>Borrowed On</th>
                    <th>Returned On</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$returned): ?>
                <tr><td colspan="6" class="empty">No returns recorded yet.</td></tr>
            <?php endif; ?>

            <?php foreach ($returned as $i => $row): ?>
                <tr>
                    <td class="num"><?= $i + 1 ?></td>
                    <td><strong><?= e($row['title']) ?></strong></td>
                    <td><?= e($row['full_name']) ?></td>
                    <td><?= e(date('M j, Y', strtotime($row['borrowed_on']))) ?></td>
                    <td><?= e(date('M j, Y', strtotime($row['returned_on']))) ?></td>
                    <td><span class="badge available">Returned</span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>

</body>
</html>
