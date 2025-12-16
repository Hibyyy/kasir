<?php
session_start();
include "../config/koneksi.php";

// Cek admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data
$nama = $_POST['nama_produk'];
$harga = $_POST['harga'];
// START MODIFIKASI: Ambil data HPP
$hpp = $_POST['hpp'];
// END MODIFIKASI
$stok = $_POST['stok'];

// 🔥 KATEGORI BOLEH NULL
$kategori_id = $_POST['kategori_id'] ?? null;
$kategori_id = ($kategori_id === '') ? null : (int) $kategori_id;

// =============================
// PROSES UPLOAD GAMBAR
// =============================
$gambar = null;

if (!empty($_FILES['gambar']['name'])) {
    $folder = "../uploads/produk/";

    // Pastikan folder ada
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
    $namaFile = uniqid('produk_') . '.' . $ext;

    move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        $folder . $namaFile
    );

    $gambar = $namaFile;
}

// =============================
// SIMPAN KE DATABASE
// =============================

// Jika kategori NULL
if ($kategori_id === null) {
    mysqli_query($conn, "
		INSERT INTO produk 
		(nama_produk, harga, hpp, stok, kategori_id, gambar, status)
		VALUES 
		('$nama', '$harga', '$hpp', '$stok', NULL, '$gambar', 'aktif')
	");
} else {
    mysqli_query($conn, "
		INSERT INTO produk 
		(nama_produk, harga, hpp, stok, kategori_id, gambar, status)
		VALUES 
		('$nama', '$harga', '$hpp', '$stok', $kategori_id, '$gambar', 'aktif')
	");
}

// Kembali ke data produk
header("Location: produk.php");
exit;