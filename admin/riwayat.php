<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$q = mysqli_query($conn, "
    SELECT 
        t.id, 
        t.id_user, 
        t.total, 
        t.tanggal,
        u.username
    FROM transaksi t
    JOIN users u ON u.id = t.id_user
    ORDER BY t.tanggal DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi (Admin)</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .produk-item {
            font-size: 13px;
            color: #555;
            margin-left: 8px;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>CoffeMe</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="produk.php">Kelola Produk</a>
    <a href="kategori.php">Kelola Kategori</a>
    <a class="active" href="riwayat.php">Riwayat</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="main">

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Riwayat Transaksi</h1>
    </div>

    <div class="card">
        <div class="table-wrapper">

            <table>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Produk Dibeli</th>
                    <th>Harga Satuan</th> <!-- KOLUM BARU -->
                    <th>Total</th>
                    <th>Tanggal</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($q)): ?>

                <?php
                // Ambil produk dari detail_transaksi
                $idTrans = $row['id'];

                $produkQ = mysqli_query($conn, "
    SELECT 
        p.nama_produk AS nama_produk,
        dt.jumlah AS qty,
        dt.harga AS harga_satuan
    FROM transaksi_detail dt
    JOIN produk p ON p.id = dt.id_produk
    WHERE dt.id_transaksi = $idTrans
");

                ?>

                <tr>
                    <td><?= $row['id'] ?></td>

                    <td><?= htmlspecialchars($row['username']) ?></td>

                    <!-- Produk Dibeli -->
                    <td>
                        <?php while ($p = mysqli_fetch_assoc($produkQ)): ?>
                            <div class="produk-item">
                                • <?= $p['nama_produk'] ?> (x<?= $p['qty'] ?>)
                            </div>
                        <?php endwhile; ?>
                    </td>

                    <!-- Harga Satuan (dipisah kolom sendiri) -->
                    <td>
                        <?php
                        mysqli_data_seek($produkQ, 0); // reset pointer supaya bisa dibaca ulang
                        while ($p = mysqli_fetch_assoc($produkQ)): ?>
                            <div class="produk-item">
                                Rp<?= number_format($p['harga_satuan'], 0, ',', '.') ?>
                            </div>
                        <?php endwhile; ?>
                    </td>

                    <td>Rp<?= number_format($row['total'], 0, ',', '.') ?></td>
                    <td><?= $row['tanggal'] ?></td>

                </tr>

                <?php endwhile; ?>

            </table>

        </div>
    </div>

</div>

</body>
</html>
