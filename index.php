<?php
    include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <!--Booststrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="main.css">
</head>
<body>
<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="prodi.php">Daftar Prodi</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="kontenn" style="padding-top: 10px;">
    <h3 style="text-align: center;">DATA MAHASISWA</h3>
    <a href="tambahmahasiswa.php" class="btn btn-primary" style="margin-bottom: 10px; margin-left:50px;">Tambah Data</a>
    <input type="text" name="p" id="" placeholder="Cari Mahasiswa">
    <table class="table table-striped">
        <tr align="center">
            <td>No</td>
            <td>ID</td>
            <td>NIM</td>
            <td>Nama Lengkap</td>
            <td>Jenis Kelamin</td>
            <td>Tempat Lahir</td>
            <td>Tanggal Lahir</td>
            <td>Alamat</td>
            <td>Email</td>
            <td>Telp</td>
            <td>Angkatan</td>
            <td>Action</td>
        </tr>
        <?php
            $query = mysqli_query($koneksi, "SELECT * FROM tbmahasiswa");
            $no=1;//untuk menampilkan angka dari 1
            while($result=mysqli_fetch_array($query)){//untuk menampikan data secara berulang
        ?>
        <tr align="center">
            <td><?php echo $no++?></td><!--kode untuk menampilkan angka secara bertambah-->
            <td><?php echo $result['id'];?></td>
            <td><?php echo $result['nim'];?> </td>
            <td><?php echo $result['nama'];?></td>
            <td><?php echo $result['jk'];?></td>
            <td><?php echo $result['tmp_lahir'];?></td>
            <td><?php echo $result['tgl_lahir'];?></td>
            <td><?php echo $result['alamat'];?></td>
            <td><?php echo $result['email'];?></td>
            <td><?php echo $result['telp'];?></td>
            <td><?php echo $result['angkatan'];?></td> 
            <td><a href="edit.php?id=<?php echo $result['id']; ?>" class="btn btn-success">Edit</a> | <a href="deletemahasiswa.php?id=<?php echo $result['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin Hapus?')">Hapus</a></td>
            <!--kode untuk memanggil id buku agar bisa masuk ke edit dan hapus-->
        </tr>
        <?php
            }
        ?>
    </table>
</div><!--kontenn-->
</body>
</html>
