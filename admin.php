<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

// Proses aksi admin (ubah status / hapus)
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['aksi'] === 'proses') {
        mysqli_query($conn, "UPDATE pesanan SET status='Diproses' WHERE id=$id");
    } elseif ($_GET['aksi'] === 'selesai') {
        mysqli_query($conn, "UPDATE pesanan SET status='Selesai' WHERE id=$id");
    } elseif ($_GET['aksi'] === 'hapus') {
        mysqli_query($conn, "DELETE FROM pesanan WHERE id=$id");
    }
    header("Location: admin.php");
    exit;
}

// Ambil data statistik untuk kartu dashboard
$total_pesanan   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM pesanan"))['jml'];
$total_menunggu  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM pesanan WHERE status='Menunggu'"))['jml'];
$total_selesai   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM pesanan WHERE status='Selesai'"))['jml'];
$total_omset     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM pesanan WHERE status='Selesai'"))['total'] ?? 0;

$result = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin — Nexora Digital</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; }
        .container { max-width: 1050px; margin: auto; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #1e293b;
            color: #fff;
            padding: 18px 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .header h1 { margin: 0; font-size: 20px; }
        .btn-logout {
            background: #ef4444;
            color: #fff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        .card {
            background: #fff;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .card p { margin: 0 0 6px; color: #64748b; font-size: 13px; }
        .card h2 { margin: 0; color: #1e293b; font-size: 22px; }
        .table-box {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .table-box h3 { margin-top: 0; color: #1e293b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; font-size: 14px; }
        th { background: #f1f5f9; color: #1e293b; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .Menunggu { background: #fef3c7; color: #92400e; }
        .Diproses { background: #dbeafe; color: #1e40af; }
        .Selesai  { background: #dcfce7; color: #166534; }
        .btn { padding: 5px 10px; border-radius: 5px; text-decoration: none; font-size: 12px; color: #fff; margin-right: 4px; display: inline-block; }
        .btn-proses { background: #2563eb; }
        .btn-selesai { background: #16a34a; }
        .btn-hapus { background: #dc2626; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Dashboard Admin — Nexora Digital</h1>
        <div>
            <span style="font-size:13px; margin-right:15px;">Halo, <strong><?= htmlspecialchars($_SESSION['admin_user']) ?></strong></span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="stats">
        <div class="card">
            <p>Total Pesanan</p>
            <h2><?= $total_pesanan ?></h2>
        </div>
        <div class="card">
            <p>Perlu Diproses</p>
            <h2 style="color:#d97706;"><?= $total_menunggu ?></h2>
        </div>
        <div class="card">
            <p>Pesanan Selesai</p>
            <h2 style="color:#16a34a;"><?= $total_selesai ?></h2>
        </div>
        <div class="card">
            <p>Total Pendapatan</p>
            <h2 style="color:#4f46e5;">Rp<?= number_format($total_omset, 0, ',', '.') ?></h2>
        </div>
    </div>

    <div class="table-box">
        <h3>Daftar Pesanan Masuk</h3>
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pembeli</th>
                    <th>Detail Barang</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi Admin</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="7" style="text-align:center;">Belum ada pesanan masuk.</td></tr>
            <?php endif; ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['kode_pesanan']) ?></strong></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= htmlspecialchars($row['nama_pembeli']) ?></td>
                    <td><?= htmlspecialchars($row['detail_barang']) ?></td>
                    <td>Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td><span class="badge <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                    <td>
                        <?php if ($row['status'] === 'Menunggu'): ?>
                            <a class="btn btn-proses" href="?aksi=proses&id=<?= $row['id'] ?>">Proses</a>
                        <?php elseif ($row['status'] === 'Diproses'): ?>
                            <a class="btn btn-selesai" href="?aksi=selesai&id=<?= $row['id'] ?>">Selesai</a>
                        <?php endif; ?>
                        <a class="btn btn-hapus" href="?aksi=hapus&id=<?= $row['id'] ?>" onclick="return confirm('Hapus pesanan ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
