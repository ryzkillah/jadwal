<?php
// KEAMANAN: Cegah akses langsung
defined('BASEPATH') or exit('Akses langsung tidak diizinkan!');

// ==========================================
// 1. LOGIKA PROSES (CREATE, UPDATE, DELETE)
// ==========================================

// A. SIMPAN & UPDATE USER
if (isset($_POST['simpan_user'])) {
    $id_user  = $_POST['IDTeknisi'];
    $nama     = htmlspecialchars($_POST['NamaTeknisi']);
    $username = htmlspecialchars($_POST['NickTeknisi']);
    $hp       = htmlspecialchars($_POST['HPTeknisi']);
    $grup     = $_POST['UserGrupID'];
    $unit     = !empty($_POST['UnitID']) ? $_POST['UnitID'] : null;
    $password = $_POST['PassTeknisi'];

    if (empty($id_user)) {
        $pass_hashed = password_hash($password, PASSWORD_ARGON2ID);
        $sql = "INSERT INTO teknisi (NamaTeknisi, NickTeknisi, PassTeknisi, UserGrupID, UnitID, HPTeknisi, AlamatTeknisi) 
                VALUES (?, ?, ?, ?, ?, ?, '-')";
        $db->prepare($sql)->execute([$nama, $username, $pass_hashed, $grup, $unit, $hp]);
    } else {
        if (!empty($password)) {
            $pass_hashed = password_hash($password, PASSWORD_ARGON2ID);
            $sql = "UPDATE teknisi SET NamaTeknisi=?, NickTeknisi=?, PassTeknisi=?, UserGrupID=?, UnitID=?, HPTeknisi=? WHERE IDTeknisi=?";
            $db->prepare($sql)->execute([$nama, $username, $pass_hashed, $grup, $unit, $hp, $id_user]);
        } else {
            $sql = "UPDATE teknisi SET NamaTeknisi=?, NickTeknisi=?, UserGrupID=?, UnitID=?, HPTeknisi=? WHERE IDTeknisi=?";
            $db->prepare($sql)->execute([$nama, $username, $grup, $unit, $hp, $id_user]);
        }
    }
    echo "<script>location.href='user';</script>"; exit;
}

// B. UPDATE HAK AKSES MODUL
if (isset($_POST['update_akses'])) {
    $id_user = $_POST['IDTeknisi'];
    $db->prepare("DELETE FROM akses WHERE IDTeknisi = ?")->execute([$id_user]);
    
    if (!empty($_POST['modul_pilihan'])) {
        foreach ($_POST['modul_pilihan'] as $modul_id) {
            $crud = isset($_POST['crud_'.$modul_id]) ? 'Y' : 'N';
            $sql = "INSERT INTO akses (IDTeknisi, ModulID, Crud) VALUES (?, ?, ?)";
            $db->prepare($sql)->execute([$id_user, $modul_id, $crud]);
        }
    }
    echo "<script>alert('Hak akses berhasil diperbarui!'); location.href='user';</script>"; exit;
}

// C. HAPUS USER
if (isset($_GET['hapus'])) {
    if ($_GET['hapus'] != $_SESSION['IDTeknisi']) {
        $db->prepare("DELETE FROM teknisi WHERE IDTeknisi = ?")->execute([$_GET['hapus']]);
    }
    echo "<script>location.href='user';</script>"; exit;
}

// ==========================================
// 2. QUERY DATA UNTUK TAMPILAN
// ==========================================
$sql = "SELECT t.*, g.UserGrup, COALESCE(f.namafakultas, p.namaprodi) as NamaUnitTampil
        FROM teknisi t
        JOIN user_grup g ON t.UserGrupID = g.UserGrupID
        LEFT JOIN fakultas f ON t.UnitID = f.kodefakultas
        LEFT JOIN prodi p ON t.UnitID = p.kodeprodi
        ORDER BY t.NamaTeknisi ASC";
$data_user = $db->query($sql)->fetchAll();

$list_grup = $db->query("SELECT * FROM user_grup ORDER BY UserGrup ASC")->fetchAll();
$list_unit = $db->query("(SELECT kodefakultas as ID, namafakultas as Nama, 'Fakultas' as Tipe FROM fakultas)
                         UNION 
                         (SELECT kodeprodi as ID, namaprodi as Nama, 'Prodi' as Tipe FROM prodi)
                         ORDER BY Tipe DESC, Nama ASC")->fetchAll();
$list_modul_all = $db->query("SELECT m.*, mg.ModulGrup FROM modul m 
                             JOIN modul_grup mg ON m.ModulGrupID = mg.ModulGrupID 
                             ORDER BY mg.Urutan ASC, m.Urutan ASC")->fetchAll();
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>Manajemen Pengguna</h1></div>
        <div class="col-sm-6 text-right">
          <button type="button" class="btn btn-primary" onclick="tambahUser()"><i class="fas fa-plus"></i> Tambah User</button>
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
                <th width="5%">No</th>
                <th>Nama Lengkap</th>
                <th>Role</th>
                <th>Unit</th>
                <th width="15%" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($data_user as $row): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['NamaTeknisi']) ?></td>
                <td><span class="badge badge-info"><?= htmlspecialchars($row['UserGrup']) ?></span></td>
                <td><?= $row['NamaUnitTampil'] ? htmlspecialchars($row['NamaUnitTampil']) : '<span class="text-muted">Universal</span>' ?></td>
                <td class="text-center">
                  <button class="btn btn-xs btn-info" onclick='kelolaAkses(<?= json_encode($row) ?>)' title="Atur Hak Akses">
                    <i class="fas fa-key"></i>
                  </button>
                  <button class="btn btn-xs btn-warning" onclick='editUser(<?= json_encode($row) ?>)' title="Edit">
                    <i class="fas fa-edit"></i>
                  </button>
                  <a href="user?hapus=<?= $row['IDTeknisi'] ?>" class="btn btn-xs btn-danger" onclick="return confirm('Hapus user ini?')">
                    <i class="fas fa-trash"></i>
                  </a>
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

<div class="modal fade" id="modalUser" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="user" method="post">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalTitle">Form Pengguna</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="IDTeknisi" id="IDTeknisi">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="NamaTeknisi" id="NamaTeknisi" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Username</label>
                <input type="text" name="NickTeknisi" id="NickTeknisi" class="form-control" required>
              </div>
              <div class="form-group">
                <label id="labelPass">Password</label>
                <input type="password" name="PassTeknisi" id="PassTeknisi" class="form-control">
                <small class="text-muted" id="helpPass"></small>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Role</label>
                <select name="UserGrupID" id="UserGrupID" class="form-control" required>
                  <?php foreach($list_grup as $g): ?>
                  <option value="<?= $g['UserGrupID'] ?>"><?= $g['UserGrup'] ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>Unit Kerja</label>
                <select name="UnitID" id="UnitID" class="form-control">
                  <option value="">-- Universal --</option>
                  <?php foreach($list_unit as $u): ?>
                  <option value="<?= $u['ID'] ?>">[<?= $u['Tipe'] ?>] <?= $u['Nama'] ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="HPTeknisi" id="HPTeknisi" class="form-control">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" name="simpan_user" class="btn btn-primary">Simpan Data</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAkses" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="user" method="post">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title">Hak Akses: <span id="namaUserAkses"></span></h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="IDTeknisi" id="AksesIDTeknisi">
          <table class="table table-sm table-hover">
            <thead>
              <tr>
                <th>Modul</th>
                <th class="text-center">Akses</th>
                <th class="text-center">CRUD</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($list_modul_all as $m): ?>
              <tr>
                <td><small class="badge badge-light"><?= $m['ModulGrup'] ?></small> <?= $m['Modul'] ?></td>
                <td class="text-center">
                  <input type="checkbox" name="modul_pilihan[]" value="<?= $m['ModulID'] ?>" id="mod_<?= $m['ModulID'] ?>" class="check-modul">
                </td>
                <td class="text-center">
                  <input type="checkbox" name="crud_<?= $m['ModulID'] ?>" value="Y" id="crud_<?= $m['ModulID'] ?>">
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="modal-footer"><button type="submit" name="update_akses" class="btn btn-info">Simpan Akses</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function tambahUser() {
    $('#modalTitle').text('Tambah Pengguna');
    $('#IDTeknisi').val('');
    $('#NamaTeknisi').val('');
    $('#NickTeknisi').val('');
    $('#HPTeknisi').val('');
    $('#PassTeknisi').attr('required', true);
    $('#helpPass').text('Wajib diisi untuk user baru.');
    $('#modalUser').modal('show');
}

function editUser(data) {
    $('#modalTitle').text('Edit Pengguna');
    $('#IDTeknisi').val(data.IDTeknisi);
    $('#NamaTeknisi').val(data.NamaTeknisi);
    $('#NickTeknisi').val(data.NickTeknisi);
    $('#HPTeknisi').val(data.HPTeknisi);
    $('#UserGrupID').val(data.UserGrupID);
    $('#UnitID').val(data.UnitID);
    $('#PassTeknisi').attr('required', false);
    $('#helpPass').text('Kosongkan jika tidak ingin mengganti password.');
    $('#modalUser').modal('show');
}

function kelolaAkses(user) {
    if (!user || !user.IDTeknisi) return;

    $('#namaUserAkses').text(user.NamaTeknisi);
    $('#AksesIDTeknisi').val(user.IDTeknisi);
    
    // Reset status checkbox
    $('.check-modul').prop('checked', false);
    $('input[id^="crud_"]').prop('checked', false);
    
    $.ajax({
        // Menggunakan path yang lebih aman
        url: 'modul/user/get_akses.php', 
        type: 'GET',
        data: { id: user.IDTeknisi },
        dataType: 'json',
        cache: false, // Tambahkan ini agar browser tidak menyimpan cache lama
        success: function(response) {
            if(Array.isArray(response)) {
                response.forEach(function(item) {
                    $('#mod_' + item.ModulID).prop('checked', true);
                    if (item.Crud === 'Y') {
                        $('#crud_' + item.ModulID).prop('checked', true);
                    }
                });
            }
            $('#modalAkses').modal('show');
        },
        error: function(xhr, status, error) {
            // Debugging otomatis jika gagal lagi
            console.error("AJAX Error:", xhr.responseText);
            alert("Gagal memuat data akses. Cek tab Network di Inspect Element.");
        }
    });
}
</script>