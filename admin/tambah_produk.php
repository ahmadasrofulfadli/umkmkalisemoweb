<?php
session_start();
include '../koneksi.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }

$user_id = $_SESSION['user_id'];
$cek_umkm = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id FROM umkm_profiles WHERE user_id='$user_id'"));
if(!$cek_umkm) { echo "<script>alert('Isi dulu Identitas UMKM!'); window.location='profil_umkm.php';</script>"; exit; }
$umkm_id = $cek_umkm['id'];

if (isset($_POST['upload'])) {
    $nama = $_POST['name'];
    $harga = $_POST['price'];
    $stok = $_POST['stock'];
    $ket = $_POST['desc'];
    $kat = $_POST['cat'];
    
    $foto = rand(100,999)."-".$_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/img/".$foto);
    
    $kat_val = ($kat == "") ? "NULL" : "'$kat'";
    
    mysqli_query($koneksi, "INSERT INTO products (umkm_id, category_id, product_name, description, price, stock, image) VALUES ('$umkm_id', $kat_val, '$nama', '$ket', '$harga', '$stok', '$foto')");
    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Formulir Produk</title>
    <style>
        body { font-family: sans-serif; display: flex; margin: 0; background: #f4f4f4; }
        .sidebar { width: 250px; background: #27ae60; color: white; height: 100vh; padding: 20px; box-sizing: border-box; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 15px; border-bottom: 1px solid #2ecc71; }
        .content { flex: 1; padding: 30px; }
        .form-box { background: white; padding: 30px; max-width: 500px; border-radius: 8px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ddd; box-sizing: border-box; }
        .btn { background: #27ae60; color: white; width: 100%; padding: 10px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Panel UMKM</h2>
        <a href="dashboard.php">Beranda</a>
        <a href="profil_umkm.php">Tambah UMKM</a>
        <a href="produk.php" style="background: #219150;">Upload Produk</a>
        <a href="status_verifikasi.php">Status Verifikasi</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="content">
        <h1>Formulir Produk</h1>
        <div class="form-box">
            <form method="POST" enctype="multipart/form-data">
                <label>Nama Produk</label>
                <input type="text" name="name" required>
                
                <label>Kategori</label>
                <select name="cat">
                    <option value="">-- Pilih --</option>
                    <?php 
                    $k = mysqli_query($koneksi, "SELECT * FROM categories");
                    while($c = mysqli_fetch_assoc($k)) { echo "<option value='".$c['id']."'>".$c['name']."</option>"; }
                    ?>
                </select>

                <label>Harga (Rp)</label>
                <input type="number" name="price" required>
                
                <label>Stok</label>
                <input type="number" name="stock" required>
                
                <label>Deskripsi</label>
                <textarea name="desc"></textarea>
                
                <label>Foto Produk</label>
                <input type="file" name="foto" required>
                
                <button type="submit" name="upload" class="btn">Upload Sekarang</button>
            </form>
        </div>
    </div>
</body>
</html>