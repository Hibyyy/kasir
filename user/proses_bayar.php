<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int) $_POST['id_transaksi'];
$bayar = (int) $_POST['bayar'];

// Ambil total transaksi
$q = mysqli_query($conn, "SELECT total FROM transaksi WHERE id = $id");
$data = mysqli_fetch_assoc($q);

$total = (int) $data['total'];

if ($bayar < $total) {
    die("Uang bayar kurang.");
}

$kembalian = $bayar - $total;

// Update transaksi
mysqli_query($conn, "
    UPDATE transaksi SET
        bayar = $bayar,
        kembalian = $kembalian,
        status = 'selesai'
    WHERE id = $id
");

header("Location: riwayat.php");
exit;
