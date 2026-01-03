<?php
session_start();
include 'koneksi.php';

// Cek Login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:login.php");
    exit();
}

$id = $_GET['id'];

// --- KEAMANAN ---
// Cek dulu siapa pemilik resep ini sebelum dihapus
$cek = mysqli_query($conn, "SELECT user_id FROM resep WHERE id = '$id'");
$row = mysqli_fetch_array($cek);

// Jika ID User login BEDA dengan pemilik resep
if($_SESSION['id_user'] != $row['user_id']){
    echo "<script>alert('Anda tidak berhak menghapus resep ini!'); window.location='index.php';</script>";
    exit();
}
// ----------------

// Jika lolos pengecekan, baru hapus
$query = "DELETE FROM resep WHERE id = '$id'";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "<script>alert('Resep Terhapus!'); window.location='index.php';</script>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>