<?php
require_once __DIR__ . '/admin_bootstrap.php';

$active = 'borrow';
$today  = date('Y-m-d');
$error  = '';

$form = [
    'book_id'     => '',
    'user_id'     => '',
    'borrowed_on' => $today,
    'due_date'    => date('Y-m-d', strtotime('+14 days')),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $form['book_id']     = (int)($_POST['book_id'] ?? 0);
    $form['user_id']     = (int)($_POST['user_id'] ?? 0);
    $form['borrowed_on'] = $_POST['borrowed_on'] ?? '';
    $form['due_date']    = $_POST['due_date'] ?? '';

    if (!$form['book_id'] || !$form['user_id']) {
        $error = 'Please choose a book and a student.';
    } elseif (!valid_date($form['borrowed_on']) || !valid_date($form['due_date'])) {
        $error = 'Please enter valid dates.';
    } elseif ($form['due_date'] < $form['borrowed_on']) {
        $error = 'The due date cannot be before the borrow date.';
    } else {
        // Re-check availability on the server, in case someone borrowed it meanwhile
        $check = $pdo->prepare('SELECT COUNT(*) FROM borrowings WHERE book_id = ? AND returned_on IS NULL');
        $check->execute([$form['book_id']]);

        if ((int)$check->fetchColumn() > 0) {
            header('Location: borrow.php?msg=unavailable');
            exit;
        }

        $pdo->prepare('INSERT INTO borrowings (book_id, user_id, borrowed_on, due_date) VALUES (?, ?, ?, ?)')
            ->execute([$form['book_id'], $form['user_id'], $form['borrowed_on'], $form['due_date']]);

        header('Location: admin.php?msg=borrowed');
        exit;
    }
}

// Only books that are not currently borrowed
$books = $pdo->query(
    'SELECT b.id, b.title, b.author
     FROM books b
     WHERE NOT EXISTS (
         SELECT 1 FROM borrowings br WHERE br.book_id = b.id AND br.returned_on IS NULL
     )
     ORDER BY b.title'
)->fetchAll();

$students = $pdo->query("SELECT id, full_name, email FROM users WHERE role = 'user' ORDER BY full_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Borrow - Library Book Log</title>
    <link rel="stylesheet" href="assets/admin.css">
    <link rel="stylesheet" href="assets/pages.css">
</head>
<body>

<?php require __DIR__ . '/admin_nav.php'; ?>

<main class="wrap">
    <h1 class="page-title">Record Borrow
        <small>Choose an available book and the student borrowing it.</small>
    </h1>

    <?= flash_html($_GET['msg'] ?? '') ?>
    <?php if ($error): ?>
        <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="form-card">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="full">
                <label for="book_id">Book</label>
                <select id="book_id" name="book_id" required>
                    <option value="">Select a book</option>
                    <?php foreach ($books as $b): ?>
                        <option value="<?= (int)$b['id'] ?>" <?= $form['book_id'] === (int)$b['id'] ? 'selected' : '' ?>>
                            <?= e($b['title']) ?> &mdash; <?= e($b['author']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$books): ?>
                    <div class="hint">All books are currently borrowed, or there are no books yet.</div>
                <?php endif; ?>
            </div>

            <div class="full">
                <label for="user_id">Student</label>
                <select id="user_id" name="user_id" required>
                    <option value="">Select a student</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?= (int)$s['id'] ?>" <?= $form['user_id'] === (int)$s['id'] ? 'selected' : '' ?>>
                            <?= e($s['full_name']) ?> (<?= e($s['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="borrowed_on">Borrow Date</label>
                <input id="borrowed_on" type="date" name="borrowed_on" value="<?= e($form['borrowed_on']) ?>" required>
            </div>

            <div>
                <label for="due_date">Due Date</label>
                <input id="due_date" type="date" name="due_date" value="<?= e($form['due_date']) ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">Record Borrow</button>
            <a href="admin.php" class="btn-cancel">Cancel</a>
        </div>
    </form>
</main>

</body>
</html>

