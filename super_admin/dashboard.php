<?php
session_start();
include '../koneksi.php';

// Cek keamanan: Harus Super Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'super_admin') {
    header("Location: ./login.php");
    exit;
}

// Menghitung jumlah data untuk ditampilkan di Dashboard
$jml_umkm   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM umkm_profiles"));
$jml_produk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM products"));
$jml_verif  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM umkm_profiles WHERE verification_status='pending'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Super Admin</title>
    <style>
        body { display: flex; margin: 0; font-family: sans-serif; background: #f4f4f4; }
        
        /* STYLE SIDEBAR (NAVBAR SAMPING) */
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #34495e; padding-bottom: 10px; }
        .sidebar a { display: block; color: #ecf0f1; text-decoration: none; padding: 12px; border-bottom: 1px solid #34495e; transition: 0.3s; }
        .sidebar a:hover { background: #34495e; padding-left: 20px; }
        .sidebar .logout { background: #c0392b; text-align: center; border-radius: 4px; margin-top: 30px; border: none; }
        .sidebar .logout:hover { background: #e74c3c; }
        .label-menu { font-size: 12px; color: #95a5a6; margin-top: 15px; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 1px; }

        /* KONTEN UTAMA */
        .content { flex: 1; padding: 30px; }
        .card-box { display: flex; gap: 20px; margin-top: 20px; }
        .card { flex: 1; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .card h3 { margin: 0; color: #7f8c8d; font-size: 16px; }
        .card p { font-size: 32px; font-weight: bold; margin: 10px 0 0 0; color: #2c3e50; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Desa</h2>
        
        <div class="label-menu">Utama</div>
        <a href="dashboard.php" style="background: #34495e; font-weight:bold;">Dashboard</a>
        
        <div class="label-menu">Data Master</div>
        <a href="data_umkm.php">Data UMKM</a>
        <a href="data_produk.php">Data Produk & Kategori</a>
        <a href="data_admin.php">Data Admin</a>
        
        <div class="label-menu">Validasi</div>
        <a href="verifikasi_umkm.php">Verifikasi UMKM <?php if($jml_verif > 0) echo "<span style='background:red; padding:2px 6px; border-radius:10px; font-size:10px;'>$jml_verif</span>"; ?></a>
        
        <div class="label-menu">Laporan</div>
        <a href="laporan_umkm.php">Laporan UMKM</a>
        <a href="laporan_produk.php">Laporan Produk</a>
        
        <div class="label-menu">Akun</div>
        <a href="profil.php">Profil Saya</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>

    <div class="content">
        <h1>Dashboard Admin Desa</h1>
        <p>Selamat datang, <strong><?php echo $_SESSION['username']; ?></strong>.</p>
        
        <div class="card-box">
            <div class="card">
                <h3>Total UMKM</h3>
                <p><?php echo $jml_umkm; ?></p>
            </div>
            <div class="card">
                <h3>Total Produk</h3>
                <p><?php echo $jml_produk; ?></p>
            </div>
            <div class="card">
                <h3>Perlu Verifikasi</h3>
                <p style="color: <?php echo ($jml_verif > 0) ? 'red' : 'green'; ?>;">
                    <?php echo $jml_verif; ?>
                </p>
            </div>
        </div>
    </div>

</body>
</html>