<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'super_admin') {
    header("Location: ../login.php");
    exit;
}

// LOGIKA UPDATE STATUS
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    mysqli_query($koneksi, "UPDATE umkm_profiles SET verification_status='$status' WHERE id='$id'");
    echo "<script>alert('Status berhasil diubah!'); window.location='verifikasi_umkm.php';</script>";
}

// Hitung notifikasi sidebar
$jml_verif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM umkm_profiles WHERE verification_status='pending'"));

// Query data yang PENDING saja
$query = mysqli_query($koneksi, "SELECT * FROM umkm_profiles WHERE verification_status = 'pending'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi UMKM - Admin Desa</title>
    <style>
        body { display: flex; margin: 0; font-family: sans-serif; background: #f4f4f4; }
        
        /* STYLE SIDEBAR SERAGAM */
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #34495e; padding-bottom: 10px; }
        .sidebar a { display: block; color: #ecf0f1; text-decoration: none; padding: 12px; border-bottom: 1px solid #34495e; transition: 0.3s; }
        .sidebar a:hover { background: #34495e; padding-left: 20px; }
        .sidebar .logout { background: #c0392b; text-align: center; border-radius: 4px; margin-top: 30px; border: none; }
        .sidebar .logout:hover { background: #e74c3c; }
        .label-menu { font-size: 12px; color: #95a5a6; margin-top: 15px; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 1px; }

        .content { flex: 1; padding: 30px; }
        
        .card { background: white; padding: 20px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #f39c12; }
        .btn { padding: 8px 15px; color: white; text-decoration: none; border-radius: 4px; margin-right: 10px; font-size: 14px; display: inline-block; margin-top: 10px; }
        .btn-yes { background: #27ae60; }
        .btn-yes:hover { background: #219150; }
        .btn-no { background: #c0392b; }
        .btn-no:hover { background: #a93226; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Desa</h2>
        
        <div class="label-menu">Utama</div>
        <a href="dashboard.php">Dashboard</a>
        
        <div class="label-menu">Data Master</div>
        <a href="data_umkm.php">Data UMKM</a>
        <a href="data_produk.php">Data Produk & Kategori</a>
        <a href="data_admin.php">Data Admin</a>
        
        <div class="label-menu">Validasi</div>
        <a href="verifikasi_umkm.php" style="background: #34495e; font-weight:bold;">Verifikasi UMKM <?php if($jml_verif > 0) echo "<span style='background:red; padding:2px 6px; border-radius:10px; font-size:10px;'>$jml_verif</span>"; ?></a>
        
        <div class="label-menu">Laporan</div>
        <a href="laporan_umkm.php">Laporan UMKM</a>
        <a href="laporan_produk.php">Laporan Produk</a>
        
        <div class="label-menu">Akun</div>
        <a href="profil.php">Profil Saya</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>

    <div class="content">
        <h1>Verifikasi UMKM Baru</h1>
        <p>Berikut adalah daftar UMKM yang menunggu persetujuan Anda:</p>
        
        <?php if(mysqli_num_rows($query) == 0): ?>
            <div style="background: #d4edda; padding: 20px; color: #155724; border-radius: 5px;">
                Semua aman! Tidak ada antrian verifikasi saat ini.
            </div>
        <?php endif; ?>

        <?php while($d = mysqli_fetch_assoc($query)): ?>
        <div class="card">
            <h2 style="margin-top:0;"><?= $d['umkm_name']; ?></h2>
            <p><strong>Alamat:</strong> <?= $d['address']; ?></p>
            <p><strong>No HP:</strong> <?= $d['phone_number']; ?></p>
            <p><strong>Deskripsi:</strong><br> <?= $d['description']; ?></p>
            
            <?php if($d['photo_profile']): ?>
                <img src="../assets/img/<?= $d['photo_profile']; ?>" width="100" style="border-radius:4px; margin-top:5px;">
            <?php endif; ?>
            
            <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px;">
                <a href="?id=<?= $d['id']; ?>&status=verified" class="btn btn-yes" onclick="return confirm('Yakin ingin MENERIMA UMKM ini? Produk mereka akan langsung tampil di web.')">✅ Terima (Verifikasi)</a>
                <a href="?id=<?= $d['id']; ?>&status=rejected" class="btn btn-no" onclick="return confirm('Yakin ingin MENOLAK UMKM ini?')">❌ Tolak</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

</body>
</html>