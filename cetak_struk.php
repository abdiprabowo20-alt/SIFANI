<?php

session_start();


if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}


include 'config/database.php';


$id = $_GET['id'];



$transaksi = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM transaksi
WHERE id_transaksi='$id'
"));



$detail = mysqli_query($conn,"
SELECT 
detail_transaksi.*,
produk.nama_produk

FROM detail_transaksi

JOIN produk 
ON detail_transaksi.id_produk = produk.id_produk

WHERE id_transaksi='$id'

");

?>


<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Struk</title>


<style>


body{

font-family:monospace;

width:300px;

margin:auto;

}


.center{

text-align:center;

}


table{

width:100%;

font-size:14px;

}


hr{

border:none;

border-top:1px dashed black;

}


button{

margin-top:20px;

width:100%;

padding:10px;

}



@media print{

button{

display:none;

}

}


</style>


</head>


<body>


<div class="center">


<h3>SIFANI</h3>

<p>
Struk Pembelian
</p>


</div>



<hr>



No:
<?= $transaksi['no_invoice'] ?>


<br>


Tanggal:
<?= $transaksi['tanggal'] ?>


<hr>



<table>


<?php while($d=mysqli_fetch_assoc($detail)){ ?>


<tr>

<td colspan="2">

<?= $d['nama_produk'] ?>

</td>

</tr>


<tr>

<td>

<?= $d['jumlah'] ?> x <?= number_format($d['harga']) ?>

</td>


<td align="right">

<?= number_format($d['subtotal']) ?>

</td>


</tr>


<?php } ?>


</table>



<hr>



<table>


<tr>

<td>Total</td>

<td align="right">

<?= number_format($transaksi['total']) ?>

</td>

</tr>



<tr>

<td>Bayar</td>

<td align="right">

<?= number_format($transaksi['bayar']) ?>

</td>

</tr>



<tr>

<td>Kembali</td>

<td align="right">

<?= number_format($transaksi['kembali']) ?>

</td>

</tr>



</table>



<hr>


<div class="center">

Terima kasih

</div>



<button onclick="window.print()">

Cetak Struk

</button>



</body>


</html>