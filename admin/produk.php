<?php
session_start();
include '../koneksi.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }

$user_id = $_SESSION['user_id'];
// Cari ID UMKM
$umkm = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id FROM umkm_profiles WHERE user_id='$user_id'"));
$umkm_id = @$umkm['id'];

$produk = mysqli_query($koneksi, "SELECT * FROM products WHERE umkm_id='$umkm_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Upload Produk</title>
    <style>
        body { font-family: sans-serif; display: flex; margin: 0; background: #f4f4f4; }
        
        /* --- STYLE NAVBAR SERAGAM --- */
        .sidebar { width: 250px; background: #27ae60; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #2ecc71; padding-bottom: 10px; }
        
        .sidebar a { display: block; color: white; text-decoration: none; padding: 15px; border-bottom: 1px solid #2ecc71; font-size: 16px; transition: 0.3s; }
        .sidebar a:hover { background: #219150; padding-left: 25px; }
        
        /* Tombol Logout Merah */
        .sidebar .logout { background: #c0392b !important; text-align: center; border-radius: 4px; margin-top: 30px; border: none; }
        .sidebar .logout:hover { background: #e74c3c !important; }
        /* --------------------------- */

        .content { flex: 1; padding: 30px; }
        
        /* Style Tabel */
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #27ae60; color: white; }
        tr:hover { background-color: #f9f9f9; }
        
        .btn-add { background: #2980b9; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; font-weight: bold; }
        .btn-add:hover { background: #2471a3; }
        
        .no-data { padding: 20px; text-align: center; background: white; margin-top: 10px; border-radius: 8px; color: #7f8c8d; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Panel UMKM</h2>
        <a href="dashboard.php">Beranda</a>
        <a href="profil_umkm.php">Tambah UMKM</a>
        <a href="produk.php" style="background: #219150; font-weight:bold;">Upload Produk</a>
        <a href="status_verifikasi.php">Status Verifikasi</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>

    <div class="content">
        <h1>Data Produk UMKM</h1>
        <a href="tambah_produk.php" class="btn-add">+ Upload Produk Baru</a>
        
        <?php if(mysqli_num_rows($produk) > 0): ?>
        <table>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Foto</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
            <?php 
            $no=1; 
            while($p = mysqli_fetch_assoc($produk)): 
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td>
                    <?php if($p['image']): ?>
                        <img src="../assets/img/<?= $p['image'] ?>" width="60" style="border-radius:4px;">
                    <?php else: ?>
                        <span style="color:red; font-size:12px;">No Pic</span>
                    <?php endif; ?>
                </td>
                <td><strong><?= $p['product_name'] ?></strong></td>
                <td>Rp <?= number_format($p['price'],0,',','.') ?></td>
                <td><?= $p['stock'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <div class="no-data">
                <p>Belum ada produk yang diupload.</p>
                <p>Silakan klik tombol <strong>+ Upload Produk Baru</strong> di atas.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>