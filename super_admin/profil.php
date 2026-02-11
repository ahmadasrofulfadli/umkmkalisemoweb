<?php
session_start();
include '../koneksi.php';

// Cek keamanan
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'super_admin') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$pesan = "";

// LOGIKA GANTI PROFIL / PASSWORD
if (isset($_POST['simpan'])) {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['full_name']);
    $password_baru = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Jika password diisi, ganti nama & password
    if (!empty($password_baru)) {
        $query_update = "UPDATE users SET full_name='$nama_lengkap', password='$password_baru' WHERE id='$user_id'";
    } else {
        // Jika password kosong, hanya ganti nama
        $query_update = "UPDATE users SET full_name='$nama_lengkap' WHERE id='$user_id'";
    }

    if (mysqli_query($koneksi, $query_update)) {
        $pesan = "Profil berhasil diperbarui!";
        // Update session nama agar langsung berubah di layar
        $_SESSION['full_name'] = $nama_lengkap; 
    } else {
        $pesan = "Gagal mengupdate: " . mysqli_error($koneksi);
    }
}

// 1. Hitung notifikasi sidebar (WAJIB ADA)
$jml_verif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM umkm_profiles WHERE verification_status='pending'"));

// 2. Ambil data user saat ini
$data_saya = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id='$user_id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - Admin Desa</title>
    <style>
        body { display: flex; margin: 0; font-family: sans-serif; background: #f4f4f4; }
        
        /* --- STYLE SIDEBAR SERAGAM --- */
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #34495e; padding-bottom: 10px; }
        .sidebar a { display: block; color: #ecf0f1; text-decoration: none; padding: 12px; border-bottom: 1px solid #34495e; transition: 0.3s; }
        .sidebar a:hover { background: #34495e; padding-left: 20px; }
        .sidebar .logout { background: #c0392b; text-align: center; border-radius: 4px; margin-top: 30px; border: none; }
        .sidebar .logout:hover { background: #e74c3c; }
        .label-menu { font-size: 12px; color: #95a5a6; margin-top: 15px; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 1px; }

        /* --- KONTEN UTAMA --- */
        .content { flex: 1; padding: 30px; }
        
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 500px; }
        input { width: 100%; padding: 10px; margin: 5px 0 20px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        label { font-weight: bold; color: #2c3e50; }
        .btn-simpan { background: #27ae60; color: white; border: none; padding: 12px 20px; cursor: pointer; width: 100%; border-radius: 4px; font-size: 16px; }
        .btn-simpan:hover { background: #219150; }
        .alert { background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px; border: 1px solid #c3e6cb; }
        .info-pass { font-size: 12px; color: #7f8c8d; margin-top: -15px; margin-bottom: 15px; display: block; }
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
        <a href="verifikasi_umkm.php">Verifikasi UMKM <?php if($jml_verif > 0) echo "<span style='background:red; padding:2px 6px; border-radius:10px; font-size:10px;'>$jml_verif</span>"; ?></a>
        
        <div class="label-menu">Laporan</div>
        <a href="laporan_umkm.php">Laporan UMKM</a>
        <a href="laporan_produk.php">Laporan Produk</a>
        
        <div class="label-menu">Akun</div>
        <a href="profil.php" style="background: #34495e; font-weight:bold;">Profil Saya</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>

    <div class="content">
        <h1>Pengaturan Akun</h1>
        
        <div class="form-container">
            <?php if($pesan) echo "<div class='alert'>$pesan</div>"; ?>
            
            <form action="" method="POST">
                <label>Username</label>
                <input type="text" value="<?= $data_saya['username']; ?>" disabled style="background: #eee;">
                
                <label>Nama Lengkap</label>
                <input type="text" name="full_name" value="<?= $data_saya['full_name']; ?>" required>
                
                <label>Ganti Password Baru</label>
                <input type="password" name="password" placeholder="********">
                <span class="info-pass">*Kosongkan jika tidak ingin mengganti password.</span>
                
                <button type="submit" name="simpan" class="btn-simpan">Simpan Perubahan</button>
            </form>
        </div>
    </div>

</body>
</html>