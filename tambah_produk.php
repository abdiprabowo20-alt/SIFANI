<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if(!is_dir("uploads")){
    mkdir("uploads", 0777, true);
}

/* SIMPAN PRODUK */
if(isset($_POST['simpan'])){

    $kode       = mysqli_real_escape_string($conn, $_POST['kode_produk']);
    $nama       = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok       = $_POST['stok'];
    $stok_min   = $_POST['stok_minimal'];
    $gambar     = "";

    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $nama_file = time() . "_" . rand(1000,9999) . "." . $ext;

        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $nama_file);
        $gambar = $nama_file;
    }

    $query = mysqli_query($conn, "
        INSERT INTO produk 
        (kode_produk, nama_produk, kategori, harga_beli, harga_jual, stok, stok_minimal, gambar)
        VALUES
        ('$kode','$nama','$kategori','$harga_beli','$harga_jual','$stok','$stok_min','$gambar')
    ");

    if(!$query){
        die("Error: " . mysqli_error($conn));
    }

    echo "<script>
        alert('Produk berhasil ditambahkan!');
        window.location='produk.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Produk - SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg, #111827, #1f2937);
    position: fixed;
    padding: 25px 18px;
    color: white;
}

.sidebar h3 {
    font-weight: 800;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: #d1d5db;
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 12px;
    margin-bottom: 8px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2563eb;
    color: white;
}

.content {
    margin-left: 280px;
    padding: 30px;
}

.topbar,
.box {
    background: white;
    border-radius: 22px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    margin-bottom: 25px;
}

.form-control {
    border-radius: 13px;
    padding: 12px;
}

.btn {
    border-radius: 13px;
    padding: 11px 16px;
}

.preview-box {
    border: 2px dashed #cbd5e1;
    border-radius: 18px;
    padding: 25px;
    text-align: center;
    color: #64748b;
    background: #f8fafc;
}

.preview-box img {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 18px;
    margin-top: 15px;
    display: none;
}

@media(max-width: 768px){
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .content {
        margin-left: 0;
        padding: 15px;
    }
}
</style>
</head>

<body>

<div class="sidebar">
    <h3>🛒 SIFANI</h3>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="keranjang.php"><i class="bi bi-cart"></i> Transaksi</a>
    <a href="produk.php"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="tambah_produk.php" class="active"><i class="bi bi-plus-circle"></i> Tambah Produk</a>
    <a href="laporan.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    <a href="laporan_laba.php"><i class="bi bi-cash-stack"></i> Laba</a>
    <a href="grafik.php"><i class="bi bi-bar-chart"></i> Grafik</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="col-md-6">
    <label class="form-label">Kode Produk / Barcode</label>
    <input type="text"
           name="kode_produk"
           id="kode_produk"
           class="form-control"
           placeholder="Scan atau ketik barcode">
</div>

<div class="col-md-3">
    <label class="form-label">&nbsp;</label>
    <button type="button"
            class="btn btn-success w-100"
            onclick="startScanner()">
        <i class="bi bi-upc-scan"></i>
        Scan Barcode
    </button>
</div>

<div class="col-md-3">
    <label class="form-label">&nbsp;</label>
    <button type="button"
            class="btn btn-warning w-100"
            onclick="generateKode()">
        <i class="bi bi-lightning"></i>
        Generate
    </button>
</div>
<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">Tambah Produk Baru</h3>
            <small class="text-muted">Input produk baru agar otomatis masuk ke database</small>
        </div>

        <a href="produk.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="box">
        <form method="POST" enctype="multipart/form-data" class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Kode Produk</label>
                <input type="text" name="kode_produk" class="form-control" placeholder="Contoh: PRD001" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" placeholder="Nama produk" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" placeholder="Kategori produk" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Harga Beli</label>
                <input type="number" name="harga_beli" class="form-control" placeholder="Harga beli" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Harga Jual</label>
                <input type="number" name="harga_jual" class="form-control" placeholder="Harga jual" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" placeholder="Stok" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Stok Minimal</label>
                <input type="number" name="stok_minimal" class="form-control" placeholder="Stok minimal" required>
            </div>

            <div class="col-md-12">
                <label class="form-label">Gambar Produk <span class="text-muted">(opsional)</span></label>
                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
            </div>

            <div class="col-md-12">
                <div class="preview-box">
                    <i class="bi bi-image fs-1"></i>
                    <p class="mb-0">Preview gambar akan muncul di sini</p>
                    <img id="preview">
                </div>
            </div>

            <div class="col-md-12 d-flex gap-2">
                <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Produk
                </button>

                <a href="produk.php" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>

</div>

<script>
document.getElementById('gambar').addEventListener('change', function(event){
    const file = event.target.files[0];
    const preview = document.getElementById('preview');

    if(file){
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'inline-block';
    }
});
</script>

</body>
</html>