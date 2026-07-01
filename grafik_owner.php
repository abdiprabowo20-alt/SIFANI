<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user']) || $_SESSION['level'] !== 'owner') {
    header("Location: login.php");
    exit;
}

/* =========================
   GRAFIK 1: PRODUK TERLARIS
========================= */
$q1 = mysqli_query($conn, "
SELECT 
    p.nama_produk,
    COALESCE(SUM(d.jumlah),0) AS total_terjual
FROM produk p
LEFT JOIN detail_transaksi d ON p.id_produk = d.id_produk
GROUP BY p.id_produk
ORDER BY total_terjual DESC
");

$labelProduk = [];
$dataProduk = [];

while ($r = mysqli_fetch_assoc($q1)) {
    $labelProduk[] = $r['nama_produk'];
    $dataProduk[] = (int)$r['total_terjual'];
}

/* =========================
   GRAFIK 2: KATEGORI TERJUAL
========================= */
$q2 = mysqli_query($conn, "
SELECT 
    p.kategori,
    COALESCE(SUM(d.jumlah),0) AS total
FROM produk p
LEFT JOIN detail_transaksi d ON p.id_produk = d.id_produk
GROUP BY p.kategori
");

$labelKategori = [];
$dataKategori = [];

while ($r = mysqli_fetch_assoc($q2)) {
    $labelKategori[] = $r['kategori'];
    $dataKategori[] = (int)$r['total'];
}

/* =========================
   GRAFIK 3: OMZET PER PRODUK
========================= */
$q3 = mysqli_query($conn, "
SELECT 
    p.nama_produk,
    COALESCE(SUM(d.subtotal),0) AS omzet
FROM produk p
LEFT JOIN detail_transaksi d ON p.id_produk = d.id_produk
GROUP BY p.id_produk
ORDER BY omzet DESC
");

$labelOmzet = [];
$dataOmzet = [];

while ($r = mysqli_fetch_assoc($q3)) {
    $labelOmzet[] = $r['nama_produk'];
    $dataOmzet[] = (int)$r['omzet'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Grafik Owner - SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    background:#eef2f7;
    font-family:Segoe UI;
}

/* SIDEBAR (JANGAN DIUBAH FITURNYA) */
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

.sidebar.hide{
    margin-left:-260px;
}

.sidebar a{
    display:block;
    color:#d1d5db;
    text-decoration:none;
    padding:12px;
    border-radius:10px;
    margin-bottom:8px;
}

.sidebar a:hover,
.sidebar a.active{
    background:#2563eb;
    color:white;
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

.box{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
}
</style>
</head>

<body>

<!-- SIDEBAR (TETAP ADA HIDE) -->
<div class="sidebar">
    <h3>🛒 OWNER</h3>

    <a href="dashboard_owner.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="produk_owner.php"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="laporan_owner.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    <a href="laporan_laba_owner.php"><i class="bi bi-cash-stack"></i> Laba</a>
    <a href="grafik_owner.php" class="active"><i class="bi bi-bar-chart"></i> Grafik</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <button class="btn btn-primary" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>

        <h4>Grafik Analitik Owner</h4>
    </div>

    <!-- GRAFIK 1 -->
    <div class="box">
        <h6>Produk Terlaris</h6>
        <canvas id="chartProduk"></canvas>
    </div>

    <!-- GRAFIK 2 -->
    <div class="box">
        <h6>Kategori Terjual</h6>
        <canvas id="chartKategori"></canvas>
    </div>

    <!-- GRAFIK 3 -->
    <div class="box">
        <h6>Omzet Per Produk</h6>
        <canvas id="chartOmzet"></canvas>
    </div>

</div>

<script>
/* SIDEBAR TOGGLE (TETAP SIMPLE) */
const btn = document.getElementById("toggleSidebar");
const sidebar = document.querySelector(".sidebar");
const content = document.querySelector(".content");

btn.addEventListener("click", function(){
    sidebar.classList.toggle("hide");
    content.classList.toggle("full");
});

/* =========================
   CHART 1
========================= */
new Chart(document.getElementById("chartProduk"), {
    type: "bar",
    data: {
        labels: <?= json_encode($labelProduk) ?>,
        datasets: [{
            label: "Terjual",
            data: <?= json_encode($dataProduk) ?>,
            backgroundColor: "#2563eb"
        }]
    }
});

/* =========================
   CHART 2 (PIE)
========================= */
new Chart(document.getElementById("chartKategori"), {
    type: "pie",
    data: {
        labels: <?= json_encode($labelKategori) ?>,
        datasets: [{
            data: <?= json_encode($dataKategori) ?>
        }]
    }
});

/* =========================
   CHART 3
========================= */
new Chart(document.getElementById("chartOmzet"), {
    type: "bar",
    data: {
        labels: <?= json_encode($labelOmzet) ?>,
        datasets: [{
            label: "Omzet",
            data: <?= json_encode($dataOmzet) ?>,
            backgroundColor: "#16a34a"
        }]
    }
});
</script>

</body>
</html>