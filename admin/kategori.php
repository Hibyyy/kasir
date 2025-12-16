<?php
include "../config/koneksi.php";
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>CoffeMe</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="produk.php">Kelola Produk</a>
    <a href="kategori.php">Kelola Kategori</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="main">

    <!-- HEADER -->
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Data Kategori</h1>
        <a href="kategori_tambah.php">
            <button>+ Tambah Kategori</button>
        </a>
    </div>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table>
            <tr>
                <th style="width:80px;">No</th>
                <th>Nama Kategori</th>
                <th style="width:160px;">Aksi</th>
            </tr>

            <?php $no = 1; while($k = mysqli_fetch_assoc($kategori)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
                <td>
                    <a href="kategori_edit.php?id=<?= $k['id'] ?>">Edit</a> |
                    <a href="kategori_hapus.php?id=<?= $k['id'] ?>"
                       onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if (mysqli_num_rows($kategori) == 0): ?>
            <tr>
                <td colspan="3" style="text-align:center; color:#888; padding:20px;">
                    Belum ada kategori
                </td>
            </tr>
            <?php endif; ?>
        </table>
    </div>

</div>

</body>
</html>
