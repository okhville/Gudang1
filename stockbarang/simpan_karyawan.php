<?php
    include('function.php');

   // $id=$_POST['id'];
    $kode_karyawan=$_POST['kode_karyawan'];
    $nama=$_POST['nama'];
    $alamat=$_POST['alamat'];
    $telp=$_POST['telp'];
    
    $query="INSERT INTO tb_karyawan value(null,'$kode_karyawan','$nama','$alamat','$telp')";
    $sql = mysqli_query($conn,$query);
    //echo "input data berhasil";
    header("location:index.php");

?>