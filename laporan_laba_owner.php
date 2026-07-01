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

function rupiah($angka){
    return "Rp " . number_format($angka ?? 0, 0, ',', '.');
}

/* =========================
   FILTER
========================= */
$tgl1 = $_GET['tgl1'] ?? '';
$tgl2 = $_GET['tgl2'] ?? '';

$where = "WHERE 1=1";

if (!empty($tgl1) && !empty($tgl2)) {
    $where .= " AND DATE(t.tanggal) BETWEEN '$tgl1' AND '$tgl2'";
}

/* =========================
   QUERY LABA
========================= */
$query = mysqli_query($conn, "
SELECT 
    t.no_invoice,
    t.tanggal,
    p.nama_produk,
    p.kategori,
    p.harga_beli,
    d.harga AS harga_jual,
    d.jumlah,
    (d.jumlah * (d.harga - p.harga_beli)) AS laba
FROM detail_transaksi d
JOIN transaksi t ON d.id_transaksi = t.id_transaksi
JOIN produk p ON d.id_produk = p.id_produk
$where
ORDER BY t.id_transaksi DESC
");

if (!$query) {
    die("Query error: " . mysqli_error($conn));
}

/* =========================
   DATA LOOP
========================= */
$rows = [];
$total_laba = 0;
$total_item = 0;
$total_transaksi = [];

while ($r = mysqli_fetch_assoc($query)) {
    $rows[] = $r;

    $total_laba += $r['laba'];
    $total_item += $r['jumlah'];
    $total_transaksi[$r['no_invoice']] = true;
}

$total_invoice = count($total_transaksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Laba Owner</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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

.sidebar.hide{
    margin-left:-260px;
}

.sidebar a{
    display:block;
    color:#d1d5db;
    padding:12px;
    text-decoration:none;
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

/* BOX */
.box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

/* CARD */
.stat-card{
    padding:20px;
    border-radius:15px;
    color:white;
}

.blue{background:#2563eb}
.green{background:#16a34a}
.orange{background:#f59e0b}

/* TABLE */
.table thead{
    background:#111827;
    color:white;
}

.laba{
    font-weight:bold;
    color:#16a34a;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>OWNER SIFANI</h3>

    <a href="dashboard_owner.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="produk_owner.php"><i class="bi bi-box"></i> Produk</a>
    <a href="laporan_owner.php"><i class="bi bi-file-text"></i> Laporan</a>
    <a href="laporan_laba_owner.php" class="active"><i class="bi bi-cash-stack"></i> Laba</a>
    <a href="grafik_owner.php"><i class="bi bi-bar-chart"></i> Grafik</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOPBAR -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <button class="btn btn-primary" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>

        <h4>Laporan Laba Owner</h4>

        <div></div>
    </div>

    <!-- STAT -->
    <div class="row g-3 mb-3">

        <div class="col-md-4">
            <div class="stat-card blue">
                <small>Total Laba</small>
                <h3><?= rupiah($total_laba) ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card green">
                <small>Total Transaksi</small>
                <h3><?= $total_invoice ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card orange">
                <small>Total Item</small>
                <h3><?= $total_item ?></h3>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="box">

        <h5>Detail Laba</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Qty</th>
                        <th>Laba</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(count($rows) > 0): ?>
                    <?php $no=1; foreach($rows as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $r['no_invoice'] ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($r['tanggal'])) ?></td>
                        <td><b><?= $r['nama_produk'] ?></b></td>
                        <td><?= $r['kategori'] ?></td>
                        <td><?= rupiah($r['harga_beli']) ?></td>
                        <td><?= rupiah($r['harga_jual']) ?></td>
                        <td><?= $r['jumlah'] ?></td>
                        <td class="laba"><?= rupiah($r['laba']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Tidak ada data laba
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="8" class="text-end">TOTAL LABA</th>
                        <th><?= rupiah($total_laba) ?></th>
                    </tr>
                </tfoot>

            </table>
        </div>

    </div>

</div>

<script>
document.getElementById("toggleSidebar").addEventListener("click", function(){
    document.querySelector(".sidebar").classList.toggle("hide");
    document.querySelector(".content").classList.toggle("full");
});
</script>

</body>
</html>