<?php
    include ("function.php");
    $xno = $_GET['id'];
    $sql="DELETE FROM tb_jenis where id_jenis='$xno'";
    mysqli_query($conn,$sql);   
    header("location:input_jenis.php");

?>