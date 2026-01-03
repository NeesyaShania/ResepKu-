<?php
include 'koneksi.php';

if(isset($_POST['register'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password']; // Enkripsi password

    // Cek username sudah ada belum?
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Username sudah terpakai, pilih yang lain!');</script>";
    } else {
        // Simpan ke database
        $insert = mysqli_query($conn, "INSERT INTO user (nama_lengkap, username, password) VALUES ('$nama', '$username', '$password')");
        if($insert){
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            echo "Gagal daftar: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height: 100vh;">

    <div class="card p-4 shadow-sm" style="width: 400px;">
        <h3 class="text-center mb-4">Daftar Akun</h3>
        <form action="" method="POST">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="register" class="btn btn-success w-100">Daftar Sekarang</button>
        </form>
        <div class="text-center mt-3">
            Sudah punya akun? <a href="login.php">Login disini</a>
        </div>
    </div>

</body>
</html>