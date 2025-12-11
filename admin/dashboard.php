<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>KasirApp</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="produk.php">Kelola Produk</a>
    <a href="transaksi.php">Transaksi</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="main">
    <h1>Admin Dashboard</h1>

    <div style="margin-top:20px; display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px;">
        <div class="card">
            <p>Total Produk</p>
            <h2>120</h2>
        </div>
        <div class="card">
            <p>Total Transaksi</p>
            <h2>87</h2>
        </div>
        <div class="card">
            <p>Pendapatan</p>
            <h2>Rp 5.000.000</h2>
        </div>
    </div>
</div>

</body>
</html>
