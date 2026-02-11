<?php
session_start();
include '../koneksi.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }

$user_id = $_SESSION['user_id'];
$pesan = "";

// PROSES SIMPAN
if (isset($_POST['simpan'])) {
    $nama_umkm = mysqli_real_escape_string($koneksi, $_POST['umkm_name']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['description']);
    $alamat    = mysqli_real_escape_string($koneksi, $_POST['address']);
    $no_hp     = mysqli_real_escape_string($koneksi, $_POST['phone_number']);

    $nama_foto = $_FILES['foto']['name'];
    $sumber_foto = $_FILES['foto']['tmp_name'];
    $folder_tujuan = '../assets/img/';

    // Cek data lama
    $cek = mysqli_query($koneksi, "SELECT * FROM umkm_profiles WHERE user_id = '$user_id'");
    
    if (mysqli_num_rows($cek) > 0) {
        // UPDATE
        if ($nama_foto != "") {
            move_uploaded_file($sumber_foto, $folder_tujuan . $nama_foto);
            $q = "UPDATE umkm_profiles SET umkm_name='$nama_umkm', description='$deskripsi', address='$alamat', phone_number='$no_hp', photo_profile='$nama_foto' WHERE user_id='$user_id'";
        } else {
            $q = "UPDATE umkm_profiles SET umkm_name='$nama_umkm', description='$deskripsi', address='$alamat', phone_number='$no_hp' WHERE user_id='$user_id'";
        }
    } else {
        // INSERT BARU
        move_uploaded_file($sumber_foto, $folder_tujuan . $nama_foto);
        $q = "INSERT INTO umkm_profiles (user_id, umkm_name, description, address, phone_number, photo_profile) VALUES ('$user_id', '$nama_umkm', '$deskripsi', '$alamat', '$no_hp', '$nama_foto')";
    }
    
    if (mysqli_query($koneksi, $q)) $pesan = "Data UMKM Berhasil Disimpan!";
}

$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM umkm_profiles WHERE user_id = '$user_id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Data UMKM</title>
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
        .form-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 600px; }
        input, textarea { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ddd; box-sizing: border-box; border-radius: 4px; }
        .btn { background: #27ae60; color: white; border: none; padding: 12px 20px; cursor: pointer; width: 100%; border-radius: 4px; font-size: 16px; }
        .btn:hover { background: #219150; }
        .alert { background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Panel UMKM</h2>
        <a href="dashboard.php">Beranda</a>
        <a href="profil_umkm.php" style="background: #219150; font-weight:bold;">Tambah UMKM</a>
        <a href="produk.php">Upload Produk</a>
        <a href="status_verifikasi.php">Status Verifikasi</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>

    <div class="content">
        <h1>Identitas UMKM</h1>
        <div class="form-box">
            <?php if($pesan) echo "<div class='alert'>$pesan</div>"; ?>
            <form method="POST" enctype="multipart/form-data">
                <label>Nama UMKM</label>
                <input type="text" name="umkm_name" value="<?= @$d['umkm_name'] ?>" required placeholder="Contoh: Keripik Tempe Eka">
                
                <label>Alamat Lengkap</label>
                <textarea name="address" required rows="3" placeholder="Jalan, RT/RW, Dusun..."><?= @$d['address'] ?></textarea>
                
                <label>No HP / WhatsApp</label>
                <input type="text" name="phone_number" value="<?= @$d['phone_number'] ?>" required placeholder="08xxxxxxxx">
                
                <label>Deskripsi Usaha</label>
                <textarea name="description" rows="4" placeholder="Ceritakan sedikit tentang usaha Anda..."><?= @$d['description'] ?></textarea>
                
                <label>Foto Tempat Usaha / Logo</label><br>
                <?php if(@$d['photo_profile']) echo "<img src='../assets/img/".$d['photo_profile']."' width='100' style='margin-bottom:10px; border-radius:4px;'><br>"; ?>
                <input type="file" name="foto">
                
                <br><br>
                <button type="submit" name="simpan" class="btn">Simpan Data</button>
            </form>
        </div>
    </div>
</body>
</html>