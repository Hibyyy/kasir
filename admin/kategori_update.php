<?php
include "../config/koneksi.php";
$id = $_POST['id'];
$nama = $_POST['nama'];
mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama' WHERE id=$id");
header("Location: kategori.php");
