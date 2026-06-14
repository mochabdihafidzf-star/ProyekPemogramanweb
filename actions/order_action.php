<?php
// actions/order_action.php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    // 1. TAMBAH PESANAN BARU (SIMULASI MANIFEST)
    if ($action === 'add') {
        $order_number = trim($_POST['order_number']);
        $customer_name = trim($_POST['customer_name']);
        $customer_address = trim($_POST['customer_address']);
        $shipping_provider = $_POST['shipping_provider'];
        $product_id = $_POST['product_id'];
        $quantity = (int)$_POST['quantity'];

        try {
            // Gunakan Transaction agar data aman (jika gagal satu, gagal semua)
            $pdo->beginTransaction();

            // A. Insert data ke tabel orders
            $stmtOrder = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_address, shipping_provider, status) VALUES (?, ?, ?, ?, 'Pending')");
            $stmtOrder->execute([$order_number, $customer_name, $customer_address, $shipping_provider]);
            
            // Ambil ID order yang baru saja dibuat
            $order_id = $pdo->lastInsertId();

            // B. Ambil harga produk saat ini untuk disimpan di history pesanan
            $stmtPrice = $pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmtPrice->execute([$product_id]);
            $price = $stmtPrice->fetchColumn();

            // C. Insert data ke tabel order_items (detail barang)
            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmtItem->execute([$order_id, $product_id, $quantity, $price]);

            // Commit transaksi
            $pdo->commit();
            $_SESSION['success'] = "Pesanan $order_number berhasil ditambahkan dengan status Pending!";

        } catch (PDOException $e) {
            $pdo->rollBack(); // Batalkan semua insert jika ada error
            $_SESSION['error'] = "Gagal menambah pesanan. Pastikan Nomor Pesanan unik. Error: " . $e->getMessage();
        }
    } 
    // 2. UPDATE STATUS & LOGIKA AUTO-POTONG STOK
    elseif ($action === 'update_status') {
        $order_id = $_POST['order_id'];
        $new_status = $_POST['status'];

        try {
            $pdo->beginTransaction();

            // Cek status saat ini
            $stmtCheck = $pdo->prepare("SELECT status FROM orders WHERE id = ?");
            $stmtCheck->execute([$order_id]);
            $current_status = $stmtCheck->fetchColumn();

            // LOGIKA PICKING & PACKING:
            // Jika status diubah dari PENDING menjadi DIPACKING, kurangi stok fisik di rak!
            if ($current_status === 'Pending' && $new_status === 'Dipacking') {
                
                // Ambil daftar barang di pesanan ini
                $stmtItems = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
                $stmtItems->execute([$order_id]);
                $items = $stmtItems->fetchAll();

                // Loop setiap barang dan kurangi stoknya
                $stmtUpdateStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                foreach ($items as $item) {
                    $stmtUpdateStock->execute([$item['quantity'], $item['product_id']]);
                }
                $pesan_tambahan = " dan stok rak telah dikurangi otomatis.";
            } else {
                $pesan_tambahan = ".";
            }

            // Update status di tabel orders
            $stmtUpdateStatus = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmtUpdateStatus->execute([$new_status, $order_id]);

            $pdo->commit();
            $_SESSION['success'] = "Status pesanan berhasil diubah menjadi '$new_status'$pesan_tambahan";

        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['error'] = "Gagal memperbarui status: " . $e->getMessage();
        }
    }
}

header("Location: ../pages/orders.php");
exit;
?>