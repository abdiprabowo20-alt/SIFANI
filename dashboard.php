<?php
session_start();
include 'config/database.php';

function rupiah($angka){
    return "Rp " . number_format($angka ?? 0, 0, ',', '.');
}

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if(!is_dir("uploads")){
    mkdir("uploads", 0777, true);
}

/* TAMBAH PRODUK */
if(isset($_POST['tambah_produk'])){
    $nama       = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok       = $_POST['stok'];
    $gambar     = "";

    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = time() . "_" . rand(1000,9999) . "." . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $gambar);
    }

    mysqli_query($conn, "INSERT INTO produk 
    (nama_produk, kategori, deskripsi, harga_beli, harga_jual, stok, gambar)
    VALUES 
    ('$nama','$kategori','$deskripsi','$harga_beli','$harga_jual','$stok','$gambar')");

    header("Location: dashboard.php");
    exit;
}

/* HAPUS PRODUK */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id'");
    header("Location: dashboard.php");
    exit;
}

/* DATA DASHBOARD */
$d1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi"));
$d2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM transaksi"));
$d3 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM produk"));

$q4 = mysqli_query($conn, "
SELECT p.nama_produk, COALESCE(SUM(d.jumlah),0) as total
FROM produk p
LEFT JOIN detail_transaksi d ON p.id_produk = d.id_produk
GROUP BY p.id_produk
");

$produk = [];
$total = [];

while($row = mysqli_fetch_assoc($q4)){
    $produk[] = $row['nama_produk'];
    $total[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard TOKO SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
* {
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #eef2f7;
}

.sidebar{
    width:260px;
    height:100vh;
    background:linear-gradient(180deg,#111827,#1f2937);
    position:fixed;
    top:0;
    left:0;
    padding:25px 18px;
    color:white;
    transition:.3s;
    z-index:1000;
}

.sidebar.hide{
    margin-left:-260px;
    transition:.3s;
}

.content.full{
    margin-left:20px;
    transition:.3s;
}

.sidebar,
.content{
    transition:.3s;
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
    transition: 0.3s;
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

.topbar {
    background: white;
    border-radius: 18px;
    padding: 20px 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    margin-bottom: 25px;
}

.stat-card {
    border: none;
    border-radius: 22px;
    padding: 25px;
    color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.stat-card h6 {
    opacity: .9;
}

.stat-card h2 {
    font-weight: 800;
}

.bg-blue {
    background: linear-gradient(135deg, #2563eb, #60a5fa);
}

.bg-green {
    background: linear-gradient(135deg, #059669, #34d399);
}

.bg-orange {
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
}

.box {
    background: white;
    border-radius: 22px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    margin-top: 25px;
}

.form-control {
    border-radius: 12px;
    padding: 12px;
}

.btn {
    border-radius: 12px;
    padding: 10px 16px;
}

.product-img {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 14px;
    border: 1px solid #ddd;
}

.table {
    vertical-align: middle;
}

.table thead {
    background: #111827;
    color: white;
}

.badge-stok {
    background: #e0f2fe;
    color: #0369a1;
    padding: 7px 12px;
    border-radius: 20px;
}

#chart {
    height: 330px !important;
}
.sidebar,
.content{
    transition: .3s ease;
}

.sidebar.hide{
    margin-left: -260px;
}

.content.full{
    margin-left: 20px;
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

<a href="profil.php">
    <i class="bi bi-person-circle"></i> Profil Akun
</a>
    <a href="keranjang.php"><i class="bi bi-cart"></i> Transaksi</a>
    <a href="produk.php"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="laporan.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    <a href="laporan_laba.php"><i class="bi bi-cash-stack"></i> Laba</a>
    <a href="grafik.php"><i class="bi bi-bar-chart"></i> Grafik</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center">

            <button
                class="btn btn-primary me-3"
                id="toggleSidebar">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h3 class="mb-0">Dashboard</h3>
                <small class="text-muted">
                    Kelola produk, transaksi, dan penjualan toko
                </small>
            </div>

        </div>

        <div class="fw-bold">
            Halo, <?= htmlspecialchars($_SESSION['user']) ?>
        </div>

    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-card bg-blue">
                <h6>Total Penjualan</h6>
                <h2><?= rupiah($d1['total'] ?? 0) ?></h2>
                <small>Akumulasi seluruh transaksi</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-green">
                <h6>Jumlah Transaksi</h6>
                <h2><?= $d2['jumlah'] ?></h2>
                <small>Total transaksi masuk</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-orange">
                <h6>Jumlah Produk</h6>
                <h2><?= $d3['jumlah'] ?></h2>
                <small>Produk tersedia di toko</small>
            </div>
        </div>
    </div>

    <div class="box">
        <h5 class="mb-3">📊 Grafik Penjualan Produk</h5>
        <canvas id="chart"></canvas>
    </div>

    <div class="box">
        <h5 class="mb-3">➕ Tambah Produk Baru</h5>

        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="nama_produk" class="form-control" placeholder="Nama Produk" required>
            </div>

            <div class="col-md-4">
                <input type="text" name="kategori" class="form-control" placeholder="Kategori" required>
            </div>

            <div class="col-md-4">
                <input type="file" name="gambar" class="form-control">
            </div>

            <div class="col-md-12">
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi Produk" required></textarea>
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
                <button name="tambah_produk" class="btn btn-primary w-100">
                    <i class="bi bi-plus-circle"></i> Tambah Produk
                </button>
            </div>
        </form>
    </div>

    <div class="box">
        <h5 class="mb-3">📦 Data Produk</h5>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $no=1;
                $data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk DESC");

                while($p = mysqli_fetch_assoc($data)){
                ?>
                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?php if(!empty($p['gambar'])){ ?>
                                <img src="uploads/<?= htmlspecialchars($p['gambar']) ?>" class="product-img">
                            <?php } else { ?>
                                <span class="text-muted">Tidak ada</span>
                            <?php } ?>
                        </td>

                        <td><strong><?= htmlspecialchars($p['nama_produk']) ?></strong></td>
                        <td><?= htmlspecialchars($p['deskripsi'] ?? '-') ?></td>
                        <td><strong><?= rupiah($p['harga_jual']) ?></strong></td>
                        <td><span class="badge-stok"><?= $p['stok'] ?> pcs</span></td>

                        <td>
                            <a href="?hapus=<?= $p['id_produk'] ?>" 
                               onclick="return confirm('Yakin ingin menghapus produk ini?')"
                               class="btn btn-danger btn-sm">
                               <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($produk) ?>,
        datasets: [{
            label: 'Jumlah Terjual',
            data: <?= json_encode($total) ?>,
            backgroundColor: '#2563eb',
            borderRadius: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
<script>

const btn = document.getElementById("toggleSidebar");
const sidebar = document.querySelector(".sidebar");
const content = document.querySelector(".content");

btn.addEventListener("click", function(){

    sidebar.classList.toggle("hide");
    content.classList.toggle("full");

});

</script>
</body>
</html>