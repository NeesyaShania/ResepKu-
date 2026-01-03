<?php
session_start();
include 'koneksi.php';

// 1. Cek Login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:login.php");
    exit();
}

$id = $_GET['id'];

// 2. Ambil data resep berdasarkan ID
$data = mysqli_query($conn, "SELECT * FROM resep WHERE id = '$id'");
$row = mysqli_fetch_array($data);

// 3. KEAMANAN: Cek apakah User yang login ADALAH Pemilik Resep?
// Jika ID User di session TIDAK SAMA dengan ID User di database resep
if($_SESSION['id_user'] != $row['user_id']){
    echo "<script>alert('Eits! Anda tidak berhak mengedit resep orang lain.'); window.location='index.php';</script>";
    exit(); // Stop script disini
}

// 4. Proses Update
if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $bahan = $_POST['bahan'];
    $langkah = $_POST['langkah'];
    $gambar_lama = $_POST['gambar_lama'];

    // Logika Ganti Gambar
    if ($_FILES['gambar']['name'] != "") {
        $nama_file = $_FILES['gambar']['name'];
        $source = $_FILES['gambar']['tmp_name'];
        $folder = './gambar/';
        move_uploaded_file($source, $folder . $nama_file);
        $query = "UPDATE resep SET judul='$judul', bahan='$bahan', langkah='$langkah', gambar='$nama_file' WHERE id='$id'";
    } else {
        $query = "UPDATE resep SET judul='$judul', bahan='$bahan', langkah='$langkah' WHERE id='$id'";
    }

    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Update Berhasil!'); window.location='index.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Resep</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="card p-4 shadow-sm" style="max-width: 600px; margin: auto;">
            <h3 class="mb-4 text-warning">Edit Resep</h3>
            
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="gambar_lama" value="<?php echo $row['gambar']; ?>">

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Masakan</label>
                    <input type="text" name="judul" class="form-control" value="<?php echo $row['judul']; ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Bahan-bahan</label>
                    <textarea name="bahan" class="form-control" rows="5" required><?php echo $row['bahan']; ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Langkah Pembuatan</label>
                    <textarea name="langkah" class="form-control" rows="5" required><?php echo $row['langkah']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Foto Masakan</label>
                    <div class="mb-2">
                        <img src="gambar/<?php echo $row['gambar']; ?>" width="100" class="rounded border">
                        <small class="text-muted d-block">Foto saat ini</small>
                    </div>
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                </div>

                <button type="submit" name="update" class="btn btn-warning w-100 fw-bold">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>