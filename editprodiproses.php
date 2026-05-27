<?php
    include 'koneksi.php';//kode untuk konek in database ke web

    $id=$_POST["id"];//variabel untuk id
    $namaprodi=$_POST["namaprodi"];

    $query="UPDATE tbprodi SET nama_prodi='$namaprodi' WHERE id='$id'";//kode untuk mengupdate data pada database
    $sql=mysqli_query($koneksi, $query);//untuk menjalankan sql diatas
    if($sql){//percabangan untuk sql
        header("location: prodi.php");
    }
    else{
        header("location: editprodi.php");
    }
?>