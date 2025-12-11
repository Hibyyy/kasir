<?php
include "../config/koneksi.php";

$aksi = $_POST['aksi'] ?? null;

if ($aksi === "tambah") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    if ($nama==='' || $harga<=0) {
        die("Data tidak valid");
    }
    $sql = "INSERT INTO produk (nama_produk,harga,stok) VALUES ('$nama',$harga,$stok)";
    mysqli_query($conn, $sql) or die(mysqli_error($conn));
    header("Location: ../admin/produk.php");
    exit;
}

if ($aksi === "edit") {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    if ($id<=0) die("ID tidak valid");
    $sql = "UPDATE produk SET nama_produk='$nama', harga=$harga, stok=$stok WHERE id=$id";
    mysqli_query($conn, $sql) or die(mysqli_error($conn));
    header("Location: ../admin/produk.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($id<=0) die("ID tidak valid");
    mysqli_query($conn, "DELETE FROM produk WHERE id=$id") or die(mysqli_error($conn));
    header("Location: ../admin/produk.php");
    exit;
}
?>
