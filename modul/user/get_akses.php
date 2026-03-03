<?php
// Definisikan BASEPATH secara manual untuk melewati proteksi di config.php
define('BASEPATH', true); 

ob_start();
// Pastikan path ke config.php benar (naik 2 folder ke root)
require_once "../../config.php"; 
ob_end_clean();

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        // Gunakan variabel koneksi sesuai yang ada di config.php (misal $db)
        if (!isset($db)) {
            echo json_encode(["error" => "Variabel database tidak ditemukan"]);
            exit;
        }
        
        $stmt = $db->prepare("SELECT ModulID, Crud FROM akses WHERE IDTeknisi = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($result ? $result : []); 
    } catch (PDOException $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
}
exit;