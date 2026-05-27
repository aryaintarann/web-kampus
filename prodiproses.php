<?php
    include 'koneksi.php';//kode untuk mengkonekin database ke web

    $namaprodi=$_POST["namaprodi"];

    $query="SELECT * FROM tbprodi WHERE nama_prodi='$namaprodi'";//kode untuk memanggil data pada tabel buku
    $result=mysqli_query($koneksi, $query);//kode untuk menjalankan sql
    $cek=mysqli_num_rows($result);//kode untuk mengecek apakah data ada pada tabel
    if($cek<0){
        echo "Maaf Data Prodi sudah ada";
        header("location: tambahprodi.php");
    }
    else{
        $query2="INSERT INTO tbprodi (nama_prodi) VALUES ('".$namaprodi."')";//kode untuk memasukan data buku baru kedalam database
        $result2=mysqli_query($koneksi, $query2);//kode untuk menjalankan sql
        if($result2){
            header("location: prodi.php");
        }
        else{
            echo "Gagal Upload Data Prodi";
            header("location: tambahprodi.php");
        }
    }
?>