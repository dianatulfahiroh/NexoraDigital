<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['user_login'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM pengunjung WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['user_login'] = true;
        $_SESSION['user_nama']  = $data['nama'];
        $_SESSION['user_email'] = $data['email'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pengunjung — Nexora Digital</title>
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
        .sukses {
            background: #dcfce7;
            color: #166534;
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
        <h2>Login Pengunjung</h2>
        <p>Masuk ke akun Nexora Digital kamu</p>

        <?php if (isset($_GET['daftar'])): ?>
            <div class="sukses">Pendaftaran berhasil! Silakan login.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Masuk</button>
        </form>

        <a href="register.php" class="link">Belum punya akun? Daftar di sini</a>
        <a href="index.php" class="link back">← Kembali ke Toko</a>
    </div>
</body>
</html>
