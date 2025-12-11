<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id'];

// Ambil semua item keranjang
$q = mysqli_query($conn, "
    SELECT k.*, p.harga
    FROM keranjang k
    JOIN produk p ON k.produk_id = p.id
    WHERE k.user_id = '$id_user'
");

if (mysqli_num_rows($q) == 0) {
    die("Keranjang kosong!");
}

$total_transaksi = 0;
$items = [];

while ($k = mysqli_fetch_assoc($q)) {
    $subtotal = $k['jumlah'] * $k['harga'];
    $total_transaksi += $subtotal;

    $items[] = [
        'produk_id' => $k['produk_id'],
        'jumlah'    => $k['jumlah'],
        'subtotal'  => $subtotal
    ];
}

// Buat transaksi master (status pending)
mysqli_query($conn, "
    INSERT INTO transaksi (id_user, total, status, tanggal)
    VALUES ('$id_user', '$total_transaksi', 'pending', NOW())
");

$id_transaksi = mysqli_insert_id($conn);

// Masukkan detail produk
foreach ($items as $i) {
    mysqli_query($conn, "
        INSERT INTO detail_transaksi (id_transaksi, id_produk, qty, subtotal)
        VALUES ('$id_transaksi', '{$i['produk_id']}', '{$i['jumlah']}', '{$i['subtotal']}')
    ");

    // Kurangi stok
    mysqli_query($conn, "
        UPDATE produk 
        SET stok = stok - {$i['jumlah']}
        WHERE id = {$i['produk_id']}
    ");
}

// Kosongkan keranjang
mysqli_query($conn, "DELETE FROM keranjang WHERE user_id='$id_user'");

header("Location: riwayat.php");
exit;
