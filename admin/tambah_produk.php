<?php
include "../config/koneksi.php";

// Ambil semua kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Tambah Produk</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="sidebar">
        <h2>KasirApp</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="produk.php">Kelola Produk</a>
        <a href="kategori.php">Kelola Kategori</a>
        <a href="riwayat.php">Riwayat</a>
        <a href="../auth/logout.php">Logout</a>
    </div>

    <div class="main">

        <h1>Tambah Produk</h1>

        <div class="card" style="max-width:500px;">

            <form action="proses_tambah_produk.php" method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <input type="text" name="nama_produk" placeholder="Nama Produk" required>
                </div>

                <div class="form-group">
                    <input type="number" name="harga" placeholder="Harga Jual" required>
                </div>

                <div class="form-group">
                    <input type="number" name="hpp" placeholder="Harga Pokok Penjualan (HPP)" required>
                </div>
                <div class="form-group">
                    <input type="number" name="stok" placeholder="Stok" required>
                </div>

                <div class="form-group">
                    <label>Kategori Produk</label>
                    <select name="kategori_id">
                        <option value="">-- Tanpa Kategori --</option>

                        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                            <option value="<?= $k['id'] ?>">
                                <?= htmlspecialchars($k['nama_kategori']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Gambar Produk</label>
                    <input type="file" name="gambar" accept="image/*" required>
                </div>

                <button type="submit">Simpan</button>
            </form>

        </div>

    </div>

</body>

</html>