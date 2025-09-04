<!DOCTYPE html>
<html>

<head>
      <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Barang Masuk</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
    </head>
</head>

<body>
    <div class="jumbotron text-center">
        <h1>EDIT DATA USER</h1>
        <p>Masukan data terbaru</p>
    </div>

    <div class = "container mt-4">
        <div class = "row">
            <div class = col-md-6>
                <img src = "images/yellow.png">
            </div>
            <div class = col-md-6>

                <?php
                    include("function.php");
                    $xno=$_GET['no'];
                    $sql="select * from tb_jenis where id='$xno'";
                    $query=mysqli_query($conn, $sql);
                    while($data=mysqli_fetch_array($query)){
                
                ?>

                <form action = "edit_data.php" method = "POST" name = "stockbarang">
                <div class = "input-group mb-3">
                    <div class ="input-group-prepend">
                        <span class = "input-group-text">jenis</span>
                    </div>
                    <input type="hidden" class="form-control" name="id" value="<?php echo $data['id']; ?>" required>
                    <input type="text" class="form-control" name="jenis" value="<?php echo $data['jenis']; ?>" required>
                </div>
                <div class="input-group mb-3">
                    <div class ="input-group-prepend">
                        <span class="input-group-text">deskripsi</span>
                    </div>
                    <input type="text" class="form-control" name="deskripsi" value="<?php echo $data['deskripsi']; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">UPDATE</button>
                </form>
                <?php
                    }
                ?>
            </div>
        </div>
    </div>
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
</body>
</html>