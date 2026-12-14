<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php"); // Redirect jika sudah login
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Bantuan</title>
    <style>
        body { font-family: Arial, sans-serif; background-image: url('baznas.gambar.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 320px; }
        .login-card h2 { margin-bottom: 20px; text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #666; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background-color: #218838; }
        .register-link { margin-top: 15px; text-align: center; font-size: 14px; }
        .alert { color: red; font-size: 14px; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="login-card">
<img src="logo_baznas.png" alt="Deskripsi Foto" width="160" style="display: block; margin: 0 auto 5px auto;">
    <h2 style="text-align: center; font-size: 20px; margin-top: 0px; margin-bottom: 15px;">Login</h2>

    <?php 
    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] == "gagal") {
            echo "<div class='alert'>Email atau Password salah!</div>";
        } else if ($_GET['pesan'] == "logout") {
            echo "<div class='alert' style='color:green;'>Anda berhasil logout.</div>";
        } else if ($_GET['pesan'] == "berhasil_daftar") {
            echo "<div class='alert' style='color:green;'>Registrasi berhasil<br/>Password default <strong>123456</strong><br/>Silahkan login!</div>";
        }
    }
    ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="username">(Email)</label>
            <input type="email" name="username" id="username" required autocomplete="off">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>

    <div class="register-link">
        Belum punya akun? <a href="form-register.php">Buat akun</a>
    </div>
</div>

</body>
</html>
