<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Mustahiq</title>
    <style>
        body { font-family: Arial, sans-serif; background-image: url('baznas.gambar.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 20px 0; }
        .register-card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 380px; }
        .register-card h2 { margin-bottom: 20px; text-align: center; color: #333; }
        .form-group { margin-bottom: 3px; }
        .form-group label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-top: 10px; }
        .btn:hover { background-color: #0056b3; }
        .login-link { margin-top: 15px; text-align: center; font-size: 14px; }
        .alert { color: red; font-size: 14px; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="register-card">
    <h2>Pendaftaran Mustahik</h2>

    <?php
    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] == "gagal_save") {
            echo "<div class='alert'>Gagal menyimpan data!</div>";
        } else if ($_GET['pesan'] == "username_ada") {
            echo "<div class='alert'>Username/NIK sudah terdaftar!</div>";
        }
    }
    ?>

    <form action="proses_register.php" method="POST">
        <div class="form-group">
            <label for="nik">NIK</label>
            <input type="text" name="nik" id="nik" maxlength="16" required autocomplete="off">
        </div>
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="no_hp">No. HP / WhatsApp</label>
            <input type="text" name="no_hp" id="no_hp" required>
        </div>
        <div class="form-group">
            <label for="alamat">Alamat Lengkap</label>
            <textarea name="alamat" id="alamat" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn">Daftar Sekarang</button>
    </form>

    <div class="login-link">
        Sudah punya akun? <a href="index.php">Login di sini</a>
    </div>
</div>

</body>
</html>
