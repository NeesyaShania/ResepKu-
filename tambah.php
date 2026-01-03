<?php
session_start();
include 'koneksi.php';

// Cek Login: Hanya member yang boleh nambah resep
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $bahan = $_POST['bahan'];
    $langkah = $_POST['langkah'];
    
    // AMBIL ID USER YANG SEDANG LOGIN
    $id_user = $_SESSION['id_user']; 

    // Upload Gambar
    $nama_file = $_FILES['gambar']['name'];
    $source = $_FILES['gambar']['tmp_name'];
    $folder = './gambar/';
    move_uploaded_file($source, $folder . $nama_file);

    // Query Insert (Perhatikan ada kolom user_id)
    $query = "INSERT INTO resep (judul, bahan, langkah, gambar, user_id) VALUES ('$judul', '$bahan', '$langkah', '$nama_file', '$id_user')";
    
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Resep Berhasil Disimpan!'); window.location='index.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Resep</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="card p-4 shadow-sm" style="max-width: 600px; margin: auto;">
            <h3 class="mb-4">Tulis Resep Barumu</h3>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Masakan</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Bahan-bahan</label>
                    <textarea name="bahan" class="form-control" rows="5" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Langkah Pembuatan</label>
                    <textarea name="langkah" class="form-control" rows="5" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Foto Masakan</label>
                    <input type="file" name="gambar" class="form-control">
                </div>
                <button type="submit" name="submit" class="btn btn-success w-100">Bagikan Resep</button>
                <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>