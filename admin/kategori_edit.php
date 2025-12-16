<?php
include "../config/koneksi.php";

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM kategori WHERE id = $id");
$k = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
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

    <h1>Edit Kategori</h1>

    <!-- CARD FORM -->
    <div class="card" style="max-width:420px;">

        <form action="kategori_update.php" method="POST">

            <input type="hidden" name="id" value="<?= $k['id'] ?>">

            <div class="form-group">
                <label>Nama Kategori</label>
                <input
                    type="text"
                    name="nama"
                    value="<?= htmlspecialchars($k['nama_kategori']) ?>"
                    required>
            </div>

            <div style="display:flex; gap:10px; margin-top:20px;">
                <button type="submit">Update</button>
                <a href="kategori.php">
                    <button type="button" class="btn-secondary">Batal</button>
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
