<?php
include "../config/koneksi.php";
$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    echo "ID tidak valid";
    exit;
}

$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id=$id"));
if (!$p) {
    echo "Produk tidak ditemukan";
    exit;
}
?>
<!DOCTYPE html>
<html>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<div class="sidebar">
    <h2>KasirApp</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="produk.php">Kelola Produk</a>
    <a href="kategori.php">Kelola Kategori</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<body>
    <div class="main">

        <h1>Edit Produk</h1>

        <div class="card" style="max-width:500px;">
            <form action="../proses/proses_produk.php" method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">

                <div class="form-group">
                    <input type="text" name="nama_produk" value="<?= htmlspecialchars($p['nama_produk']) ?>" required>
                </div>

                <div class="form-group">
                    <input type="number" name="harga" value="<?= $p['harga'] ?>" required>
                </div>

                <div class="form-group">
                    <input type="number" name="stok" value="<?= $p['stok'] ?>" required>
                </div>

                <button type="submit">Update</button>
            </form>
        </div>

    </div>
</body>

</html>