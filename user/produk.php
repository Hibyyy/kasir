<?php
include "../config/koneksi.php";
session_start();

if (!isset($_SESSION['id'])) die("Harus login");

$produk = mysqli_query($conn, "SELECT * FROM produk");
?>

<h2>Daftar Produk</h2>

<?php while ($p = mysqli_fetch_assoc($produk)) { ?>
    <div style="border:1px solid #ddd; padding:10px; margin:10px;">
        <h3><?= $p['nama_produk'] ?></h3>
        <p>Harga: Rp<?= number_format($p['harga']) ?></p>
        <p>Stok: <?= $p['stok'] ?></p>

        <form action="keranjang_tambah.php" method="POST">
            <input type="hidden" name="produk_id" value="<?= $p['id']; ?>">

            <label>Jumlah:</label>
            <input type="number" name="jumlah" min="1" max="<?= $p['stok']; ?>" value="1" required>

            <button type="submit">Masukkan Keranjang</button>
        </form>
    </div>
<?php } ?>
