<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['id'])) { die("Silakan login terlebih dahulu"); }

// Pastikan data POST ada
if (!isset($_POST['produk_id']) || !isset($_POST['jumlah'])) {
    die("Data tidak lengkap. Form tidak mengirimkan produk_id atau jumlah.");
}

$user = $_SESSION['id'];
$produk = $_POST['produk_id'];
$jumlah = (int)$_POST['jumlah'];

// Ambil data produk
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stok FROM produk WHERE id='$produk'"));
if (!$p) die("Produk tidak ditemukan");

// Cek jumlah valid
if ($jumlah <= 0) die("Jumlah tidak valid");

// Cek stok
if ($jumlah > $p['stok']) die("Stok tidak mencukupi");

// Cek apakah sudah ada di keranjang
$cek = mysqli_query($conn, "SELECT * FROM keranjang WHERE user_id='$user' AND produk_id='$produk'");

if (mysqli_num_rows($cek) > 0) {
    $row = mysqli_fetch_assoc($cek);
    $jumlah_baru = $row['jumlah'] + $jumlah;

    if ($jumlah_baru > $p['stok']) {
        die("Jumlah melebihi stok tersedia");
    }

    mysqli_query($conn,
        "UPDATE keranjang 
         SET jumlah = jumlah + $jumlah 
         WHERE user_id='$user' AND produk_id='$produk'"
    );
} else {
    mysqli_query($conn,
        "INSERT INTO keranjang (user_id, produk_id, jumlah)
         VALUES ('$user', '$produk', '$jumlah')"
    );
}

header("Location: keranjang.php");
exit();
