<?php
include '../config/koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "UPDATE transaksi SET status='diterima' WHERE id='$id'");
header("Location: riwayat.php");
