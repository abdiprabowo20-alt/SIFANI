<?php
include 'config/database.php';

function rupiah($angka){
    return "Rp " . number_format($angka,0,',','.');
}

$id = intval($_GET['id']);

$trx = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM transaksi
WHERE id_transaksi='$id'
"));

$detail = mysqli_query($conn,"
SELECT
d.*,
p.nama_produk
FROM detail_transaksi d
JOIN produk p
ON d.id_produk=p.id_produk
WHERE d.id_transaksi='$id'
");

$totalItem = 0;
?>

<style>

body{

    width:300px;
    margin:auto;
    padding:12px;

    font-family:"Courier New",monospace;
    font-size:13px;
    color:#000;

}

.center{
    text-align:center;
}

.line{
    border-top:1px dashed #000;
    margin:8px 0;
}

table{

    width:100%;
    border-collapse:collapse;

}

td{

    padding:2px 0;

}

.right{

    text-align:right;

}

.bold{

    font-weight:bold;

}

.small{

    font-size:11px;

}

.title{

    font-size:22px;
    font-weight:bold;

}

.footer{

    text-align:center;
    margin-top:10px;
    font-size:11px;

}

</style>

<style>

body{

    width:300px;
    margin:auto;
    padding:12px;

    font-family:"Courier New",monospace;
    font-size:13px;
    color:#000;

}

.center{
    text-align:center;
}

.line{
    border-top:1px dashed #000;
    margin:8px 0;
}

table{

    width:100%;
    border-collapse:collapse;

}

td{

    padding:2px 0;

}

.right{

    text-align:right;

}

.bold{

    font-weight:bold;

}

.small{

    font-size:11px;

}

.title{

    font-size:22px;
    font-weight:bold;

}

.footer{

    text-align:center;
    margin-top:10px;
    font-size:11px;

}

</style>

<body onload="window.print()">

<div class="center">

    <div class="title">
        🛒 TOKO SIFANI
    </div>

    <div>
        Sistem Informasi Kasir
    </div>

    <div class="small">
        --------------------------------
    </div>

</div>

<table>

<tr>
<td>Invoice</td>
<td class="right">
<?= $trx['no_invoice'] ?>
</td>
</tr>

<tr>
<td>Tanggal</td>
<td class="right">
<?= date("d/m/Y H:i",strtotime($trx['tanggal'])) ?>
</td>
</tr>

<tr>
<td>Kasir</td>
<td class="right">
Admin
</td>
</tr>

</table>

<div class="line"></div>

<div class="bold center">
DETAIL BELANJA
</div>

<div class="line"></div>

<?php while($d=mysqli_fetch_assoc($detail)){ ?>

<?php $totalItem += $d['jumlah']; ?>

<div style="margin-bottom:8px;">

<div class="bold">
<?= htmlspecialchars($d['nama_produk']) ?>
</div>

<table>

<tr>

<td>
<?= $d['jumlah'] ?> x <?= rupiah($d['harga']) ?>
</td>

<td class="right bold">
<?= rupiah($d['subtotal']) ?>
</td>

</tr>

</table>

</div>

<?php } ?>

<div class="line"></div>

<table>

<tr>

<td class="bold">
Total Item
</td>

<td class="right bold">
<?= $totalItem ?> pcs
</td>

</tr>

<tr>

<td class="bold">
TOTAL
</td>

<td class="right bold">
<?= rupiah($trx['total']) ?>
</td>

</tr>

<tr>

<td>
Bayar
</td>

<td class="right">
<?= rupiah($trx['bayar']) ?>
</td>

</tr>

<tr>

<td>
Kembali
</td>

<td class="right">
<?= rupiah($trx['kembali']) ?>
</td>

</tr>

</table>

<div class="line"></div>

<div class="footer">

<b>Terima Kasih 🙏</b>

<br><br>

Semoga Hari Anda Menyenangkan

<br>

Silakan Datang Kembali

<br><br>

==============================

<br>

TOKO SIFANI

<br>

Sistem Informasi Kasir

<br>

==============================

</div>

</body>
</html>