<?php
    include('function.php');

   // $id=$_POST['id'];
    $jenis=$_POST['jenis'];
    $deskripsi=$_POST['deskripsi'];

    $query="INSERT INTO tb_jenis value(null,'$jenis','$deskripsi')";
    $sql = mysqli_query($conn,$query);
    //echo "input data berhasil";
    header("location:index.php");

?>