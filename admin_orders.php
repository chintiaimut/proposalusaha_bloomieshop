<?php
require 'config.php';
require 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $allowed = ['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
    if ($id && in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->execute([$status, $id]);
    }
    header('Location: admin_orders.php');
    exit;
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
$page_title = 'Kelola Pesanan';
require 'header.php';
?>
<h1>Kelola Pesanan</h1>
<table class="table">
    <tr><th>ID</th><th>Pelanggan</th><th>Telepon</th><th>Alamat</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($orders as $order): ?>
    <tr>
        <td><?= (int) $order['id'] ?></td><td><?= e($order['customer_name']) ?></td><td><?= e($order['phone']) ?></td>
        <td><?= e($order['address']) ?></td><td><?= rupiah($order['total']) ?></td>
        <td><?= e($order['status']) ?></td>
        <td>
            <form method="post" style="display:flex;gap:6px">
                <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                <select name="status">
                    <?php foreach (['Diproses','Dikirim','Selesai','Dibatalkan'] as $status): ?>
                    <option <?= $order['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn" type="submit">Simpan</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require 'footer.php'; ?>
