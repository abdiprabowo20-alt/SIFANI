<?php
session_start();
include 'config/database.php';

/* PROTEKSI OWNER */
if (!isset($_SESSION['user']) || $_SESSION['level'] !== 'owner') {
    header("Location: login.php");
    exit;
}

function rupiah($angka){
    return "Rp " . number_format($angka ?? 0, 0, ',', '.');
}

/* DATA RINGKASAN */
$dProduk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM produk"));
$dKategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT kategori) as total FROM produk"));
$dStok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) as total FROM produk"));

/* CATATAN:
   OWNER dashboard TIDAK pakai transaksi di UI,
   tapi tetap boleh baca data untuk laporan bisnis */
$dOmzet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi"));
$dTransaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi"));

/* GRAFIK PRODUK TERJUAL */
$q = mysqli_query($conn,"
SELECT p.nama_produk, COALESCE(SUM(d.jumlah),0) as total
FROM produk p
LEFT JOIN detail_transaksi d ON p.id_produk = d.id_produk
GROUP BY p.id_produk
");

$label = [];
$data = [];

while($r = mysqli_fetch_assoc($q)){
    $label[] = $r['nama_produk'];
    $data[] = $r['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Owner - SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    background:#eef2f7;
    font-family:Segoe UI;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#111827;
    padding:25px;
    color:white;
    transition:.3s;
}

.sidebar h3{
    font-weight:800;
    margin-bottom:20px;
}

.sidebar a{
    display:block;
    color:#d1d5db;
    text-decoration:none;
    padding:12px;
    border-radius:10px;
    margin-bottom:8px;
}

.sidebar a:hover{
    background:#2563eb;
    color:white;
}

/* HIDE */
.sidebar.hide{
    margin-left:-260px;
}

/* CONTENT */
.content{
    margin-left:280px;
    padding:30px;
    transition:.3s;
}

.content.full{
    margin-left:20px;
}

/* TOPBAR */
.topbar{
    background:white;
    padding:18px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);
}

/* CARD */
.card-box{
    padding:20px;
    border-radius:15px;
    color:white;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

.blue{background:#2563eb}
.green{background:#16a34a}
.orange{background:#f59e0b}
.dark{background:#111827}

.box{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-top:20px;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);
}
</style>
</head>

<body>

<!-- SIDEBAR OWNER -->
<div class="sidebar">
    <h3>🛒 SIFANI OWNER</h3>

    <a href="dashboard_owner.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="profil_owner.php"><i class="bi bi-person-circle"></i> Profil</a>
    <a href="produk_owner.php"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="laporan_owner.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    <a href="laporan_laba_owner.php"><i class="bi bi-cash-stack"></i> Laba</a>
    <a href="grafik_owner.php"><i class="bi bi-bar-chart"></i> Grafik</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">

        <button class="btn btn-primary" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Dashboard Owner</h4>
            <small class="text-muted">Ringkasan bisnis toko</small>
        </div>

        <div class="fw-bold">
            <?= htmlspecialchars($_SESSION['user']) ?>
        </div>

    </div>

    <!-- STAT -->
    <div class="row g-3">

        <div class="col-md-3">
            <div class="card-box blue">
                <h6>Omzet</h6>
                <h3><?= rupiah($dOmzet['total'] ?? 0) ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box green">
                <h6>Transaksi</h6>
                <h3><?= $dTransaksi['total'] ?? 0 ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box orange">
                <h6>Produk</h6>
                <h3><?= $dProduk['total'] ?? 0 ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box dark">
                <h6>Total Stok</h6>
                <h3><?= $dStok['total'] ?? 0 ?></h3>
            </div>
        </div>

    </div>

    <!-- GRAFIK -->
    <div class="box">
        <h5>📊 Produk Terjual</h5>
        <canvas id="chart"></canvas>
    </div>

</div>

<!-- SCRIPT -->
<script>
const btn = document.getElementById("toggleSidebar");
const sidebar = document.querySelector(".sidebar");
const content = document.querySelector(".content");

btn.addEventListener("click", function(){
    sidebar.classList.toggle("hide");
    content.classList.toggle("full");
});

new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($label) ?>,
        datasets: [{
            label: 'Terjual',
            data: <?= json_encode($data) ?>,
            backgroundColor: '#2563eb',
            borderRadius: 10
        }]
    }
});
</script>

</body>
</html>