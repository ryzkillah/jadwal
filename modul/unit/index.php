<?php
// KEAMANAN: Cegah akses langsung
defined('BASEPATH') or exit('Akses langsung tidak diizinkan!');

// ==========================================
// 0. LOGIKA SINKRONISASI API SURVEY (REVISED)
// ==========================================
if (isset($_POST['sinkron_api'])) {
    $api_url = "https://ss.ummat.ac.id/konek/survey/api_survey.php"; // SESUAIKAN URL API ANDA
    $token   = "869111e9-0f48-4f98-8079-ee0f6d48a283";

    try {
        // Matikan pengecekan Foreign Key untuk sementara
        $db->exec("SET FOREIGN_KEY_CHECKS = 0;");

        // 1. SINKRON FAKULTAS TERLEBIH DAHULU
        $json_f = file_get_contents($api_url . "?endpoint=fakultas&token=" . $token);
        $res_f  = json_decode($json_f, true);
        if ($res_f && $res_f['success']) {
            foreach ($res_f['data'] as $f) {
                $stmt = $db->prepare("INSERT INTO fakultas (kodefakultas, namafakultas) VALUES (?, ?) 
                                      ON DUPLICATE KEY UPDATE namafakultas = VALUES(namafakultas)");
                $stmt->execute([$f['kodefakultas'], $f['namafakultas']]);
            }
        }

        // 2. SINKRON PRODI
        $json_p = file_get_contents($api_url . "?endpoint=prodi&token=" . $token);
        $res_p  = json_decode($json_p, true);
        if ($res_p && $res_p['success']) {
            foreach ($res_p['data'] as $p) {
                // Pastikan kode fakultas tidak kosong
                if(!empty($p['kodefakultas'])) {
                    $stmt = $db->prepare("INSERT INTO prodi (kodeprodi, namaprodi, kodefakultas) VALUES (?, ?, ?) 
                                          ON DUPLICATE KEY UPDATE namaprodi = VALUES(namaprodi), kodefakultas = VALUES(kodefakultas)");
                    $stmt->execute([$p['kodeprodi'], $p['namaprodi'], $p['kodefakultas']]);
                }
            }
        }

        // Aktifkan kembali pengecekan Foreign Key
        $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
        
        echo "<script>alert('Sinkronisasi Berhasil!'); location.href='unit';</script>"; exit;
    } catch (Exception $e) {
        // Jika gagal, pastikan Foreign Key diaktifkan kembali
        $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
        echo "<script>alert('Gagal Sinkron: " . $e->getMessage() . "');</script>";
    }
}

// ==========================================
// 2. LOGIKA PROSES CRUD (CREATE, UPDATE & DELETE)
// ==========================================

// A. Tambah/Edit Fakultas
if (isset($_POST['simpan_fakultas'])) {
    $kode_baru = htmlspecialchars($_POST['kodefakultas']);
    $nama      = htmlspecialchars($_POST['namafakultas']);
    $kode_lama = $_POST['kode_lama_fakultas']; 

    if (empty($kode_lama)) {
        $stmt = $db->prepare("INSERT INTO fakultas (kodefakultas, namafakultas) VALUES (?, ?)");
        $stmt->execute([$kode_baru, $nama]);
    } else {
        $stmt = $db->prepare("UPDATE fakultas SET kodefakultas = ?, namafakultas = ? WHERE kodefakultas = ?");
        $stmt->execute([$kode_baru, $nama, $kode_lama]);
    }
    echo "<script>location.href='unit';</script>"; exit;
}

// B. Tambah/Edit Prodi
if (isset($_POST['simpan_prodi'])) {
    $kode_baru = htmlspecialchars($_POST['kodeprodi']);
    $nama      = htmlspecialchars($_POST['namaprodi']);
    $fak       = $_POST['kodefakultas'];
    $kode_lama = $_POST['kode_lama_prodi']; 

    if (empty($kode_lama)) {
        $stmt = $db->prepare("INSERT INTO prodi (kodeprodi, namaprodi, kodefakultas) VALUES (?, ?, ?)");
        $stmt->execute([$kode_baru, $nama, $fak]);
    } else {
        $stmt = $db->prepare("UPDATE prodi SET kodeprodi = ?, namaprodi = ?, kodefakultas = ? WHERE kodeprodi = ?");
        $stmt->execute([$kode_baru, $nama, $fak, $kode_lama]);
    }
    echo "<script>location.href='unit';</script>"; exit;
}

// C. Hapus
if (isset($_GET['hapus_fak'])) {
    $db->prepare("DELETE FROM fakultas WHERE kodefakultas = ?")->execute([$_GET['hapus_fak']]);
    echo "<script>location.href='unit';</script>"; exit;
}
if (isset($_GET['hapus_pro'])) {
    $db->prepare("DELETE FROM prodi WHERE kodeprodi = ?")->execute([$_GET['hapus_pro']]);
    echo "<script>location.href='unit';</script>"; exit;
}

// ==========================================
// 3. QUERY DATA
// ==========================================
$data_fakultas = $db->query("SELECT * FROM fakultas ORDER BY namafakultas ASC")->fetchAll();
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>Manajemen Fakultas & Prodi</h1></div>
        <div class="col-sm-6 text-right">
          <form method="post" style="display:inline;">
            <button type="submit" name="sinkron_api" class="btn btn-info btn-sm" onclick="return confirm('Sinkronkan data dari API Survey?')">
              <i class="fas fa-sync-alt"></i> Sinkron API
            </button>
          </form>
          <button class="btn btn-success btn-sm" onclick="tambahFakultas()"><i class="fas fa-university"></i> + Fakultas</button>
          <button class="btn btn-primary btn-sm" onclick="tambahProdi()"><i class="fas fa-graduation-cap"></i> + Prodi</button>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <?php foreach ($data_fakultas as $fak): ?>
      <div class="card card-outline card-success mb-3">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-university text-success mr-2"></i>
            <strong><?= htmlspecialchars($fak['namafakultas']) ?></strong> 
            <small class="text-muted">(Kode: <?= $fak['kodefakultas'] ?>)</small>
          </h3>
          <div class="card-tools">
            <button class="btn btn-tool text-warning" onclick='editFakultas(<?= json_encode($fak) ?>)'><i class="fas fa-edit"></i></button>
            <a href="unit?hapus_fak=<?= $fak['kodefakultas'] ?>" class="btn btn-tool text-danger" onclick="return confirm('Hapus Fakultas ini?')"><i class="fas fa-trash"></i></a>
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
          </div>
        </div>
        <div class="card-body p-0">
          <table class="table table-sm table-hover mb-0">
            <thead class="bg-light">
              <tr>
                <th width="20%">Kode Prodi</th>
                <th>Nama Program Studi</th>
                <th width="15%" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $stmt_p = $db->prepare("SELECT * FROM prodi WHERE kodefakultas = ? ORDER BY namaprodi ASC");
              $stmt_p->execute([$fak['kodefakultas']]);
              $prodis = $stmt_p->fetchAll();
              
              if(count($prodis) == 0): ?>
                <tr><td colspan="3" class="text-center text-muted py-2">Belum ada prodi terdaftar.</td></tr>
              <?php endif;

              foreach ($prodis as $p): ?>
              <tr>
                <td class="pl-4">└─ <code><?= $p['kodeprodi'] ?></code></td>
                <td><?= htmlspecialchars($p['namaprodi']) ?></td>
                <td class="text-center">
                  <button class="btn btn-xs btn-outline-warning" onclick='editProdi(<?= json_encode($p) ?>)'><i class="fas fa-edit"></i></button>
                  <a href="unit?hapus_pro=<?= $p['kodeprodi'] ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus Prodi?')"><i class="fas fa-trash"></i></a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<div class="modal fade" id="modalFakultas" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="unit" method="post">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="titleFak">Form Fakultas</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="kode_lama_fakultas" id="f_kode_lama">
          <div class="form-group">
            <label>Kode Fakultas</label>
            <input type="text" name="kodefakultas" id="f_kode" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Nama Fakultas</label>
            <input type="text" name="namafakultas" id="f_nama" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" name="simpan_fakultas" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalProdi" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="unit" method="post">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="titlePro">Form Prodi</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="kode_lama_prodi" id="p_kode_lama">
          <div class="form-group">
            <label>Fakultas</label>
            <select name="kodefakultas" id="p_fak" class="form-control" required>
              <?php foreach($data_fakultas as $f): ?>
              <option value="<?= $f['kodefakultas'] ?>"><?= $f['namafakultas'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Kode Prodi</label>
            <input type="text" name="kodeprodi" id="p_kode" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Nama Prodi</label>
            <input type="text" name="namaprodi" id="p_nama" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" name="simpan_prodi" class="btn btn-primary">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function tambahFakultas() { $('#titleFak').text('Tambah Fakultas'); $('#f_kode_lama').val(''); $('#f_kode').val(''); $('#f_nama').val(''); $('#modalFakultas').modal('show'); }
function editFakultas(d) { $('#titleFak').text('Edit Fakultas'); $('#f_kode_lama').val(d.kodefakultas); $('#f_kode').val(d.kodefakultas); $('#f_nama').val(d.namafakultas); $('#modalFakultas').modal('show'); }
function tambahProdi() { $('#titlePro').text('Tambah Prodi'); $('#p_kode_lama').val(''); $('#p_kode').val(''); $('#p_nama').val(''); $('#modalProdi').modal('show'); }
function editProdi(d) { $('#titlePro').text('Edit Prodi'); $('#p_kode_lama').val(d.kodeprodi); $('#p_kode').val(d.kodeprodi); $('#p_nama').val(d.namaprodi); $('#p_fak').val(d.kodefakultas); $('#modalProdi').modal('show'); }
</script>