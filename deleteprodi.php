<?php
    include 'koneksi.php';

    $id_prod=$_GET['id'];

    $query="DELETE FROM tbmahasiswa WHERE id=$id_mprod";
    $sql=mysqli_query($koneksi, $query);
    if($sql){
        header("location: prodi.php");
    }
    else{
        echo "Maaf, Prodi Gagal Dihapus";
        echo "<br><a href='prodi.php'>Kembali Ke Halaman Prodi</a>";
    }
?>