<?php
session_start();


$conn = mysqli_connect("localhost", "root","","stockbarang");


if(isset($_POST['addnewbarang'])){
    $id_karyawan= $_POST['id_karyawan'];
    $id_jenis= $_POST['id_jenis'];
    $id_barang= $_POST['id_barang'];
    $id_warna= $_POST['id_warna'];
    $stok= $_POST['stok'];
    $tanggal= $_POST['tanggal'];

    $addtotable = mysqli_query($conn, "INSERT INTO tb_barang_keluar(id_karyawan,id_jenis,id_barang,id_warna,stok,tanggal) values('$id_karyawan','$id_jenis','$id_barang','$id_warna','$stok','$tanggal')");
    if($addtotable){
        header('location:masuk.php');
    } else {
        echo 'Gagal';
        header('location:index.php');
    }
}

?>