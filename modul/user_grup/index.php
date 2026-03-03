<?php
// KEAMANAN: Cegah akses langsung
defined('BASEPATH') or exit('Akses langsung tidak diizinkan!');

// ==========================================
// 1. LOGIKA PROSES (CREATE, UPDATE, DELETE)
// ==========================================

// A. PROSES SIMPAN & UPDATE
if (isset($_POST['simpan_grup'])) {
    $id_grup = $_POST['UserGrupID'];
    $nama    = htmlspecialchars($_POST['UserGrup']);

    if (empty($id_grup)) {
        // INSERT
        $stmt = $db->prepare("INSERT INTO user_grup (UserGrup) VALUES (?)");
        $stmt->execute([$nama]);
    } else {
        // UPDATE
        $stmt = $db->prepare("UPDATE user_grup SET UserGrup = ? WHERE UserGrupID = ?");
        $stmt->execute([$nama, $id_grup]);
    }
    echo "<script>location.href='user-grup';</script>";
    exit;
}

// B. PROSES HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Proteksi: Jangan hapus grup yang masih memiliki anggota (user)
    $cek = $db->prepare("SELECT COUNT(*) FROM teknisi WHERE UserGrupID = ?");
    $cek->execute([$id]);
    if ($cek->fetchColumn() > 0) {
        echo "<script>alert('Grup tidak bisa dihapus karena masih memiliki pengguna aktif!'); location.href='user-grup';</script>";
    } else {
        $stmt = $db->prepare("DELETE FROM user_grup WHERE UserGrupID = ?");
        $stmt->execute([$id]);
        echo "<script>location.href='user-grup';</script>";
    }
    exit;
}

// ==========================================
// 2. QUERY DATA UNTUK TAMPILAN
// ==========================================
$sql = "SELECT g.*, (SELECT COUNT(t.IDTeknisi) FROM teknisi t WHERE t.UserGrupID = g.UserGrupID) as TotalUser 
        FROM user_grup g 
        ORDER BY g.UserGrupID ASC";
$data_grup = $db->query($sql)->fetchAll();
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Manajemen Grup Pengguna</h1>
        </div>
        <div class="col-sm-6 text-right">
          <button type="button" class="btn btn-primary" onclick="tambahGrup()">
            <i class="fas fa-plus"></i> Tambah Grup
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-outline card-primary">
        <div class="card-body">
          
          <table class="table table-bordered table-striped datatable" width="100%">
            <thead class="bg-dark text-white">
              <tr>
                <th width="10%" class="text-center">ID</th>
                <th>Nama Grup / Role</th>
                <th width="20%" class="text-center">Jumlah Pengguna</th>
                <th width="20%" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($data_grup as $row): ?>
              <tr>
                <td class="text-center"><?= $row['UserGrupID'] ?></td>
                <td><strong><?= htmlspecialchars($row['UserGrup']) ?></strong></td>
                <td class="text-center">
                    <span class="badge badge-info"><?= $row['TotalUser'] ?> User</span>
                </td>
                <td class="text-center">
                  <button class="btn btn-sm btn-warning" onclick='editGrup(<?= json_encode($row) ?>)' title="Edit">
                    <i class="fas fa-edit"></i>
                  </button>
                  <?php if ($row['UserGrupID'] != 1): // Proteksi agar Superuser tidak dihapus sembarangan ?>
                  <a href="user-grup?hapus=<?= $row['UserGrupID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus grup ini?')" title="Hapus">
                    <i class="fas fa-trash"></i>
                  </a>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </section>
</div>

<div class="modal fade" id="modalGrup" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="user-grup" method="post">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalTitle">Tambah Grup</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="UserGrupID" id="UserGrupID">
          <div class="form-group">
            <label>Nama Grup Pengguna</label>
            <input type="text" name="UserGrup" id="UserGrup" class="form-control" placeholder="Contoh: Operator Fakultas" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" name="simpan_grup" class="btn btn-primary">Simpan Data</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function tambahGrup() {
    $('#modalTitle').text('Tambah Grup');
    $('#UserGrupID').val('');
    $('#UserGrup').val('');
    $('#modalGrup').modal('show');
}

function editGrup(data) {
    $('#modalTitle').text('Edit Grup');
    $('#UserGrupID').val(data.UserGrupID);
    $('#UserGrup').val(data.UserGrup);
    $('#modalGrup').modal('show');
}
</script>