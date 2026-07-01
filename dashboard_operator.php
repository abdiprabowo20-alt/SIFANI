<?php
session_start();

if (!isset($_SESSION['level']) || $_SESSION['level'] != 'operator') {
    header("Location: login.php");
    exit;
}

include 'config/database.php';

$hariIni = date('Y-m-d');

$qTransaksi = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM transaksi
WHERE DATE(created_at)='$hariIni'
");

$totalTransaksi = mysqli_fetch_assoc($qTransaksi);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Operator</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    font-family:'Segoe UI',sans-serif;
    background:#eef2f7;
}

.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:linear-gradient(180deg,#111827,#1f2937);
    padding:25px 18px;
    color:#fff;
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

.sidebar h3{
    font-weight:700;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:#d1d5db;
    text-decoration:none;
    padding:12px 15px;
    border-radius:12px;
    margin-bottom:8px;
    transition:.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:#2563eb;
    color:#fff;
}

.content{
    margin-left:280px;
    padding:30px;
}

.topbar{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    margin-bottom:25px;
}

</style>
</head>

<body style="background:#eef2f7;">

<div class="sidebar">

    <button id="toggleBtn" class="toggle-btn">
    <i class="bi bi-list"></i>
    </button>

    <h3>SIFANI</h3>

    <a href="dashboard_operator.php" class="active">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="keranjang_operator.php">
    <i class="bi bi-cart"></i> Transaksi
    </a>

    <a href="profil.php">
        <i class="bi bi-person-circle"></i> Profil
    </a>

    <a href="logout.php">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>

</div>

<div class="content">

    <div class="card shadow">

        <div class="card-body">

            <h2>Dashboard Operator</h2>

            <p>
                Selamat datang,
                <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>
            </p>
            
            <div class="row mb-4">

            <div class="col-md-4">

            <div class="card border-primary">

            <div class="card-body text-center">

                <h6>Transaksi Hari Ini</h6>

                <h2><?= $totalTransaksi['total'] ?></h2>

            </div>

            </div>

            </div>

            </div>
            <hr>

           <a href="keranjang_operator.php" class="btn btn-primary">
           <i class="bi bi-cart"></i>
            Mulai Transaksi
            </a>

            <a href="riwayat_operator.php">

            <i class="bi bi-clock-history"></i>
            Riwayat

            </a>

            <a href="profil.php" class="btn btn-success">
                <i class="bi bi-person"></i>
                Profil
            </a>

            <a href="logout.php" class="btn btn-danger">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>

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