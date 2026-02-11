<?php
$host = "localhost";
$user = "root";       // User default XAMPP
$pass = "";           // Password default XAMPP (biasanya kosong)
$db   = "db_umkm_kalisemo"; // Nama database yang tadi kita buat

// Mencoba menghubungkan
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah berhasil atau gagal
if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>