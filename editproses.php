<?php
    include 'koneksi.php';//kode untuk konek in database ke web

    $id=$_POST["id"];//variabel untuk id
    $nim=$_POST["nim"];
    $nama=$_POST["nama"];
    $jk=$_POST["jk"];
    $lahir=$_POST["lahir"];
    $tgllahir=$_POST["tgllahir"];
    $alamat=$_POST["alamat"];
    $email=$_POST["email"];
    $telp=$_POST["telp"];
    $angkatan=$_POST["angkatan"];

    $query="UPDATE tbmahasiswa SET nim='$nim', nama='$nama',
    jk='$jk', tmp_lahir='$lahir', tgllahir='$tgllahir', alamat='$alamat', email='$email', telp='$telp', angkatan='$angkatan' WHERE id='$id'";//kode untuk mengupdate data pada database
    $sql=mysqli_query($koneksi, $query);//untuk menjalankan sql diatas
    if($sql){//percabangan untuk sql
        header("location: index.php");
    }
    else{
        header("location: edit.php");
    }
?>