<?php
// KEAMANAN: Cegah akses langsung
defined('BASEPATH') or exit('Akses langsung tidak diizinkan!');

// ==========================================
// 1. LOGIKA PROSES (CREATE, UPDATE, DELETE)
// ==========================================

// A. PROSES GRUP MODUL
if (isset($_POST['simpan_grup'])) {
    $id_grup = $_POST['ModulGrupID'];
    $nama    = htmlspecialchars($_POST['ModulGrup']);
    $urutan  = (int)$_POST['UrutanGrup'];

    if (empty($id_grup)) {
        $db->prepare("INSERT INTO modul_grup (ModulGrup, Urutan) VALUES (?, ?)")->execute([$nama, $urutan]);
    } else {
        $db->prepare("UPDATE modul_grup SET ModulGrup=?, Urutan=? WHERE ModulGrupID=?")->execute([$nama, $urutan, $id_grup]);
    }
    echo "<script>location.href='set-modul';</script>"; exit;
}

// B. PROSES MODUL
if (isset($_POST['simpan_modul'])) {
    $id_modul = $_POST['ModulID'];
    $grup_id  = $_POST['ModulGrupID'];
    $nama     = htmlspecialchars($_POST['Modul']);
    $nick     = htmlspecialchars($_POST['NickModul']);
    $path     = htmlspecialchars($_POST['Path']);
    $urutan   = (int)$_POST['UrutanModul'];

    // Proteksi agar tidak menginput 'modul' yang bikin Forbidden
    if($nick == 'modul') $nick = 'daftar-modul';

    if (empty($id_modul)) {
        $db->prepare("INSERT INTO modul (ModulGrupID, Modul, NickModul, Path, Urutan) VALUES (?, ?, ?, ?, ?)")
           ->execute([$grup_id, $nama, $nick, $path, $urutan]);
    } else {
        $db->prepare("UPDATE modul SET ModulGrupID=?, Modul=?, NickModul=?, Path=?, Urutan=? WHERE ModulID=?")
           ->execute([$grup_id, $nama, $nick, $path, $urutan, $id_modul]);
    }
    echo "<script>location.href='set-modul';</script>"; exit;
}

// C. PROSES HAPUS
if (isset($_GET['hapus_grup'])) {
    $db->prepare("DELETE FROM modul_grup WHERE ModulGrupID = ?")->execute([$_GET['hapus_grup']]);
    echo "<script>location.href='set-modul';</script>"; exit;
}
if (isset($_GET['hapus_modul'])) {
    $db->prepare("DELETE FROM modul WHERE ModulID = ?")->execute([$_GET['hapus_modul']]);
    echo "<script>location.href='set-modul';</script>"; exit;
}

// ==========================================
// 2. QUERY DATA
// ==========================================
$list_grup = $db->query("SELECT * FROM modul_grup ORDER BY Urutan ASC")->fetchAll();
$list_modul = $db->query("SELECT m.*, mg.ModulGrup FROM modul m 
                          JOIN modul_grup mg ON m.ModulGrupID = mg.ModulGrupID 
                          ORDER BY mg.Urutan ASC, m.Urutan ASC")->fetchAll();
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>Konfigurasi Navigasi</h1></div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        
        <div class="col-md-4">
          <div class="card card-outline card-success">
            <div class="card-header">
              <h3 class="card-title">Grup Modul</h3>
              <div class="card-tools">
                <button class="btn btn-xs btn-primary" onclick="tambahGrup()"><i class="fas fa-plus"></i></button>
              </div>
            </div>
            <div class="card-body p-0">
              <table class="table table-sm table-hover" id="tabel-grup">
                <thead class="bg-light">
                  <tr>
                    <th width="15%" class="text-center">Urt</th>
                    <th>Nama Grup</th>
                    <th width="25%" class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr onclick="filterModul('all')" style="cursor:pointer" class="bg-light" id="grup-all">
                    <td colspan="2"><strong><i class="fas fa-list mr-2"></i> Tampilkan Semua</strong></td>
                    <td class="text-center"><span class="badge badge-info"><?= count($list_modul) ?></span></td>
                  </tr>
                  <?php foreach ($list_grup as $g): ?>
                  <tr onclick="filterModul('<?= $g['ModulGrupID'] ?>')" class="row-grup" id="grup-<?= $g['ModulGrupID'] ?>" style="cursor:pointer">
                    <td class="text-center"><?= $g['Urutan'] ?></td>
                    <td><?= htmlspecialchars($g['ModulGrup']) ?></td>
                    <td class="text-center">
                      <button onclick="event.stopPropagation(); editGrup(<?= htmlspecialchars(json_encode($g)) ?>)" class="btn btn-xs btn-warning"><i class="fas fa-edit"></i></button>
                      <a href="set-modul?hapus_grup=<?= $g['ModulGrupID'] ?>" class="btn btn-xs btn-danger" onclick="event.stopPropagation(); return confirm('Hapus Grup?')"><i class="fas fa-trash"></i></a>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-md-8">
          <div class="card card-outline card-primary">
            <div class="card-header">
              <h3 class="card-title" id="judul-modul">Daftar Semua Modul</h3>
              <div class="card-tools">
                <button class="btn btn-sm btn-primary" onclick="tambahModul()"><i class="fas fa-plus"></i> Tambah Modul</button>
              </div>
            </div>
            <div class="card-body p-0">
              <table class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                  <tr>
                    <th>Grup</th>
                    <th>Nama Modul</th>
                    <th>Nick (URL)</th>
                    <th width="15%" class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody id="body-modul">
                  <?php foreach ($list_modul as $m): ?>
                  <tr class="item-modul" data-grup="<?= $m['ModulGrupID'] ?>">
                    <td><small class="badge badge-secondary"><?= htmlspecialchars($m['ModulGrup']) ?></small></td>
                    <td><?= htmlspecialchars($m['Modul']) ?></td>
                    <td><code><?= htmlspecialchars($m['NickModul']) ?></code></td>
                    <td class="text-center">
                      <button class="btn btn-xs btn-warning" onclick='editModul(<?= json_encode($m) ?>)'><i class="fas fa-edit"></i></button>
                      <a href="set-modul?hapus_modul=<?= $m['ModulID'] ?>" class="btn btn-xs btn-danger" onclick="return confirm('Hapus modul?')"><i class="fas fa-trash"></i></a>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

<div class="modal fade" id="modalGrup" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="set-modul" method="post">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="titleGrup">Tambah Grup</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="ModulGrupID" id="ModulGrupID">
          <div class="form-group">
            <label>Nama Grup Modul</label>
            <input type="text" name="ModulGrup" id="ModulGrup" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Urutan</label>
            <input type="number" name="UrutanGrup" id="UrutanGrup" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="simpan_grup" class="btn btn-success">Simpan Grup</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalModul" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="set-modul" method="post">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="titleModul">Tambah Modul</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="ModulID" id="ModulID">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Grup Modul</label>
                <select name="ModulGrupID" id="ModulGrupID_Select" class="form-control" required>
                  <?php foreach($list_grup as $lg): ?>
                  <option value="<?= $lg['ModulGrupID'] ?>"><?= $lg['ModulGrup'] ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>Nama Modul</label>
                <input type="text" name="Modul" id="Modul" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Nick Modul (Slug)</label>
                <input type="text" name="NickModul" id="NickModul" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Path File</label>
                <input type="text" name="Path" id="Path" class="form-control" placeholder="modul/folder/index.php" required>
              </div>
              <div class="form-group">
                <label>Urutan</label>
                <input type="number" name="UrutanModul" id="UrutanModul" class="form-control" required>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="simpan_modul" class="btn btn-primary">Simpan Modul</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function filterModul(grupId) {
    $('.row-grup, #grup-all').removeClass('bg-primary text-white');
    
    if (grupId === 'all') {
        $('#grup-all').addClass('bg-primary text-white');
        $('.item-modul').show();
        $('#judul-modul').text('Daftar Semua Modul');
    } else {
        $('#grup-' + grupId).addClass('bg-primary text-white');
        $('.item-modul').hide();
        $('.item-modul[data-grup="' + grupId + '"]').fadeIn();
        
        var namaGrup = $('#grup-' + grupId + ' td:nth-child(2)').text();
        $('#judul-modul').text('Modul: ' + namaGrup);
    }
}

function tambahGrup() {
    $('#titleGrup').text('Tambah Grup');
    $('#ModulGrupID').val('');
    $('#ModulGrup').val('');
    $('#UrutanGrup').val('0');
    $('#modalGrup').modal('show');
}

function editGrup(data) {
    $('#titleGrup').text('Edit Grup');
    $('#ModulGrupID').val(data.ModulGrupID);
    $('#ModulGrup').val(data.ModulGrup);
    $('#UrutanGrup').val(data.Urutan);
    $('#modalGrup').modal('show');
}

function tambahModul() {
    $('#titleModul').text('Tambah Modul');
    $('#ModulID').val('');
    $('#Modul').val('');
    $('#NickModul').val('');
    $('#Path').val('');
    $('#UrutanModul').val('0');
    
    // Cek jika sedang filter grup tertentu
    var activeId = $('.row-grup.bg-primary').attr('id');
    if(activeId) {
        $('#ModulGrupID_Select').val(activeId.replace('grup-', ''));
    }
    
    $('#modalModul').modal('show');
}

function editModul(data) {
    $('#titleModul').text('Edit Modul');
    $('#ModulID').val(data.ModulID);
    $('#ModulGrupID_Select').val(data.ModulGrupID);
    $('#Modul').val(data.Modul);
    $('#NickModul').val(data.NickModul);
    $('#Path').val(data.Path);
    $('#UrutanModul').val(data.Urutan);
    $('#modalModul').modal('show');
}
</script>