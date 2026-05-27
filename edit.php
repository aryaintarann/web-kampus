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
            <div class="card-body" style="align-items: center; text-align: center;"><h1>EDIT MAHASISWA</h1></div>
            <div class="card-body" style="align-items: center; text-align: center;">
            <?php
            $id = $_GET['id'];//kode untuk mendapatkan id
            $query = mysqli_query($koneksi, "SELECT * FROM tbmahasiswa WHERE id='$id'");//kode untuk memanggil data pada tabel buku
            while($result=mysqli_fetch_array($query)){//kode perulangan untuk menampilkan data table
            ?>
            <form action="editproses.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $id?>"><!--kode untuk memanggil idr-->
                    <h6>NIM</h6>
                    <input type="text" name="nim" id="" value="<?php echo $result["nim"]; ?>">
                    <h6>Nama Lengkap</h6>
                    <input type="text" name="nama" id="" value="<?php echo $result["nama"]; ?>">
                    <h6>Jenis Kelamin</h6>
                    <input type="radio" name="jk" id="" value="L">L
                    <input type="radio" name="jk" id="" value="P">P
                    <h6>Tempat Lahir</h6>
                    <input type="text" name="lahir" id="" value="<?php echo $result["tmp_lahir"]; ?>">
                    <h6>Tanggal Lahir</h6>
                    <input type="date" name="tgllahir" id="">
                    <h6>Alamat</h6>
                    <input type="text" name="alamat" id="" value="<?php echo $result["alamat"]; ?>">
                    <h6>Email</h6>
                    <input type="text" name="email" id="" value="<?php echo $result["email"]; ?>">
                    <h6>Telp</h6>
                    <input type="number" name="telp" id="" value="<?php echo $result["telp"]; ?>">
                    <h6>Angkatan</h6>
                    <input type="number" name="angkatan" id="" value="<?php echo $result["angkatan"]; ?>">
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