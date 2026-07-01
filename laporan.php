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

$where = "WHERE 1=1";

if(!empty($tgl1) && !empty($tgl2)){
    $where .= " AND DATE(t.tanggal) BETWEEN '$tgl1' AND '$tgl2'";
}

$query = mysqli_query($conn, "
SELECT 
    t.no_invoice,
    t.tanggal,
    p.nama_produk,
    p.kategori,
    d.harga,
    d.jumlah,
    d.subtotal
FROM detail_transaksi d
INNER JOIN transaksi t ON d.id_transaksi = t.id_transaksi
INNER JOIN produk p ON d.id_produk = p.id_produk
$where
ORDER BY t.id_transaksi DESC
");

if(!$query){
    die("Query error: " . mysqli_error($conn));
}

$total = 0;
$jumlah_item = 0;
$jumlah_transaksi = 0;
$invoice_unik = [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Penjualan - SIFANI</title>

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
    text-decoration: none;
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
    padding: 23px;
    color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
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

.form-control {
    border-radius: 13px;
    padding: 11px;
}

.btn {
    border-radius: 13px;
    padding: 10px 16px;
}

.table {
    vertical-align: middle;
}

.table thead {
    background: #111827;
    color: white;
}

.badge-kategori {
    background: #dcfce7;
    color: #15803d;
    padding: 8px 13px;
    border-radius: 20px;
    font-weight: 600;
}

.invoice {
    background: #dbeafe;
    color: #1d4ed8;
    padding: 7px 12px;
    border-radius: 12px;
    font-weight: 700;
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
        padding: 0;
    }

    .print-header {
        display: block;
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        font-size: 12px;
    }

    .table thead {
        background: #ddd !important;
        color: black !important;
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
    <a href="laporan.php" class="active"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    <a href="laporan_laba.php"><i class="bi bi-cash-stack"></i> Laba</a>
    <a href="grafik.php"><i class="bi bi-bar-chart"></i> Grafik</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
    <button class="btn btn-primary me-3" id="toggleSidebar">
    <i class="bi bi-list"></i>
    </button>
        <div>
            <h3 class="mb-0">Laporan Penjualan</h3>
            <small class="text-muted">Pantau seluruh transaksi penjualan TOKO SIFANI</small>
        </div>

        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print Laporan
        </button>
    </div>

    <div class="box filter-box">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h5 class="mb-1">
                <i class="bi bi-calendar-range"></i>
                Filter Laporan
            </h5>

            <small class="text-muted">
                Pilih rentang tanggal untuk menampilkan laporan transaksi.
            </small>
        </div>

        <?php if($tgl1 != '' && $tgl2 != ''){ ?>

            <span class="badge bg-primary fs-6">

                <?= date('d M Y',strtotime($tgl1)) ?>

                -

                <?= date('d M Y',strtotime($tgl2)) ?>

            </span>

        <?php } ?>

    </div>

    <form method="GET">

        <div class="row g-3 align-items-end">

            <div class="col-md-4">

                <label class="form-label fw-semibold">
                    Tanggal Awal
                </label>

                <input
                    type="date"
                    name="tgl1"
                    value="<?= htmlspecialchars($tgl1) ?>"
                    class="form-control"
                    required>

            </div>

            <div class="col-md-4">

                <label class="form-label fw-semibold">
                    Tanggal Akhir
                </label>

                <input
                    type="date"
                    name="tgl2"
                    value="<?= htmlspecialchars($tgl2) ?>"
                    class="form-control"
                    required>

            </div>

            <div class="col-md-4">

                <div class="d-grid gap-2">

                    <button class="btn btn-success">

                        <i class="bi bi-search"></i>

                        Tampilkan Laporan

                    </button>

                    <a href="laporan.php" class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-clockwise"></i>

                        Reset Filter

                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

    <?php
    $rows = [];
    while($row = mysqli_fetch_assoc($query)){
        $rows[] = $row;
        $total += $row['subtotal'];
        $jumlah_item += $row['jumlah'];
        $invoice_unik[$row['no_invoice']] = true;
    }
    $jumlah_transaksi = count($invoice_unik);
    ?>

    <div class="row g-4 no-print">
        <div class="col-md-4">
            <div class="stat-card bg-blue">
                <small>Total Penjualan</small>
                <h3><?= rupiah($total) ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-green">
                <small>Jumlah Transaksi</small>
                <h3><?= $jumlah_transaksi ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-orange">
                <small>Total Item Terjual</small>
                <h3><?= $jumlah_item ?> pcs</h3>
            </div>
        </div>
    </div>

    <div class="box">

        <div class="print-header">
            <h3>LAPORAN PENJUALAN TOKO SIFANI</h3>
            <p>
                Periode:
                <?= !empty($tgl1) ? date('d-m-Y', strtotime($tgl1)) : 'Semua' ?>
                -
                <?= !empty($tgl2) ? date('d-m-Y', strtotime($tgl2)) : 'Semua' ?>
            </p>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <h5 class="mb-0">📄 Data Laporan</h5>
            <span class="text-muted">Total data: <?= count($rows) ?></span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Invoice</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                <?php if(count($rows) > 0){ ?>
                    <?php $no=1; foreach($rows as $row){ ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><span class="invoice"><?= htmlspecialchars($row['no_invoice']) ?></span></td>
                            <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
                            <td><strong><?= htmlspecialchars($row['nama_produk']) ?></strong></td>
                            <td><span class="badge-kategori"><?= htmlspecialchars($row['kategori']) ?></span></td>
                            <td><?= rupiah($row['harga']) ?></td>
                            <td><?= $row['jumlah'] ?> pcs</td>
                            <td><strong><?= rupiah($row['subtotal']) ?></strong></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Data laporan belum tersedia.
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="7" class="text-end">Total Penjualan</th>
                        <th><?= rupiah($total) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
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