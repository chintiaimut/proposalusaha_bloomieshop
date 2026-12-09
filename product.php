<?php
require 'config.php';
require 'functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ? AND p.is_active = 1
");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    http_response_code(404);
    $page_title = 'Produk tidak ditemukan';
    require 'header.php';
    echo '<div class="card"><h1>Produk tidak ditemukan</h1><a class="btn" href="index.php">Kembali</a></div>';
    require 'footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $quantity;
    header('Location: cart.php');
    exit;
}

$page_title = $product['name'];
require 'header.php';
?>
<div class="grid">
    <div class="card product-detail-image">
        <img src="uploads/<?= e($product['image'] ?: 'product-placeholder.svg') ?>" alt="<?= e($product['name']) ?>">
    </div>
    <div class="card">
        <h1><?= e($product['name']) ?></h1>
        <p><?= e($product['category_name']) ?></p>
        <p><?= nl2br(e($product['description'])) ?></p>
        <p class="price"><?= rupiah($product['price']) ?></p>
        <p>Stok: <?= (int) $product['stock'] ?></p>
        <?php if ((int) $product['stock'] > 0): ?>
        <form method="post" class="form-grid">
            <label>Jumlah
                <input type="number" name="quantity" min="1" max="<?= (int) $product['stock'] ?>" value="1" required>
            </label>
            <button class="btn" type="submit">Tambah ke Keranjang</button>
        </form>
        <?php else: ?>
        <p><strong>Stok habis</strong></p>
        <?php endif; ?>
    </div>
</div>
<?php require 'footer.php'; ?>
