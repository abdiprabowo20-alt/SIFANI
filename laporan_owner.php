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
   FUNCTION RUPIAH
========================= */
function rupiah($angka){
    return "Rp " . number_format($angka ?? 0, 0, ',', '.');
}

/* =========================
   FILTER TANGGAL
========================= */
$tgl1 = $_GET['tgl1'] ?? '';
$tgl2 = $_GET['tgl2'] ?? '';

$where = "WHERE 1=1";

if (!empty($tgl1) && !empty($tgl2)) {
    $where .= " AND DATE(t.tanggal) BETWEEN '$tgl1' AND '$tgl2'";
}

/* =========================
   QUERY LAPORAN
========================= */
$query = mysqli_query($conn,"
SELECT 
    t.no_invoice,
    t.tanggal,
    p.nama_produk,
    p.kategori,
    d.harga,
    d.jumlah,
    d.subtotal
FROM detail_transaksi d
JOIN transaksi t ON d.id_transaksi = t.id_transaksi
JOIN produk p ON d.id_produk = p.id_produk
$where
ORDER BY t.id_transaksi DESC
");

$rows = [];
$total = 0;
$total_item = 0;
$invoice = [];

while($row = mysqli_fetch_assoc($query)){
    $rows[] = $row;
    $total += $row['subtotal'];
    $total_item += $row['jumlah'];
    $invoice[$row['no_invoice']] = true;
}

$total_transaksi = count($invoice);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Owner</title>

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
    transition:0.3s;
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

.sidebar.hide{
    margin-left:-260px;
}

/* CONTENT */
.content{
    margin-left:280px;
    padding:30px;
    transition:0.3s;
}

.content.full{
    margin-left:20px;
}

/* BOX */
.box{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-top:20px;
}

/* TABLE */
.table thead{
    background:#111827;
    color:white;
}

/* PRINT */
@media print{
    .sidebar,
    .no-print,
    button{
        display:none !important;
    }

    body{
        background:white;
    }

    .content{
        margin:0;
        padding:0;
    }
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

    <!-- TOGGLE (WAJIB ADA) -->
    <button class="btn btn-primary mb-3" id="toggleSidebar">
        <i class="bi bi-list"></i>
    </button>

    <div class="d-flex justify-content-between align-items-center">
        <h3>Laporan Owner</h3>

        <button onclick="window.print()" class="btn btn-success">
            Print
        </button>
    </div>

    <!-- FILTER -->
    <div class="box no-print">
        <form method="GET" class="row g-3">

            <div class="col-md-4">
                <label>Tanggal Awal</label>
                <input type="date" name="tgl1" value="<?= $tgl1 ?>" class="form-control">
            </div>

            <div class="col-md-4">
                <label>Tanggal Akhir</label>
                <input type="date" name="tgl2" value="<?= $tgl2 ?>" class="form-control">
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary w-100">
                    Filter
                </button>
            </div>

        </form>
    </div>

    <!-- SUMMARY -->
    <div class="row g-3 no-print">

        <div class="col-md-4">
            <div class="p-3 bg-primary text-white rounded">
                Total Penjualan <br>
                <b><?= rupiah($total) ?></b>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 bg-success text-white rounded">
                Transaksi <br>
                <b><?= $total_transaksi ?></b>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 bg-warning text-dark rounded">
                Item Terjual <br>
                <b><?= $total_item ?></b>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="box">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
            <?php if(count($rows) > 0){ ?>
                <?php $no=1; foreach($rows as $r){ ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $r['no_invoice'] ?></td>
                        <td><?= $r['tanggal'] ?></td>
                        <td><?= $r['nama_produk'] ?></td>
                        <td><?= $r['kategori'] ?></td>
                        <td><?= rupiah($r['harga']) ?></td>
                        <td><?= $r['jumlah'] ?></td>
                        <td><?= rupiah($r['subtotal']) ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data</td>
                </tr>
            <?php } ?>
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="7">Total</th>
                    <th><?= rupiah($total) ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

</div>

<!-- TOGGLE SCRIPT (WAJIB) -->
<script>
document.getElementById("toggleSidebar").addEventListener("click", function(){
    document.querySelector(".sidebar").classList.toggle("hide");
    document.querySelector(".content").classList.toggle("full");
});
</script>

</body>
</html>