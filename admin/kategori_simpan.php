<?php
include "../config/koneksi.php";
$nama = mysqli_real_escape_string($conn, $_POST['nama']);
mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
header("Location: kategori.php");
