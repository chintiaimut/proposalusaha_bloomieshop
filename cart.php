<?php
require 'config.php';
require 'functions.php';

$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'remove') {
        unset($cart[$id]);
    } elseif ($action === 'update' && isset($cart[$id])) {
        $qty = max(0, (int) ($_POST['quantity'] ?? 0));
        if ($qty > 0) {
            $cart[$id] = $qty;
        } else {
            unset($cart[$id]);
        }
    } elseif ($action === 'clear') {
        $cart = [];
    }
    $_SESSION['cart'] = $cart;
    header('Location: cart.php');
    exit;
}

$items = [];
$total = 0;
if ($cart) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_active = 1");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $product) {
        $quantity = min((int) $cart[$product['id']], (int) $product['stock']);
        if ($quantity > 0) {
            $items[] = ['product' => $product, 'quantity' => $quantity];
            $total += $product['price'] * $quantity;
        }
    }
}

$page_title = 'Keranjang';
require 'header.php';
?>
<h1>Keranjang Belanja</h1>
<?php if (!$items): ?>
    <div class="card"><p>Keranjang masih kosong.</p><a class="btn" href="index.php">Belanja Sekarang</a></div>
<?php else: ?>
    <table class="table">
        <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): $p = $item['product']; ?>
            <tr>
                <td><?= e($p['name']) ?></td>
                <td><?= rupiah($p['price']) ?></td>
                <td>
                    <form method="post" style="display:flex;gap:6px">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <input type="number" name="quantity" min="0" max="<?= (int) $p['stock'] ?>" value="<?= (int) $item['quantity'] ?>" style="max-width:90px">
                        <button class="btn" type="submit">Simpan</button>
                    </form>
                </td>
                <td><?= rupiah($p['price'] * $item['quantity']) ?></td>
                <td>
                    <form method="post"><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><button class="btn btn-danger" type="submit">Hapus</button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p class="price">Total: <?= rupiah($total) ?></p>
    <form method="post" style="display:inline"><input type="hidden" name="action" value="clear"><button class="btn btn-secondary" type="submit">Kosongkan</button></form>
    <a class="btn" href="checkout.php">Checkout</a>
<?php endif; ?>
<?php require 'footer.php'; ?>
