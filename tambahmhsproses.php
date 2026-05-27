<?php
    include 'koneksi.php';//kode untuk mengkonekin database ke web

    $nim=$_POST["nim"];
    $nama=$_POST["nama"];
    $jk=$_POST["jk"];
    $lahir=$_POST["lahir"];
    $tgllahir=$_POST["tgllahir"];
    $alamat=$_POST["alamat"];
    $email=$_POST["email"];
    $telp=$_POST["telp"];
    $angkatan=$_POST["angkatan"];

    $query="SELECT * FROM tbmahasiswa WHERE nim='$nim'";//kode untuk memanggil data pada tabel buku
    $result=mysqli_query($koneksi, $query);//kode untuk menjalankan sql
    $cek=mysqli_num_rows($result);//kode untuk mengecek apakah data ada pada tabel
    if($cek<0){
        echo "Maaf Data mahasiswa sudah ada";
        header("location: tambahmahasiswa.php");
    }
    else{
        $query2="INSERT INTO tbmahasiswa (nim, nama, jk, tmp_lahir, tgl_lahir, alamat, email, telp, angkatan) VALUES ('".$nim."', '".$nama."', '".$jk."', '".$lahir."', '".$tgllahir."', '".$alamat."', '".$email."', '".$telp."', '".$angkatan."')";//kode untuk memasukan data buku baru kedalam database
        $result2=mysqli_query($koneksi, $query2);//kode untuk menjalankan sql
        if($result2){
            header("location: index.php");
        }
        else{
            echo "Gagal Upload Data Mahasiswa";
            header("location: tambahmahasiswa.php");
        }
    }
?>