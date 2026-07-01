<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
/* KUNCI OWNER DARI TRANSAKSI */
if($_SESSION['level'] === 'owner'){
    header("Location: dashboard_owner.php");
    exit;
}
/* AMBIL PRODUK */
$produk = mysqli_query($conn, "SELECT * FROM produk");

/* PROSES SIMPAN */
if(isset($_POST['simpan'])){

    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];
    $bayar = $_POST['bayar'];

    $p = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM produk WHERE id_produk='$id_produk'"
    ));

    $harga = $p['harga_jual'];
    $subtotal = $harga * $jumlah;
    $kembali = $bayar - $subtotal;

    mysqli_query($conn,"
        INSERT INTO transaksi
        (no_invoice, tanggal, total, bayar, kembali, id_user)
        VALUES
        ('INV".time()."', NOW(), '$subtotal', '$bayar', '$kembali', '1')
    ");

    $id = mysqli_insert_id($conn);

    mysqli_query($conn,"
        INSERT INTO detail_transaksi
        (id_transaksi, id_produk, jumlah, harga, subtotal)
        VALUES
        ('$id','$id_produk','$jumlah','$harga','$subtotal')
    ");

    mysqli_query($conn,"
        UPDATE produk SET stok = stok - $jumlah
        WHERE id_produk='$id_produk'
    ");

    header("Location: struk.php?id=$id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi</title>
</head>

<body>

<h2>Transaksi Penjualan</h2>

<form method="POST" oninput="hitung()">

    <!-- PRODUK -->
    <label>Produk</label><br>
    <select name="id_produk" id="produk">
        <?php while($r = mysqli_fetch_assoc($produk)){ ?>
            <option value="<?= $r['id_produk'] ?>"
                data-harga="<?= $r['harga_jual'] ?>">
                <?= $r['nama_produk'] ?> - Rp<?= number_format($r['harga_jual'],0,',','.') ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <!-- JUMLAH -->
    <label>Jumlah</label><br>
    <input type="number" name="jumlah" id="jumlah" required>

    <br><br>

    <!-- TOTAL -->
    <label>Total</label><br>
    <input type="text" id="total" readonly>

    <br><br>

    <!-- 💥 INI YANG KAMU KURANG DARI TADI -->
    <label>Uang Bayar</label><br>
    <input type="number" name="bayar" id="bayar" required>

    <br><br>

    <!-- KEMBALIAN -->
    <label>Kembalian</label><br>
    <input type="text" id="kembali" readonly>

    <br><br>

    <button type="submit" name="simpan">Simpan Transaksi</button>

</form>

<script>
function hitung(){

    let produk = document.getElementById("produk");
    let harga = produk.options[produk.selectedIndex].getAttribute("data-harga");

    let jumlah = document.getElementById("jumlah").value || 0;
    let bayar = document.getElementById("bayar").value || 0;

    let total = harga * jumlah;
    let kembali = bayar - total;

    document.getElementById("total").value = total;
    document.getElementById("kembali").value = kembali;
}
</script>

</body>
</html>