<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM users
WHERE username='".$_SESSION['user']."'
"));

if(!$user){
    die("User tidak ditemukan");
}

if(isset($_POST['simpan'])){

    $lama = $_POST['password_lama'];
    $baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    if($baru != $konfirmasi){

        $error = "Konfirmasi password tidak cocok.";

    }else{

        $passwordDatabase = $user['password'];

        $valid = false;

        // Mendukung password hash maupun password lama (plain text)
        if(password_verify($lama,$passwordDatabase)){
            $valid = true;
        }elseif($lama == $passwordDatabase){
            $valid = true;
        }

        if(!$valid){

            $error = "Password lama salah.";

        }else{

            $passwordBaru = password_hash($baru,PASSWORD_DEFAULT);

            mysqli_query($conn,"
            UPDATE users
            SET password='$passwordBaru'
            WHERE id_user='".$user['id_user']."'
            ");

            $success = "Password berhasil diganti.";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Ganti Password - SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    font-family:'Segoe UI',sans-serif;
}

.container-box{
    width:700px;
    margin:50px auto;
}

.card{
    border:none;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.card-header{
    background:linear-gradient(135deg,#f59e0b,#f97316);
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

</style>

</head>

<body>

<div class="container-box">

<div class="card">

<div class="card-header">

<h3 class="mb-0">
<i class="bi bi-key-fill"></i>
Ganti Password
</h3>

</div>

<div class="card-body p-4">

<?php if(isset($error)){ ?>

<div class="alert alert-danger">
<i class="bi bi-exclamation-triangle-fill"></i>
<?= $error ?>
</div>

<?php } ?>

<?php if(isset($success)){ ?>

<div class="alert alert-success">
<i class="bi bi-check-circle-fill"></i>
<?= $success ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Password Lama

</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-lock"></i>
</span>

<input
type="password"
name="password_lama"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Password Baru

</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-key"></i>
</span>

<input
type="password"
name="password_baru"
class="form-control"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">

Konfirmasi Password

</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-shield-lock"></i>
</span>

<input
type="password"
name="konfirmasi"
class="form-control"
required>

</div>

</div>

<div class="d-flex justify-content-end">

<a
href="profil.php"
class="btn btn-secondary me-2">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

<button
type="submit"
name="simpan"
class="btn btn-warning text-white">

<i class="bi bi-check-circle"></i>

Simpan Password

</button>

</div>

</form>

</div>

</div>

</div>

</body>

</html>