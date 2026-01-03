<?php
session_start();
include 'koneksi.php';

// Jika sudah login, lempar ke index
if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){
    header("location:index.php");
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek di tabel USERS (bukan admin lagi)
    $data = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    
    // Ambil datanya
    $cek = mysqli_num_rows($data);
    $user_data = mysqli_fetch_assoc($data);

    if($cek > 0){
        // SIMPAN ID USER KE SESSION (PENTING UNTUK KEPEMILIKAN RESEP)
        $_SESSION['id_user'] = $user_data['id']; 
        $_SESSION['nama_lengkap'] = $user_data['nama_lengkap'];
        $_SESSION['username'] = $username;
        $_SESSION['status'] = "login";
        
        header("location:index.php");
    } else {
        echo "<script>alert('Username atau Password Salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login ResepKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height: 100vh;">

    <div class="card p-4 shadow-sm" style="width: 350px;">
        <h3 class="text-center mb-4">Login</h3>
        <form action="" method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
        </form>
        <div class="text-center mt-3">
            Belum punya akun? <a href="register.php">Daftar disini</a>
        </div>
        <div class="text-center mt-2">
            <a href="index.php" class="text-secondary small">Masuk sebagai Tamu (Lihat Saja)</a>
        </div>
    </div>

</body>
</html>