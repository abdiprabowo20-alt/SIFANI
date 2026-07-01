<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM users
WHERE username='".$_SESSION['user']."'
"));

$toko = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM profil_toko LIMIT 1
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil - SIFANI</title>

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
    background:linear-gradient(180deg,#111827,#1f2937);
    position:fixed;
    padding:25px 18px;
    transition:.35s;
}

.sidebar h3{
    color:white;
    margin-bottom:30px;
    transition:.35s;
}

.sidebar a{
    display:block;
    color:#d1d5db;
    text-decoration:none;
    padding:12px 15px;
    border-radius:12px;
    margin-bottom:8px;
    transition:.35s;
}

.sidebar a:hover,
.sidebar a.active{
    background:#2563eb;
    color:white;
    transition:.35s;
}

.content{
    margin-left:280px;
    padding:30px;
    transition:.35s;
}

.card-box{
    background:white;
    border-radius:22px;
    padding:25px;
    box-shadow:0 8px 25px rgba(0,0,0,.07);
    margin-bottom:25px;
}

.profile-icon{
    font-size:70px;
    color:#2563eb;
}

.logo-box{
    width:140px;
    height:140px;
    border:2px dashed #ccc;
    border-radius:20px;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
}

.logo-box img{
    width:100%;
    height:100%;
    object-fit:cover;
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

<h3>SIFANI</h3>

<a href="dashboard_operator.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="keranjang_operator.php">
<i class="bi bi-cart"></i>
Transaksi
</a>

<a href="profil.php" class="active">
<i class="bi bi-person-circle"></i>
Profil
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<div class="content">
<div class="topbar d-flex align-items-center mb-4">

    <button class="btn btn-primary me-3" id="toggleSidebar">
        <i class="bi bi-list"></i>
    </button>

    <h3 class="mb-0">Profil</h3>

</div>
<div class="card-box d-flex justify-content-between align-items-center">

    <div>
        <h3 class="mb-0">
            <i class="bi bi-person-circle"></i>
            Profil Akun
        </h3>

        <small class="text-muted">
            Kelola informasi akun dan data toko SIFANI
        </small>
    </div>

    <div class="fw-bold">
        Halo, <?= htmlspecialchars($_SESSION['user']) ?>
    </div>

<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card-box text-center">
            <i class="bi bi-person-circle fs-1 text-primary"></i>
            <h6 class="mt-2">Username</h6>
            <h5><?= htmlspecialchars($user['username']) ?></h5>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box text-center">
            <i class="bi bi-shield-check fs-1 text-success"></i>
            <h6 class="mt-2">Level</h6>
            <h5><?= strtoupper($user['level']) ?></h5>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box text-center">
            <i class="bi bi-shop fs-1 text-warning"></i>
            <h6 class="mt-2">Nama Toko</h6>
            <h6><?= $toko['nama_toko'] ?: '-' ?></h6>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box text-center">
            <i class="bi bi-calendar-check fs-1 text-danger"></i>
            <h6 class="mt-2">Bergabung</h6>
            <h6><?= date('d M Y', strtotime($user['created_at'])) ?></h6>
        </div>
    </div>

</div>

</div>
    <div class="card-box">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>
            <i class="bi bi-person-circle"></i>
            Profil Pengguna
        </h3>

        <div>

            <a href="edit_profil.php" class="btn btn-primary">
                <i class="bi bi-pencil-square"></i>
                Edit Profil
            </a>

            <a href="ganti_password.php" class="btn btn-warning">
                <i class="bi bi-key"></i>
                Ganti Password
            </a>

        </div>

    </div>

    <div class="row">

            <div class="col-md-3 text-center">

    <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center mx-auto"
         style="width:130px;height:130px;font-size:60px;">

        <i class="bi bi-person-fill"></i>

    </div>

    <h4 class="mt-3 mb-1">
        <?= htmlspecialchars($user['nama_user'] ?: $user['username']) ?>
    </h4>

    <span class="badge bg-success">
        <?= strtoupper($user['level']) ?>
    </span>

</div>

            <div class="col-md-10">

                <table class="table">

                    <tr>
                        <th width="220">Username</th>
                        <td><?= $user['username'] ?></td>
                    </tr>

                    <tr>
                        <th>Nama Lengkap</th>
                        <td><?= $user['nama_user'] ?: '-' ?></td>
                    </tr>

                    <tr>
                        <th>Level</th>
                        <td><?= strtoupper($user['level']) ?></td>
                    </tr>

                    <tr>
                        <th>Bergabung Sejak</th>
                        <td><?= $user['created_at'] ?></td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

    <div class="card-box">

        <div class="d-flex justify-content-between align-items-center">

            <h3>
                <i class="bi bi-shop"></i>
                Profil Toko
            </h3>

            <a href="edit_toko.php"
               class="btn btn-primary">

                <i class="bi bi-pencil"></i>
                Edit Toko

            </a>

        </div>

        <hr>

        <div class="row">

            <div class="col-md-3 text-center">

    <div class="logo-box mx-auto shadow">

        <?php if(!empty($toko['logo'])){ ?>

            <img src="uploads/<?= $toko['logo'] ?>">

        <?php } else { ?>

            <i class="bi bi-shop display-4 text-secondary"></i>

        <?php } ?>

    </div>

    <h5 class="mt-3 mb-1">
        <?= $toko['nama_toko'] ?: 'TOKO SIFANI' ?>
    </h5>

    <small class="text-muted">
        Sistem Informasi Kasir
    </small>

</div>
            <div class="col-md-9">

                <table class="table table-borderless align-middle">

                    <tr>
    <th width="220">
        <i class="bi bi-shop text-primary"></i>
        Nama Toko
    </th>
    <td><?= $toko['nama_toko'] ?: '-' ?></td>
</tr>

                    <tr>
    <th>
        <i class="bi bi-person-fill text-success"></i>
        Pemilik
    </th>
    <td><?= $toko['pemilik'] ?: '-' ?></td>
</tr>

                    <tr>
    <th>
        <i class="bi bi-geo-alt-fill text-danger"></i>
        Alamat
    </th>
    <td><?= $toko['alamat'] ?: '-' ?></td>
</tr>

                    <tr>
    <th>
        <i class="bi bi-telephone-fill text-warning"></i>
        Telepon
    </th>
    <td><?= $toko['telepon'] ?: '-' ?></td>
</tr>

                    <tr>
    <th>
        <i class="bi bi-envelope-fill text-info"></i>
        Email
    </th>
    <td><?= $toko['email'] ?: '-' ?></td>
</tr>

                </table>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.querySelector(".sidebar");
    const content = document.querySelector(".content");
    const toggle = document.getElementById("toggleSidebar");

    if (!sidebar || !content || !toggle) return;

    if(localStorage.getItem("sidebar") === "hide"){
        sidebar.classList.add("hide");
        content.classList.add("full");
    }

    toggle.addEventListener("click", function(){

        sidebar.classList.toggle("hide");
        content.classList.toggle("full");

        if(sidebar.classList.contains("hide")){
            localStorage.setItem("sidebar","hide");
        }else{
            localStorage.setItem("sidebar","show");
        }

    });

});
</script>
</body>
</html>