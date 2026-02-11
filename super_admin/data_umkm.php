<?php
session_start();
include '../koneksi.php';

// Cek keamanan
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'super_admin') {
    header("Location: ../login.php");
    exit;
}

// WAJIB ADA: Hitung notifikasi untuk sidebar
$jml_verif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM umkm_profiles WHERE verification_status='pending'"));

// Query Data Utama
$query = mysqli_query($koneksi, "SELECT u.*, us.full_name FROM umkm_profiles u JOIN users us ON u.user_id = us.id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data UMKM - Admin Desa</title>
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

        /* KONTEN UTAMA */
        .content { flex: 1; padding: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Desa</h2>
        
        <div class="label-menu">Utama</div>
        <a href="dashboard.php">Dashboard</a>
        
        <div class="label-menu">Data Master</div>
        <a href="data_umkm.php" style="background: #34495e; font-weight:bold;">Data UMKM</a>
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
        <h1>Data UMKM Desa Kalisemo</h1>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama UMKM</th>
                    <th>Pemilik</th>
                    <th>Alamat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($d = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= $d['umkm_name']; ?></strong></td>
                    <td><?= $d['full_name']; ?></td>
                    <td><?= $d['address']; ?></td>
                    <td>
                        <?php 
                        if($d['verification_status']=='verified') echo "<span style='color:green; font-weight:bold;'>✔ Terverifikasi</span>";
                        elseif($d['verification_status']=='rejected') echo "<span style='color:red;'>✖ Ditolak</span>";
                        else echo "<span style='color:orange;'>⏳ Pending</span>";
                        ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>