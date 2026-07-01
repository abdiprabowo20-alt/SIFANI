<?php
session_start();
include 'config/database.php';

function rupiah($angka){
    return "Rp " . number_format($angka ?? 0, 0, ',', '.');
}

$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Toko Sifani</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
}

.hero {
    background: linear-gradient(135deg, #111827, #2563eb);
    color: white;
    padding: 70px 0;
    border-radius: 0 0 40px 40px;
}

.card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    overflow: hidden;
}

.card img {
    height: 190px;
    object-fit: cover;
}

.btn {
    border-radius: 12px;
}
</style>
</head>

<body>

<div class="hero text-center">
    <h1 class="fw-bold">🛒 TOKO SIFANI</h1>
    <p>Belanja kebutuhan harian dengan mudah dan cepat</p>

    <?php if(isset($_SESSION['user'])){ ?>
        <a href="keranjang.php" class="btn btn-light">Mulai Transaksi</a>
        <a href="logout.php" class="btn btn-outline-light">Logout</a>
    <?php } else { ?>
        <a href="login.php" class="btn btn-light">Login / Daftar</a>
    <?php } ?>
</div>

<div class="container mt-5">

    <h3 class="mb-4">Produk Tersedia</h3>

    <div class="row g-4">
        <?php while($p = mysqli_fetch_assoc($produk)){ ?>
        <div class="col-md-3">
            <div class="card h-100">

                <?php if(!empty($p['gambar'])){ ?>
                    <img src="uploads/<?= $p['gambar'] ?>" class="card-img-top">
                <?php } else { ?>
                    <div class="bg-light text-center p-5 text-muted">
                        Tidak ada gambar
                    </div>
                <?php } ?>

                <div class="card-body">
                    <h5 class="fw-bold"><?= htmlspecialchars($p['nama_produk']) ?></h5>
                    <p class="text-muted mb-1"><?= htmlspecialchars($p['kategori']) ?></p>
                    <h5 class="text-primary"><?= rupiah($p['harga_jual']) ?></h5>
                    <small>Stok: <?= $p['stok'] ?> pcs</small>
                </div>

            </div>
        </div>
        <?php } ?>
    </div>

</div>

</body>
</html>