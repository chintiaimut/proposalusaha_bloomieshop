<?php
if (!isset($page_title)) {
    $page_title = 'TigaKarya Shop';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">TigaKarya <span>Shop</span></a>
    <nav>
        <a href="index.php#produk">Produk</a>
        <a href="cart.php">Keranjang (<?= (int) cart_count() ?>)</a>
        <?php if (is_admin()): ?>
            <a href="admin.php">Admin</a>
        <?php else: ?>
            <a href="admin_login.php">Login Admin</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
