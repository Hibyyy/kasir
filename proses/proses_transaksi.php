<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id'])) {
    die("Silakan login");
}

$id_produk = (int) $_POST['id_produk'];
$qty = (int) $_POST['qty'];
$id_user = (int) $_SESSION['id'];

if ($qty <= 0) {
    die("Jumlah tidak valid");
}

// Ambil produk
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id=$id_produk"));
if (!$p)
    die("Produk tidak ditemukan");

// Validasi stok — stok belum dikurangi sekarang
if ($p['stok'] < $qty) {
    die("Stok tidak cukup untuk pengajuan transaksi");
}

// Hitung subtotal
$subtotal = $p['harga'] * $qty;

// ============================
// SIMPAN TRANSAKSI MASTER
// ============================
// Catatan: stok belum dikurangi sampai admin terima
mysqli_query($conn, "
    INSERT INTO transaksi (tanggal, id_user, total, status)
    VALUES (NOW(), $id_user, $subtotal, 'pending')
") or die(mysqli_error($conn));

$id_transaksi = mysqli_insert_id($conn);

// ============================
// SIMPAN DETAIL TRANSAKSI
// ============================
mysqli_query($conn, "
    INSERT INTO detail_transaksi (id_transaksi, id_produk, qty, subtotal)
    VALUES ($id_transaksi, $id_produk, $qty, $subtotal)
") or die(mysqli_error($conn));

// ============================
// FINAL
// ============================
header("Location: ../user/dashboard.php?msg=pengajuan_berhasil");
exit;

?>