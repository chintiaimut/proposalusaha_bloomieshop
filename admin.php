<?php
require 'config.php';
require 'functions.php';
require_admin();

$productCount = (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$orderCount = (int) $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 10")->fetchAll();
$page_title = 'Dashboard Admin';
require 'header.php';
?>
<h1>Dashboard Admin</h1>
<nav>
    <a class="btn" href="admin_products.php">Kelola Produk</a>
    <a class="btn" href="admin_orders.php">Kelola Pesanan</a>
    <a class="btn btn-secondary" href="admin_logout.php">Logout</a>
</nav>
<div class="grid" style="margin-top:20px">
    <div class="card"><h2><?= $productCount ?></h2><p>Produk</p></div>
    <div class="card"><h2><?= $orderCount ?></h2><p>Pesanan</p></div>
</div>
<h2>Pesanan Terbaru</h2>
<table class="table">
    <tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Tanggal</th></tr>
    <?php foreach ($orders as $order): ?>
    <tr>
        <td><?= (int) $order['id'] ?></td><td><?= e($order['customer_name']) ?></td>
        <td><?= rupiah($order['total']) ?></td><td><?= e($order['status']) ?></td><td><?= e($order['created_at']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require 'footer.php'; ?>
