<?php
// actions/product_action.php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $sku = trim($_POST['sku']);
        $name = trim($_POST['name']);
        $price = $_POST['price'];
        $stock = $_POST['stock'];
        $location_id = $_POST['location_id'] ?: null; // Jika kosong set null
        $is_viral = isset($_POST['is_viral']) ? 1 : 0;

        try {
            $stmt = $pdo->prepare("INSERT INTO products (sku, name, price, stock, location_id, is_viral) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$sku, $name, $price, $stock, $location_id, $is_viral]);
            $_SESSION['success'] = "Produk '$name' berhasil ditambahkan!";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Gagal menambah produk. Pastikan SKU unik.";
        }
    } 
    elseif ($action === 'delete') {
        $id = $_POST['id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['success'] = "Produk berhasil dihapus!";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Gagal menghapus produk! Mungkin produk sedang ada di pesanan aktif.";
        }
    }
}

header("Location: ../pages/products.php");
exit;
?>