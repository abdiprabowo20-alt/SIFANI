<?php
session_start();
include 'config/database.php';

/* =========================
   PROTEKSI LOGIN
========================= */
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$username = mysqli_real_escape_string($conn, $_SESSION['user']);

/* =========================
   AMBIL USER
========================= */
$userQuery = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE username='$username'
");

$user = mysqli_fetch_assoc($userQuery);

if (!$user) {
    die("User tidak ditemukan");
}

/* =========================
   AMBIL TOKO
========================= */
$tokoQuery = mysqli_query($conn, "SELECT * FROM profil_toko LIMIT 1");
$toko = mysqli_fetch_assoc($tokoQuery);

/* =========================
   UPDATE PROFIL USER + TOKO
========================= */
if (isset($_POST['update'])) {

    $nama_user = mysqli_real_escape_string($conn, $_POST['nama_user']);
    $password  = $_POST['password'];

    /* UPDATE USER */
    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($conn, "
            UPDATE users 
            SET nama_user='$nama_user', password='$hash'
            WHERE username='$username'
        ");
    } else {
        mysqli_query($conn, "
            UPDATE users 
            SET nama_user='$nama_user'
            WHERE username='$username'
        ");
    }

    /* UPDATE TOKO */
    $nama_toko = mysqli_real_escape_string($conn, $_POST['nama_toko']);
    $pemilik   = mysqli_real_escape_string($conn, $_POST['pemilik']);
    $alamat    = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon   = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);

    mysqli_query($conn, "
        UPDATE profil_toko SET
        nama_toko='$nama_toko',
        pemilik='$pemilik',
        alamat='$alamat',
        telepon='$telepon',
        email='$email'
        LIMIT 1
    ");

    header("Location: profil_owner.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Owner</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#eef2f7;
    font-family:Segoe UI;
}

.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    background:#111827;
    padding:25px;
    color:white;
}

.sidebar a{
    display:block;
    color:#d1d5db;
    padding:12px;
    text-decoration:none;
    border-radius:10px;
}

.sidebar a:hover{
    background:#2563eb;
    color:white;
}

.sidebar.hide{margin-left:-260px;}

.content{
    margin-left:280px;
    padding:30px;
}

.content.full{margin-left:20px;}

.box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}
</style>
</head>

<body>

<div class="sidebar">
    <h3>OWNER</h3>

    <a href="dashboard_owner.php">Dashboard</a>
    <a href="profil_owner.php" class="active">Profil</a>
    <a href="produk_owner.php">Produk</a>
    <a href="laporan_owner.php">Laporan</a>
    <a href="grafik_owner.php">Grafik</a>
</div>

<div class="content">

    <button class="btn btn-primary mb-3" id="toggleSidebar">
        <i class="bi bi-list"></i>
    </button>

    <div class="box">
        <h4>Edit Profil Owner</h4>

        <form method="POST">

            <h5 class="mt-3">USER</h5>

            <label>Nama</label>
            <input type="text" name="nama_user"
                   class="form-control mb-2"
                   value="<?= htmlspecialchars($user['nama_user'] ?? '') ?>">

            <label>Password (kosongkan jika tidak diubah)</label>
            <div class="input-group mb-3">
    <input type="password" name="password" id="password"
           class="form-control"
           placeholder="Kosongkan jika tidak diubah">

    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
        <i class="bi bi-eye"></i>
    </button>
</div>

            <h5>TOKO</h5>

            <label>Nama Toko</label>
            <input type="text" name="nama_toko"
                   class="form-control mb-2"
                   value="<?= htmlspecialchars($toko['nama_toko'] ?? '') ?>">

            <label>Pemilik</label>
            <input type="text" name="pemilik"
                   class="form-control mb-2"
                   value="<?= htmlspecialchars($toko['pemilik'] ?? '') ?>">

            <label>Alamat</label>
            <input type="text" name="alamat"
                   class="form-control mb-2"
                   value="<?= htmlspecialchars($toko['alamat'] ?? '') ?>">

            <label>Telepon</label>
            <input type="text" name="telepon"
                   class="form-control mb-2"
                   value="<?= htmlspecialchars($toko['telepon'] ?? '') ?>">

            <label>Email</label>
            <input type="text" name="email"
                   class="form-control mb-3"
                   value="<?= htmlspecialchars($toko['email'] ?? '') ?>">

            <button name="update" class="btn btn-success w-100">
                Simpan Perubahan
            </button>

        </form>
    </div>

</div>

<script>
document.getElementById("toggleSidebar").addEventListener("click", function(){
    document.querySelector(".sidebar").classList.toggle("hide");
    document.querySelector(".content").classList.toggle("full");
});
</script>
<script>
function togglePassword() {
    const pass = document.getElementById("password");

    if (pass.type === "password") {
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>
</body>
</html>