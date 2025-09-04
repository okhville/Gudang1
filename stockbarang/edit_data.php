<?php
    include('function.php');

    $jenis=$_POST['jenis'];
    $deskripsi=$_POST['deskripsi'];

    $query="UPDATE tb_jenis SET jenis='$jenis', deskripsi='$deskripsi', where id='$no'";
    $sql = mysqli_query($conn, $query);
    echo "Update data berhasil";
    header("location:index.php");

?>