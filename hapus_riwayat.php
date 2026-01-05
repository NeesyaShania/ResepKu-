<?php
session_start();
include 'koneksi.php';

// Cek Login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// Hapus hanya riwayat milik user yang sedang login
$query = "DELETE FROM riwayat_pencarian WHERE user_id = '$id_user'";
$hapus = mysqli_query($conn, $query);

if($hapus){
    // Kembali ke index
    header("location:index.php");
} else {
    echo "Gagal menghapus riwayat.";
}
?>