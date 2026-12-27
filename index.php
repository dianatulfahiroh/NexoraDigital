<?php
session_start();

$nama_perusahaan = "Nexora Digital";

$tentang = "Nexora Digital merupakan perusahaan yang menyediakan berbagai perangkat dan perlengkapan teknologi. Kami hadir untuk membantu pelanggan menemukan produk teknologi yang sesuai dengan kebutuhan mereka.";

$layanan = [
    [
        "ikon" => "🛍️",
        "nama" => "Katalog Produk",
        "deskripsi" => "Menyediakan berbagai pilihan perangkat teknologi.",
        "link" => "#katalog"
    ],
    [
        "ikon" => "💬",
        "nama" => "Konsultasi Produk",
        "deskripsi" => "Membantu pelanggan memilih produk sesuai kebutuhan.",
        "link" => "#kontak"
    ],
    [
        "ikon" => "💻",
        "nama" => "Rekomendasi Perangkat",
        "deskripsi" => "Memberikan pilihan perangkat digital untuk kebutuhan pelanggan.",
        "link" => "#katalog"
    ]
];

$produk = [
    [
        "nama" => "Laptop",
        "kategori" => "Komputer",
        "ikon" => "💻",
        "harga" => "Rp5.499.000",
        "spesifikasi" => "RAM 8GB • SSD 512GB • Layar 14 inch FHD • Garansi 1 Tahun",
        "deskripsi" => "Cocok untuk kebutuhan sekolah, kuliah, kerja kantoran, dan multitasking harian."
    ],
    [
        "nama" => "Keyboard",
        "kategori" => "Aksesoris",
        "ikon" => "⌨️",
        "harga" => "Rp249.000",
        "spesifikasi" => "Koneksi USB/Kabel • Layout Full Size • Tahan Percikan Air",
        "deskripsi" => "Nyaman digunakan untuk mengetik cepat maupun bekerja dalam waktu lama."
    ],
    [
        "nama" => "Mouse",
        "kategori" => "Aksesoris",
        "ikon" => "🖱️",
        "harga" => "Rp159.000",
        "spesifikasi" => "Wireless 2.4GHz • 1600 DPI • Hemat Baterai",
        "deskripsi" => "Desain ergonomis, responsif, dan pas digenggam untuk aktivitas harian."
    ],
    [
        "nama" => "Headset",
        "kategori" => "Aksesoris",
        "ikon" => "🎧",
        "harga" => "Rp199.000",
        "spesifikasi" => "Suara Stereo Bass • Mikrofon Noise-Cancelling • Kabel 3.5mm",
        "deskripsi" => "Ideal untuk rapat online, kelas daring, mendengarkan musik, dan gaming."
    ],
    [
        "nama" => "Monitor",
        "kategori" => "Komputer",
        "ikon" => "🖥️",
        "harga" => "Rp1.499.000",
        "spesifikasi" => "Ukuran 24 inch • Resolusi Full HD • Refresh Rate 75Hz • HDMI",
        "deskripsi" => "Tampilan layar jernih dan nyaman di mata untuk produktivitas maksimal."
    ],
    [
        "nama" => "Printer",
        "kategori" => "Komputer",
        "ikon" => "🖨️",
        "harga" => "Rp899.000",
        "spesifikasi" => "Print, Scan & Copy • Tinta Hemat • Koneksi USB",
        "deskripsi" => "Praktis untuk mencetak tugas, dokumen kantor, maupun foto dengan hasil tajam."
    ],
    [
        "nama" => "Webcam",
        "kategori" => "Aksesoris",
        "ikon" => "📷",
        "harga" => "Rp179.000",
        "spesifikasi" => "Resolusi Full HD 1080p • Built-in Mic • Plug & Play USB",
        "deskripsi" => "Gambar jernih untuk video call, Zoom meeting, dan streaming."
    ],
    [
        "nama" => "Flashdisk",
        "kategori" => "Aksesoris",
        "ikon" => "💾",
        "harga" => "Rp89.000",
        "spesifikasi" => "Kapasitas 64GB • USB 3.0 Kecepatan Tinggi • Bodi Metal",
        "deskripsi" => "Ringkas dan aman untuk menyimpan serta memindahkan file penting."
    ],
    [
        "nama" => "Speaker",
        "kategori" => "Aksesoris",
        "ikon" => "🔊",
        "harga" => "Rp299.000",
        "spesifikasi" => "Bluetooth 5.0 & AUX • Output Stereo • Baterai Tahan 8 Jam",
        "deskripsi" => "Suara lantang dan jernih, cocok untuk ruangan belajar maupun kerja."
    ],
    [
        "nama" => "Tablet",
        "kategori" => "Komputer",
        "ikon" => "📱",
        "harga" => "Rp2.499.000",
        "spesifikasi" => "Layar 10.1 inch • RAM 6GB • Memori 128GB • Baterai 7000mAh",
        "deskripsi" => "Praktis dibawa ke mana saja untuk belajar, membaca e-book, dan hiburan."
    ]
];

$cari = $_GET["cari"] ?? "";
$kategori_aktif = $_GET["kategori"] ?? "Semua";
$hasil_produk = [];

foreach ($produk as $item) {
    $cocok_nama = ($cari === "" || stripos($item["nama"], $cari) !== false);
    $cocok_kategori = ($kategori_aktif === "Semua" || $item["kategori"] === $kategori_aktif);
    if ($cocok_nama && $cocok_kategori) {
        $hasil_produk[] = $item;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexora Digital</title>
    <link rel="stylesheet" href="style.css?v=7">
</head>
<body>

<!-- NAVBAR -->
<header>
    <a href="#home" class="logo">NEXORA.</a>

    <nav>
        <a href="#home">Home</a>
        <a href="#tentang">Tentang</a>
        <a href="#layanan">Layanan</a>
        <a href="#katalog">Katalog</a>
        <a href="#cara-order">Cara Order</a>
        <a href="#riwayat">Riwayat</a>
        <a href="#kontak">Kontak</a>
        <button type="button" class="btn-keranjang-nav" onclick="bukaKeranjang()">
            🛒 <span id="jumlahKeranjang">0</span>
        </button>
        <?php if (isset($_SESSION['user_login'])): ?>
    <a href="logout_user.php" style="color:#ef4444; font-weight:bold;">
        Logout (<?= htmlspecialchars($_SESSION['user_nama']); ?>)
    </a>
<?php else: ?>
    <a href="login_user.php" style="font-weight:bold;">Login</a>
<?php endif; ?>

    </nav>
</header>

<!-- HOME -->
<section id="home" class="hero">
    <div class="hero-content">
        <h1>Welcome to <span>Nexora Digital</span></h1>
        <p>Solusi teknologi untuk kebutuhan digital yang lebih mudah dan praktis.</p>
        <a href="#katalog" class="btn-produk">Lihat Produk</a>
    </div>
</section>

<!-- TENTANG -->
<section id="tentang" class="section">
    <div class="section-heading">
        <p class="subjudul">KENALI KAMI</p>
        <h2>Tentang Kami</h2>
    </div>

    <div class="about-content">
        <div class="about-icon">🌐</div>

        <div>
            <h3><?= $nama_perusahaan; ?></h3>
            <p><?= $tentang; ?></p>
        </div>
    </div>
</section>

<!-- LAYANAN -->
<section id="layanan" class="section layanan-section">
    <div class="section-heading">
        <p class="subjudul">APA YANG KAMI TAWARKAN</p>
        <h2>Layanan Kami</h2>
        <p>Pilih layanan sesuai kebutuhan teknologi kamu.</p>
    </div>

    <div class="service-container">
        <?php foreach ($layanan as $item) : ?>
            <a href="<?= $item["link"]; ?>" class="service-card">
                <div class="service-icon">
                    <?= $item["ikon"]; ?>
                </div>

                <h3><?= $item["nama"]; ?></h3>
                <p><?= $item["deskripsi"]; ?></p>

                <span class="service-link">Lihat layanan →</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- KATALOG -->
<section id="katalog" class="section katalog-section">
    <div class="section-heading">
        <p class="subjudul">PRODUK PILIHAN</p>
        <h2>Katalog Produk</h2>
        <p>Klik salah satu produk untuk melihat spesifikasi, beli, atau masukkan ke keranjang.</p>
    </div>

    <!-- FILTER KATEGORI -->
    <div class="filter-kategori">
        <a href="?kategori=Semua&cari=<?= urlencode($cari); ?>#katalog" class="btn-filter <?= $kategori_aktif === 'Semua' ? 'aktif' : ''; ?>">Semua</a>
        <a href="?kategori=Komputer&cari=<?= urlencode($cari); ?>#katalog" class="btn-filter <?= $kategori_aktif === 'Komputer' ? 'aktif' : ''; ?>">Komputer</a>
        <a href="?kategori=Aksesoris&cari=<?= urlencode($cari); ?>#katalog" class="btn-filter <?= $kategori_aktif === 'Aksesoris' ? 'aktif' : ''; ?>">Aksesoris</a>
    </div>

    <form method="GET" action="#katalog" class="form-cari">
        <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori_aktif); ?>">
        <input
            type="text"
            name="cari"
            placeholder="Cari nama produk..."
            value="<?= htmlspecialchars($cari); ?>"
        >
        <button type="submit" class="btn">Cari</button>
        <a href="index.php#katalog" class="btn reset-btn">Reset</a>
    </form>

    <?php if ($cari === "" && $kategori_aktif === "Semua") : ?>

        <div class="product-lane">
            <div class="product-track">
                <?php for ($putaran = 0; $putaran < 2; $putaran++) : ?>
                    <?php foreach (array_slice($produk, 0, 5) as $item) : ?>
                        <div class="product-card"
                             onclick="bukaDetailProduk(
                                 '<?= htmlspecialchars($item['ikon'], ENT_QUOTES); ?>',
                                 '<?= htmlspecialchars($item['nama'], ENT_QUOTES); ?>',
                                 '<?= htmlspecialchars($item['harga'], ENT_QUOTES); ?>',
                                 '<?= htmlspecialchars($item['spesifikasi'], ENT_QUOTES); ?>',
                                 '<?= htmlspecialchars($item['deskripsi'], ENT_QUOTES); ?>'
                             )">
                            <div class="product-icon"><?= $item["ikon"]; ?></div>
                            <h3><?= $item["nama"]; ?></h3>
                            <p class="harga"><?= $item["harga"]; ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>

        <div class="product-lane lane-reverse">
            <div class="product-track">
                <?php for ($putaran = 0; $putaran < 2; $putaran++) : ?>
                    <?php foreach (array_slice($produk, 5, 5) as $item) : ?>
                        <div class="product-card"
                             onclick="bukaDetailProduk(
                                 '<?= htmlspecialchars($item['ikon'], ENT_QUOTES); ?>',
                                 '<?= htmlspecialchars($item['nama'], ENT_QUOTES); ?>',
                                 '<?= htmlspecialchars($item['harga'], ENT_QUOTES); ?>',
                                 '<?= htmlspecialchars($item['spesifikasi'], ENT_QUOTES); ?>',
                                 '<?= htmlspecialchars($item['deskripsi'], ENT_QUOTES); ?>'
                             )">
                            <div class="product-icon"><?= $item["ikon"]; ?></div>
                            <h3><?= $item["nama"]; ?></h3>
                            <p class="harga"><?= $item["harga"]; ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>

    <?php else : ?>

        <div class="product-container">
            <?php foreach ($hasil_produk as $item) : ?>
                <div class="product-card"
                     onclick="bukaDetailProduk(
                         '<?= htmlspecialchars($item['ikon'], ENT_QUOTES); ?>',
                         '<?= htmlspecialchars($item['nama'], ENT_QUOTES); ?>',
                         '<?= htmlspecialchars($item['harga'], ENT_QUOTES); ?>',
                         '<?= htmlspecialchars($item['spesifikasi'], ENT_QUOTES); ?>',
                         '<?= htmlspecialchars($item['deskripsi'], ENT_QUOTES); ?>'
                     )">
                    <div class="product-icon"><?= $item["ikon"]; ?></div>
                    <h3><?= $item["nama"]; ?></h3>
                    <p class="harga"><?= $item["harga"]; ?></p>
                </div>
            <?php endforeach; ?>

            <?php if (empty($hasil_produk)) : ?>
                <p>Produk tidak ditemukan.</p>
            <?php endif; ?>
        </div>

    <?php endif; ?>
</section>

<!-- CARA ORDER & PEMBAYARAN -->
<section id="cara-order" class="section cara-order-section">
    <div class="section-heading">
        <p class="subjudul">ALUR PEMESANAN</p>
        <h2>Cara Order & Pembayaran</h2>
        <p>Ikuti langkah mudah berikut untuk memesan produk di Nexora Digital.</p>
    </div>

    <div class="order-grid">
        <div class="order-card">
            <div class="order-step">1</div>
            <h3>Pilih Produk</h3>
            <p>Klik perangkat di menu <strong>Katalog</strong> untuk melihat detail & spesifikasi.</p>
        </div>

        <div class="order-card">
            <div class="order-step">2</div>
            <h3>Beli atau Keranjang</h3>
            <p>Pilih <strong>+ Masukkan Keranjang</strong> untuk belanja banyak, atau langsung <strong>Beli Sekarang</strong>.</p>
        </div>

        <div class="order-card">
            <div class="order-step">3</div>
            <h3>Pilih Pembayaran</h3>
            <p>Bayar melalui <strong>Transfer Bank</strong>, <strong>E-Wallet</strong>, <strong>QRIS</strong>, atau <strong>COD</strong>.</p>
        </div>

        <div class="order-card">
            <div class="order-step">4</div>
            <h3>Cetak Struk & Riwayat</h3>
            <p>Dapatkan nota pembayaran yang bisa dicetak & otomatis tersimpan di <strong>Riwayat</strong>.</p>
        </div>
    </div>
</section>

<!-- RIWAYAT PESANAN -->
<section id="riwayat" class="section riwayat-section">
    <div class="section-heading">
        <p class="subjudul">DATA TRANSAKSI</p>
        <h2>Riwayat Pesanan</h2>
        <p>Daftar pesanan simulasi yang pernah dibuat di browser ini.</p>
    </div>

    <div class="riwayat-wrapper">
        <div id="wadahRiwayat"></div>
        <div class="riwayat-aksi">
            <button type="button" class="btn-hapus-riwayat" id="btnHapusRiwayat" onclick="hapusSemuaRiwayat()" style="display: none;">
                Hapus Semua Riwayat
            </button>
        </div>
    </div>
</section>

<!-- KONTAK -->
<section id="kontak" class="section contact-section">
    <div class="section-heading">
        <p class="subjudul">HUBUNGI KAMI</p>
        <h2>Butuh Bantuan?</h2>
        <p>Kirim pertanyaan langsung atau hubungi Nexora Digital melalui email.</p>
    </div>

    <div class="contact-wrapper">
        <!-- Kartu Email -->
        <div class="contact-card">
            <div class="contact-icon">📩</div>
            <h3>Hubungi Nexora Digital</h3>
            <p>Kirim pertanyaan atau konsultasikan kebutuhan teknologi kamu dengan tim kami.</p>
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=dianadianatulfahiro@gmail.com&su=Pertanyaan%20Nexora%20Digital"
               target="_blank"
               class="btn">
                Buka Gmail
            </a>
        </div>

        <!-- Form Pesan Cepat -->
        <form class="contact-form" action="https://mail.google.com/mail/" method="GET" target="_blank">
            <input type="hidden" name="view" value="cm">
            <input type="hidden" name="fs" value="1">
            <input type="hidden" name="to" value="dianadianatulfahiro@gmail.com">
            <h3>Kirim Pesan Cepat</h3>
            <input type="text" name="su" placeholder="Nama / Subjek Pesan" required>
            <textarea name="body" rows="4" placeholder="Tulis pertanyaan atau kebutuhan kamu di sini..." required></textarea>
            <button type="submit" class="btn">Kirim Pesan</button>
        </form>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-content">
        <div class="footer-brand">
            <h3>NEXORA DIGITAL</h3>
            <p>Solusi teknologi untuk kebutuhan digital yang lebih mudah dan praktis.</p>
        </div>

        <div class="footer-links">
            <h4>Navigasi</h4>
            <a href="#home">Home</a>
            <a href="#tentang">Tentang</a>
            <a href="#layanan">Layanan</a>
            <a href="#katalog">Katalog</a>
            <a href="#cara-order">Cara Order</a>
            <a href="#riwayat">Riwayat</a>
            <a href="#kontak">Kontak</a>
        </div>

        <div class="footer-contact">
            <h4>Kontak</h4>
            <p>Email: dianadianatulfahiro@gmail.com</p>
            <p>Jam Layanan: Senin - Sabtu (09.00 - 17.00)</p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© 2026 Nexora Digital. All Rights Reserved.</p>
    </div>
</footer>

<!-- POPUP DETAIL PRODUK & CHECKOUT SIMULASI -->
<div id="modalProduk" class="modal-overlay" onclick="tutupModal(event)">
    <div class="modal-box">
        <span class="modal-close" onclick="tutupModalPaksa()">×</span>

        <!-- TAMPILAN 1: FORM PEMBELIAN SATUAN -->
        <div id="tampilanFormOrder">
            <div id="modalIkon" class="modal-icon"></div>
            <h3 id="modalNama"></h3>
            <p id="modalHarga" class="modal-harga"></p>

            <div class="modal-detail">
                <h4>Kriteria & Spesifikasi:</h4>
                <p id="modalSpesifikasi"></p>
                <h4>Deskripsi:</h4>
                <p id="modalDeskripsi"></p>
            </div>

            <form class="modal-form" onsubmit="prosesCheckout(event)">
                <label>Nama Pembeli:</label>
                <input type="text" id="inputPembeli" placeholder="Masukkan nama lengkap" required>

                <label>Alamat Pengiriman:</label>
                <input type="text" id="inputAlamat" placeholder="Masukkan alamat lengkap" required>

                <label>Jumlah Beli:</label>
                <input type="number" id="inputJumlah" value="1" min="1" onchange="hitungTotal()" onkeyup="hitungTotal()" required>

                <div class="total-box">
                    <span>Total Harga:</span>
                    <strong id="teksTotal">Rp0</strong>
                </div>

                <label>Metode Pembayaran:</label>
                <select id="inputBayar" onchange="tampilkanInfoBayar('inputBayar', 'infoBayar')" required>
                    <option value="Transfer Bank (BCA)">Transfer Bank (BCA)</option>
                    <option value="E-Wallet (DANA/OVO/GoPay)">E-Wallet (DANA/OVO/GoPay)</option>
                    <option value="QRIS">QRIS</option>
                    <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                </select>

                <div id="infoBayar" class="info-bayar">
                    Silakan transfer ke:<br>
                    <strong>BCA: 1234567890</strong> a.n. Nexora Digital
                </div>

                <div class="modal-aksi-bawah">
                    <button type="button" class="btn btn-cart-modal" onclick="tambahDariModal()">+ Masukkan Keranjang</button>
                    <button type="submit" class="btn btn-beli">Beli Sekarang</button>
                </div>
            </form>
        </div>

        <!-- TAMPILAN 2: STRUK / NOTA PEMBAYARAN -->
        <div id="tampilanStruk" style="display: none;">
            <div class="struk-icon">✅</div>
            <h3>Pesanan Berhasil Dibuat!</h3>
            <p class="struk-sub">Terima kasih, pesanan kamu sudah masuk ke sistem Admin dan Riwayat Pesanan.</p>

            <div class="struk-detail">
                <p><span>Kode Pesanan</span> <strong id="strukKode"></strong></p>
                <p><span>Nama Pembeli</span> <strong id="strukPembeli"></strong></p>
                <p><span>Alamat</span> <strong id="strukAlamat"></strong></p>
                <hr>
                <p><span>Produk</span> <strong id="strukProduk"></strong></p>
                <p><span>Jumlah</span> <strong id="strukJumlah"></strong></p>
                <p><span>Pembayaran</span> <strong id="strukMetode"></strong></p>
                <hr>
                <p class="struk-total"><span>Total Bayar</span> <strong id="strukTotal"></strong></p>
                <p><span>Status</span> <span class="badge-lunas">Menunggu Konfirmasi Admin</span></p>
            </div>

            <div class="struk-aksi">
                <button type="button" class="btn btn-cetak" onclick="window.print()">🖨️ Cetak Struk</button>
                <button type="button" class="btn btn-beli" onclick="tutupModalPaksa()">Selesai & Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- POPUP KERANJANG BELANJA -->
<div id="modalKeranjang" class="modal-overlay" onclick="tutupKeranjangOverlay(event)">
    <div class="modal-box">
        <span class="modal-close" onclick="tutupKeranjang()">×</span>
        <h3>🛒 Keranjang Belanja</h3>
        <div id="isiKeranjang" class="keranjang-list"></div>

        <form id="formCheckoutKeranjang" class="modal-form" onsubmit="checkoutKeranjang(event)" style="display:none; margin-top:15px;">
            <div class="total-box">
                <span>Total Keranjang:</span>
                <strong id="totalKeranjang">Rp0</strong>
            </div>

            <label>Nama Pembeli:</label>
            <input type="text" id="cartPembeli" placeholder="Masukkan nama lengkap" required>

            <label>Alamat Pengiriman:</label>
            <input type="text" id="cartAlamat" placeholder="Masukkan alamat lengkap" required>

            <label>Metode Pembayaran:</label>
            <select id="cartBayar" onchange="tampilkanInfoBayar('cartBayar', 'infoBayarCart')" required>
                <option value="Transfer Bank (BCA)">Transfer Bank (BCA)</option>
                <option value="E-Wallet (DANA/OVO/GoPay)">E-Wallet (DANA/OVO/GoPay)</option>
                <option value="QRIS">QRIS</option>
                <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
            </select>

            <div id="infoBayarCart" class="info-bayar">
                Silakan transfer ke:<br>
                <strong>BCA: 1234567890</strong> a.n. Nexora Digital
            </div>

            <button type="submit" class="btn btn-beli">Bayar Semua di Keranjang</button>
        </form>
    </div>
</div>

<!-- JAVASCRIPT CHECKOUT, KERANJANG, RIWAYAT & ACTIVE NAVBAR -->
<script>
    let ikonProdukAktif = "";
    let namaProdukAktif = "";
    let hargaProdukAngka = 0;

    function formatRupiah(angka) {
        return "Rp" + angka.toLocaleString("id-ID");
    }

    function bukaDetailProduk(ikon, nama, harga, spesifikasi, deskripsi) {
        ikonProdukAktif = ikon;
        namaProdukAktif = nama;
        hargaProdukAngka = parseInt(harga.replace(/[^0-9]/g, ""), 10) || 0;

        document.getElementById("modalIkon").innerText = ikon;
        document.getElementById("modalNama").innerText = nama;
        document.getElementById("modalHarga").innerText = harga;
        document.getElementById("modalSpesifikasi").innerText = spesifikasi;
        document.getElementById("modalDeskripsi").innerText = deskripsi;
        document.getElementById("inputJumlah").value = 1;

        document.getElementById("tampilanFormOrder").style.display = "block";
        document.getElementById("tampilanStruk").style.display = "none";

        hitungTotal();
        tampilkanInfoBayar("inputBayar", "infoBayar");

        document.getElementById("modalProduk").style.display = "flex";
    }

    function tambahDariModal() {
        const jumlah = parseInt(document.getElementById("inputJumlah").value, 10) || 1;
        const cart = ambilKeranjang();
        const index = cart.findIndex(item => item.nama === namaProdukAktif);

        if (index !== -1) {
            cart[index].jumlah += jumlah;
        } else {
            cart.push({
                nama: namaProdukAktif,
                ikon: ikonProdukAktif,
                harga: hargaProdukAngka,
                jumlah: jumlah
            });
        }

        simpanKeranjang(cart);
        tutupModalPaksa();
        alert(namaProdukAktif + " (" + jumlah + " pcs) berhasil masuk ke keranjang!");
    }

    function hitungTotal() {
        const jumlah = parseInt(document.getElementById("inputJumlah").value, 10) || 1;
        document.getElementById("teksTotal").innerText = formatRupiah(hargaProdukAngka * jumlah);
    }

    function tampilkanInfoBayar(selectId, infoId) {
        const bayar = document.getElementById(selectId).value;
        const info = document.getElementById(infoId);

        if (bayar.includes("Transfer Bank")) {
            info.innerHTML = "Silakan transfer ke:<br><strong>BCA: 1234567890</strong> a.n. Nexora Digital";
        } else if (bayar.includes("E-Wallet")) {
            info.innerHTML = "Silakan kirim ke:<br><strong>DANA / OVO / GoPay: 0812-3456-7890</strong> a.n. Nexora Digital";
        } else if (bayar.includes("QRIS")) {
            info.innerHTML =
                "<strong>Scan QRIS (Simulasi Tugas):</strong><br>" +
                "<img src='https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Pembayaran-Nexora-Digital' alt='QRIS Contoh' style='width:140px; height:140px; margin-top:8px; border-radius:8px; border:1px solid #c4b5fd; padding:4px; background:#fff;'><br>" +
                "<small style='color:#6b7280;'>*Scan QRIS simulasi untuk demo pemesanan.</small>";
        } else {
            info.innerHTML = "<strong>COD (Bayar di Tempat):</strong><br>Siapkan uang pas saat kurir mengantar pesanan.";
        }
    }

    // FITUR KERANJANG BELANJA
    function ambilKeranjang() {
        return JSON.parse(localStorage.getItem("keranjangNexora") || "[]");
    }

    function simpanKeranjang(data) {
        localStorage.setItem("keranjangNexora", JSON.stringify(data));
        updateBadgeKeranjang();
    }

    function updateBadgeKeranjang() {
        const cart = ambilKeranjang();
        const totalItem = cart.reduce((sum, item) => sum + item.jumlah, 0);
        document.getElementById("jumlahKeranjang").innerText = totalItem;
    }

    function hapusItemKeranjang(index) {
        const cart = ambilKeranjang();
        cart.splice(index, 1);
        simpanKeranjang(cart);
        renderKeranjang();
    }

    function renderKeranjang() {
        const cart = ambilKeranjang();
        const wadah = document.getElementById("isiKeranjang");
        const form = document.getElementById("formCheckoutKeranjang");

        if (cart.length === 0) {
            wadah.innerHTML = "<p class='riwayat-kosong'>Keranjang kamu masih kosong.</p>";
            form.style.display = "none";
            return;
        }

        let totalHarga = 0;
        let html = "";
        cart.forEach((item, idx) => {
            const sub = item.harga * item.jumlah;
            totalHarga += sub;
            html += `
                <div class="keranjang-item">
                    <div>
                        <strong>${item.ikon} ${item.nama}</strong><br>
                        <small>${item.jumlah} pcs × ${formatRupiah(item.harga)}</small>
                    </div>
                    <div class="keranjang-kanan">
                        <strong>${formatRupiah(sub)}</strong>
                        <button type="button" class="btn-hapus-item" onclick="hapusItemKeranjang(${idx})">✕</button>
                    </div>
                </div>
            `;
        });

        wadah.innerHTML = html;
        document.getElementById("totalKeranjang").innerText = formatRupiah(totalHarga);
        form.style.display = "flex";
    }

    function bukaKeranjang() {
        renderKeranjang();
        tampilkanInfoBayar("cartBayar", "infoBayarCart");
        document.getElementById("modalKeranjang").style.display = "flex";
    }

    function tutupKeranjang() {
        document.getElementById("modalKeranjang").style.display = "none";
    }

    function tutupKeranjangOverlay(event) {
        if (event.target.id === "modalKeranjang") tutupKeranjang();
    }

    function checkoutKeranjang(event) {
        event.preventDefault();
        const cart = ambilKeranjang();
        if (cart.length === 0) return;

        const pembeli = document.getElementById("cartPembeli").value;
        const alamat = document.getElementById("cartAlamat").value;
        const bayar = document.getElementById("cartBayar").value;

        let totalHarga = 0;
        let totalQty = 0;
        const daftarNama = cart.map(item => {
            totalHarga += item.harga * item.jumlah;
            totalQty += item.jumlah;
            return `${item.nama} (${item.jumlah})`;
        }).join(", ");

        const kodeAcak = "NXR-" + Math.floor(1000 + Math.random() * 9000);
        const totalTeks = formatRupiah(totalHarga);

        // Kirim ke database (admin.php)
        fetch('simpan_pesanan.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                kode_pesanan: kodeAcak,
                nama_pembeli: pembeli,
                detail_barang: daftarNama + " | Alamat: " + alamat + " | Bayar: " + bayar,
                total_harga: totalHarga
            })
        })
        .then(res => res.json())
        .then(hasil => {
            if (hasil.status !== 'ok') {
                alert("Gagal menyimpan ke database: " + hasil.pesan);
            }
        })
        .catch(err => {
            console.error("Error:", err);
            alert("Gagal terhubung ke simpan_pesanan.php. Pastikan Laragon aktif.");
        });

        simpanKeRiwayat(kodeAcak, pembeli, alamat, daftarNama, totalQty, bayar, totalTeks);
        simpanKeranjang([]);
        tutupKeranjang();

        document.getElementById("strukKode").innerText = kodeAcak;
        document.getElementById("strukPembeli").innerText = pembeli;
        document.getElementById("strukAlamat").innerText = alamat;
        document.getElementById("strukProduk").innerText = daftarNama;
        document.getElementById("strukJumlah").innerText = totalQty + " pcs";
        document.getElementById("strukMetode").innerText = bayar;
        document.getElementById("strukTotal").innerText = totalTeks;

        document.getElementById("tampilanFormOrder").style.display = "none";
        document.getElementById("tampilanStruk").style.display = "block";
        document.getElementById("modalProduk").style.display = "flex";
    }

    // FITUR RIWAYAT PESANAN
    function simpanKeRiwayat(kode, pembeli, alamat, produk, jumlah, metode, total) {
        const riwayat = JSON.parse(localStorage.getItem("riwayatNexora") || "[]");
        riwayat.unshift({ kode, pembeli, alamat, produk, jumlah, metode, total });
        localStorage.setItem("riwayatNexora", JSON.stringify(riwayat));
        tampilkanRiwayat();
    }

    function tampilkanRiwayat() {
        const data = JSON.parse(localStorage.getItem("riwayatNexora") || "[]");
        const wadah = document.getElementById("wadahRiwayat");
        const btnHapus = document.getElementById("btnHapusRiwayat");

        if (data.length === 0) {
            wadah.innerHTML = "<p class='riwayat-kosong'>Belum ada pesanan. Yuk pesan produk di Katalog!</p>";
            btnHapus.style.display = "none";
            return;
        }

        let html = `
            <table class="riwayat-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pembeli</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
        `;

        data.forEach(item => {
            html += `
                <tr>
                    <td><strong>${item.kode}</strong></td>
                    <td>${item.pembeli}</td>
                    <td>${item.produk}</td>
                    <td>${item.jumlah} pcs</td>
                    <td>${item.metode}</td>
                    <td><strong>${item.total}</strong></td>
                    <td><span class="badge-lunas">Menunggu</span></td>
                </tr>
            `;
        });

        html += "</tbody></table>";
        wadah.innerHTML = html;
        btnHapus.style.display = "inline-block";
    }

    function hapusSemuaRiwayat() {
        if (confirm("Yakin ingin menghapus semua riwayat pesanan?")) {
            localStorage.removeItem("riwayatNexora");
            tampilkanRiwayat();
        }
    }

    function prosesCheckout(event) {
        event.preventDefault();

        const pembeli = document.getElementById("inputPembeli").value;
        const alamat = document.getElementById("inputAlamat").value;
        const jumlah = parseInt(document.getElementById("inputJumlah").value, 10) || 1;
        const bayar = document.getElementById("inputBayar").value;
        const totalHarga = hargaProdukAngka * jumlah;
        const totalTeks = formatRupiah(totalHarga);
        const kodeAcak = "NXR-" + Math.floor(1000 + Math.random() * 9000);
        const detailProduk = `${namaProdukAktif} (${jumlah})`;

        // Kirim ke database (admin.php)
        fetch('simpan_pesanan.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                kode_pesanan: kodeAcak,
                nama_pembeli: pembeli,
                detail_barang: detailProduk + " | Alamat: " + alamat + " | Bayar: " + bayar,
                total_harga: totalHarga
            })
        })
        .then(res => res.json())
        .then(hasil => {
            if (hasil.status !== 'ok') {
                alert("Gagal menyimpan ke database: " + hasil.pesan);
            }
        })
        .catch(err => {
            console.error("Error:", err);
            alert("Gagal terhubung ke simpan_pesanan.php. Pastikan Laragon aktif.");
        });

        document.getElementById("strukKode").innerText = kodeAcak;
        document.getElementById("strukPembeli").innerText = pembeli;
        document.getElementById("strukAlamat").innerText = alamat;
        document.getElementById("strukProduk").innerText = namaProdukAktif;
        document.getElementById("strukJumlah").innerText = jumlah + " pcs";
        document.getElementById("strukMetode").innerText = bayar;
        document.getElementById("strukTotal").innerText = totalTeks;

        simpanKeRiwayat(kodeAcak, pembeli, alamat, namaProdukAktif, jumlah, bayar, totalTeks);

        document.getElementById("tampilanFormOrder").style.display = "none";
        document.getElementById("tampilanStruk").style.display = "block";
    }

    function tutupModalPaksa() {
        document.getElementById("modalProduk").style.display = "none";
    }

    function tutupModal(event) {
        if (event.target.id === "modalProduk") {
            tutupModalPaksa();
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        updateBadgeKeranjang();
        tampilkanRiwayat();
    });
</script>

</body>
</html>
