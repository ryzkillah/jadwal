<?php
// KEAMANAN: Atur cookie session agar tidak bisa dicuri lewat XSS (JavaScript)
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax' // Mencegah serangan CSRF ringan
]);
session_start();

// KUNCI KEAMANAN UTAMA: Definisikan BASEPATH. 
// Semua file lain wajib mengecek konstanta ini agar tidak bisa dibuka langsung.
define('BASEPATH', true);

// Panggil koneksi database
require_once 'config.php';

// 1. CEK AUTENTIKASI (Apakah user sudah login?)
if (!isset($_SESSION['IDTeknisi'])) {
    header("Location: login.php");
    exit;
}

// 2. TANGKAP URL REQUEST (Sanitisasi dasar)
$raw_page = isset($_GET['page']) ? trim($_GET['page']) : '';
// Jika kosong, default ke dashboard
$page = ($raw_page === '' || $raw_page === 'index.php') ? 'dashboard' : $raw_page;

$file_to_include = '';

// 3. VALIDASI OTORISASI (Apakah user berhak membuka halaman ini?)
if ($page === 'dashboard') {
    $file_to_include = 'modul/dashboard/index.php';
} else {
    // Gunakan Prepared Statement untuk mencegah SQL Injection dari manipulasi URL
    $sql = "SELECT m.Path, a.Crud 
            FROM modul m 
            JOIN akses a ON m.ModulID = a.ModulID 
            WHERE m.NickModul = :page AND a.IDTeknisi = :id_user";
            
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':page' => $page, 
        ':id_user' => $_SESSION['IDTeknisi']
    ]);
    
    $akses = $stmt->fetch();

    if ($akses && $akses['Crud'] === 'Y') {
        // KEAMANAN: Karena Path diambil dari database, kita aman dari Directory Traversal (LFI)
        $file_to_include = $akses['Path'];
    } else {
        // Jika modul tidak ada ATAU akses 'N'
        $file_to_include = 'modul/403_forbidden.php'; 
    }
}

// 4. CEK FISIK FILE SEBELUM RENDER
if (!file_exists($file_to_include)) {
    // Jika file PHP-nya belum Anda buat, arahkan ke halaman 404 agar tidak error fatal
    $file_to_include = 'modul/404_not_found.php';
}

// 5. RENDER TEMPLATE ADMINLTE & KONTEN
require_once 'template/header.php';
require_once 'template/sidebar.php';

// Load konten dinamis
require_once $file_to_include;

require_once 'template/footer.php';
?>