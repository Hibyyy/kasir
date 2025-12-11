<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$aksi = $_GET['aksi'] ?? '';

if ($id <= 0 || !in_array($aksi, ['terima','tolak'])) {
    die("Parameter tidak valid");
}

// Ambil transaksi & detail
$tx = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM transaksi WHERE id=$id"));
if (!$tx) die("Transaksi tidak ditemukan");

// hanya proses jika masih pending
if ($tx['status'] !== 'pending') {
    header("Location: riwayat.php");
    exit;
}

if ($aksi === 'terima') {
    // kurangi stok untuk setiap item pada detail_transaksi
    $det = mysqli_query($conn, "SELECT * FROM detail_transaksi WHERE id_transaksi=$id");
    while ($r = mysqli_fetch_assoc($det)) {
        // cek stok saat menerima (jika stok sudah berubah)
        $prod = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stok FROM produk WHERE id={$r['id_produk']}"));
        if (!$prod) continue;
        if ($prod['stok'] < $r['qty']) {
            // jika stok kurang saat admin konfirmasi, tolak dengan pesan
            // Anda bisa ubah logika sesuai kebutuhan (mis. partial accept)
            die("Stok produk ID {$r['id_produk']} tidak cukup untuk menyelesaikan transaksi.");
        }
        $newstok = $prod['stok'] - $r['qty'];
        mysqli_query($conn, "UPDATE produk SET stok=$newstok WHERE id={$r['id_produk']}");
    }

    // update status transaksi
    mysqli_query($conn, "UPDATE transaksi SET status='diterima' WHERE id=$id");
    header("Location: riwayat.php?msg=diterima");
    exit;
}

if ($aksi === 'tolak') {
    // jika Anda sudah mengurangi stok saat pembuatan transaksi, Anda harus menambah kembali di sini.
    // Namun kita mengikuti flow: stok belum dikurangi sampai diterima, sehingga cukup ubah status.
    mysqli_query($conn, "UPDATE transaksi SET status='ditolak' WHERE id=$id");
    header("Location: riwayat.php?msg=ditolak");
    exit;
}
