<?php
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT p.*, u.umkm_name, u.address, u.phone_number, c.name as kategori 
                                 FROM products p 
                                 JOIN umkm_profiles u ON p.umkm_id = u.id 
                                 LEFT JOIN categories c ON p.category_id = c.id 
                                 WHERE p.id = '$id'");
$d = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $d['product_name']; ?></title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #f9f9f9; }
        nav { background: #2c3e50; padding: 15px 5%; color: white; }
        nav a { color: white; text-decoration: none; font-weight: bold; }
        .container { padding: 40px 10%; background: white; margin: 30px auto; max-width: 800px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .flex { display: flex; gap: 30px; }
        .img-box { flex: 1; }
        .img-box img { width: 100%; border-radius: 8px; }
        .info-box { flex: 1; }
        .price { font-size: 24px; color: #27ae60; font-weight: bold; margin: 10px 0; }
        .btn-wa { display: inline-block; background: #25D366; color: white; padding: 12px 25px; text-decoration: none; font-weight: bold; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">&larr; Kembali ke Daftar Produk</a>
    </nav>

    <div class="container">
        <div class="flex">
            <div class="img-box">
                <?php if($d['image']): ?>
                    <img src="assets/img/<?= $d['image']; ?>">
                <?php endif; ?>
            </div>
            <div class="info-box">
                <h1><?= $d['product_name']; ?></h1>
                <p>Kategori: <?= $d['kategori']; ?></p>
                <div class="price">Rp <?= number_format($d['price'],0,',','.'); ?></div>
                <p><strong>Stok:</strong> <?= $d['stock']; ?></p>
                <p><strong>Deskripsi:</strong><br><?= nl2br($d['description']); ?></p>
                
                <hr>
                <h3>Info Penjual</h3>
                <p><strong>Toko:</strong> <?= $d['umkm_name']; ?></p>
                <p><strong>Alamat:</strong> <?= $d['address']; ?></p>
                
                <a href="https://wa.me/<?= $d['phone_number']; ?>?text=Halo, saya tertarik dengan produk <?= $d['product_name']; ?>" class="btn-wa" target="_blank">
                    Beli via WhatsApp
                </a>
            </div>
        </div>
    </div>

</body>
</html>