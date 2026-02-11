<?php
session_start();
include '../koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Cek koneksi dulu (opsional tapi bagus untuk debugging)
    if (!$koneksi) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }

    // Prepared statement (AMAN)
    $stmt = $koneksi->prepare("SELECT * FROM super_admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $data = $result->fetch_assoc();

        // Karena password belum hash
        if ($password === trim($data['password'])) {

            $_SESSION['login']      = true;
            $_SESSION['username']   = $data['username'];
            $_SESSION['role']       = $data['role'];
            $_SESSION['id_sadmin']  = $data['id_sadmin'];

            // Redirect sesuai role database (superadmin)
            if ($data['role'] === "superadmin") {
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Role tidak dikenali!";
            }

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Username tidak ditemukan!";
    }

    $stmt->close();
}
?>




<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Super Admin - UMKM Desa Kalisemo</title>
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