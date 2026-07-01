<?php
session_start();
include 'config/database.php';

$bayar = $_POST['bayar'];
$total = 0;

foreach($_SESSION['keranjang'] as $item){
    $ambil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='".$item['id_produk']."'");
    $p = mysqli_fetch_assoc($ambil);

    $subtotal = $p['harga_jual'] * $item['jumlah'];
    $total += $subtotal;
}

$kembali = $bayar - $total;

mysqli_query($koneksi, "INSERT INTO transaksi 
(no_invoice, tanggal, total, bayar, kembali, id_user) 
VALUES 
('INV002', NOW(), '$total', '$bayar', '$kembali', 1)");

$id_transaksi = mysqli_insert_id($koneksi);

foreach($_SESSION['keranjang'] as $item){
    $ambil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='".$item['id_produk']."'");
    $p = mysqli_fetch_assoc($ambil);

    $subtotal = $p['harga_jual'] * $item['jumlah'];

    mysqli_query($koneksi, "INSERT INTO detail_transaksi 
    (id_transaksi, id_produk, jumlah, harga, subtotal)
    VALUES 
    ('$id_transaksi','".$item['id_produk']."','".$item['jumlah']."','".$p['harga_jual']."','$subtotal')");

    mysqli_query($koneksi, "UPDATE produk SET stok = stok - ".$item['jumlah']." WHERE id_produk='".$item['id_produk']."'");
}

unset($_SESSION['keranjang']);

header("Location: struk.php?id=$id_transaksi");