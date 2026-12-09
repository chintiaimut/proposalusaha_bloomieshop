<?php
require 'config.php';
require 'functions.php';
$orderId = (int) ($_SESSION['order_id'] ?? 0);
unset($_SESSION['order_id']);
$page_title = 'Pesanan Berhasil';
require 'header.php';
?>
<div class="card">
    <h1>Pesanan Berhasil</h1>
    <?php if ($orderId): ?><p>Nomor pesanan Anda: <strong><?= $orderId ?></strong></p><?php endif; ?>
    <p>Terima kasih, pesanan Anda sedang diproses.</p>
    <a class="btn" href="index.php">Kembali ke Beranda</a>
</div>
<?php require 'footer.php'; ?>
