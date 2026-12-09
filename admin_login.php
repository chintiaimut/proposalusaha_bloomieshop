<?php
require 'config.php';
require 'functions.php';

$error = '';
if (is_admin()) {
    header('Location: admin.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: admin.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
$page_title = 'Login Admin';
require 'header.php';
?>
<div class="card" style="max-width:420px;margin:auto">
    <h1>Login Admin</h1>
    <?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" class="form-grid">
        <label>Username<input type="text" name="username" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="btn" type="submit">Masuk</button>
    </form>
</div>
<?php require 'footer.php'; ?>
