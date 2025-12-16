<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id'])) {
    die("Silakan login");
}

if (!isset($_POST['produk']) || !is_array($_POST['produk'])) {
    die("Data transaksi tidak valid");
}

if (!isset($_POST['bayar'])) {
    die("Nominal pembayaran belum diisi");
}

$id_user = (int) $_SESSION['id'];
$produkPost = $_POST['produk'];
$bayar = (int) $_POST['bayar'];

$items = [];
$total = 0;

mysqli_begin_transaction($conn);

try {

    // ===============================
    // VALIDASI PRODUK & HITUNG TOTAL
    // ===============================
    foreach ($produkPost as $id_produk => $qty) {

        $id_produk = (int)$id_produk;
        $qty = (int)$qty;
        if ($qty <= 0) continue;

        $q = mysqli_query($conn, "
            SELECT * FROM produk 
            WHERE id = $id_produk 
            AND status = 'aktif'
            FOR UPDATE
        ");
        $p = mysqli_fetch_assoc($q);

        if (!$p) {
            throw new Exception("Produk tidak ditemukan");
        }

        if ($qty > $p['stok']) {
            throw new Exception("Stok {$p['nama_produk']} tidak mencukupi");
        }

        $subtotal = $p['harga'] * $qty;
        $total += $subtotal;

        $items[] = [
            'id' => $p['id'],
            'nama' => $p['nama_produk'],
            'harga' => $p['harga'],
            'qty' => $qty,
            'subtotal' => $subtotal
        ];
    }

    if (count($items) === 0) {
        throw new Exception("Tidak ada produk valid");
    }

    // ===============================
    // VALIDASI BAYAR
    // ===============================
    if ($bayar < $total) {
        throw new Exception("Uang bayar kurang dari total belanja");
    }

    $kembalian = $bayar - $total;

    // ===============================
    // SIMPAN TRANSAKSI
    // ===============================
    mysqli_query($conn, "
        INSERT INTO transaksi 
        (tanggal, id_user, total, bayar, kembalian, status)
        VALUES 
        (NOW(), $id_user, $total, $bayar, $kembalian, 'selesai')
    ");

    $id_transaksi = mysqli_insert_id($conn);

    // ===============================
    // SIMPAN DETAIL + UPDATE STOK
    // ===============================
    foreach ($items as $i) {

        mysqli_query($conn, "
            INSERT INTO transaksi_detail 
            (id_transaksi, id_produk, jumlah, harga)
            VALUES 
            ($id_transaksi, {$i['id']}, {$i['qty']}, {$i['harga']})
        ");

        mysqli_query($conn, "
            UPDATE produk 
            SET stok = stok - {$i['qty']}
            WHERE id = {$i['id']}
        ");
    }

    mysqli_commit($conn);

    // ===============================
    // REDIRECT KE STRUK
    // ===============================
    header("Location: ../user/struk.php?id=$id_transaksi");
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Transaksi gagal: " . $e->getMessage());
}
