<?php
require_once __DIR__ . '/admin_bootstrap.php';

$active = 'books';
$id     = (int)($_GET['id'] ?? 0);
$error  = '';
$book   = ['title' => '', 'author' => '', 'category' => '', 'isbn' => ''];

// Load existing book when editing
if ($id) {
    $stmt = $pdo->prepare('SELECT title, author, category, isbn FROM books WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        header('Location: admin.php');
        exit;
    }
    $book = array_map(fn($v) => $v ?? '', $found);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $book = [
        'title'    => trim($_POST['title'] ?? ''),
        'author'   => trim($_POST['author'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'isbn'     => trim($_POST['isbn'] ?? ''),
    ];

    if ($book['title'] === '' || $book['author'] === '') {
        $error = 'Title and author are required.';
    } else {
        $category = $book['category'] !== '' ? $book['category'] : null;
        $isbn     = $book['isbn'] !== '' ? $book['isbn'] : null;

        if ($id) {
            $pdo->prepare('UPDATE books SET title = ?, author = ?, category = ?, isbn = ? WHERE id = ?')
                ->execute([$book['title'], $book['author'], $category, $isbn, $id]);
            header('Location: admin.php?msg=updated');
        } else {
            $pdo->prepare('INSERT INTO books (title, author, category, isbn) VALUES (?, ?, ?, ?)')
                ->execute([$book['title'], $book['author'], $category, $isbn]);
            header('Location: admin.php?msg=added');
        }
        exit;
    }
}

$categories = ['Science Fiction', 'Classics', 'Fantasy', 'Mythology', 'Historical Fiction', 'Mystery', 'Biography', 'Non-fiction'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'Edit Book' : 'Add Book' ?> - Library Book Log</title>
    <link rel="stylesheet" href="assets/admin.css">
    <link rel="stylesheet" href="assets/pages.css">
</head>
<body>

<?php require __DIR__ . '/admin_nav.php'; ?>

<main class="wrap">
    <h1 class="page-title"><?= $id ? 'Edit Book' : 'Add a Book' ?>
        <small>Books are shared across the library. Students borrow them from here.</small>
    </h1>

    <?php if ($error): ?>
        <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="form-card">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="full">
                <label for="title">Book Title</label>
                <input id="title" type="text" name="title" value="<?= e($book['title']) ?>" required>
            </div>

            <div>
                <label for="author">Author</label>
                <input id="author" type="text" name="author" value="<?= e($book['author']) ?>" required>
            </div>

            <div>
                <label for="category">Category</label>
                <input id="category" type="text" name="category" list="category-list" value="<?= e($book['category']) ?>" placeholder="e.g. Fantasy">
                <datalist id="category-list">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c) ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>

            <div class="full">
                <label for="isbn">ISBN <span class="hint">(optional)</span></label>
                <input id="isbn" type="text" name="isbn" value="<?= e($book['isbn']) ?>" maxlength="20">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save"><?= $id ? 'Save Changes' : 'Add Book' ?></button>
            <a href="admin.php" class="btn-cancel">Cancel</a>
        </div>
    </form>
</main>

</body>
</html>
