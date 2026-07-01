<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$data = mysqli_query($conn,"
SELECT * FROM profil_toko
LIMIT 1
");

$toko = mysqli_fetch_assoc($data);

if(!$toko){

    mysqli_query($conn,"
    INSERT INTO profil_toko
    (nama_toko)
    VALUES
    ('TOKO SIFANI')
    ");

    $data = mysqli_query($conn,"
    SELECT * FROM profil_toko
    LIMIT 1
    ");

    $toko = mysqli_fetch_assoc($data);
}

if(isset($_POST['simpan'])){

    $nama     = mysqli_real_escape_string($conn,$_POST['nama_toko']);
    $pemilik  = mysqli_real_escape_string($conn,$_POST['pemilik']);
    $alamat   = mysqli_real_escape_string($conn,$_POST['alamat']);
    $telepon  = mysqli_real_escape_string($conn,$_POST['telepon']);
    $email    = mysqli_real_escape_string($conn,$_POST['email']);

    $logo = $toko['logo'];

    if(isset($_FILES['logo']) && $_FILES['logo']['error']==0){

        if(!is_dir("uploads")){
            mkdir("uploads",0777,true);
        }

        $ext = pathinfo($_FILES['logo']['name'],PATHINFO_EXTENSION);

        $logo = time()."_logo.".$ext;

        move_uploaded_file(
            $_FILES['logo']['tmp_name'],
            "uploads/".$logo
        );

    }

    mysqli_query($conn,"
    UPDATE profil_toko SET

        nama_toko='$nama',
        pemilik='$pemilik',
        alamat='$alamat',
        telepon='$telepon',
        email='$email',
        logo='$logo'

    WHERE id=".$toko['id']."
    ");

    header("Location: profil.php");
    exit;

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Profil Toko</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    font-family:'Segoe UI',sans-serif;
}

.container-box{
    width:950px;
    margin:35px auto;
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
    padding:22px 30px;
}

.card-header h3{
    margin:0;
    font-weight:700;
}

.card-body{
    padding:30px;
}

.form-label{
    font-weight:600;
    margin-bottom:8px;
}

.form-control{
    border-radius:12px;
    padding:12px;
}

textarea.form-control{
    resize:none;
}

.logo-preview{

    width:180px;
    height:180px;

    border-radius:20px;
    border:2px dashed #d1d5db;

    display:flex;
    align-items:center;
    justify-content:center;

    overflow:hidden;
    background:#f8fafc;

}

.logo-preview img{

    width:100%;
    height:100%;
    object-fit:cover;

}

.logo-preview i{

    font-size:70px;
    color:#9ca3af;

}

.info-box{

    background:#f8fafc;
    border-radius:16px;
    padding:20px;

}

.btn{

    border-radius:12px;
    padding:11px 18px;

}

.btn-success{

    background:#16a34a;
    border:none;

}

.btn-success:hover{

    background:#15803d;

}

.btn-secondary{

    border:none;

}

</style>

</head>
<body>

<div class="container-box">

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">

<div>

<h3>
<i class="bi bi-shop"></i>
Edit Profil Toko
</h3>

<small>
Perbarui informasi toko SIFANI
</small>

</div>

<a href="profil.php" class="btn btn-light">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-4 text-center">

<div class="logo-preview mx-auto">

<?php if(!empty($toko['logo'])){ ?>

<img src="uploads/<?= $toko['logo'] ?>">

<?php }else{ ?>

<i class="bi bi-shop"></i>

<?php } ?>

</div>

<div class="mt-3">

<label class="form-label">
Logo Toko
</label>

<input
type="file"
name="logo"
class="form-control">

</div>

</div>

<div class="col-md-8">

<div class="row">

<div class="col-md-12 mb-3">

<label class="form-label">
Nama Toko
</label>

<input
type="text"
name="nama_toko"
class="form-control"
value="<?= htmlspecialchars($toko['nama_toko']) ?>">

</div>

<div class="col-md-12 mb-3">

<label class="form-label">
Nama Pemilik
</label>

<input
type="text"
name="pemilik"
class="form-control"
value="<?= htmlspecialchars($toko['pemilik']) ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Telepon
</label>

<input
type="text"
name="telepon"
class="form-control"
value="<?= htmlspecialchars($toko['telepon']) ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Email
</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($toko['email']) ?>">

</div>

<div class="col-md-12 mb-3">

<label class="form-label">
Alamat
</label>

<textarea
name="alamat"
rows="5"
class="form-control"><?= htmlspecialchars($toko['alamat']) ?></textarea>

</div>

<div class="col-md-12">

<div class="info-box">

<h5 class="mb-3">
<i class="bi bi-info-circle-fill text-primary"></i>
Informasi
</h5>

<p class="mb-2">
Data toko ini akan tampil pada:
</p>

<ul class="mb-0">
<li>Profil</li>
<li>Struk Pembelian</li>
<li>Laporan PDF</li>
</ul>

</div>

</div>

</div>

</div>

</div>

<hr class="my-4">

<div class="d-flex justify-content-end">

<a href="profil.php"
class="btn btn-secondary me-2">

<i class="bi bi-x-circle"></i>
Batal

</a>

<button
type="submit"
name="simpan"
class="btn btn-success">

<i class="bi bi-check-circle"></i>
Simpan Perubahan

</button>

</div>

</form>

</div>

</div>

</div>

</body>

</html>