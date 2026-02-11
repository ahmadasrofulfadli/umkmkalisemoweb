<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'super_admin') {
    header("Location: ../login.php");
    exit;
}

// Hitung notifikasi sidebar
$jml_verif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM umkm_profiles WHERE verification_status='pending'"));

// Query Data Produk
$query = mysqli_query($koneksi, "SELECT p.*, u.umkm_name, c.name as cat_name FROM products p JOIN umkm_profiles u ON p.umkm_id = u.id LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk - Admin Desa</title>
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
        <a href="data_umkm.php">Data UMKM</a>
        <a href="data_produk.php" style="background: #34495e; font-weight:bold;">Data Produk & Kategori</a>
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
        <h1>Data Produk Warga</h1>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>UMKM</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($d = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['product_name']; ?></td>
                    <td><?= $d['umkm_name']; ?></td>
                    <td><?= $d['cat_name']; ?></td>
                    <td>Rp <?= number_format($d['price']); ?></td>
                    <td><?= $d['stock']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>