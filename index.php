<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>ResepKu - Resep Andalan Keluarga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .img-thumb { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
        .resep-meta { font-size: 0.85rem; color: #6c757d; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-utensils me-2"></i>ResepKu</a>
            
            <div class="d-flex">
                <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['nama_lengkap']; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item text-danger" href="logout.php">Keluar</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-light text-primary fw-bold me-2">Masuk</a>
                    <a href="register.php" class="btn btn-outline-light">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Jelajahi Resep</h4>
            <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
                <a href="tambah.php" class="btn btn-success"><i class="fas fa-plus"></i> Tulis Resep</a>
            <?php endif; ?>
        </div>

        <div class="card p-0 shadow-sm border-0 overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Foto</th>
                        <th width="25%">Tentang Resep</th>
                        <th>Detail</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // QUERY ADVANCED: Gabungkan tabel resep dengan users untuk ambil nama penulis
                    $q_sql = "SELECT resep.*, user.nama_lengkap FROM resep 
                              LEFT JOIN user ON resep.user_id = user.id 
                              ORDER BY resep.id DESC";
                    
                    $query = mysqli_query($conn, $q_sql) or die(mysqli_error($conn));
                    $no = 1;
                    
                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>
                            <?php if($row['gambar'] != ""): ?>
                                <img src="gambar/<?php echo $row['gambar']; ?>" class="img-thumb">
                            <?php else: ?>
                                <div class="bg-light text-center py-4 rounded text-muted">No IMG</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <h5 class="fw-bold mb-1"><?php echo $row['judul']; ?></h5>
                            <div class="resep-meta">
                                <i class="fas fa-user me-1"></i> Oleh: <b><?php echo $row['nama_lengkap']; ?></b><br>
                                <i class="fas fa-clock me-1"></i> <?php echo date('d M Y', strtotime($row['tanggal'])); ?>
                            </div>
                        </td>
                        <td>
                            <small class="d-block"><b>Bahan:</b> <?php echo substr($row['bahan'], 0, 60); ?>...</small>
                            <small class="d-block mt-1"><b>Cara:</b> <?php echo substr($row['langkah'], 0, 60); ?>...</small>
                        </td>
                        <td>
                            <?php 
                            if(isset($_SESSION['id_user']) && $_SESSION['id_user'] == $row['user_id']): 
                            ?>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm text-white"><i class="fas fa-edit"></i></a>
                                <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus resep ini?')"><i class="fas fa-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>