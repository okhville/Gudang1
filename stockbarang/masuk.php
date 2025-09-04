<?php
require 'function.php';
require 'cek.php';
if(isset($_POST['addnewbarang'])){
    $id_supplier = $_POST['id_supplier'];
    $id_jenis = $_POST['id_jenis'];
    $id_barang = $_POST['id_barang'];
    $id_warna = $_POST['id_warna'];
    $stok = $_POST['stok'];
    $tanggal = $_POST['tanggal'];
    // Cek apakah barang sudah ada di tb_barang
    $cekBarang = mysqli_query($conn, "SELECT * FROM tb_barang WHERE id_barang='$id_barang'");
    if(mysqli_num_rows($cekBarang) > 0){
        // Barang sudah ada, update stok
        $row = mysqli_fetch_assoc($cekBarang);
        $stokBaru = $row['stok'] + $stok;
        $updateStok = mysqli_query($conn, "UPDATE tb_barang SET stok='$stokBaru' WHERE id_barang='$id_barang'");
        if(!$updateStok){
            echo "Gagal update stok: " . mysqli_error($conn);
            exit;
         }
    } else {
        // Barang belum ada, insert baru ke tb_barang
        // Jika kolom 'barang' wajib, sesuaikan input form dan query ini
        $insertBarang = mysqli_query($conn, "INSERT INTO tb_barang (id_jenis, barang, id_warna, id_supplier, stok) VALUES ('$id_jenis', '', '$id_warna', '$id_supplier', '$stok')");
        if(!$insertBarang){
            echo "Gagal insert barang: " . mysqli_error($conn);
            exit;
        }
        $id_barang = mysqli_insert_id($conn);
    }
    // Insert ke tb_barang_masuk
    $insertMasuk = mysqli_query($conn, "INSERT INTO tb_barang_masuk (id_jenis, id_barang, id_supplier, jml_masuk, tanggal) VALUES ('$id_jenis', '$id_barang', '$id_supplier', '$stok', '$tanggal')");
    if($insertMasuk){
        header('location:masuk.php');
        exit;
    } else {
        echo "Gagal insert barang masuk: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Barang Masuk</title>
    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
    <style>
    /* Modal show tanpa JS */
    .modal.show {
      display: block;
      background: rgba(0,0,0,0.5);
    }
    </style>
</head>
<body class="sb-nav-fixed">
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand" href="index.php">GUDANG</a>
    <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button>
    <ul class="navbar-nav ml-auto ml-md-0">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="userDropdown" href="#" role="button" data-toggle="dropdown"
               aria-haspopup="true" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="#">Settings</a>
                <a class="dropdown-item" href="#">Activity Log</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="logout.php">Logout</a>
            </div>
        </li>
    </ul>
</nav>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Core</div>
                    <a class="nav-link" href="index.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Stock Barang
                    </a>
                    <a class="nav-link active" href="masuk.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Barang Masuk
                    </a>
                    <a class="nav-link" href="keluar.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Barang Keluar
                    </a>
                    <a class="nav-link" href="logout.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Logout
                    </a>
                    <div class="sb-sidenav-menu-heading">Input</div>
                    <a class="nav-link" href="input_karyawan.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                        Input Karyawan
                    </a>
                    <a class="nav-link" href="input_warna.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                        Input Warna
                    </a>
                    <a class="nav-link" href="input_jenis.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                        Input Jenis
                    </a>
                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Logged in as:</div>
                Lunera
            </div>
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Barang Masuk</h1>
                <div class="card mb-4">
                    <div class="card-header">
                        <!-- Tombol tambah barang buka modal tambah -->
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                            Tambah Barang
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Supplier</th>
                                    <th>Jenis</th>
                                    <th>Barang</th>
                                    <th>Warna</th>
                                    <th>Stok</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                 $query = "SELECT bm.id_masuk, s.supplier, j.jenis, b.barang, w.nama_warna, bm.jml_masuk, bm.tanggal
                                    FROM tb_barang_masuk bm
                                    LEFT JOIN tb_supplier s ON bm.id_supplier = s.id_supplier
                                    LEFT JOIN tb_jenis j ON bm.id_jenis = j.id_jenis
                                    LEFT JOIN tb_barang b ON bm.id_barang = b.id_barang
                                    LEFT JOIN tb_warna w ON b.id_warna = w.id_warna
                                    ORDER BY bm.tanggal DESC";
                            $result = mysqli_query($conn, $query);
                            if($result){
                                while($row = mysqli_fetch_assoc($result)){
                                    echo "<tr>";
                                    echo "<td>" . $row['id_masuk'] . "</td>";
                                    echo "<td>" . htmlspecialchars($row['supplier']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['barang']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['nama_warna']) . "</td>";
                                    echo "<td>" . $row['jml_masuk'] . "</td>";
                                    echo "<td>" . $row['tanggal'] . "</td>";
                                    echo "</tr>";
                                  }
                                } else {
                                    echo "<tr><td colspan='8'>Data tidak ditemukan</td></tr>";
                                    }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">Copyright &copy; Your Website 2020</div>
                    <div>
                        <a href="#">Privacy Policy</a>
                        &middot;
                        <a href="#">Terms &amp; Conditions</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Tambah Barang Masuk</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">  
        <div class="form-group">
          <label>Supplier</label>
          <select name="id_supplier" class="form-control" required>
             <option value="">-- Pilih Supplier --</option>
              <?php
              $supplier = mysqli_query($conn, "SELECT * FROM tb_supplier");
              while ($s = mysqli_fetch_assoc($supplier)) { 
              $selected = ($s['id_supplier'] == $editData['id_supplier']) ? 'selected' : ''; 
              echo "<option value='" . $s['id_supplier'] . "' $selected>" . htmlspecialchars($s['supplier']) . "</option>"; 
              } 
              ?> 
            </select>
          </div>

          <div class="form-group">
            <label>Jenis</label>
            <select name="id_jenis" class="form-control" required>
              <option value="">-- Pilih Jenis --</option>
              <?php
              $jenis = mysqli_query($conn, "SELECT * FROM tb_jenis");
              while ($j = mysqli_fetch_assoc($jenis)) {
                  echo "<option value='" . $j['id_jenis'] . "'>" . htmlspecialchars($j['jenis']) . "</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Nama Barang</label>
            <select name="id_barang" class="form-control" required>
              <option value="">-- Pilih Barang --</option>
              <?php
              $barang = mysqli_query($conn, "SELECT * FROM tb_barang");
              while ($b = mysqli_fetch_assoc($barang)) {
                  echo "<option value='" . $b['id_barang'] . "'>" . htmlspecialchars($b['barang']) . "</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Warna</label>
            <select name="id_warna" class="form-control" required>
              <option value="">-- Pilih Warna --</option>
              <?php
              $warna = mysqli_query($conn, "SELECT * FROM tb_warna");
              while ($w = mysqli_fetch_assoc($warna)) {
                  echo "<option value='" . $w['id_warna'] . "'>" . htmlspecialchars($w['nama_warna']) . "</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="stok" class="form-control" min="1" required>
          </div>

          <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
          </div>
      </div>
      <div class="modal-footer">
          <button type="submit" name="addnewbarang" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<?php if ($editData): ?>
<!-- Modal Edit Barang (tampil otomatis jika ada ?id=...) -->
<div class="modal fade show" id="editModal" tabindex="-1" style="display:block;" aria-modal="true" role="dialog">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" action="masuk.php">
      <div class="modal-header">
        <h5 class="modal-title">Edit Barang Masuk</h5>
        <a href="masuk.php" class="close">&times;</a>
      </div>
      <div class="modal-body">
          <input type="hidden" name="id" value="<?= htmlspecialchars($editData['id']) ?>">

          <div class="form-group">
            <label>Supplier</label>
            <select name="id_supplier" class="form-control" required>
              <option value="">-- Pilih Supplier --</option>
              <?php
              $supplier = mysqli_query($conn, "SELECT * FROM tb_supplier");
              while ($s = mysqli_fetch_assoc($supplier)) {
                  $selected = ($s['id_supplier'] == $editData['id_supplier']) ? 'selected' : '';
                  echo "<option value='" . $s['id_supplier'] . "' $selected>" . htmlspecialchars($s['supplier']) . "</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Jenis</label>
            <select name="id_jenis" class="form-control" required>
              <option value="">-- Pilih Jenis --</option>
              <?php
              $jenis = mysqli_query($conn, "SELECT * FROM tb_jenis");
              while ($j = mysqli_fetch_assoc($jenis)) {
                  $selected = ($j['id_jenis'] == $editData['id_jenis']) ? 'selected' : '';
                  echo "<option value='" . $j['id_jenis'] . "' $selected>" . htmlspecialchars($j['jenis']) . "</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Nama Barang</label>
            <select name="id_barang" class="form-control" required>
              <option value="">-- Pilih Barang --</option>
              <?php
              $barang = mysqli_query($conn, "SELECT * FROM tb_barang");
              while ($b = mysqli_fetch_assoc($barang)) {
                  $selected = ($b['id_barang'] == $editData['id_barang']) ? 'selected' : '';
                  echo "<option value='" . $b['id_barang'] . "' $selected>" . htmlspecialchars($b['barang']) . "</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Warna</label>
            <select name="id_warna" class="form-control" required>
              <option value="">-- Pilih Warna --</option>
              <?php
              $warna = mysqli_query($conn, "SELECT * FROM tb_warna");
              while ($w = mysqli_fetch_assoc($warna)) {
                  $selected = ($w['id_warna'] == $editData['id_warna']) ? 'selected' : '';
                  echo "<option value='" . $w['id_warna'] . "' $selected>" . htmlspecialchars($w['nama_warna']) . "</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="stok" class="form-control" min="1" value="<?= htmlspecialchars($editData['stok']) ?>" required>
          </div>

          <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($editData['tanggal']) ?>" required>
          </div>
      </div>
      <div class="modal-footer">
          <button type="submit" name="updatebarang" class="btn btn-primary">Update</button>
          <a href="masuk.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
<!-- Overlay untuk modal -->
<div class="modal-backdrop fade show"></div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/datatables-demo.js"></script>
</body>
</html>