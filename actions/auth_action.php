<?php
// actions/auth_action.php
session_start();

// Panggil koneksi database
require_once '../config/database.php';

// Pastikan request berasal dari form login (metode POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    
    $input_username = trim($_POST['username']);
    $input_password = $_POST['password'];

    // Validasi input tidak kosong
    if (empty($input_username) || empty($input_password)) {
        $_SESSION['error'] = "Username dan Password tidak boleh kosong!";
        header("Location: ../index.php");
        exit;
    }

    try {
        // Query untuk mencari user berdasarkan username (Prepared Statement)
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->execute([$input_username]);
        $user = $stmt->fetch();

        // Cek apakah user ditemukan dan password cocok
        if ($user && password_verify($input_password, $user['password'])) {
            // Login sukses, set variabel session
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Arahkan ke halaman dashboard
            header("Location: ../pages/dashboard.php");
            exit;
        } else {
            // Login gagal
            $_SESSION['error'] = "Username atau Password salah!";
            header("Location: ../index.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan sistem: " . $e->getMessage();
        header("Location: ../index.php");
        exit;
    }
} else {
    // Jika ada yang mencoba akses file ini langsung via URL, kembalikan ke index
    header("Location: ../index.php");
    exit;
}
?>