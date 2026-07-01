<?php
session_start();
include 'config/database.php';

/* =========================
   PROTEKSI OWNER
========================= */
if (!isset($_SESSION['user']) || $_SESSION['level'] !== 'owner') {
    header("Location: login.php");
    exit;
}

/* =========================
   FUNCTION
========================= */
function rupiah($angka){
    return "Rp " . number_format($angka ?? 0, 0, ',', '.');
}

/* =========================
   TAMBAH PRODUK
========================= */
if (isset($_POST['tambah_produk'])) {

    $kode_produk = mysqli_real_escape_string($conn, $_POST['kode_produk']);
    $nama        = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga_beli  = $_POST['harga_beli'];
    $harga_jual  = $_POST['harga_jual'];
    $stok        = $_POST['stok'];

    $gambar = "";

    if (!empty($_FILES['gambar']['name'])) {

        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = time() . "_" . rand(1000,9999) . "." . $ext;

        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $gambar);
    }

    mysqli_query($conn,"
        INSERT INTO produk
        (kode_produk, nama_produk, kategori, deskripsi, harga_beli, harga_jual, stok, gambar)
        VALUES
        ('$kode_produk','$nama','$kategori','$deskripsi','$harga_beli','$harga_jual','$stok','$gambar')
    ");

    header("Location: produk_owner.php");
    exit;
}

/* =========================
   DATA PRODUK
========================= */
$data = mysqli_query($conn,"SELECT * FROM produk ORDER BY id_produk DESC");

$totalProduk = mysqli_num_rows($data);

$qStok = mysqli_query($conn,"SELECT SUM(stok) AS total FROM produk");
$totalStok = mysqli_fetch_assoc($qStok)['total'] ?? 0;

$qKategori = mysqli_query($conn,"SELECT COUNT(DISTINCT kategori) AS total FROM produk");
$totalKategori = mysqli_fetch_assoc($qKategori)['total'] ?? 0;

$qNilai = mysqli_query($conn,"SELECT SUM(harga_beli * stok) AS total FROM produk");
$nilaiPersediaan = mysqli_fetch_assoc($qNilai)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Produk Owner</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#eef2f7;
    font-family:Segoe UI;
}

/* ================= SIDEBAR ================= */
.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#111827;
    padding:25px;
    color:white;
    transition:0.3s ease;
}

.sidebar a{
    display:block;
    color:#d1d5db;
    padding:12px;
    text-decoration:none;
    border-radius:10px;
    margin-bottom:8px;
}

.sidebar a:hover{
    background:#2563eb;
    color:white;
}

/* ================= HIDE FUNCTION ================= */
.sidebar.hide{
    margin-left:-260px;
}

/* ================= CONTENT ================= */
.content{
    margin-left:280px;
    padding:30px;
    transition:0.3s ease;
}

.content.full{
    margin-left:20px;
}

/* ================= BOX ================= */
.box{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-top:20px;
}

/* ================= TABLE ================= */
.table thead{
    background:#111827;
    color:white;
}

.product-img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:10px;
}
</style>
</head>

<body>

<!-- SIDEBAR OWNER (NO TRANSAKSI) -->
<div class="sidebar">
    <h4>🛒 OWNER</h4>

    <a href="dashboard_owner.php">Dashboard</a>
    <a href="produk_owner.php">Produk</a>
    <a href="laporan_owner.php">Laporan</a>
    <a href="laporan_laba_owner.php">Laba</a>
    <a href="grafik_owner.php">Grafik</a>
    <a href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOGGLE BUTTON (WAJIB ADA) -->
    <button class="btn btn-primary mb-3" id="toggleSidebar">
        <i class="bi bi-list"></i>
    </button>

    <h3>Produk Owner</h3>

    <!-- STAT -->
    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <div class="p-3 bg-primary text-white rounded">
                Total Produk <br><b><?= $totalProduk ?></b>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 bg-success text-white rounded">
                Total Stok <br><b><?= $totalStok ?></b>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 bg-warning text-dark rounded">
                Kategori <br><b><?= $totalKategori ?></b>
            </div>
        </div>
    </div>

    <!-- FORM -->
    <div class="box">
        <h5>Tambah Produk</h5>

        <form method="POST" enctype="multipart/form-data" class="row g-3">

            <div class="col-md-4">
                <input type="text" name="kode_produk" class="form-control" placeholder="Kode Produk" required>
            </div>

            <div class="col-md-4">
                <input type="text" name="nama_produk" class="form-control" placeholder="Nama Produk" required>
            </div>

            <div class="col-md-4">
                <input type="text" name="kategori" class="form-control" placeholder="Kategori" required>
            </div>

            <div class="col-md-12">
                <textarea name="deskripsi" class="form-control" placeholder="Deskripsi" required></textarea>
            </div>

            <div class="col-md-3">
                <input type="number" name="harga_beli" class="form-control" placeholder="Harga Beli" required>
            </div>

            <div class="col-md-3">
                <input type="number" name="harga_jual" class="form-control" placeholder="Harga Jual" required>
            </div>

            <div class="col-md-3">
                <input type="number" name="stok" class="form-control" placeholder="Stok" required>
            </div>

            <div class="col-md-3">
                <input type="file" name="gambar" class="form-control">
            </div>

            <div class="col-md-12">
                <button class="btn btn-primary w-100" name="tambah_produk">
                    Tambah Produk
                </button>
            </div>

        </form>
    </div>

    <!-- TABLE -->
    <div class="box">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                </tr>
            </thead>

            <tbody>
            <?php $no=1; while($p = mysqli_fetch_assoc($data)){ ?>
                <tr>
                    <td><?= $no++ ?></td>

                    <td>
                        <?php if($p['gambar']){ ?>
                            <img src="uploads/<?= $p['gambar'] ?>" class="product-img">
                        <?php } ?>
                    </td>

                    <td><?= htmlspecialchars($p['kode_produk']) ?></td>
                    <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                    <td><?= htmlspecialchars($p['kategori']) ?></td>
                    <td><?= rupiah($p['harga_jual']) ?></td>
                    <td><?= $p['stok'] ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<!-- ================= TOGGLE SCRIPT (WAJIB) ================= -->
<script>
document.getElementById("toggleSidebar").addEventListener("click", function(){
    document.querySelector(".sidebar").classList.toggle("hide");
    document.querySelector(".content").classList.toggle("full");
});
</script>

</body>
</html>