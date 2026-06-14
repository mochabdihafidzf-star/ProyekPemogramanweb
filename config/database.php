<?php
// config/database.php
// Konfigurasi koneksi database menggunakan PDO untuk keamanan dari SQL Injection

$host = 'localhost';
$dbname = 'wms_sukabumi';
$username = 'root'; // Sesuaikan jika user XAMPP Anda berbeda
$password = '';     // Sesuaikan jika ada password (biasanya kosong di XAMPP default)

try {
    // Membuat instance PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set mode error PDO menjadi Exception agar mudah di-debug
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode menjadi associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Hentikan eksekusi dan tampilkan pesan jika koneksi gagal
    die("Koneksi Database Gagal: " . $e->getMessage() . " - Pastikan MySQL di XAMPP sudah menyala.");
}
?>