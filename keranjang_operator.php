<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['level'] != 'operator') {
    header("Location: login.php");
    exit;
}

include 'config/database.php';


function rupiah($angka){
    return "Rp " . number_format($angka,0,',','.');
}


/* TAMBAH PRODUK */

if(isset($_POST['tambah'])){

    $id = $_POST['id_produk'];
    $jumlah = (int)$_POST['jumlah'];

    if($jumlah < 1){
        $jumlah = 1;
    }


    $_SESSION['cart'][$id] = 
    ($_SESSION['cart'][$id] ?? 0) + $jumlah;


    header("Location: keranjang_operator.php");
    exit;

}


/* HAPUS PRODUK */

if(isset($_GET['hapus'])){

    unset($_SESSION['cart'][$_GET['hapus']]);


    header("Location: keranjang_operator.php");
    exit;

}



$data = mysqli_query($conn,"
SELECT * FROM produk
WHERE stok > 0
ORDER BY nama_produk ASC
");

if(isset($_POST['simpan'])){
if(empty($_SESSION['cart'])){

header("Location: keranjang_operator.php");
exit;

}

$bayar = $_POST['bayar'];

$total = 0;

foreach($_SESSION['cart'] as $id=>$qty){
$p = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM produk 
WHERE id_produk='$id'
"));


$total += $p['harga_jual'] * $qty;


}



if($bayar < $total){

echo "<script>
alert('Uang bayar kurang');
window.location='keranjang_operator.php';
</script>";

exit;

}



$kembali = $bayar - $total;


$invoice = "INV".time();



mysqli_query($conn,"
INSERT INTO transaksi
(no_invoice,tanggal,total,bayar,kembali,id_user)

VALUES

('$invoice',NOW(),'$total','$bayar','$kembali','".$_SESSION['id_user']."')

");



$id_transaksi = mysqli_insert_id($conn);



foreach($_SESSION['cart'] as $id=>$qty){


$p = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM produk 
WHERE id_produk='$id'
"));


$subtotal = $p['harga_jual'] * $qty;



mysqli_query($conn,"
INSERT INTO detail_transaksi
(id_transaksi,id_produk,jumlah,harga,subtotal)

VALUES

('$id_transaksi','$id','$qty','".$p['harga_jual']."','$subtotal')

");



mysqli_query($conn,"
UPDATE produk 
SET stok = stok - $qty

WHERE id_produk='$id'

");


}

unset($_SESSION['cart']);


$_SESSION['id_transaksi_baru'] = $id_transaksi;


header("Location: keranjang_operator.php");

exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Transaksi Operator</title>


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

color:white;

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


.card{

border:none;

border-radius:18px;

}


</style>


</head>


<body>


<div class="sidebar">

<button id="toggleBtn" class="toggle-btn">
<i class="bi bi-list"></i>
</button>
<h3>SIFANI</h3>


<a href="dashboard_operator.php">

<i class="bi bi-speedometer2"></i>
Dashboard

</a>



<a href="keranjang_operator.php" class="active">

<i class="bi bi-cart"></i>
Transaksi

</a>

<a href="riwayat_operator.php">

<i class="bi bi-clock-history"></i>
Riwayat

</a>



<a href="profil.php">

<i class="bi bi-person-circle"></i>
Profil

</a>



<a href="logout.php">

<i class="bi bi-box-arrow-right"></i>
Logout

</a>


</div>


<div class="content">

<div class="card shadow">

<div class="card-body">


<h3>
<i class="bi bi-cart"></i>
Transaksi Kasir
</h3>


<hr>



<h5>
Tambah Produk
</h5>



<form method="POST" class="row g-3">


<div class="col-md-6">


<select name="id_produk" class="form-select" required>


<option value="">
-- Pilih Produk --
</option>



<?php while($p=mysqli_fetch_assoc($data)){ ?>


<option value="<?= $p['id_produk'] ?>">


<?= htmlspecialchars($p['nama_produk']) ?>


-
<?= rupiah($p['harga_jual']) ?>


(Stok <?= $p['stok'] ?>)


</option>


<?php } ?>


</select>


</div>




<div class="col-md-3">


<input 
type="number"
name="jumlah"
class="form-control"
placeholder="Jumlah"
min="1"
required
>


</div>




<div class="col-md-3">


<button name="tambah" class="btn btn-primary w-100">


<i class="bi bi-cart-plus"></i>

Tambah


</button>


</div>


</form>



<hr>



<h5>
Keranjang
</h5>
<?php if(isset($_SESSION['id_transaksi_baru'])){ ?>

<div class="alert alert-success">

Transaksi berhasil disimpan.

<br>

<a href="cetak_struk.php?id=<?= $_SESSION['id_transaksi_baru'] ?>" 
class="btn btn-success mt-2">

<i class="bi bi-printer"></i>

Cetak Struk

</a>

</div>


<?php unset($_SESSION['id_transaksi_baru']); } ?>


<?php


$total = 0;


if(!empty($_SESSION['cart'])){


?>


<table class="table table-bordered">


<tr>

<th>Produk</th>

<th>Jumlah</th>

<th>Subtotal</th>

<th>Aksi</th>

</tr>



<?php


foreach($_SESSION['cart'] as $id=>$qty){


$p=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM produk 
WHERE id_produk='$id'
"));


$subtotal=$p['harga_jual']*$qty;


$total += $subtotal;


?>


<tr>


<td>

<?= $p['nama_produk'] ?>

</td>


<td>

<?= $qty ?>

</td>


<td>

<?= rupiah($subtotal) ?>

</td>


<td>


<a href="?hapus=<?= $id ?>" 
class="btn btn-danger btn-sm">

Hapus

</a>


</td>


</tr>



<?php } ?>


</table>


<?php

}else{

?>


<div class="alert alert-secondary">

Keranjang masih kosong

</div>


<?php } ?>




<h4 class="mt-4">

Total:
<?= rupiah($total) ?>

</h4>

<hr>


<h5>
Pembayaran
</h5>



<form method="POST">


<label class="form-label">
Uang Bayar
</label>


<input 
type="number"
name="bayar"
id="bayar"
class="form-control mb-3"
placeholder="Masukkan uang pembayaran"
required
>



<label class="form-label">
Kembalian
</label>


<input 
type="text"
id="kembali"
class="form-control mb-3"
value="Rp 0"
readonly
>



<button name="simpan" class="btn btn-success w-100">

<i class="bi bi-check-circle"></i>

Simpan Transaksi

</button>


</form>


</div>

</div>


</div>



<script>


let bayar = document.getElementById("bayar");


bayar.addEventListener("input",function(){


let total = <?= $total ?>;


let uang = parseInt(this.value) || 0;


let kembali = uang - total;


if(kembali < 0){

kembali = 0;

}


document.getElementById("kembali").value =
"Rp " + kembali.toLocaleString("id-ID");


});


</script>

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
