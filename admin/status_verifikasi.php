<?php
session_start();
include '../koneksi.php';

// Cek apakah user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data status verifikasi dari database
$query = mysqli_query($koneksi, "SELECT umkm_name, verification_status, description FROM umkm_profiles WHERE user_id = '$user_id'");
$data = mysqli_fetch_assoc($query);

// Tentukan variabel agar kode di bawah lebih rapi
// Jika data belum ada, kita anggap statusnya 'kosong'
if ($data) {
    $status = $data['verification_status'];
    $nama_umkm = $data['umkm_name'];
} else {
    $status = 'belum_isi';
    $nama_umkm = 'Belum Ada Nama';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Verifikasi - Panel UMKM</title>
    <style>
        body { display: flex; margin: 0; font-family: sans-serif; background: #f4f4f4; }
        
        /* Sidebar */
        .sidebar { width: 250px; background: #27ae60; color: white; height: 100vh; padding: 20px; box-sizing: border-box; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 15px; border-bottom: 1px solid #2ecc71; }
        .sidebar a:hover { background: #219150; }
        .logout { background: #c0392b !important; text-align: center; border-radius: 4px; margin-top: 20px; border: none; }

        /* Konten */
        .content { flex: 1; padding: 30px; display: flex; justify-content: center; align-items: center; }
        
        /* Kartu Status */
        .status-card { background: white; padding: 40px; border-radius: 10px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 500px; width: 100%; }
        .icon { font-size: 80px; margin-bottom: 20px; display: block; }
        
        /* Warna Status */
        .verified { color: #27ae60; }   /* Hijau */
        .pending { color: #f39c12; }    /* Kuning/Oranye */
        .rejected { color: #c0392b; }   /* Merah */
        .empty { color: #7f8c8d; }      /* Abu-abu */
        
        h3 { margin: 10px 0; text-transform: uppercase; letter-spacing: 1px; }
        p { color: #555; line-height: 1.5; }
        
        .btn-action { display: inline-block; padding: 10px 20px; background: #27ae60; color: white; text-decoration: none; border-radius: 5px; margin-top: 15px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Panel UMKM</h2>
        <a href="dashboard.php">Beranda</a>
        <a href="profil_umkm.php">Tambah UMKM</a>
        <a href="produk.php">Upload Produk</a>
        <a href="status_verifikasi.php" style="background: #219150;">Status Verifikasi</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>

    <div class="content">
        <div class="status-card">
            <h2 style="margin-top:0;">Status UMKM:<br>"<?php echo $nama_umkm; ?>"</h2>
            <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">
            
            <?php if($status == 'verified'): ?>
                <span class="icon verified">✅</span>
                <h3 class="verified">SUDAH TERVERIFIKASI</h3>
                <p>Selamat! Data UMKM Anda valid.<br>Produk Anda sekarang tampil di Halaman Publik Desa Kalisemo.</p>
            
            <?php elseif($status == 'pending'): ?>
                <span class="icon pending">⏳</span>
                <h3 class="pending">MENUNGGU VERIFIKASI</h3>
                <p>Data Anda sedang diperiksa oleh Admin Desa.<br>Mohon menunggu persetujuan.</p>

            <?php elseif($status == 'rejected'): ?>
                <span class="icon rejected">❌</span>
                <h3 class="rejected">VERIFIKASI DITOLAK</h3>
                <p>Mohon maaf, data UMKM Anda belum memenuhi syarat.<br>Silakan perbaiki data di menu <strong>Tambah UMKM</strong>.</p>
                <a href="profil_umkm.php" class="btn-action">Perbaiki Data</a>

            <?php else: ?>
                <span class="icon empty">📝</span>
                <h3 class="empty">DATA BELUM LENGKAP</h3>
                <p>Anda belum mengisi profil usaha.<br>Silakan lengkapi data agar bisa diverifikasi.</p>
                <a href="profil_umkm.php" class="btn-action">Isi Data Sekarang</a>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>