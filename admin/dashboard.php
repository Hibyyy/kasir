<?php
session_start();
include "../config/koneksi.php";

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ================================
// TOTAL PRODUK
// ================================
$qProduk = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM produk 
    WHERE status = 'aktif'
");
$produk = mysqli_fetch_assoc($qProduk)['total'];

// ================================
// TOTAL TRANSAKSI
// ================================
$qTransaksi = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM transaksi
");
$transaksi = mysqli_fetch_assoc($qTransaksi)['total'];

// ================================
// TOTAL PENDAPATAN (SEMUA TRANSAKSI)
// ================================
$qPendapatan = mysqli_query($conn, "
    SELECT SUM(total) AS pendapatan
    FROM transaksi
");
$pendapatan = mysqli_fetch_assoc($qPendapatan)['pendapatan'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>CoffeMe</h2>
    <a class="active" href="dashboard.php">Dashboard</a>
    <a href="produk.php">Kelola Produk</a>
    <a href="kategori.php">Kelola Kategori</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="main">
    <h1>Admin Dashboard</h1>

    <div style="margin-top:20px; display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:16px;">

        <div class="card">
            <p>Total Produk</p>
            <h2><?= $produk ?></h2>
        </div>

        <div class="card">
            <p>Total Transaksi</p>
            <h2><?= $transaksi ?></h2>
        </div>

        <div class="card">
            <p>Total Pendapatan</p>
            <h2>Rp <?= number_format($pendapatan, 0, ',', '.') ?></h2>
        </div>

    </div>
</div>

</body>
</html>
