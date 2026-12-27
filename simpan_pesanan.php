<?php
header('Content-Type: application/json');
require 'koneksi.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'pesan' => 'Data kosong']);
    exit;
}

$kode_pesanan  = 'NX-' . date('YmdHis');
$nama_pembeli  = mysqli_real_escape_string($conn, $data['nama_pembeli'] ?? 'Pelanggan');
$detail_barang = mysqli_real_escape_string($conn, $data['detail_barang'] ?? '-');
$total_harga   = (int)($data['total_harga'] ?? 0);

$sql = "INSERT INTO pesanan (kode_pesanan, nama_pembeli, detail_barang, total_harga, status, tanggal)
        VALUES ('$kode_pesanan', '$nama_pembeli', '$detail_barang', $total_harga, 'Menunggu', NOW())";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['status' => 'ok', 'kode' => $kode_pesanan]);
} else {
    echo json_encode(['status' => 'error', 'pesan' => mysqli_error($conn)]);
}
?>
