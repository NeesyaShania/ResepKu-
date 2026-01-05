<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login (Hanya untuk akses halaman ini, tamu boleh lihat tapi menu beda)
// Di sini kita biarkan terbuka untuk tamu (Guest), tapi nanti tombol Edit/Hapus disembunyikan
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>ResepKu - Resep Andalan Keluarga </title>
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
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Jelajahi Resep</h4>
            <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
                <a href="tambah.php" class="btn btn-success"><i class="fas fa-plus"></i> Tulis Resep</a>
            <?php endif; ?>
        </div>

        <?php
        if(isset($_GET['cari']) && $_GET['cari'] != "" && isset($_SESSION['id_user'])){
            $keyword = mysqli_real_escape_string($conn, $_GET['cari']);
            $id_user = $_SESSION['id_user'];
            // menyimpan ke database riwayat
            mysqli_query($conn, "INSERT INTO riwayat_pencarian (user_id, keyword) VALUES ('$id_user', '$keyword')");
        }
        ?>

        <div class="card p-3 mb-4 shadow-sm border-0 bg-white">
            <form action="" method="GET">
                <div class="input-group">
                    <input type="text" name="cari" class="form-control" placeholder="Mau masak apa hari ini?" autocomplete="off">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                    <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <?php if(isset($_SESSION['id_user'])): ?>
                <div class="mt-2">
                    <small class="text-muted me-2"><i class="fas fa-history"></i> Terakhir dicari:</small>
                    <?php
                    $id_user = $_SESSION['id_user'];
                    $history = mysqli_query($conn, "SELECT DISTINCT keyword FROM riwayat_pencarian WHERE user_id='$id_user' ORDER BY id DESC LIMIT 5");
                    
                    if(mysqli_num_rows($history) > 0){
                        while($h = mysqli_fetch_array($history)){
                            echo '<a href="index.php?cari='.$h['keyword'].'" class="badge bg-light text-dark text-decoration-none border me-1">'.$h['keyword'].'</a>';
                        }
                        echo '<a href="hapus_riwayat.php" class="text-danger small ms-2 text-decoration-none" onclick="return confirm(\'Hapus semua riwayat?\')">[Hapus]</a>';
                    } else {
                        echo '<span class="text-muted small">- Belum ada riwayat -</span>';
                    }
                    ?>
                </div>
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
                    // MENAMPILKAN DATA (FILTER PENCARIAN)
                    if(isset($_GET['cari'])){
                        $pencarian = $_GET['cari'];
                        $q_sql = "SELECT resep.*, user.nama_lengkap FROM resep 
                                  LEFT JOIN user ON resep.user_id = user.id 
                                  WHERE resep.judul LIKE '%$pencarian%' 
                                  ORDER BY resep.id DESC";
                    } else {
                        $q_sql = "SELECT resep.*, user.nama_lengkap FROM resep 
                                  LEFT JOIN user ON resep.user_id = user.id 
                                  ORDER BY resep.id DESC";
                    }
                    
                    $query = mysqli_query($conn, $q_sql);
                    $no = 1;
                    
                    if(mysqli_num_rows($query) > 0){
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
                            <small class="d-block"><b>Bahan:</b> <?php echo substr($row['bahan'], 0, 50); ?>...</small>
                            <small class="d-block mt-1"><b>Cara:</b> <?php echo substr($row['langkah'], 0, 50); ?>...</small>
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
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center py-4 text-muted">Data tidak ditemukan.</td></tr>';
                    } 
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>