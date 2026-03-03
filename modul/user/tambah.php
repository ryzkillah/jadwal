<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $db->prepare("DELETE FROM unit WHERE UnitID = ?");
    $stmt->execute([$id]);
    echo "<script>location.href='unit';</script>";
}

$units = $db->query("SELECT * FROM unit ORDER BY UnitID DESC")->fetchAll();
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Master Unit / Fakultas</h1></div>
                <div class="col-sm-6 text-right">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
                        <i class="fas fa-plus"></i> Tambah Unit
                    </button>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="card card-outline card-primary">
            <div class="card-body">
                <table class="table table-bordered table-striped datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Unit</th>
                            <th>Singkatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($units as $u): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($u['NamaUnit']) ?></td>
                            <td><span class="badge badge-secondary"><?= htmlspecialchars($u['Singkatan']) ?></span></td>
                            <td>
                                <a href="?hapus=<?= $u['UnitID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus unit ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>