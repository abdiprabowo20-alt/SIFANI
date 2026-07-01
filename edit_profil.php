<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM users
WHERE username='".$_SESSION['user']."'
"));

if(!$user){
    die("User tidak ditemukan");
}

if(isset($_POST['simpan'])){

    $nama = mysqli_real_escape_string($conn,$_POST['nama_user']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);

    $cek = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE username='$username'
    AND id_user!='".$user['id_user']."'
    ");

    if(mysqli_num_rows($cek)>0){

        $error = "Username sudah digunakan.";

    }else{

        mysqli_query($conn,"
        UPDATE users SET
            nama_user='$nama',
            username='$username'
        WHERE id_user='".$user['id_user']."'
        ");

        $_SESSION['user']=$username;

        header("Location: profil.php");
        exit;
    }

}
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Profil - SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    font-family:'Segoe UI',sans-serif;
}

.container-box{
    width:900px;
    margin:40px auto;
}

.card{
    border:none;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.card-header{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    color:white;
    padding:22px;
}

.form-control{
    border-radius:12px;
    padding:12px;
}

.btn{
    border-radius:12px;
    padding:10px 18px;
}

.profile-icon{
    width:120px;
    height:120px;
    border-radius:50%;
    background:#2563eb;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:55px;
    margin:auto;
}

</style>

</head>

<body>

<div class="container-box">

<div class="card">

<div class="card-header">

<h3 class="mb-0">
<i class="bi bi-person-gear"></i>
Edit Profil
</h3>

</div>

<div class="card-body p-4">

<?php if(isset($error)){ ?>

<div class="alert alert-danger">

<i class="bi bi-exclamation-triangle"></i>

<?= $error ?>

</div>

<?php } ?>

<form method="POST">

<div class="row">

<div class="col-md-4 text-center">

<div class="profile-icon">

<i class="bi bi-person-fill"></i>

</div>

<h4 class="mt-3">

<?= htmlspecialchars($user['nama_user'] ?: $user['username']) ?>

</h4>

<span class="badge bg-success">

<?= strtoupper($user['level']) ?>

</span>

</div>

<div class="col-md-8">

<div class="mb-3">

<label class="form-label">

Nama Lengkap

</label>

<input
type="text"
name="nama_user"
class="form-control"
required
value="<?= htmlspecialchars($user['nama_user']) ?>">

</div>

<div class="mb-3">

<label class="form-label">

Username

</label>

<input
type="text"
name="username"
class="form-control"
required
value="<?= htmlspecialchars($user['username']) ?>">

</div>

<div class="mb-3">

<label class="form-label">

Level

</label>

<input
type="text"
class="form-control"
value="<?= strtoupper($user['level']) ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Tanggal Bergabung

</label>

<input
type="text"
class="form-control"
value="<?= date('d F Y',strtotime($user['created_at'])) ?>"
readonly>

</div>

<hr>

<div class="text-end">

<a href="profil.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

<button
type="submit"
name="simpan"
class="btn btn-primary">

<i class="bi bi-check-circle"></i>

Simpan Perubahan

</button>

</div>

</div>

</div>

</form>

</div>

</div>

</div>

</body>

</html>
