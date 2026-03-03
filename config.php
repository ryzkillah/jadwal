<?php
// KEAMANAN: Cegah file ini diakses langsung dari URL
defined('BASEPATH') or exit('Akses langsung tidak diizinkan!');

// Atur zona waktu sesuai lokasi Anda (Mataram, WITA)
date_default_timezone_set('Asia/Makassar');

$host     = 'localhost';
$dbname   = 'jadwal'; // Ganti jika nama database Anda berbeda
$username = 'root';   // Ganti sesuai user database Anda
$password = '';       // Ganti sesuai password database Anda

try {
    // String koneksi menggunakan charset utf8mb4 (Aman untuk semua karakter termasuk emoji)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lempar error sebagai Exception (menyembunyikan error asli MySQL dari hacker)
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Default output berupa array asosiatif
        PDO::ATTR_EMULATE_PREPARES   => false,                  // KEAMANAN TINGKAT TINGGI: Matikan emulasi prepare statement agar MySQL server yang menangani langsung (mencegah SQLi tingkat lanjut)
    ];

    $db = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    // KEAMANAN: Jangan pernah tampilkan $e->getMessage() di production!
    // Catat ke file log internal, dan tampilkan pesan generic ke user.
    error_log($e->getMessage(), 3, 'error_db.log');
    die('Terjadi masalah pada koneksi database. Silakan hubungi Administrator.');
}
?>