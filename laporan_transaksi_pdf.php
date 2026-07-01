<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['level']!='operator'){
    header("Location: login.php");
    exit;
}


include 'config/database.php';


$id_user = $_SESSION['id_user'];



$data = mysqli_query($conn,"
SELECT *
FROM transaksi
WHERE id_user='$id_user'
ORDER BY id_transaksi DESC
");



?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Laporan Transaksi</title>


<style>

body{

font-family:Arial;

}


h2{

text-align:center;

}


table{

width:100%;

border-collapse:collapse;

}


table,th,td{

border:1px solid black;

}


th,td{

padding:8px;

text-align:center;

}


button{

margin-bottom:20px;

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



<button onclick="window.print()">

Cetak / Simpan PDF

</button>



<h2>
Laporan Transaksi Operator
</h2>



<table>


<tr>

<th>No</th>

<th>Invoice</th>

<th>Tanggal</th>

<th>Total</th>

<th>Bayar</th>

<th>Kembali</th>

</tr>



<?php


$no=1;


while($t=mysqli_fetch_assoc($data)){


?>


<tr>


<td>
<?= $no++ ?>
</td>


<td>
<?= $t['no_invoice'] ?>
</td>


<td>
<?= $t['tanggal'] ?>
</td>


<td>
Rp <?= number_format($t['total'],0,',','.') ?>
</td>


<td>
Rp <?= number_format($t['bayar'],0,',','.') ?>
</td>


<td>
Rp <?= number_format($t['kembali'],0,',','.') ?>
</td>


</tr>


<?php } ?>


</table>


</body>

</html>