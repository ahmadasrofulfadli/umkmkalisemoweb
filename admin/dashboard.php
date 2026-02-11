<?php
session_start();
include '../koneksi.php';

// Cek apakah user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard UMKM</title>
    <style>
        body { display: flex; margin: 0; font-family: sans-serif; background-color: #f4f4f4; }
        
        /* STYLE SIDEBAR (NAVBAR SAMPING) */
        .sidebar { width: 250px; background: #27ae60; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #2ecc71; padding-bottom: 10px; }
        
        /* Menu Link Style */
        .sidebar a { display: block; color: white; text-decoration: none; padding: 15px; border-bottom: 1px solid #2ecc71; font-size: 16px; transition: 0.3s; }
        .sidebar a:hover { background: #219150; padding-left: 25px; }
        
        /* Tombol Logout Khusus */
        .sidebar .logout { background: #c0392b !important; text-align: center; border-radius: 4px; margin-top: 30px; border: none; }
        .sidebar .logout:hover { background: #e74c3c !important; }

        /* KONTEN UTAMA */
        .content { flex: 1; padding: 40px; }
        
        /* KARTU MENU CEPAT */
        .grid-menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; transition: 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .card h3 { color: #2c3e50; margin-bottom: 10px; }
        .card p { color: #7f8c8d; font-size: 14px; margin-bottom: 20px; }
        .btn-card { display: inline-block; padding: 10px 20px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; }
        .btn-card:hover { background: #219150; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Panel UMKM</h2>
        <a href="dashboard.php" style="background: #219150; font-weight: bold;">Beranda</a>
        <a href="profil_umkm.php">Tambah UMKM</a>
        <a href="produk.php">Upload Produk</a>
        <a href="status_verifikasi.php">Status Verifikasi</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>

    <div class="content">
        <h1>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h1>
        <p>Silakan pilih menu di samping atau gunakan akses cepat di bawah ini:</p>
        
        <div class="grid-menu">
            <div class="card">
                <h3>Identitas Usaha</h3>
                <p>Isi nama toko, alamat, foto, dan kontak WhatsApp.</p>
                <a href="profil_umkm.php" class="btn-card">Kelola Data</a>
            </div>

            <div class="card">
                <h3>Produk Saya</h3>
                <p>Tambah barang dagangan, atur harga dan stok.</p>
                <a href="produk.php" class="btn-card">Lihat Produk</a>
            </div>

            <div class="card">
                <h3>Status Toko</h3>
                <p>Cek apakah toko Anda sudah disetujui Desa.</p>
                <a href="status_verifikasi.php" class="btn-card">Cek Status</a>
            </div>
        </div>
    </div>

</body>
</html>