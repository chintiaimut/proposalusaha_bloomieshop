<?php
require 'config.php';
require 'functions.php';

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: cart.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || $phone === '' || $address === '') {
        $error = 'Nama, telepon, dan alamat wajib diisi.';
    } else {
        $ids = array_keys($cart);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_active = 1");
        $stmt->execute($ids);

        $details = [];
        $total = 0;
        foreach ($stmt->fetchAll() as $product) {
            $quantity = min((int) ($cart[$product['id']] ?? 0), (int) $product['stock']);
            if ($quantity > 0) {
                $details[] = [$product, $quantity];
                $total += $product['price'] * $quantity;
            }
        }

        if (!$details) {
            $error = 'Keranjang tidak berisi produk yang tersedia.';
        } else {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO orders (customer_name, phone, address, total, status, created_at) VALUES (?, ?, ?, ?, 'Diproses', NOW())");
                $stmt->execute([$name, $phone, $address, $total]);
                $orderId = (int) $pdo->lastInsertId();
                $detailStmt = $pdo->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
                foreach ($details as [$product, $quantity]) {
                    $detailStmt->execute([$orderId, $product['id'], $quantity, $product['price']]);
                    $stockStmt->execute([$quantity, $product['id'], $quantity]);
                }
                $pdo->commit();
                unset($_SESSION['cart']);
                $_SESSION['order_id'] = $orderId;
                header('Location: order_success.php');
                exit;
            } catch (Throwable $e) {
                $pdo->rollBack();
                $error = 'Pesanan gagal diproses.';
            }
        }
    }
}

$page_title = 'Checkout';
require 'header.php';
?>
<h1>Checkout</h1>
<?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="form-grid card">
    <label>Nama Lengkap<input type="text" name="customer_name" value="<?= e($_POST['customer_name'] ?? '') ?>" required></label>
    <label>No. Telepon<input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" required></label>
    <label>Alamat<textarea name="address" required><?= e($_POST['address'] ?? '') ?></textarea></label>
    <button class="btn" type="submit">Buat Pesanan</button>
</form>
<?php require 'footer.php'; ?>
