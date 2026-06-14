<?php
// includes/auth_check.php
// File ini akan dipanggil di setiap halaman /pages/ untuk mencegah akses tanpa login

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika belum login, tendang kembali ke halaman index (login)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Gunakan path absolut ke root aplikasi jika diperlukan, atau path relatif dari folder pages
    header("Location: ../index.php");
    exit;
}
?>