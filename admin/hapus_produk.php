<?php
include "../config/koneksi.php";

$id = (int) $_GET['id'];

mysqli_query($conn, "
    UPDATE produk 
    SET status = 'nonaktif' 
    WHERE id = $id
");

header("Location: produk.php");
exit;
