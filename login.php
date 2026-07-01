<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/database.php';
$pesan = "";

if (isset($_POST['daftar'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level    = mysqli_real_escape_string($conn, $_POST['level']);

    if (empty($level)) {
        $pesan = "Role harus dipilih.";
    } else {

        $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

        if (mysqli_num_rows($cek) > 0) {
            $pesan = "Username sudah digunakan.";
        } else {

            $query = mysqli_query($conn, "
                INSERT INTO users (username, password, level)
                VALUES ('$username', '$password', '$level')
            ");

            if ($query) {
                $pesan = "Akun berhasil dibuat. Silakan login.";
            } else {
                $pesan = "Terjadi kesalahan saat membuat akun.";
            }
        }
    }
}

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT *
        FROM users
        WHERE username='$username'
        LIMIT 1
    ");

    if (mysqli_num_rows($query) == 1) {

        $data = mysqli_fetch_assoc($query);

        $login = false;

        if (password_verify($password, $data['password'])) {
            $login = true;
        } elseif ($password === $data['password']) {
            $login = true;
        }

        if ($login) {

            $_SESSION['user'] = $data['username'];
            $_SESSION['level'] = $data['level'];
            $_SESSION['id_user'] = $data['id_user'];

            if ($data['level'] === 'owner') {
                header("Location: dashboard_owner.php");
                exit;
            }

            if ($data['level'] === 'admin') {
                header("Location: dashboard.php");
                exit;
            }

            if ($data['level'] === 'operator') {
                header("Location: dashboard_operator.php");
                exit;
            }

            header("Location: login.php");
            exit;

        } else {
            $pesan = "Password salah.";
        }

    } else {
        $pesan = "Username tidak ditemukan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #111827, #2563eb);
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
}

.auth-box {
    width: 900px;
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,.25);
}

.left {
    background: linear-gradient(135deg, #1d4ed8, #60a5fa);
    color: white;
    padding: 50px;
}

.left h1 {
    font-weight: 800;
}

.right {
    padding: 40px;
}

.form-control,
.form-select {
    border-radius: 14px;
    padding: 12px;
}

.btn {
    border-radius: 14px;
    padding: 12px;
}

.nav-pills .nav-link {
    border-radius: 14px;
    color: #111827;
}

.nav-pills .nav-link.active {
    background: #2563eb;
}
</style>
</head>

<body>

<div class="auth-box row g-0">

    <div class="col-md-5 left">
        <h1>🛒 TOKO SIFANI</h1>
        <p class="mt-3">
        </p>
    </div>

    <div class="col-md-7 right">

        <?php if($pesan != ""){ ?>
            <div class="alert alert-info"><?= $pesan ?></div>
        <?php } ?>

        <ul class="nav nav-pills mb-4" id="pills-tab">
            <li class="nav-item w-50">
                <button class="nav-link active w-100" data-bs-toggle="pill" data-bs-target="#login">
                    Masuk
                </button>
            </li>
            <li class="nav-item w-50">
                <button class="nav-link w-100" data-bs-toggle="pill" data-bs-target="#daftar">
                    Daftar
                </button>
            </li>
        </ul>

        <div class="tab-content">

            <div class="tab-pane fade show active" id="login">
                <h3 class="fw-bold">Masuk Akun</h3>
                <p class="text-muted">Login sebagai.</p>

                <form method="POST">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button name="login" class="btn btn-primary w-100">
                        Masuk
                    </button>
                </form>
            </div>

            <div class="tab-pane fade" id="daftar">
                <h3 class="fw-bold">Daftar Akun</h3>
                <p class="text-muted">Buat akun baru.</p>

                <form method="POST">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Buat Username" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Buat Password" required>

                    <select name="level" class="form-select mb-3" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="owner">Owner</option>
                    <option value="admin">Admin</option>
                    <option value="operator">Operator (Kasir)</option>
                    </select>

                    <button name="daftar" class="btn btn-success w-100">
                        Daftar Sekarang
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>