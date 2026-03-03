<?php
defined('BASEPATH') or exit('Akses langsung tidak diizinkan!');

// Variabel $page dari index.php digunakan untuk menentukan menu mana yang sedang 'active'
global $page, $db;
$id_user = $_SESSION['IDTeknisi'];
?>
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard" class="brand-link">
      <img src="assets/dist/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Jadwal UMMAT</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <i class="fas fa-user-circle fa-2x text-light"></i>
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= htmlspecialchars($_SESSION['NamaTeknisi']) ?></a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          <li class="nav-item">
            <a href="dashboard" class="nav-link <?= ($page == 'dashboard') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <?php
          // 1. Ambil Grup Modul (Parent Menu)
          $sql_grup = "SELECT DISTINCT mg.ModulGrupID, mg.ModulGrup, mg.Urutan 
                       FROM modul_grup mg
                       JOIN modul m ON mg.ModulGrupID = m.ModulGrupID
                       JOIN akses a ON m.ModulID = a.ModulID
                       WHERE a.IDTeknisi = :id_user AND a.Crud = 'Y'
                       ORDER BY mg.Urutan ASC";
          $stmt_grup = $db->prepare($sql_grup);
          $stmt_grup->execute([':id_user' => $id_user]);
          $grups = $stmt_grup->fetchAll();

          // 2. Looping Grup Modul
          foreach ($grups as $grup) {
              
              // Ambil Modul (Sub Menu) di dalam grup ini
              $sql_modul = "SELECT m.Modul, m.NickModul 
                            FROM modul m
                            JOIN akses a ON m.ModulID = a.ModulID
                            WHERE m.ModulGrupID = :grup_id AND a.IDTeknisi = :id_user AND a.Crud = 'Y'
                            ORDER BY m.Urutan ASC";
              $stmt_modul = $db->prepare($sql_modul);
              $stmt_modul->execute([':grup_id' => $grup['ModulGrupID'], ':id_user' => $id_user]);
              $moduls = $stmt_modul->fetchAll();

              // Cek apakah ada Sub Menu yang sedang aktif (untuk membuka parent menu)
              $is_menu_open = false;
              foreach ($moduls as $m) {
                  if ($page === $m['NickModul']) {
                      $is_menu_open = true;
                      break;
                  }
              }
              ?>
              
              <li class="nav-item <?= $is_menu_open ? 'menu-open' : '' ?>">
                <a href="#" class="nav-link <?= $is_menu_open ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-folder"></i>
                  <p>
                    <?= htmlspecialchars($grup['ModulGrup']) ?>
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  
                  <?php foreach ($moduls as $modul) : ?>
                  <li class="nav-item">
                    <a href="<?= htmlspecialchars($modul['NickModul']) ?>" class="nav-link <?= ($page === $modul['NickModul']) ? 'active' : '' ?>">
                      <i class="far fa-circle nav-icon"></i>
                      <p><?= htmlspecialchars($modul['Modul']) ?></p>
                    </a>
                  </li>
                  <?php endforeach; ?>
                  
                </ul>
              </li>
          <?php } ?>

        </ul>
      </nav>
      </div>
    </aside>