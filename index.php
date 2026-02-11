<?php
include 'koneksi.php';

// Ambil produk HANYA DARI UMKM YANG SUDAH DIVERIFIKASI
// Limit 8 produk agar rapi (2 baris x 4 kolom)
$query = mysqli_query($koneksi, "SELECT p.*, u.umkm_name FROM products p JOIN umkm_profiles u ON p.umkm_id = u.id WHERE u.verification_status = 'verified' ORDER BY p.id DESC LIMIT 8");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official UMKM Desa Kalisemo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* --- RESET & BASIC STYLE --- */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: #ffffff; color: #333; }
        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* --- NAVBAR --- */
        header { background: #fff; border-bottom: 1px solid #eee; padding: 15px 0; position: sticky; top: 0; z-index: 1000; }
        .navbar { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 20px; font-weight: bold; color: #2c3e50; display: flex; align-items: center; gap: 10px; }
        .logo img { height: 40px; } 
        
        .search-bar { flex: 1; margin: 0 40px; position: relative; }
        .search-bar input { width: 100%; padding: 10px 20px; border-radius: 20px; border: 1px solid #ddd; background: #f0f8ff; outline: none; }
        
        .nav-links a { margin-left: 20px; font-weight: 600; font-size: 14px; }
        .btn-login { color: #333; }
        .btn-daftar { color: #333; }

        /* --- HERO BANNER --- */
        .hero { background: #f9f9f9; padding: 40px 0; text-align: center; }
        .hero-content { display: flex; justify-content: space-between; align-items: center; background: url('assets/img/banner-bg.jpg') no-repeat center center/cover; height: 300px; border-radius: 10px; padding: 40px; color: #2c3e50; position: relative; overflow: hidden; }
        
        .hero-placeholder { background: linear-gradient(to right, #eef2f3, #8e9eab); width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; border-radius: 10px; }
        .hero-text h1 { font-size: 28px; color: #0056b3; margin-bottom: 10px; }
        .hero-text p { font-size: 16px; color: #555; }

        /* --- KATEGORI --- */
        .categories { display: flex; justify-content: space-between; gap: 20px; margin: 30px 0; }
        .cat-box { flex: 1; background: #b3d9ff; padding: 20px; border-radius: 8px; text-align: center; color: #004085; font-weight: bold; cursor: pointer; transition: 0.3s; display: flex; flex-direction: column; align-items: center; gap: 10px; }
        .cat-box:hover { background: #9bc7f5; transform: translateY(-3px); }
        .cat-icon { font-size: 30px; }

        /* --- PRODUCT GRID --- */
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px; margin-top: 20px; }
        .product-card { background: white; border: 1px solid #eee; border-radius: 8px; overflow: hidden; transition: 0.3s; }
        .product-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .product-img { width: 100%; height: 180px; object-fit: cover; background: #f0f0f0; }
        .product-info { padding: 15px; }
        .p-title { font-size: 14px; font-weight: 600; margin-bottom: 5px; height: 40px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .p-price { font-size: 16px; font-weight: bold; color: #333; margin-bottom: 5px; }
        .p-shop { font-size: 12px; color: #888; margin-bottom: 10px; }
        
        .btn-more { display: block; width: 200px; margin: 40px auto; padding: 12px; background: #2b4eff; color: white; text-align: center; border-radius: 5px; font-weight: bold; }
        .btn-more:hover { background: #1a3bd6; }

        /* --- WHY BUY SECTION --- */
        .why-section { display: flex; gap: 40px; margin: 60px 0; align-items: center; }
        .why-text { flex: 1; }
        .why-text h2 { margin-bottom: 20px; font-size: 24px; }
        .why-list li { margin-bottom: 15px; display: flex; align-items: center; font-size: 14px; color: #555; }
        .why-list li::before { content: "●"; color: #2b4eff; margin-right: 10px; font-size: 20px; }
        .why-images { flex: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .why-img { width: 100%; border-radius: 8px; height: 120px; object-fit: cover; background: #ddd; }

        /* --- CONTACT ADMIN SECTION --- */
        .contact-section { background: #f9f9f9; padding: 40px; border-radius: 15px; border: 1px solid #eee; margin-bottom: 50px; display: flex; align-items: center; gap: 30px; }
        .contact-icon img { width: 80px; }
        .contact-info h3 { margin-bottom: 10px; }
        .contact-info p { color: #666; font-size: 14px; margin-bottom: 20px; }
        .btn-wa { background: #25d366; color: white; padding: 10px 25px; border-radius: 5px; font-weight: bold; display: inline-flex; align-items: center; gap: 8px; }
        .btn-wa:hover { background: #1ebc57; }

        /* --- FOOTER --- */
        footer { background: #f4f4f4; text-align: center; padding: 20px; font-size: 12px; color: #777; border-top: 1px solid #ddd; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .categories { flex-direction: column; }
            .why-section { flex-direction: column; }
            .navbar { flex-direction: column; gap: 15px; }
            .search-bar { width: 100%; margin: 10px 0; }
        }
    </style>
</head>
<body>

    <header>
        <div class="container navbar">
            <div class="logo">
                <span>🏪 UMKM KALISEMO</span>
            </div>
            
            <div class="search-bar">
                <input type="text" placeholder="Cari produk disini...">
            </div>
<!--             
            <div class="nav-links">
                <a href="login.php" class="btn-login">Masuk</a>
                <a href="login.php" class="btn-daftar">Daftar</a>
            </div> -->
        </div>
    </header>

    <div class="container">
        <div class="hero">
            <div class="hero-placeholder">
                <div class="hero-text">
                    <h1>OFFICIAL WEBSITE TERPERCAYA</h1>
                    <p>PRODUK BERKUALITAS KHAS UMKM DESA KALISEMO</p>
                </div>
            </div>
        </div>

        <div class="categories">
            <div class="cat-box">
                <span class="cat-icon">🍰</span>
                <span>JAJANAN & KULINER</span>
            </div>
            <div class="cat-box">
                <span class="cat-icon">🧶</span>
                <span>KREASI DESA</span>
            </div>
            <div class="cat-box">
                <span class="cat-icon">🐟</span>
                <span>PRODUK PERTANIAN</span>
            </div>
        </div>

        <div class="product-grid">
            <?php while($p = mysqli_fetch_assoc($query)): ?>
            <a href="detail_produk.php?id=<?= $p['id']; ?>" class="product-card">
                <?php if($p['image']): ?>
                    <img src="assets/img/<?= $p['image']; ?>" class="product-img" alt="<?= $p['product_name']; ?>">
                <?php else: ?>
                    <img src="https://via.placeholder.com/300x200?text=No+Image" class="product-img">
                <?php endif; ?>
                
                <div class="product-info">
                    <div class="p-title"><?= $p['product_name']; ?></div>
                    <div class="p-price">Rp <?= number_format($p['price'],0,',','.'); ?></div>
                    <div class="p-shop">📍 <?= $p['umkm_name']; ?></div>
                </div>
            </a>
            <?php endwhile; ?>
        </div>

        <a href="#" class="btn-more">Lihat Selengkapnya</a>

        <div class="why-section">
            <div class="why-text">
                <h2>Kenapa beli di produk<br>UMKM Kalisemo?</h2>
                <ul class="why-list">
                    <li>Produk asli buatan warga Desa Kalisemo</li>
                    <li>Langsung terhubung dengan pihak UMKM</li>
                    <li>Kualitas produk terjamin dan halal</li>
                    <li>Dapat dibeli eceran maupun partai</li>
                </ul>
            </div>
            <div class="why-images">
                <img src="assets/img/img1.PNG" class="why-img" alt="Kegiatan 1">
                <img src="assets/img/img2.PNG" class="why-img" alt="Kegiatan 2">
                <img src="assets/img/img3.PNG" class="why-img" alt="Kegiatan 3">
                <img src="assets/img/img4.PNG" class="why-img" alt="Kegiatan 4">
            </div>
        </div>

        <div class="contact-section">
            <div class="contact-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/4233/4233830.png" alt="CS">
            </div>
            <div class="contact-info">
                <h3>Layanan Pertanyaan</h3>
                <p>Silahkan hubungi Admin Website, jika terdapat masalah atau pertanyaan terkait Official Website Produk UMKM Desa Kalisemo</p>
                <a href="https://wa.me/6281234567890" target="_blank" class="btn-wa">
                    Hubungi Admin 💬
                </a>
            </div>
        </div>
    </div>

    <footer>
        &copy; Supported By Raden Mas Dev | 2026 All Rights Reserved Desa Kalisemo > Admin
    </footer>

</body>
</html>