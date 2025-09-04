<?php
    include('function.php');

   // $id=$_POST['id'];
    $nama_warna=$_POST['nama_warna'];

    $query="INSERT INTO tb_warna value(null,'$nama_warna')";
    $sql = mysqli_query($conn,$query);
    //echo "input data berhasil";
    header("location:index.php");

?>