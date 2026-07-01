<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// ================= TAMBAH PRODUK =================
if(isset($_POST['tambah_produk'])){
    $nama = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk 
    (nama_produk, kategori, harga_beli, harga_jual, stok)
    VALUES ('$nama','$kategori','$harga_beli','$harga_jual','$stok')");
}

// ================= HAPUS PRODUK =================
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id'");
}

// ================= DATA DASHBOARD =================

// total penjualan
$q1 = mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi");
$q1 = mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi");

if(!$q1){
    die(mysqli_error($conn));
}

$d1 = mysqli_fetch_assoc($q1);
$d1 = mysqli_fetch_assoc($q1);

// jumlah transaksi
$q2 = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM transaksi");
$d2 = mysqli_fetch_assoc($q2);

// jumlah produk
$q3 = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM produk");
$d3 = mysqli_fetch_assoc($q3);

// grafik produk
$q4 = mysqli_query($conn, "
SELECT p.nama_produk, SUM(d.subtotal) as total
FROM detail_transaksi d
JOIN produk p ON d.id_produk = p.id_produk
GROUP BY d.id_produk
");

$produk = [];
$total = [];

while($row = mysqli_fetch_assoc($q4)){
    $produk[] = $row['nama_produk'];
    $total[] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: Arial; }
        .card { border-radius: 10px; }
    </style>
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand">🛒 TOKO SIFANI</span>
    <span class="text-white">Halo, <?= $_SESSION['user'] ?></span>
  </div>
</nav>

<div class="container mt-4">

<h2>Dashboard</h2>

<!-- CARD -->
<div class="row text-white">
    <div class="col-md-4">
        <div class="card bg-primary p-3">
            <h5>Total Penjualan</h5>
            <h3><?= $d1['total'] ?? 0 ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success p-3">
            <h5>Jumlah Transaksi</h5>
            <h3><?= $d2['jumlah'] ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning p-3">
            <h5>Jumlah Produk</h5>
            <h3><?= $d3['jumlah'] ?></h3>
        </div>
    </div>
</div>

<!-- GRAFIK -->
<div class="card mt-4 p-3">
    <h5>Grafik Penjualan</h5>
    <canvas id="chart"></canvas>
</div>

<!-- MENU -->
<div class="mt-4 d-flex flex-wrap gap-2">
    <a href="keranjang.php" class="btn btn-primary">🛒 Transaksi</a>
    <a href="produk.php" class="btn btn-success">📦 Produk</a>
    <a href="laporan.php" class="btn btn-warning">📊 Laporan</a>
    <a href="laporan_laba.php" class="btn btn-info">💰 Laba</a>
    <a href="grafik.php" class="btn btn-dark">📉 Grafik</a>
    <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
</div>

<!-- FORM TAMBAH PRODUK -->
<h4 class="mt-4">Tambah Produk</h4>

<form method="POST" class="row g-2">
    <div class="col-md-2">
        <input type="text" name="nama_produk" class="form-control" placeholder="Nama Produk" required>
    </div>
    <div class="col-md-2">
        <input type="text" name="kategori" class="form-control" placeholder="Kategori" required>
    </div>
    <div class="col-md-2">
        <input type="number" name="harga_beli" class="form-control" placeholder="Harga Beli" required>
    </div>
    <div class="col-md-2">
        <input type="number" name="harga_jual" class="form-control" placeholder="Harga Jual" required>
    </div>
    <div class="col-md-2">
        <input type="number" name="stok" class="form-control" placeholder="Stok" required>
    </div>
    <div class="col-md-2">
        <button name="tambah_produk" class="btn btn-primary">Tambah</button>
    </div>
</form>

<!-- DATA PRODUK -->
<h4 class="mt-4">Data Produk</h4>

<table class="table table-bordered">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Harga Jual</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
$data = mysqli_query($conn, "SELECT * FROM produk");

while($p = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $p['nama_produk'] ?></td>
    <td><?= $p['kategori'] ?></td>
    <td><?= number_format($p['harga_jual']) ?></td>
    <td><?= $p['stok'] ?></td>
    <td>
        <a href="?hapus=<?= $p['id_produk'] ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin hapus?')">
           Hapus
        </a>
    </td>
</tr>
<?php } ?>
</table>

</div>

<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($produk) ?>,
        datasets: [{
            label: 'Penjualan',
            data: <?= json_encode($total) ?>
        }]
    }
});
</script>

</body>
</html>