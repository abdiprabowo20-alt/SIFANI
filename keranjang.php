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

/* TAMBAH KE CART */
if(isset($_POST['tambah'])){
    $id = $_POST['id_produk'];
    $jumlah = max(1, (int)$_POST['jumlah']);

    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $jumlah;

    header("Location: keranjang.php");
    exit;
}

/* HAPUS */
if(isset($_GET['hapus'])){
    unset($_SESSION['cart'][$_GET['hapus']]);
    header("Location: keranjang.php");
    exit;
}

/* SIMPAN TRANSAKSI */
if(isset($_POST['simpan'])){

    if(empty($_SESSION['cart'])){
        $_SESSION['error'] = "Keranjang masih kosong.";
        header("Location: keranjang.php");
        exit;
    }

    $bayar = (int)$_POST['bayar'];
    $total = 0;

    $no = 1;
    foreach($_SESSION['cart'] as $id => $qty){
        $p = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT * FROM produk WHERE id_produk='$id'"
        ));

        if($p){
            $total += $p['harga_jual'] * $qty;
        }
    }

    if($bayar < $total){
        $_SESSION['error'] = "Uang bayar kurang dari total belanja.";
        header("Location: keranjang.php");
        exit;
    }

    $kembali = $bayar - $total;
    $invoice = "INV" . time();

    mysqli_query($conn, "
        INSERT INTO transaksi
        (no_invoice, tanggal, total, bayar, kembali, id_user)
        VALUES
        ('$invoice', NOW(), '$total', '$bayar', '$kembali', '1')
    ");

    $id_transaksi = mysqli_insert_id($conn);

    foreach($_SESSION['cart'] as $id => $qty){
        $p = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT * FROM produk WHERE id_produk='$id'"
        ));

        if($p){
            $subtotal = $p['harga_jual'] * $qty;

            mysqli_query($conn, "
                INSERT INTO detail_transaksi
                (id_transaksi,id_produk,jumlah,harga,subtotal)
                VALUES
                ('$id_transaksi','$id','$qty','$p[harga_jual]','$subtotal')
            ");

            mysqli_query($conn,
                "UPDATE produk SET stok = stok - $qty WHERE id_produk='$id'"
            );
        }
    }

    unset($_SESSION['cart']);

    $_SESSION['last_transaksi'] = $id_transaksi;
    $_SESSION['success'] = "Transaksi berhasil disimpan.";

    header("Location: keranjang.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi - TOKO SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
* {
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #eef2f7;
}

.sidebar {
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg, #111827, #1f2937);
    position: fixed;
    color: white;
    padding: 25px 18px;
    transition:.3s;
}

.sidebar h3 {
    font-weight: 800;
    margin-bottom: 30px;
    transition:.3s;
}

.sidebar a {
    display: block;
    color: #d1d5db;
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 12px;
    margin-bottom: 8px;
    transition: 0.3s;
    transition:.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2563eb;
    color: white;
    transition:.3s;
}

.content {
    margin-left: 280px;
    padding: 30px;
    transition:.3s;
}

.topbar {
    background: white;
    border-radius: 20px;
    padding: 22px 25px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.06);
    margin-bottom: 25px;
}

.box {
    background: white;
    border-radius: 22px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    margin-bottom: 25px;
}

.form-control,
.form-select {
    border-radius: 13px;
    padding: 12px;
}

.btn {
    border-radius: 13px;
    padding: 11px 16px;
}

.table {
    vertical-align: middle;
}

.table thead {
    background: #111827;
    color: white;
}

.summary-card {
    background: linear-gradient(135deg, #2563eb, #60a5fa);
    color: white;
    border-radius: 22px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(37,99,235,0.25);
}

.summary-card h2 {
    font-weight: 800;
}

.badge-qty {
    background: #dbeafe;
    color: #1d4ed8;
    padding: 8px 13px;
    border-radius: 20px;
    font-weight: 600;
}

.empty-box {
    padding: 35px;
    text-align: center;
    color: #6b7280;
    border: 2px dashed #d1d5db;
    border-radius: 20px;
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

<body>

<div class="sidebar">
    <h3>🛒 SIFANI</h3>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="keranjang.php" class="active"><i class="bi bi-cart"></i> Transaksi</a>
    <a href="produk.php"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="laporan.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    <a href="laporan_laba.php"><i class="bi bi-cash-stack"></i> Laba</a>
    <a href="grafik.php"><i class="bi bi-bar-chart"></i> Grafik</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <button class="btn btn-primary me-3" id="toggleSidebar">
        <i class="bi bi-list fs-5"></i>
        </button>
        <div>
            <h3 class="mb-0">Transaksi Penjualan</h3>
            <small class="text-muted">Tambah produk ke keranjang dan simpan transaksi</small>
        </div>

        <div class="fw-bold">
            Halo, <?= htmlspecialchars($_SESSION['user']) ?>
        </div>
    </div>

         <?php if(isset($_SESSION['error'])){ ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle"></i>
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
         <?php } ?>

         <?php if(isset($_SESSION['success'])){ ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>

            <?php if(isset($_SESSION['last_transaksi'])){ ?>
                <br><br>
                <a href="struk.php?id=<?= $_SESSION['last_transaksi'] ?>" target="_blank" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Print Struk
                </a>
            <?php unset($_SESSION['last_transaksi']); } ?>
        </div>
         <?php } ?>
          
         <?php
$totalProduk = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM produk"));

$totalItem = 0;
$totalBelanja = 0;

if(!empty($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $id=>$qty){

        $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id_produk='$id'"));

        if($p){
            $totalItem += $qty;
            $totalBelanja += $p['harga_jual'] * $qty;
        }
    }
}
?>

<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="summary-card text-center">
            <h6>Total Produk</h6>
            <h2><?= $totalProduk ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="summary-card text-center" style="background:linear-gradient(135deg,#16a34a,#4ade80);">
            <h6>Item Keranjang</h6>
            <h2><?= $totalItem ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="summary-card text-center" style="background:linear-gradient(135deg,#ea580c,#fb923c);">
            <h6>Total Belanja</h6>
            <h4><?= rupiah($totalBelanja) ?></h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="summary-card text-center" style="background:linear-gradient(135deg,#7c3aed,#a855f7);">
            <h6>Status</h6>
            <h3><?= empty($_SESSION['cart']) ? "Kosong" : "Aktif" ?></h3>
        </div>
    </div>

</div>

        <div class="box">
        <h5 class="mb-3">➕ Tambah Produk ke Keranjang</h5>

        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Pilih Produk</label>
                <select name="id_produk"
        id="id_produk"
        class="form-select"
        required>

        <option value="">-- Pilih Produk --</option>

             <?php while($p = mysqli_fetch_assoc($data)){ ?>
             <option value="<?= $p['id_produk'] ?>"
                data-kode="<?= $p['kode_produk'] ?>">
            <?= htmlspecialchars($p['nama_produk']) ?>
            - <?= rupiah($p['harga_jual']) ?>
            | Stok: <?= $p['stok'] ?>
        </option>
            <?php } ?>

        </select>
            </div>
            <div class="col-md-3">
    <label class="form-label">Barcode</label>

    <input type="text"
           id="barcode"
           class="form-control"
           placeholder="Scan Barcode">
    </div>

             <div class="col-md-2 d-flex align-items-end">
             <button type="button"
            onclick="startScanner()"
            class="btn btn-success w-100">
              <i class="bi bi-upc-scan"></i> Scan
             </button>
             </div>
            <div class="col-md-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" min="1" required>
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button name="tambah" class="btn btn-primary w-100">
                    <i class="bi bi-cart-plus"></i> Tambah
                </button>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="box">
                <h5 class="mb-3">🛒 Keranjang Belanja</h5>

                <?php
                $total = 0;

                if(!empty($_SESSION['cart'])){
                ?>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-dark text-center">
                          <tr>
                             <th width="60">No</th>
                             <th>Produk</th>
                             <th width="120">Jumlah</th>
                             <th width="170">Harga</th>
                             <th width="180">Subtotal</th>
                             <th width="90">Aksi</th>
                          </tr>
                       </thead>
                        <tbody>
                           <?php
                            $no = 1;
                            foreach($_SESSION['cart'] as $id => $qty){
                            $p = mysqli_fetch_assoc(mysqli_query($conn,
                                "SELECT * FROM produk WHERE id_produk='$id'"
                            ));

                            if($p){
                                $sub = $p['harga_jual'] * $qty;
                                $total += $sub;
                            ?>
                            <tr>

                                <td class="text-center">
                                <?= $no++ ?>
                                </td>
                                <td>
                                <strong><?= htmlspecialchars($p['nama_produk']) ?></strong><br>
                                <small class="text-muted">
                                <?= htmlspecialchars($p['kategori']) ?>
                                </small>
                                </td>
                                <td><span class="badge-qty"><?= $qty ?> pcs</span></td>
                                <td><?= rupiah($p['harga_jual']) ?></td>
                                <td><strong><?= rupiah($sub) ?></strong></td>
                                <td>
                                    <a href="?hapus=<?= $id ?>" 
                                       onclick="return confirm('Hapus produk dari keranjang?')"
                                       class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php }} ?>
                        </tbody>
                    </table>
                </div>

                <?php } else { ?>
                    <div class="empty-box">
                        <h5>Keranjang masih kosong</h5>
                        <p class="mb-0">Silakan pilih produk terlebih dahulu.</p>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="col-md-4">

    <div class="summary-card mb-4 text-center">

        <small>Total Belanja</small>

        <h2 id="totalBelanja">
            <?= rupiah($total) ?>
        </h2>

        <hr class="bg-light">

        <div class="d-flex justify-content-between">

            <span>Total Item</span>

            <strong>
                <?= !empty($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>
            </strong>

        </div>

    </div>

    <div class="box">

            <h5 class="mb-3">
               💵 Pembayaran
               </h5>

               <form method="POST">

                <label class="form-label">
                Total Belanja
                </label>

               <input
                type="text"
                class="form-control mb-3"
                value="<?= rupiah($total) ?>"
                readonly>

               <label class="form-label">
                Uang Bayar
               </label>

               <input
                type="number"
                id="bayar"
                name="bayar"
                class="form-control mb-3"
                placeholder="Masukkan uang pembayaran"
                min="<?= $total ?>"
                required>

               <label class="form-label">
                Kembalian
               </label>

               <input
                type="text"
                id="kembali"
                class="form-control mb-3"
                value="Rp 0"
                readonly>

                <button
                name="simpan"
                class="btn btn-success w-100"
                <?= empty($_SESSION['cart']) ? 'disabled' : '' ?>>

                <i class="bi bi-check-circle"></i>

                Simpan Transaksi

                </button>

                 </form>

            </div>

         </div>
    </div>

</div>

<script src="https://unpkg.com/html5-qrcode"></script>

<div id="reader"
     style="
        width:400px;
        display:none;
        margin:20px auto;
     ">
</div>

<script>

function startScanner(){

    document.getElementById("reader").style.display = "block";

    const html5QrCode = new Html5Qrcode("reader");

    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: 250
        },

        function(decodedText){

            document.getElementById("barcode").value = decodedText;

            cariProduk(decodedText);

            html5QrCode.stop();

            document.getElementById("reader").style.display = "none";
        }
    );
}

function cariProduk(barcode){

    let select = document.getElementById("id_produk");

    for(let i=0;i<select.options.length;i++){

        let kode = select.options[i].getAttribute("data-kode");

        if(kode == barcode){

            select.selectedIndex = i;

            break;
        }
    }
}

</script>
<script>

const bayar=document.getElementById("bayar");

if(bayar){

bayar.addEventListener("input",function(){

let total=<?= $total ?>;

let uang=parseInt(this.value)||0;

let kembali=Math.max(0,uang-total);

document.getElementById("kembali").value=
"Rp "+kembali.toLocaleString("id-ID");

});

}
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.querySelector(".sidebar");
    const content = document.querySelector(".content");
    const toggle = document.getElementById("toggleSidebar");

    if (!sidebar || !content || !toggle) {
        console.log("Sidebar atau tombol tidak ditemukan");
        return;
    }

    // Mengembalikan status sidebar
    if (localStorage.getItem("sidebar") === "hide") {
        sidebar.classList.add("hide");
        content.classList.add("full");
    }

    toggle.addEventListener("click", function () {

        sidebar.classList.toggle("hide");
        content.classList.toggle("full");

        if (sidebar.classList.contains("hide")) {
            localStorage.setItem("sidebar", "hide");
        } else {
            localStorage.setItem("sidebar", "show");
        }

    });

});

</script>
</body>
</html>