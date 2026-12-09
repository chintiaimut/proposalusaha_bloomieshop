<?php
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function is_admin() {
    return !empty($_SESSION['admin_id']);
}

function require_admin() {
    if (!is_admin()) {
        header('Location: admin_login.php');
        exit;
    }
}

function cart_count() {
    return array_sum($_SESSION['cart'] ?? []);
}
?>