<?php
session_start();
include 'koneksi.php';

// Jika tombol login ditekan
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cari user di database
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    
    // Jika username ditemukan
    if (mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);
        
        // Cek apakah password cocok
        if ($password == $data['password']) {
            // Simpan identitas user yang login
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $data['role'];
            $_SESSION['user_id'] = $data['id'];

            // Arahkan ke halaman sesuai jabatannya
            if ($data['role'] == "super_admin") {
                header("Location: super_admin/dashboard.php");
            } else if ($data['role'] == "admin") {
                header("Location: admin/dashboard.php");
            }
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UMKM Desa Kalisemo</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .kotak-login { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        .kotak-login h2 { text-align: center; margin-bottom: 20px; color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
        .error { color: red; text-align: center; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>

    <div class="kotak-login">
        <h2>Login Sistem<br>Desa Kalisemo</h2>
        
        <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>

        <form action="" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Masuk</button>
        </form>
    </div>

</body>
</html>