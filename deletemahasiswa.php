<?php
    include 'koneksi.php';

    $id_mah=$_GET['id'];

    $query="DELETE FROM tbmahasiswa WHERE id=$id_mah";
    $sql=mysqli_query($koneksi, $query);
    if($sql){
        header("location: index.php");
    }
    else{
        echo "Maaf, Mahasiswa Gagal Dihapus";
        echo "<br><a href='index.php'>Kembali Ke Halaman Index</a>";
    }
?>