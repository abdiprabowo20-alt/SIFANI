<?php
session_start();
include 'config/database.php';
if($_SESSION['level'] == 'operator'){
    header("Location: transaksi.php");
    exit;
}

function rupiah($angka){
    return "Rp " . number_format($angka ?? 0, 0, ',', '.');
}

/* ==========================
   PROTEKSI LOGIN DAN ROLE
========================== */

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['level'] == 'operator') {
    header("Location: dashboard_operator.php");
    exit;
}
/* ==========================
   TAMBAH PRODUK
========================== */

if (isset($_POST['tambah_produk'])) {

    // operator tidak boleh akses POST ini
    if ($_SESSION['level'] == 'operator') {
        header("Location: dashboard_operator.php");
        exit;
    }

    $kode_produk = mysqli_real_escape_string($conn, $_POST['kode_produk']);
    $nama        = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga_beli  = $_POST['harga_beli'];
    $harga_jual  = $_POST['harga_jual'];
    $stok        = $_POST['stok'];

    $gambar = "";

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {

        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);

        $gambar = time() . "_" . rand(1000, 9999) . "." . $ext;

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "uploads/" . $gambar
        );
    }

    mysqli_query($conn, "
        INSERT INTO produk
        (kode_produk, nama_produk, kategori, deskripsi, harga_beli, harga_jual, stok, gambar)
        VALUES
        ('$kode_produk', '$nama', '$kategori', '$deskripsi', '$harga_beli', '$harga_jual', '$stok', '$gambar')
    ");

    header("Location: produk.php");
    exit;
}
$data = mysqli_query($conn,"
SELECT *
FROM produk
ORDER BY id_produk DESC
");

$totalProduk = mysqli_num_rows($data);

$qStok = mysqli_query($conn,"SELECT SUM(stok) total FROM produk");
$totalStok = mysqli_fetch_assoc($qStok)['total'];

$qKategori = mysqli_query($conn,"SELECT COUNT(DISTINCT kategori) total FROM produk");
$totalKategori = mysqli_fetch_assoc($qKategori)['total'];

$qNilai = mysqli_query($conn,"
SELECT SUM(harga_beli*stok) total
FROM produk
");
$nilaiPersediaan = mysqli_fetch_assoc($qNilai)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Produk - SIFANI</title>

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

.table thead {
    background: #111827;
    color: white;
}
.table{
    border-radius:18px;
    overflow:hidden;
    background:#fff;
}

.table tbody tr{
    transition:0.25s;
}

.table tbody tr:hover{
    background:#f8fafc;
}

.table td,
.table th{
    vertical-align:middle;
    padding:15px;
}

.table img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:12px;
    border:1px solid #ddd;
    transition:.3s;
}

.table img:hover{
    transform:scale(1.1);
}

.badge{
    border-radius:20px;
    padding:8px 12px;
    font-size:13px;
}

.btn-sm{
    border-radius:10px;
    padding:6px 10px;
}

.badge-stok {
    background: #dbeafe;
    color: #1d4ed8;
    padding: 8px 13px;
    border-radius: 20px;
    font-weight: 600;
}

.badge-kategori {
    background: #dcfce7;
    color: #15803d;
    padding: 8px 13px;
    border-radius: 20px;
    font-weight: 600;
}

.btn {
    border-radius: 12px;
    padding: 10px 15px;
}

/* ===== Kartu Statistik ===== */

.stat-card{
    border-radius:20px;
    color:#fff;
    padding:22px;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.bg-primary{
    background:linear-gradient(135deg,#2563eb,#60a5fa)!important;
}

.bg-success{
    background:linear-gradient(135deg,#059669,#34d399)!important;
}

.bg-warning{
    background:linear-gradient(135deg,#f59e0b,#fbbf24)!important;
    color:#fff!important;
}

.bg-dark{
    background:linear-gradient(135deg,#111827,#374151)!important;
}

.stat-card h6{
    font-size:15px;
    opacity:.9;
    margin-bottom:10px;
}

.stat-card h2,
.stat-card h4{
    font-weight:700;
    margin:0;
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

.sidebar.hide{
    margin-left:-260px;
}

.content.full{
    margin-left:20px;
}

</style>
</head>

<script src="https://unpkg.com/html5-qrcode"></script>
<body>

<div class="sidebar">
    <h3>🛒 SIFANI</h3>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="keranjang.php"><i class="bi bi-cart"></i> Transaksi</a>
    <a href="produk.php" class="active"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="laporan.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>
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
            <h3 class="mb-0">Data Produk</h3>
            <small class="text-muted">Daftar seluruh produk yang tersedia di TOKO SIFANI</small>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="stat-card bg-primary">
            <h6><i class="bi bi-box-seam"></i> Total Produk</h6>
            <h2><?= $totalProduk ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card bg-success">
            <h6><i class="bi bi-stack"></i> Total Stok</h6>
            <h2><?= $totalStok ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card bg-warning">
            <h6><i class="bi bi-tags"></i> Kategori</h6>
            <h2><?= $totalKategori ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card bg-dark">
            <h6><i class="bi bi-cash-stack"></i> Nilai Persediaan</h6>
            <h5><?= rupiah($nilaiPersediaan) ?></h5>
        </div>
    </div>

</div>
<div class="box">
    <h5 class="mb-3">➕ Tambah Produk Baru</h5>

    <form method="POST" enctype="multipart/form-data" class="row g-3">

        <<div class="col-md-4">
    <input type="text"
           name="kode_produk"
           id="kode_produk"
           class="form-control"
           placeholder="Kode Produk / Barcode"
           required>
</div>

<div class="col-md-2">
    <button type="button"
        class="btn btn-success w-100"
        onclick="startScanner()">
    <i class="bi bi-upc-scan"></i> Scan
    </button>
</div>

<div class="col-md-4">
    <input type="text"
           name="nama_produk"
           class="form-control"
           placeholder="Nama Produk"
           required>
</div>
</div>
        <div class="col-md-4">
            <input type="text" name="kategori"
                   class="form-control"
                   placeholder="Kategori" required>
        </div>

        <div class="col-md-4">
            <input type="file" name="gambar"
                   class="form-control">
        </div>

        <div class="col-md-12">
            <textarea name="deskripsi"
                      class="form-control"
                      rows="3"
                      placeholder="Deskripsi Produk"
                      required></textarea>
        </div>

        <div class="col-md-3">
            <input type="number"
                   name="harga_beli"
                   class="form-control"
                   placeholder="Harga Beli"
                   required>
        </div>

        <div class="col-md-3">
            <input type="number"
                   name="harga_jual"
                   class="form-control"
                   placeholder="Harga Jual"
                   required>
        </div>

        <div class="col-md-3">
            <input type="number"
                   name="stok"
                   class="form-control"
                   placeholder="Stok"
                   required>
        </div>

        <div class="col-md-3">
            <button type="submit"
                    name="tambah_produk"
                    class="btn btn-primary w-100">
                <i class="bi bi-plus-circle"></i>
                Tambah Produk
            </button>
        </div>

    </form>
</div>
    <div class="box">
        <div class="table-responsive">
             <table class="table table-hover table-bordered align-middle">
                 <thead class="table-dark">
                 <tr>
                    <th width="60">No</th>
                    <th width="90">Gambar</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th width="170">Aksi</th>
                  </tr>
                 </thead>

                <tbody>

<?php
$no = 1;
while($p = mysqli_fetch_assoc($data)){
?>

<tr>

    <td><?= $no++ ?></td>

    <td align="center">

        <?php if(!empty($p['gambar'])){ ?>

            <img src="uploads/<?= $p['gambar'] ?>"
                 style="width:60px;height:60px;object-fit:cover;border-radius:10px;">

        <?php }else{ ?>

            <img src="https://via.placeholder.com/60"
                 style="border-radius:10px;">

        <?php } ?>

    </td>

    <td><?= htmlspecialchars($p['kode_produk']) ?></td>

    <td>
        <strong><?= htmlspecialchars($p['nama_produk']) ?></strong><br>
        <small class="text-muted">
            <?= substr(htmlspecialchars($p['deskripsi']),0,40) ?>...
        </small>
    </td>

    <td>
        <span class="badge-kategori">
            <?= htmlspecialchars($p['kategori']) ?>
        </span>
    </td>

    <td><?= rupiah($p['harga_beli']) ?></td>

    <td>
        <strong><?= rupiah($p['harga_jual']) ?></strong>
    </td>

    <td>

        <?php
        if($p['stok'] <= 5){
            echo '<span class="badge bg-danger">'.$p['stok'].' pcs</span>';
        }elseif($p['stok'] <= 20){
            echo '<span class="badge bg-warning text-dark">'.$p['stok'].' pcs</span>';
        }else{
            echo '<span class="badge bg-success">'.$p['stok'].' pcs</span>';
        }
        ?>

    </td>

    <td>

        <a href="edit_produk.php?id=<?= $p['id_produk'] ?>"
           class="btn btn-warning btn-sm">
            <i class="bi bi-pencil"></i>
        </a>

        <a href="hapus_produk.php?id=<?= $p['id_produk'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Hapus produk ini?')">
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

<script src="https://unpkg.com/html5-qrcode"></script>
<div id="reader"
     style="
     width:400px;
     display:none;
     margin-top:20px;
     ">
</div>
<script>

function startScanner(){

    document.getElementById("reader").style.display="block";

    const html5QrCode = new Html5Qrcode("reader");

    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: 250
        },

        function(decodedText){

            document.getElementById("kode_produk").value = decodedText;

            html5QrCode.stop();

            document.getElementById("reader").style.display="none";
        }
    );
}

</script>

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