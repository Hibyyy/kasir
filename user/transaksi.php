<?php
include "../config/koneksi.php";
session_start();

// Cek apakah user login
if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Pastikan ada id produk yang dipilih
if (!isset($_GET['id'])) {
    echo "Produk tidak ditemukan.";
    exit;
}

$id_produk = $_GET['id'];

// Ambil data produk
$q = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id_produk'");
$produk = mysqli_fetch_assoc($q);

if (!$produk) {
    echo "Produk tidak valid.";
    exit;
}
?>

<h2>Transaksi Produk</h2>

<div style="border:1px solid #ccc; padding:15px; width:300px;">
    <h3><?= $produk['nama_produk'] ?></h3>
    <p>Harga: Rp<?= number_format($produk['harga']) ?></p>
    <p>Stok: <?= $produk['stok'] ?></p>
</div>

<br>

<form action="../proses/proses_transaksi.php" method="POST">
    <input type="hidden" name="id_produk" value="<?= $produk['id'] ?>">
    <input type="hidden" name="harga" value="<?= $produk['harga'] ?>">

    Jumlah Beli:
    <input type="number" name="qty" min="1" max="<?= $produk['stok'] ?>" required>

    <br><br>
    <button type="submit">Beli Sekarang</button>
</form>

<br>
<a href="dashboard.php">Kembali</a> |
<a href="../auth/logout.php">Logout</a>
