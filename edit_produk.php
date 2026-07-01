<?php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

/* BLOK OPERATOR DARI EDIT */
if ($_SESSION['level'] == 'operator') {
    header("Location: dashboard_operator.php");
    exit;
}

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
if (!isset($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$id = intval($_GET['id']);
$data = mysqli_query($conn,"
SELECT *
FROM produk
WHERE id_produk='$id'
");

$p = mysqli_fetch_assoc($data);

if(!$p){
    die("Produk tidak ditemukan.");
}

if(isset($_POST['update'])){

    // tambahan safety
    if ($_SESSION['level'] == 'operator') {
        header("Location: dashboard_operator.php");
        exit;
    }

    $kode_produk = mysqli_real_escape_string($conn,$_POST['kode_produk']);
    $nama = mysqli_real_escape_string($conn,$_POST['nama_produk']);
    $kategori = mysqli_real_escape_string($conn,$_POST['kategori']);
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];
    $deskripsi = mysqli_real_escape_string($conn,$_POST['deskripsi']);

    $gambar = $p['gambar'];

    if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==0){

        if(!is_dir("uploads")){
            mkdir("uploads",0777,true);
        }

        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);

        $gambar = time()."_".rand(1000,9999).".".$ext;

        move_uploaded_file($_FILES['gambar']['tmp_name'],"uploads/".$gambar);
    }

    mysqli_query($conn,"
    UPDATE produk SET
        kode_produk='$kode_produk',
        nama_produk='$nama',
        kategori='$kategori',
        harga_beli='$harga_beli',
        harga_jual='$harga_jual',
        stok='$stok',
        deskripsi='$deskripsi',
        gambar='$gambar'
    WHERE id_produk='$id'
    ");

    header("Location: produk.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Produk - SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    font-family:'Segoe UI',sans-serif;
}

.container-box{
    max-width:1000px;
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
    padding:20px 25px;
}

.card-body{
    padding:30px;
}

.form-control{
    border-radius:12px;
}

.btn{
    border-radius:12px;
    padding:10px 18px;
}

.preview{
    width:180px;
    height:180px;
    object-fit:cover;
    border-radius:18px;
    border:2px solid #ddd;
}

html
</style>

</head>

<body>

<div class="container-box">

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">

    <div>
        <h3 class="mb-0">
            <i class="bi bi-pencil-square"></i>
            Edit Produk
        </h3>
        <small>Perbarui informasi produk</small>
    </div>

    <a href="produk.php" class="btn btn-light">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-4 text-center mb-4">

<?php if(!empty($p['gambar'])){ ?>

<img
src="uploads/<?= $p['gambar'] ?>"
class="preview mb-3">

<?php }else{ ?>

<img
src="https://via.placeholder.com/180"
class="preview mb-3">

<?php } ?>

<div class="mt-2">

<input
type="file"
name="gambar"
class="form-control">

<small class="text-muted">
Kosongkan jika gambar tidak ingin diganti
</small>

</div>

</div>

<div class="col-md-8">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
Kode Produk
</label>

<input
type="text"
name="kode_produk"
class="form-control"
value="<?= htmlspecialchars($p['kode_produk']) ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Kategori
</label>

<input
type="text"
name="kategori"
class="form-control"
value="<?= htmlspecialchars($p['kategori']) ?>"
required>

</div>

<div class="col-12 mb-3">

<label class="form-label">
Nama Produk
</label>

<input
type="text"
name="nama_produk"
class="form-control"
value="<?= htmlspecialchars($p['nama_produk']) ?>"
required>

</div>

<div class="col-md-4 mb-3">

<label class="form-label">
Harga Beli
</label>

<input
type="number"
name="harga_beli"
class="form-control"
value="<?= $p['harga_beli'] ?>"
required>

</div>


<div class="col-md-4 mb-3">

<label class="form-label">
Harga Jual
</label>

<input
type="number"
name="harga_jual"
class="form-control"
value="<?= $p['harga_jual'] ?>"
required>

</div>

<div class="col-md-4 mb-3">

<label class="form-label">
Stok
</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $p['stok'] ?>"
required>

</div>

<div class="col-12 mb-4">

<label class="form-label">
Deskripsi Produk
</label>

<textarea
name="deskripsi"
rows="5"
class="form-control"
required><?= htmlspecialchars($p['deskripsi']) ?></textarea>

</div>

<div class="col-12 d-flex justify-content-end gap-2">

<a href="produk.php"
class="btn btn-secondary">

<i class="bi bi-x-circle"></i>
Batal

</a>

<button
type="submit"
name="update"
class="btn btn-primary">

<i class="bi bi-check-circle"></i>
Simpan Perubahan

</button>

</div>

</div>

</div>

</div>

</form>

</div>

</div>

</div>

<script>

const inputGambar=document.querySelector('input[name="gambar"]');

const preview=document.querySelector('.preview');

inputGambar.addEventListener("change",function(){

if(this.files && this.files[0]){

preview.src=URL.createObjectURL(this.files[0]);

}

});

</script>

</body>
</html>