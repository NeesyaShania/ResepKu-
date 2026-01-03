<?php
//konfigurasi database
$host = "localhost";
$user = "root";
$password = ""; 
$db = "db_resep";

//melakukan koneksi
$conn = mysqli_connect($host, $user, $password, $db);

//cek koneksi
if(!$conn){
    die("koneksi Gagal : " . mysqli_connect_error());
}
?>