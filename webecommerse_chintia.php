<?php
require 'config.php';
require 'functions.php';

$page_title = 'TigaKarya Shop';

$products = $pdo->query("
    SELECT p.*, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.is_active = 1
    ORDER BY p.id DESC
")->fetchAll();

require 'header.php';
?>

<section class="hero">
    <h1>Selamat Datang di TigaKarya Shop</h1>
    <p>
        Toko online mesin pemotong rumput,
        hiasan dinding dari besi, dan sablon kaos.
    </p>
    <a href="#produk" class="btn">Lihat Produk</a>
</section>

<h2 id="produk">Produk Kami</h2>

<div class="grid">
<?php foreach ($products as $p): ?>

    <div class="product">

        <img class="product-image" src="uploads/<?= e($p['image'] ?: 'product-placeholder.svg') ?>" alt="<?= e($p['name']) ?>" loading="lazy">

        <h3><?= e($p['name']) ?></h3>

        <p><?= e($p['category_name']) ?></p>

        <p class="price">
            <?= rupiah($p['price']) ?>
        </p>

        <a href="product.php?id=<?= $p['id'] ?>"
           class="btn">
           Detail Produk
        </a>

    </div>

<?php endforeach; ?>
</div>

<?php require 'footer.php'; ?>