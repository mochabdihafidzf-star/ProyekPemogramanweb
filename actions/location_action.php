<?php
// actions/location_action.php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $rack_code = trim($_POST['rack_code']);
        $description = trim($_POST['description']);

        try {
            $stmt = $pdo->prepare("INSERT INTO locations (rack_code, description) VALUES (?, ?)");
            $stmt->execute([$rack_code, $description]);
            $_SESSION['success'] = "Lokasi Rak '$rack_code' berhasil ditambahkan!";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Gagal menambah rak. Mungkin kode rak sudah ada.";
        }
    } 
    elseif ($action === 'delete') {
        $id = $_POST['id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM locations WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['success'] = "Lokasi Rak berhasil dihapus!";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Gagal menghapus! Pastikan tidak ada produk di rak ini.";
        }
    }
}

header("Location: ../pages/locations.php");
exit;
?>