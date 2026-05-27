<?php
$host="localhost";//untuk konek ke localhost
$username="root";//untuk setting username
$password="";//untuk setting password
$database="db_kampusss";//untuk konek ke database

//membuat koneksi
$koneksi=mysqli_connect($host, $username, $password, $database);//untuk mengekonekan database ke web

//cek koneksi
if (!$koneksi) {
	//error
	die("Koneksi gagal: " .  mysqli_connect_error($koneksi));	
}
?>