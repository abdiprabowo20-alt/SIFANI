<?php
session_start();
include 'config/database.php';
if($_SESSION['level'] == 'operator'){
    header("Location: transaksi.php");
    exit;
}

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

function rupiah($angka){
    return "Rp " . number_format($angka ?? 0, 0, ',', '.');
}

$tgl1 = $_GET['tgl1'] ?? '';
$tgl2 = $_GET['tgl2'] ?? '';
$bulan = $_GET['bulan'] ?? '';

$where = "WHERE 1=1";

if(!empty($tgl1) && !empty($tgl2)){
    $where .= " AND DATE(t.tanggal) BETWEEN '$tgl1' AND '$tgl2'";
}

if(!empty($bulan)){
    $where .= " AND MONTH(t.tanggal) = '$bulan'";
}

/* OMZET */
$q1 = mysqli_query($conn, "
SELECT SUM(t.total) as omzet 
FROM transaksi t
$where
");
$d1 = mysqli_fetch_assoc($q1);

/* MODAL */
$q2 = mysqli_query($conn, "
SELECT SUM(p.harga_beli * d.jumlah) as modal
FROM detail_transaksi d
JOIN produk p ON d.id_produk = p.id_produk
JOIN transaksi t ON d.id_transaksi = t.id_transaksi
$where
");
$d2 = mysqli_fetch_assoc($q2);

/* TOTAL TRANSAKSI */
$q3 = mysqli_query($conn, "
SELECT COUNT(*) as total_transaksi
FROM transaksi t
$where
");
$d3 = mysqli_fetch_assoc($q3);

/* TOTAL ITEM */
$q4 = mysqli_query($conn, "
SELECT SUM(d.jumlah) as total_item
FROM detail_transaksi d
JOIN transaksi t ON d.id_transaksi = t.id_transaksi
$where
");
$d4 = mysqli_fetch_assoc($q4);

$omzet = $d1['omzet'] ?? 0;
$modal = $d2['modal'] ?? 0;
$laba  = $omzet - $modal;
$total_transaksi = $d3['total_transaksi'] ?? 0;
$total_item = $d4['total_item'] ?? 0;

$persentase_laba = $omzet > 0 ? ($laba / $omzet) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Laba Rugi - SIFANI</title>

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
    transition:.35s;
}

.sidebar h3 {
    font-weight: 800;
    margin-bottom: 30px;
    transition:.35s;
}

.sidebar a {
    display: block;
    color: #d1d5db;
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 12px;
    margin-bottom: 8px;
    transition:.35s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2563eb;
    color: white;
    transition:.35s;
}

.content {
    margin-left: 280px;
    padding: 30px;
    transition:.35s;
}

.topbar,
.box {
    background: white;
    border-radius: 22px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    margin-bottom: 25px;
}

.stat-card {
    border-radius: 22px;
    padding: 25px;
    color: white;
    min-height: 145px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.stat-card h3 {
    font-weight: 800;
}

.bg-blue {
    background: linear-gradient(135deg, #2563eb, #60a5fa);
}

.bg-red {
    background: linear-gradient(135deg, #dc2626, #fb7185);
}

.bg-green {
    background: linear-gradient(135deg, #059669, #34d399);
}

.bg-purple {
    background: linear-gradient(135deg, #7c3aed, #a78bfa);
}

.bg-orange {
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
}

.form-control,
.form-select {
    border-radius: 13px;
    padding: 11px;
}

.btn {
    border-radius: 13px;
    padding: 10px 16px;
}

.result-box {
    background: linear-gradient(135deg, #111827, #1f2937);
    color: white;
    border-radius: 25px;
    padding: 30px;
}

.progress {
    height: 15px;
    border-radius: 20px;
}

.print-header {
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

@media print {
    .sidebar,
    .topbar,
    .filter-box,
    .btn,
    .no-print {
        display: none !important;
    }

    body {
        background: white;
    }

    .content {
        margin-left: 0;
        padding: 0;
    }

    .box {
        box-shadow: none;
        border-radius: 0;
    }

    .print-header {
        display: block;
        text-align: center;
        margin-bottom: 25px;
    }
}

.sidebar.hide{
    margin-left:-260px;
}

.content.full{
    margin-left:20px;
}

</style>
</head>

<body>

<div class="sidebar">
    <h3>🛒 SIFANI</h3>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="keranjang.php"><i class="bi bi-cart"></i> Transaksi</a>
    <a href="produk.php"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="laporan.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    <a href="laporan_laba.php" class="active"><i class="bi bi-cash-stack"></i> Laba</a>
    <a href="grafik.php"><i class="bi bi-bar-chart"></i> Grafik</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
    <button class="btn btn-primary me-3" id="toggleSidebar">
    <i class="bi bi-list"></i>
    </button>
        <div>
            <h3 class="mb-0">Laporan Laba Rugi</h3>
            <small class="text-muted">Analisis omzet, modal, dan laba bersih toko</small>
        </div>

        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>

    <div class="box filter-box">
        <h5 class="mb-3">🔎 Filter Laporan</h5>

        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tgl1" value="<?= htmlspecialchars($tgl1) ?>" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tgl2" value="<?= htmlspecialchars($tgl2) ?>" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    <option value="">Semua Bulan</option>
                    <?php 
                    $nama_bulan = [
                        1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
                        5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
                        9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
                    ];

                    foreach($nama_bulan as $i => $nama){ 
                    ?>
                        <option value="<?= $i ?>" <?= ($bulan==$i?'selected':'') ?>>
                            <?= $nama ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button class="btn btn-success w-100">
                    <i class="bi bi-search"></i> Filter
                </button>

                <a href="laporan_laba.php" class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="print-header">
        <h3>LAPORAN LABA RUGI TOKO SIFANI</h3>
        <p>
            Periode:
            <?= !empty($tgl1) ? date('d-m-Y', strtotime($tgl1)) : 'Semua' ?>
            -
            <?= !empty($tgl2) ? date('d-m-Y', strtotime($tgl2)) : 'Semua' ?>
        </p>
    </div>

    <div class="row g-4 no-print">
        <div class="col-md-3">
            <div class="stat-card bg-blue">
                <small>Total Omzet</small>
                <h3><?= rupiah($omzet) ?></h3>
                <p class="mb-0">Total penjualan masuk</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-red">
                <small>Total Modal</small>
                <h3><?= rupiah($modal) ?></h3>
                <p class="mb-0">Harga beli produk terjual</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-green">
                <small>Laba Bersih</small>
                <h3><?= rupiah($laba) ?></h3>
                <p class="mb-0">Omzet dikurangi modal</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-purple">
                <small>Transaksi</small>
                <h3><?= $total_transaksi ?></h3>
                <p class="mb-0"><?= $total_item ?> item terjual</p>
            </div>
        </div>
    </div>

    <div class="box">
        <div class="result-box">
            <h5 class="mb-3">Ringkasan Keuntungan</h5>

            <div class="row">
                <div class="col-md-4">
                    <small>Omzet</small>
                    <h4><?= rupiah($omzet) ?></h4>
                </div>

                <div class="col-md-4">
                    <small>Modal</small>
                    <h4><?= rupiah($modal) ?></h4>
                </div>

                <div class="col-md-4">
                    <small>Laba Bersih</small>
                    <h4><?= rupiah($laba) ?></h4>
                </div>
            </div>

            <hr>

            <p class="mb-2">Persentase laba dari omzet: <strong><?= number_format($persentase_laba, 2) ?>%</strong></p>

            <div class="progress">
                <div class="progress-bar bg-success" style="width: <?= min($persentase_laba, 100) ?>%"></div>
            </div>
        </div>
    </div>

    <div class="box">
        <h5>Kesimpulan</h5>

        <?php if($omzet <= 0){ ?>
            <p class="text-muted mb-0">Belum ada transaksi pada periode ini.</p>
        <?php } elseif($laba > 0){ ?>
            <p class="text-success mb-0">
                Toko sedang untung sebesar <strong><?= rupiah($laba) ?></strong>.
            </p>
        <?php } elseif($laba == 0){ ?>
            <p class="text-warning mb-0">
                Toko berada pada kondisi impas.
            </p>
        <?php } else { ?>
            <p class="text-danger mb-0">
                Toko mengalami rugi sebesar <strong><?= rupiah(abs($laba)) ?></strong>.
            </p>
        <?php } ?>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.querySelector(".sidebar");
    const content = document.querySelector(".content");
    const toggle = document.getElementById("toggleSidebar");

    if (!sidebar || !content || !toggle) return;

    if (localStorage.getItem("sidebar") === "hide") {
        sidebar.classList.add("hide");
        content.classList.add("full");
    }

    toggle.addEventListener("click", function () {

        sidebar.classList.toggle("hide");
        content.classList.toggle("full");

        if (sidebar.classList.contains("hide")) {
            localStorage.setItem("sidebar","hide");
        } else {
            localStorage.setItem("sidebar","show");
        }

    });

});
</script>
</body>
</html>