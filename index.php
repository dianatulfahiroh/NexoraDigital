<?php

$produk = [
    [
        "nama" => "Laptop",
        "gambar" => "💻",
        "harga" => "Rp5.499.000"
    ],
    [
        "nama" => "Keyboard",
        "gambar" => "⌨️",
        "harga" => "Rp249.000"
    ],
    [
        "nama" => "Mouse",
        "gambar" => "🖱️",
        "harga" => "Rp159.000"
    ]
];


$nama_perusahaan = "Nexora Digital";
$deskripsi = "Menyediakan produk dan layanan teknologi digital.";

$deskripsi_home = "Solusi teknologi untuk kebutuhan digital yang lebih mudah dan praktis.";

$tentang_kami = "Nexora Digital merupakan konsep perusahaan yang menyediakan berbagai perangkat dan perlengkapan teknologi. Kami berkomitmen memberikan pilihan produk berkualitas serta pelayanan yang mudah dan nyaman bagi pelanggan.";

$cari = $_GET["cari"] ?? "";

$hasil_produk = [];

foreach ($produk as $item) {
    if (stripos($item["nama"], $cari) !== false) {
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

    <!-- Menghubungkan CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <div class="logo">NEXORA.</div>

        <nav>
            <a href="#home">Home</a>
            <a href="#about">Tentang</a>
            <a href="#services">Layanan</a>
            <a href="#catalog">Katalog</a>
            <a href="#contact">Kontak</a>
        </nav>
    </header>

    <!-- HOME -->
    <section class="hero" id="home">
       <h1>Welcome to <span><?= $nama_perusahaan; ?></span></h1>

        <p><?= $deskripsi_home; ?></p>

        <a href="#catalog" class="btn">Lihat Produk</a>
    </section>

    <!-- TENTANG KAMI -->
    <section class="about" id="about">
        <h2>Tentang Kami</h2>

        <p><?= $tentang_kami; ?></p>


    </section>

    <!-- LAYANAN -->
    <section class="services" id="services">
        <h2>Layanan Kami</h2>

        <div class="service-container">

            <div class="service-card">
                <h3>🛍️ Katalog Produk</h3>
                <p>
                    Menyediakan berbagai pilihan
                    perangkat teknologi.
                </p>
            </div>

            <div class="service-card">
                <h3>💬 Konsultasi Produk</h3>
                <p>
                    Membantu pelanggan memilih
                    produk sesuai kebutuhan.
                </p>
            </div>

            <div class="service-card">
                <h3>💻 Rekomendasi Perangkat</h3>
                <p>
                    Memberikan rekomendasi
                    perangkat digital.
                </p>
            </div>

        </div>
    </section>

 <!-- KATALOG -->
<section id="catalog">
    <h2>Katalog Produk</h2>

    <p>Temukan produk teknologi pilihan kami.</p>

    <form method="GET" action="#catalog" class="form-cari">
    <input
        type="text"
        name="cari"
        placeholder="Cari produk..."
        value="<?= htmlspecialchars($cari); ?>"
    >

    <button type="submit" class="btn">Cari</button>

    <a href="index.php#catalog" class="btn tombol-reset">Reset</a>
</form>

    <div class="product-container">

        <?php foreach ($hasil_produk as $item) : ?>

            <div class="product-card">
                <div class="gambar">
                    <?= $item["gambar"]; ?>
                </div>

                <h3><?= $item["nama"]; ?></h3>

                <p class="harga">
                    <?= $item["harga"]; ?>
                </p>
            </div>

        <?php endforeach; ?>

        <?php if (empty($hasil_produk)) : ?>
            <p>Produk tidak ditemukan.</p>
        <?php endif; ?>

    </div>
</section>

    <!-- KONTAK -->
    <section class="contact" id="contact">
        <h2>Hubungi Kami</h2>

        <p>
            Ingin mengetahui informasi produk lebih lanjut?
            Hubungi kami melalui email.
        </p>

        <a href="mailto:hello@nexoradigital.example" class="btn">
            Hubungi Kami
        </a>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>
            &copy; 2026 Nexora Digital.
            All Rights Reserved.
        </p>
    </footer>

</body>
</html>
