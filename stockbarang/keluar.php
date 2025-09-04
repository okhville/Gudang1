<?php
require 'function.php';
require 'cek.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Barang Keluar</title>
    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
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
                    <a class="nav-link" href="masuk.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Barang Masuk
                    </a>
                    <a class="nav-link active" href="keluar.php">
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
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Barang Keluar</h1>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table mr-1"></i>
                        Form Input Barang Keluar
                    </div>
                    <div class="card-body">
                        <form action="barang_keluar.php" method="POST">
                            <div class="form-group">
                                <label>Pengambil (Karyawan)</label>
                                <select name="id_karyawan" class="form-control" required>
                                    <option value="">-- Pilih Karyawan --</option>
                                    <?php
                                    $karyawan = mysqli_query($conn, "SELECT * FROM tb_karyawan");
                                    while ($k = mysqli_fetch_assoc($karyawan)) {
                                        echo "<option value='" . $k['id_karyawan'] . "'>" . htmlspecialchars($k['nama']) . "</option>";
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
                            <button type="submit" name="addtotable" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table mr-1"></i>
                        Tabel Barang Keluar
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Karyawan</th>
                                    <th>Jenis</th>
                                    <th>Nama Barang</th>
                                    <th>Warna</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $query = "
                                    SELECT
                                        bk.id_keluar,
                                        k.nama AS nama_karyawan,
                                        j.jenis,
                                        b.barang AS nama_barang,
                                        w.nama_warna,
                                        bk.stok,
                                        bk.tanggal
                                    FROM tb_barang_keluar bk
                                    JOIN tb_karyawan k ON bk.id_karyawan = k.id_karyawan
                                    JOIN tb_jenis j ON bk.id_jenis = j.id_jenis
                                    JOIN tb_barang b ON bk.id_barang = b.id_barang
                                    JOIN tb_warna w ON bk.id_warna = w.id_warna
                                    ORDER BY bk.tanggal DESC
                                ";

                                $result = mysqli_query($conn, $query);
                                if (!$result) {
                                    echo "<tr><td colspan='8'>Error: " . mysqli_error($conn) . "</td></tr>";
                                } else {
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $no++ . "</td>";
                                        echo "<td>" . htmlspecialchars($row['nama_karyawan']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['nama_warna']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['stok']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['tanggal']) . "</td>";
                                        echo "<td align='center'>";
                                        echo "<a href='edit.php?id=" . $row['id_keluar'] . "' class='btn btn-warning btn-sm mr-1'>EDIT</a>";
                                        echo "<a href='hapus.php?id=" . $row['id_keluar'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">DELETE</a>";
                                        echo "</td>";
                                        echo "</tr>";
                                    }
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

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/datatables-demo.js"></script>
</body>
<!-- The Modal -->
  <div class="modal" id="myModal">
    <div class="modal-dialog">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Modal Heading</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
    <form method = "POST">
        <div class="modal-body">
            <input type = "text" name="id_karyawan" placeholder="Nama Karyawan" class="form-control">
            <br>
            <input type = "text" name="id_jenis" placeholder="Jenis" class="form-control">
            <br>
            <input type = "text" name="id_barang" placeholder="Nama Barang" class="form-control">
            <br>
            <input type = "text" name="id_warna" placeholder="Nama Warna" class="form-control">
            <br>
            <input type = "number" name="stok" placeholder="Jumlah" class="form-control">
            <br>
            <input type = "date" name="tanggal" placeholder="Tanggal" class="form-control">
            <br>
            <button type= "submit" class="btn btn-primary" name="addnewbarang">Simpan</button>
        </div>
    </form>    
      </div>
    </div>
  </div>
</html>