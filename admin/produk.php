<?php
include "../config/koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM produk");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>KasirApp</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="produk.php">Kelola Produk</a>
    <a href="transaksi.php">Transaksi</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="main">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Data Produk</h1>
        <a href="tambah_produk.php">
            <button>+ Tambah Produk</button>
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <tr>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php while ($p = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $p['nama_produk'] ?></td>
                <td>Rp <?= number_format($p['harga']) ?></td>
                <td><?= $p['stok'] ?></td>
                <td>
                    <a href="edit_produk.php?id=<?= $p['id'] ?>">Edit</a> |
                    <a href="hapus_produk.php?id=<?= $p['id'] ?>">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
