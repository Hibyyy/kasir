<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id'];

$q = mysqli_query($conn, "
    SELECT k.jumlah, p.nama_produk, p.harga
    FROM keranjang k
    JOIN produk p ON k.produk_id = p.id
    WHERE k.user_id = '$id_user'
");
?>

<h2>Keranjang Anda</h2>
<a href="dashboard.php" style="
    display:inline-block;
    padding:8px 16px;
    background:#6a8dff;
    color:white;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
">Kembali ke Dashboard</a>


<form action="keranjang_checkout.php" method="POST">

    <table border="1">
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Total</th>
        </tr>

        <?php
        $total_semua = 0;
        while ($k = mysqli_fetch_assoc($q)) {
            $total = $k['jumlah'] * $k['harga'];
            $total_semua += $total;
            ?>
            <tr>
                <td><?= $k['nama_produk'] ?></td>
                <td><?= $k['jumlah'] ?></td>
                <td>Rp<?= number_format($k['harga']) ?></td>
                <td>Rp<?= number_format($total) ?></td>
            </tr>

        <?php } ?>
    </table>

    <h3>Total Belanja: Rp<?= number_format($total_semua) ?></h3>

    <button type="submit">Checkout</button>
</form>