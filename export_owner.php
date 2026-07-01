<?php
session_start();
include 'config/database.php';

if($_SESSION['level'] != 'owner'){
    header("Location: login.php");
    exit;
}

// setting download Excel
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_owner.xls");

// ambil data
$omzet = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(total) as total FROM transaksi
"))['total'];

$transaksi = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total FROM transaksi
"))['total'];

// tampilkan hasil
echo "
<h3>LAPORAN OWNER - SIFANI</h3>
<table border='1'>
<tr>
<td>Omzet</td>
<td>$omzet</td>
</tr>

<tr>
<td>Total Transaksi</td>
<td>$transaksi</td>
</tr>
</table>
";
?>