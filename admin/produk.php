<?php
include "../config/koneksi.php";

$data = mysqli_query($conn, "
SELECT 
    produk.*, 
    kategori.nama_kategori
FROM produk
LEFT JOIN kategori ON produk.kategori_id = kategori.id
WHERE produk.status = 'aktif'
ORDER BY produk.id DESC
");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Produk</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="sidebar">
        <h2>CoffeMe</h2>
        <a href="dashboard.php">Dashboard</a>
        <a class="active" href="produk.php">Kelola Produk</a>
        <a href="kategori.php">Kelola Kategori</a>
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
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>HPP</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>

                </tr>

                <?php while ($p = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['gambar'])): ?>
                                <img src="../uploads/produk/<?= $p['gambar'] ?>" width="60" style="border-radius:8px;">
                            <?php else: ?>
                                <span style="color:#999;">Tidak ada</span>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($p['nama_produk']) ?></td>

                        <td>
                            <?= $p['nama_kategori'] ?? '<span style="color:#999;">Tidak ada</span>' ?>
                        </td>

                        <td>Rp <?= number_format($p['hpp'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                        <td><?= $p['stok'] ?></td>
                        <td>
                            <a href="edit_produk.php?id=<?= $p['id'] ?>">Edit</a> |
                            <a href="hapus_produk.php?id=<?= $p['id'] ?>"
                                onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                Hapus
                            </a>
                        </td>

                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

</body>

</html>