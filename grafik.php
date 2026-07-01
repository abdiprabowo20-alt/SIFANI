<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$q = mysqli_query($conn, "
SELECT 
    p.nama_produk,
    p.stok,
    COALESCE(SUM(d.jumlah),0) as terjual
FROM produk p
LEFT JOIN detail_transaksi d ON p.id_produk = d.id_produk
GROUP BY p.id_produk
");

$label = [];
$terjual = [];
$stok = [];

$total_terjual = 0;
$total_stok = 0;
$total_produk = 0;

while($row = mysqli_fetch_assoc($q)){
    $label[] = $row['nama_produk'];
    $terjual[] = $row['terjual'];
    $stok[] = $row['stok'];

    $total_terjual += $row['terjual'];
    $total_stok += $row['stok'];
    $total_produk++;
}

// =============================
// DATA GRAFIK OMZET HARIAN
// =============================

$qOmzet = mysqli_query($conn,"
SELECT
DATE(tanggal) AS tgl,
SUM(total) AS omzet
FROM transaksi
GROUP BY DATE(tanggal)
ORDER BY DATE(tanggal) ASC
");
$tanggal = [];
$omzet = [];

while($o = mysqli_fetch_assoc($qOmzet)){

    $tanggal[] = date('d M', strtotime($o['tgl']));
    $omzet[] = (int)$o['omzet'];

}

// =============================
// DATA GRAFIK LABA HARIAN
// =============================

$qLaba = mysqli_query($conn,"
SELECT
    DATE(t.tanggal) AS tgl,
    SUM((d.harga - p.harga_beli) * d.jumlah) AS laba
FROM transaksi t
JOIN detail_transaksi d
    ON t.id_transaksi = d.id_transaksi
JOIN produk p
    ON d.id_produk = p.id_produk
GROUP BY DATE(t.tanggal)
ORDER BY DATE(t.tanggal) ASC
");

$tanggalLaba = [];
$laba = [];

while($l = mysqli_fetch_assoc($qLaba)){

    $tanggalLaba[] = date('d M', strtotime($l['tgl']));
    $laba[] = (int)$l['laba'];

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Grafik Produk - SIFANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    background: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg, #111827, #1f2937);
    position: fixed;
    padding: 25px 18px;
    color: white;
    transition:.35s;
}

.sidebar h3 {
    font-weight: 800;
    margin-bottom: 30px;
    transition:.35s;
}

.sidebar a {
    display: block;
    color: #d1d5db;
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 12px;
    margin-bottom: 8px;
    transition:.35s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2563eb;
    color: white;
    transition:.35s;
}

.content {
    margin-left: 280px;
    padding: 30px;
    transition:.35s;
    transition:.35s;
}

.topbar,
.box {
    background: white;
    border-radius: 22px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    margin-bottom: 25px;
}

.stat-card {
    color: white;
    border-radius: 22px;
    padding: 24px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.stat-card h3 {
    font-weight: 800;
}

.bg-blue {
    background: linear-gradient(135deg, #2563eb, #60a5fa);
}

.bg-green {
    background: linear-gradient(135deg, #059669, #34d399);
}

.bg-orange {
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
}

.chart-wrapper {
    height: 430px;
}

.btn {
    border-radius: 13px;
    padding: 10px 16px;
}

.info-box {
    background: linear-gradient(135deg, #111827, #1f2937);
    color: white;
    border-radius: 22px;
    padding: 25px;
}

@media(max-width: 768px){
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .content {
        margin-left: 0;
        padding: 15px;
    }

    .chart-wrapper {
        height: 360px;
    }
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
    <h3>🛒 SIFANI</h3>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="keranjang.php"><i class="bi bi-cart"></i> Transaksi</a>
    <a href="produk.php"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="laporan.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    <a href="laporan_laba.php"><i class="bi bi-cash-stack"></i> Laba</a>
    <a href="grafik.php" class="active"><i class="bi bi-bar-chart"></i> Grafik</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
    <button class="btn btn-primary me-3" id="toggleSidebar">
    <i class="bi bi-list"></i>
    </button>
        <div>
            <h3 class="mb-0">
                <i class="bi bi-bar-chart-line"></i>
                Grafik Produk
            </h3>
            <small class="text-muted">
                Perbandingan produk terjual dan sisa stok
            </small>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="stat-card bg-blue">
                <small>Total Produk</small>
                <h3><?= $total_produk ?></h3>
                <p class="mb-0">Jenis produk tersedia</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-green">
                <small>Total Terjual</small>
                <h3><?= $total_terjual ?> pcs</h3>
                <p class="mb-0">Jumlah item terjual</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-orange">
                <small>Sisa Stok</small>
                <h3><?= $total_stok ?> pcs</h3>
                <p class="mb-0">Stok produk tersisa</p>
            </div>
        </div>

    </div>

    <div class="box mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h5 class="mb-0">
                    📊 Terjual vs Sisa Stok
                </h5>

                <small class="text-muted">
                    Grafik batang berdasarkan data produk
                </small>
            </div>

        </div>

        <div class="chart-wrapper">
            <canvas id="chart"></canvas>
        </div>

    </div>
    
    <div class="box mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>

            <h5 class="mb-0">
                📈 Grafik Omzet Harian
            </h5>

            <small class="text-muted">
                Total omzet berdasarkan transaksi setiap hari
            </small>

        </div>

    </div>

    <div class="chart-wrapper">
        <canvas id="chartOmzet"></canvas>
    </div>

</div>

<div class="box mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>

            <h5 class="mb-0">
                💰 Grafik Laba Harian
            </h5>

            <small class="text-muted">
                Total laba bersih berdasarkan transaksi setiap hari
            </small>

        </div>

    </div>

    <div class="chart-wrapper">
        <canvas id="chartLaba"></canvas>
    </div>

</div>

    <div class="info-box">

        <h5></h5>

        <p class="mb-0">
        </p>

    </div>

</div>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($label) ?>,
        datasets: [
            {
                label: 'Terjual',
                data: <?= json_encode($terjual) ?>,
                backgroundColor: '#059669',
                borderRadius: 10
            },
            {
                label: 'Sisa Stok',
                data: <?= json_encode($stok) ?>,
                backgroundColor: '#dc2626',
                borderRadius: 10
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    usePointStyle: true,
                    padding: 20
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + context.raw + ' pcs';
                    }
                }
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        },
        animation: {
            duration: 1200,
            easing: 'easeOutQuart'
        }
    }
});

const ctxOmzet = document.getElementById('chartOmzet');

new Chart(ctxOmzet, {
    type: 'line',
    data: {
        labels: <?= json_encode($tanggal) ?>,
       datasets: [{
    label: 'Omzet Harian',
    data: <?= json_encode($omzet) ?>,
    borderColor: '#2563eb',
    backgroundColor: 'rgba(37,99,235,0.15)',
    borderWidth: 3,
    tension: 0.4,
    fill: true
}]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: true
            }
        },

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

const ctxLaba = document.getElementById('chartLaba');

new Chart(ctxLaba, {
    type: 'line',
    data: {
        labels: <?= json_encode($tanggalLaba) ?>,
        datasets: [{
            label: 'Laba Harian',
            data: <?= json_encode($laba) ?>,
            borderColor: '#16a34a',
            backgroundColor: 'rgba(22,163,74,0.15)',
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointRadius: 5,
            pointHoverRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: true
            },
            tooltip: {
                callbacks: {
                    label: function(context){
                        return 'Rp ' + context.raw.toLocaleString('id-ID');
                    }
                }
            }
        },

        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value){
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});

</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.querySelector(".sidebar");
    const content = document.querySelector(".content");
    const toggle = document.getElementById("toggleSidebar");

    if (!sidebar || !content || !toggle) return;

    if (localStorage.getItem("sidebar") === "hide") {
        sidebar.classList.add("hide");
        content.classList.add("full");
    }

    toggle.addEventListener("click", function () {

        sidebar.classList.toggle("hide");
        content.classList.toggle("full");

        if (sidebar.classList.contains("hide")) {
            localStorage.setItem("sidebar","hide");
        } else {
            localStorage.setItem("sidebar","show");
        }

    });

});
</script>
</body>
</html>