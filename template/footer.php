<?php
defined('BASEPATH') or exit('Akses langsung tidak diizinkan!');
?>
  <footer class="main-footer">
    <strong>Copyright &copy; <?= date('Y') ?> <a href="#">Tim IT UMMAT</a>.</strong>
    Hak Cipta Dilindungi.
    <div class="float-right d-none d-sm-inline-block">
      <b>Versi</b> 1.0.0
    </div>
  </footer>

</div>
<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="assets/dist/js/adminlte.min.js"></script>

<script>
  $(function () {
    // OTOMATIS: Jika ada tabel HTML yang diberi class "datatable", 
    // langsung ubah menjadi DataTables interaktif yang responsif.
    if ($('.datatable').length > 0) {
        $('.datatable').DataTable({
          "paging": true,
          "lengthChange": true,
          "searching": true,
          "ordering": true,
          "info": true,
          "autoWidth": false,
          "responsive": true,
          "language": {
              "url": "assets/json/id.json" // Bahasa Indonesia
          }
        });
    }
  });
</script>
</body>
</html>