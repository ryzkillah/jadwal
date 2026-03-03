<?php
// Mulai sesi
session_start();

// Jika user sudah login, jangan biarkan dia masuk ke halaman login lagi
if (isset($_SESSION['IDTeknisi'])) {
    header("Location: index.php");
    exit;
}

// Definisikan BASEPATH agar config.php bisa diakses
define('BASEPATH', true);
require_once 'config.php';

$error = '';

// Proses form jika ada tombol submit yang ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = 'Username dan Password wajib diisi!';
    } else {
        // KEAMANAN: Gunakan Prepared Statement untuk mencegah SQL Injection
        $sql = "SELECT IDTeknisi, NamaTeknisi, PassTeknisi, UserGrupID, UnitID, NoInduk 
                FROM teknisi 
                WHERE NickTeknisi = :username LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $login_valid = false;

            // CEK 1: Verifikasi menggunakan standar modern PHP (Otomatis mendeteksi Argon2id atau Bcrypt)
            if (password_verify($password, $user['PassTeknisi'])) {
                $login_valid = true;
                
                // Cek jika algoritma hash perlu diperbarui (misalnya jika sebelumnya pakai bcrypt dan ingin ditarik ke argon2id)
                if (password_needs_rehash($user['PassTeknisi'], PASSWORD_ARGON2ID)) {
                    $new_hash = password_hash($password, PASSWORD_ARGON2ID);
                    $stmt_update = $db->prepare("UPDATE teknisi SET PassTeknisi = :hash WHERE IDTeknisi = :id");
                    $stmt_update->execute([':hash' => $new_hash, ':id' => $user['IDTeknisi']]);
                }
            } 
            // CEK 2: Jika masih menggunakan format MD5 lama
            elseif (md5($password) === $user['PassTeknisi']) {
                $login_valid = true;
                
                // AUTO-UPGRADE: Ubah MD5 menjadi Argon2id secara otomatis di database!
                $new_hash = password_hash($password, PASSWORD_ARGON2ID);
                $stmt_update = $db->prepare("UPDATE teknisi SET PassTeknisi = :hash WHERE IDTeknisi = :id");
                $stmt_update->execute([':hash' => $new_hash, ':id' => $user['IDTeknisi']]);
            }

            // Jika otentikasi berhasil
            if ($login_valid) {
                
                // Regenerasi ID Sesi untuk mencegah Session Fixation Attack
                session_regenerate_id(true);
                
                // Set data session user
                $_SESSION['IDTeknisi']    = $user['IDTeknisi'];
                $_SESSION['NamaTeknisi']  = $user['NamaTeknisi'];
                $_SESSION['UserGrupID']   = $user['UserGrupID'];
                $_SESSION['UnitID']       = $user['UnitID'];
                $_SESSION['NoInduk']      = $user['NoInduk'];
                
                // Ambil singkatan unit untuk filter akademik
                $stmt_unit = $db->prepare("SELECT Singkatan FROM unit WHERE UnitID = :unit_id");
                $stmt_unit->execute([':unit_id' => $user['UnitID']]);
                $unit = $stmt_unit->fetch(PDO::FETCH_ASSOC);
                $_SESSION['SingkatanUnit'] = $unit ? $unit['Singkatan'] : null;

                // Arahkan ke pintu utama
                header("Location: index.php");
                exit;
            } else {
                $error = 'Password yang Anda masukkan salah!';
            }
        } else {
            $error = 'Username tidak ditemukan!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Sistem Penjadwalan UMMAT</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="#" class="h1"><b>Sistem</b> Penjadwalan</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Silakan login untuk memulai sesi Anda</p>

      <?php if (!empty($error)): ?>
          <div class="alert alert-danger text-center p-2">
              <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
          </div>
      <?php endif; ?>

      <form action="login.php" method="post">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username (NickTeknisi)" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
          </div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
          </div>
          </div>
      </form>
    </div>
    </div>
  </div>
<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/dist/js/adminlte.min.js"></script>
</body>
</html>