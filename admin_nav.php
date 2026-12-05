<?php
// Expects $me and $active (dashboard, books, borrow, return)
$navItems = [
    'dashboard' => ['admin.php', 'Dashboard'],
    'books'     => ['book_list.php', 'Books'],
    'borrow'    => ['borrow.php', 'Borrowing Records'],
    'return'    => ['return.php', 'Return Records'],
];
?>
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
        <?php foreach ($navItems as $key => [$href, $label]): ?>
            <a href="<?= $href ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="top-right">
        <div class="avatar" title="<?= e($me['full_name']) ?>"><?= e(strtoupper(substr($me['full_name'], 0, 1))) ?></div>
        <a href="logout.php" class="logout">Log out</a>
    </div>
</header>
