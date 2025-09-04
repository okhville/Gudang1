<?php
require 'function.php'; 
require 'cek.php';      

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_karyawan = $_POST['id_karyawan'];
    $id_jenis = $_POST['id_jenis'];
    $id_barang = $_POST['id_barang'];
    $id_warna = $_POST['id_warna'];
    $stok = $_POST['stok'];
    $tanggal = $_POST['tanggal'];

    $query = "INSERT INTO tb_barang_keluar (id_karyawan, id_jenis, id_barang, id_warna, stok, tanggal) 
              VALUES (?, ?, ?, ?, ?, ?)";

    // Gunakan prepared statement untuk keamanan
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "iiiiss", $id_karyawan, $id_jenis, $id_barang, $id_warna, $stok, $tanggal);
        $exec = mysqli_stmt_execute($stmt);
        if ($exec) {
            // Redirect ke halaman keluar.php setelah sukses simpan
            header("Location: keluar.php");
            exit;
        } else {
            echo "Gagal menyimpan data: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Gagal menyiapkan query: " . mysqli_error($conn);
    }
} else {
   
    header("Location: keluar.php");
    exit;
}
?>