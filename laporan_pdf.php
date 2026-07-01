<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

require_once __DIR__.'/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

include 'config/database.php';

$options = new Options();
$options->set('isRemoteEnabled',true);

$dompdf = new Dompdf($options);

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
JOIN transaksi t
ON d.id_transaksi=t.id_transaksi
JOIN produk p
ON d.id_produk=p.id_produk
ORDER BY t.tanggal DESC
");

$total = 0;

$html='
<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

body{
font-family:DejaVu Sans,sans-serif;
font-size:11px;
color:#333;
margin:25px;
}

.header{
background:#2563eb;
color:#fff;
padding:18px;
text-align:center;
border-radius:8px;
margin-bottom:20px;
}

.header h1{
margin:0;
font-size:28px;
}

.header h2{
margin:8px 0 0;
font-size:18px;
font-weight:bold;
letter-spacing:1px;
}

.info{
background:#f8fafc;
border:1px solid #d1d5db;
padding:12px;
border-radius:6px;
margin-bottom:20px;
}

.info table{
width:100%;
}

.info td{
padding:4px;
font-size:12px;
}

table.data{
width:100%;
border-collapse:collapse;
margin-top:10px;
}

table.data th{
background:#1e40af;
color:white;
padding:10px;
border:1px solid #d1d5db;
font-size:12px;
}

table.data td{
padding:8px;
border:1px solid #d1d5db;
font-size:11px;
}

tr:nth-child(even){
background:#f8fafc;
}

.center{
text-align:center;
}

.right{
text-align:right;
}

.total-box{
margin-top:20px;
float:right;
width:300px;
background:#eff6ff;
border:2px solid #2563eb;
border-radius:6px;
}

.total-box table{
width:100%;
border-collapse:collapse;
}

.total-box td{
padding:10px;
}

.footer{
margin-top:60px;
text-align:center;
font-size:11px;
color:#666;
}

hr{
border:none;
border-top:1px solid #bbb;
}

</style>

</head>

<body>

<div class="header">

<h1>TOKO SIFANI</h1>

<div>Sistem Informasi Kasir</div>

<h2>LAPORAN PENJUALAN</h2>

</div>

<div class="info">

<table>

<tr>

<td width="20%"><b>Tanggal Cetak</b></td>

<td width="30%">: '.date("d-m-Y H:i").'</td>

<td width="20%"><b>Dicetak Oleh</b></td>

<td>: Admin</td>

</tr>

</table>

</div>

<table class="data">

<tr>

<th width="35">No</th>

<th>Invoice</th>

<th width="85">Tanggal</th>

<th>Produk</th>

<th width="90">Kategori</th>

<th width="85">Harga</th>

<th width="45">Qty</th>

<th width="100">Subtotal</th>

</tr>

';

$no = 1;

while($row = mysqli_fetch_assoc($query)){

$total += $row['subtotal'];

$html .= '

<tr>

<td class="center">'.$no++.'</td>

<td>'.$row['no_invoice'].'</td>

<td>'.date("d-m-Y",strtotime($row['tanggal'])).'</td>

<td>'.$row['nama_produk'].'</td>

<td>'.$row['kategori'].'</td>

<td class="right">Rp '.number_format($row['harga'],0,",",".").'</td>

<td class="center">'.$row['jumlah'].'</td>

<td class="right">Rp '.number_format($row['subtotal'],0,",",".").'</td>

</tr>

';

}

$html .= '

</table>

<div class="total">

<table>

<tr>

<td><b>Total Penjualan</b></td>

<td class="right">

<b>Rp '.number_format($total,0,",",".").'</b>

</td>

</tr>

</table>

</div>

<div style="clear:both;"></div>

<div class="footer">

<hr>

<p>

Laporan ini dibuat secara otomatis oleh Sistem Informasi Kasir <b>SIFANI</b>

</p>

<p>

© '.date("Y").' TOKO SIFANI

</p>

</div>

</body>

</html>

';