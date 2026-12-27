<?php
session_start();
require 'koneksi.php';

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek apakah email sudah terdaftar
    $cek = mysqli_query($conn, "SELECT * FROM pengunjung WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Email sudah terdaftar! Silakan login.";
    } else {
        mysqli_query($conn, "INSERT INTO pengunjung (nama, email, password) VALUES ('$nama', '$email', '$password')");
        header("Location: login_user.php?daftar=ok");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun — Nexora Digital</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ede9fe, #f8fafc);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .box {
            background: #fff;
            padding: 35px 30px;
            border-radius: 12px;
            width: 340px;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.12);
            text-align: center;
        }
        h2 { margin: 0 0 6px; color: #1e293b; }
        p { margin: 0 0 20px; color: #64748b; font-size: 14px; }
        .alert {
            background: #fee2e2;
            color: #dc2626;
            padding: 8px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 11px;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover { background: #4338ca; }
        .link { display: block; margin-top: 14px; font-size: 13px; color: #4f46e5; text-decoration: none; }
        .back { color: #64748b; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Daftar Akun</h2>
        <p>Buat akun pengunjung Nexora Digital</p>

        <?php if ($pesan): ?>
            <div class="alert"><?= $pesan ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Daftar Sekarang</button>
        </form>

        <a href="login_user.php" class="link">Sudah punya akun? Login di sini</a>
        <a href="index.php" class="link back">← Kembali ke Toko</a>
    </div>
</body>
</html>
