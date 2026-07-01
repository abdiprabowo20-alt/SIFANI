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

<title>Riwayat Transaksi Operator</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


<style>

body{
background:#eef2f7;
font-family:'Segoe UI',sans-serif;
}


.sidebar{

width:260px;
height:100vh;
position:fixed;
background:#111827;
padding:25px;

}
.toggle-btn{

position:absolute;

right:-18px;

top:20px;

width:38px;

height:38px;

border:none;

border-radius:50%;

background:#2563eb;

color:white;

cursor:pointer;

z-index:1000;

}


.sidebar{

transition:.3s;

}


.sidebar.hide{

left:-260px;

}


.content{

transition:.3s;

}


.content.full{

margin-left:20px;

}

.sidebar a{

display:block;
color:#ddd;
padding:12px;
margin-bottom:8px;
border-radius:10px;
text-decoration:none;

}


.sidebar a:hover,
.sidebar a.active{

background:#2563eb;
color:white;

}


.content{

margin-left:280px;
padding:30px;

}

</style>

</head>


<body>


<div class="sidebar">

<button id="toggleBtn" class="toggle-btn">
<i class="bi bi-list"></i>
</button>

<h3 class="text-white">
SIFANI
</h3>


<a href="dashboard_operator.php">
Dashboard
</a>


<a href="keranjang_operator.php">
Transaksi
</a>


<a href="riwayat_operator.php" class="active">
Riwayat
</a>


<a href="profil.php">
Profil
</a>


<a href="logout.php">
Logout
</a>


</div>



<div class="content">


<div class="card shadow">


<div class="card-body">


<h3>
Riwayat Transaksi
</h3>

<a href="laporan_transaksi_pdf.php" 
class="btn btn-danger mb-3">

<i class="bi bi-file-earmark-pdf"></i>

Cetak Laporan PDF

</a>


<hr>



<table class="table table-bordered">


<tr>

<th>No</th>
<th>Invoice</th>
<th>Tanggal</th>
<th>Total</th>
<th>Bayar</th>
<th>Kembali</th>
<th>Aksi</th>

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


<td>


<a href="cetak_struk.php?id=<?= $t['id_transaksi'] ?>" 
class="btn btn-success btn-sm">

<i class="bi bi-printer"></i>
Cetak

</a>


</td>


</tr>


<?php } ?>


</table>



</div>

</div>


</div>

<script>

let tombol=document.getElementById("toggleBtn");

let sidebar=document.querySelector(".sidebar");

let content=document.querySelector(".content");


tombol.onclick=function(){

sidebar.classList.toggle("hide");

content.classList.toggle("full");

}


</script>
</body>

</html>