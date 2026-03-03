<?php
// KEAMANAN: Cegah akses langsung
defined('BASEPATH') or exit('Akses langsung tidak diizinkan!');

// --- Query Statistik Ringkas ---
// Menghitung jumlah user
$stmt = $db->query("SELECT COUNT(*) as total FROM teknisi");
$tot_user = $stmt->fetch()['total'];

// Menghitung jumlah fakultas
$stmt = $db->query("SELECT COUNT(*) as total FROM fakultas");
$tot_fakultas = $stmt->fetch()['total'];

// Menghitung jumlah ruangan
$stmt = $db->query("SELECT COUNT(*) as total FROM ruangan");
$tot_ruangan = $stmt->fetch()['total'];

// Menghitung jumlah matkul yang diambil (kelas aktif)
$stmt = $db->query("SELECT COUNT(DISTINCT id_kelas_dosen) as total FROM ambil_mk");
$tot_kelas = $stmt->fetch()['total'];
?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">
      
      <div class="alert alert-info alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h5><i class="icon fas fa-info"></i> Selamat Datang, <?= htmlspecialchars($_SESSION['NamaTeknisi']) ?>!</h5>
        Anda login sebagai <strong><?= htmlspecialchars($_SESSION['UserGrupID'] == 1 ? 'Superuser' : 'User') ?></strong> 
        <?= $_SESSION['SingkatanUnit'] ? 'pada unit ' . htmlspecialchars($_SESSION['SingkatanUnit']) : '' ?>.
      </div>

      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= $tot_kelas ?></h3>
              <p>Kelas Aktif</p>
            </div>
            <div class="icon">
              <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <a href="#" class="small-box-footer">Info lanjut <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $tot_ruangan ?></h3>
              <p>Total Ruangan</p>
            </div>
            <div class="icon">
              <i class="fas fa-building"></i>
            </div>
            <a href="#" class="small-box-footer">Info lanjut <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $tot_user ?></h3>
              <p>Pengguna Sistem</p>
            </div>
            <div class="icon">
              <i class="fas fa-users"></i>
            </div>
            <a href="user" class="small-box-footer">Info lanjut <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?= $tot_fakultas ?></h3>
              <p>Fakultas / Unit</p>
            </div>
            <div class="icon">
              <i class="fas fa-university"></i>
            </div>
            <a href="#" class="small-box-footer">Info lanjut <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
      </div>
  </section>
  </div>