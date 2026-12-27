<?php
session_start();
require 'koneksi.php';

// Kalau sudah login, langsung ke admin.php
if (isset($_SESSION['admin_login'])) {
    header("Location: admin.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($query) === 1) {
        $_SESSION['admin_login'] = true;
        $_SESSION['admin_user'] = $username;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin — Nexora Digital</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e293b, #4f46e5);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: #fff;
            padding: 35px 30px;
            border-radius: 12px;
            width: 340px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }
        .login-box h2 { margin: 0 0 8px; color: #1e293b; }
        .login-box p { margin: 0 0 20px; color: #64748b; font-size: 14px; }
        .error {
            background: #fee2e2;
            color: #dc2626;
            padding: 8px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 15px;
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
        .back-link {
            display: inline-block;
            margin-top: 15px;
            font-size: 13px;
            color: #64748b;
            text-decoration: none;
        }
        .back-link:hover { color: #4f46e5; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>NEXORA ADMIN</h2>
        <p>Silakan login untuk masuk ke dashboard</p>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Masuk</button>
        </form>

        <a href="index.php" class="back-link">← Kembali ke Toko</a>
    </div>
</body>
</html>
