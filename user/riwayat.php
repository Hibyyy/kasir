<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id'];

// Ambil transaksi milik user
$q = mysqli_query($conn, "
    SELECT * FROM transaksi 
    WHERE id_user = '$id_user'
    ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #888; padding: 8px; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>

<h2>Riwayat Transaksi</h2>
<a href="dashboard.php" style="
    display:inline-block;
    padding:8px 16px;
    background:#6a8dff;
    color:white;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
">Kembali ke Dashboard</a>

<table>
    <tr>
        <th>ID Transaksi</th>
        <th>Produk</th>
        <th>Qty</th>
        <th>Subtotal</th>
        <th>Total Transaksi</th>
        <th>Status</th>
        <th>Tanggal</th>
    </tr>

    <?php while ($trx = mysqli_fetch_assoc($q)): ?>
        
        <?php
        // Ambil detail produk di transaksi ini
        $id_trx = $trx['id'];
        $detail = mysqli_query($conn, "
            SELECT d.qty, d.subtotal, p.nama_produk 
            FROM detail_transaksi d
            JOIN produk p ON p.id = d.id_produk
            WHERE d.id_transaksi = '$id_trx'
        ");
        ?>

        <?php while ($d = mysqli_fetch_assoc($detail)): ?>
        <tr>
            <td><?= $trx['id'] ?></td>
            <td><?= $d['nama_produk'] ?></td>
            <td><?= $d['qty'] ?></td>
            <td>Rp<?= number_format($d['subtotal']) ?></td>
            <td>Rp<?= number_format($trx['total']) ?></td>
            <td><?= $trx['status'] ?></td>
            <td><?= $trx['tanggal'] ?></td>
        </tr>
        <?php endwhile; ?>

    <?php endwhile; ?>
</table>

</body>
</html>
