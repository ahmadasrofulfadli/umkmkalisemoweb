<?php
session_start();
include '../koneksi.php';
if ($_SESSION['role'] != 'super_admin') { header("Location: ../login.php"); exit; }
$query = mysqli_query($koneksi, "SELECT * FROM umkm_profiles");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan UMKM</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; }
        .no-print { margin-bottom: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak Laporan</button>
        <a href="dashboard.php">Kembali ke Dashboard</a>
    </div>

    <center>
        <h2>LAPORAN DATA UMKM<br>DESA KALISEMO</h2>
    </center>

    <table>
        <tr>
            <th>No</th><th>Nama UMKM</th><th>Alamat</th><th>No HP</th><th>Status</th>
        </tr>
        <?php $no=1; while($d = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['umkm_name']; ?></td>
            <td><?= $d['address']; ?></td>
            <td><?= $d['phone_number']; ?></td>
            <td><?= $d['verification_status']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>