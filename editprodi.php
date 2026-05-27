<?php
    include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <!--Booststrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="main.css">
</head>
<body>
    <div class="konten">
        <div class="card" style="width: 30%; margin-left: 450px; margin-top: 50px; border-radius: 10px">
            <div class="card-body" style="align-items: center; text-align: center;"><h1>EDIT PRODI</h1></div>
            <div class="card-body" style="align-items: center; text-align: center;">
            <?php
            $id = $_GET['id'];//kode untuk mendapatkan id
            $query = mysqli_query($koneksi, "SELECT * FROM tbprodi WHERE id='$id'");//kode untuk memanggil data pada tabel buku
            while($result=mysqli_fetch_array($query)){//kode perulangan untuk menampilkan data table
            ?>
            <form action="editprodiproses.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $id?>"><!--kode untuk memanggil idr-->
                    <h6>Nama Prodi</h6>
                    <input type="text" name="namaprodi" id="" value="<?php echo $result["nama_prodi"]; ?>">
                    <br> <br>
                    <button type="submit" class="btn btn-primary">EDIT</button>
                    <button type="reset" class="btn btn-danger">RESET</button>
                </form>
            <?php } ?>
            </div>
        </div>
    </div><!--konten-->
</body>
</html>