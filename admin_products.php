<?php
require 'config.php';
require 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, stock=?, is_active=? WHERE id=?");
        $stmt->execute([$categoryId, $name, $description, $price, $stock, $isActive, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, stock, image, is_active, created_at) VALUES (?, ?, ?, ?, ?, '', ?, NOW())");
        $stmt->execute([$categoryId, $name, $description, $price, $stock, $isActive]);
    }
    header('Location: admin_products.php');
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
    header('Location: admin_products.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id")->fetchAll();
$products = $pdo->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC")->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}
$page_title = 'Kelola Produk';
require 'header.php';
?>
<h1>Kelola Produk</h1>
<form method="post" class="form-grid card">
    <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
    <label>Nama Produk<input type="text" name="name" value="<?= e($edit['name'] ?? '') ?>" required></label>
    <label>Kategori
        <select name="category_id" required>
            <?php foreach ($categories as $category): ?>
            <option value="<?= (int) $category['id'] ?>" <?= (($edit['category_id'] ?? 0) == $category['id']) ? 'selected' : '' ?>><?= e($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Deskripsi<textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></label>
    <label>Harga<input type="number" name="price" min="0" step="0.01" value="<?= e($edit['price'] ?? '') ?>" required></label>
    <label>Stok<input type="number" name="stock" min="0" value="<?= e($edit['stock'] ?? 0) ?>" required></label>
    <label><input type="checkbox" name="is_active" <?= (!isset($edit) || (int) $edit['is_active'] === 1) ? 'checked' : '' ?>> Aktif</label>
    <button class="btn" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah Produk' ?></button>
</form>
<h2>Daftar Produk</h2>
<table class="table">
    <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php foreach ($products as $product): ?>
    <tr>
        <td><?= e($product['name']) ?></td><td><?= e($product['category_name']) ?></td>
        <td><?= rupiah($product['price']) ?></td><td><?= (int) $product['stock'] ?></td>
        <td><a class="btn" href="?edit=<?= (int) $product['id'] ?>">Edit</a>
            <a class="btn btn-danger" href="?delete=<?= (int) $product['id'] ?>" onclick="return confirm('Hapus produk ini?')">Hapus</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require 'footer.php'; ?>
