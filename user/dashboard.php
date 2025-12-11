<?php
include '../config/koneksi.php';
session_start();

// Akses hanya untuk user
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data produk
$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>

<a href="riwayat.php">Lihat Riwayat</a>
<a href="keranjang.php">Lihat Keranjang</a>

<h2>Daftar Produk</h2>

<?php while ($p = mysqli_fetch_assoc($produk)) { ?>
    <div class="produk-box" style="border:1px solid #ccc; padding:10px; margin:10px;">
        
        <h3><?php echo $p['nama_produk']; ?></h3>
        <p>Harga: Rp<?php echo number_format($p['harga']); ?></p>
        <p>Stok: <?php echo $p['stok']; ?></p>

        <!-- BELI LANGSUNG -->
        <a href="transaksi.php?id=<?php echo $p['id']; ?>">Beli Langsung</a>

        <!-- FORM TAMBAH KE KERANJANG -->
        <form action="keranjang_tambah.php" method="POST" style="margin-top:10px;">
            <input type="hidden" name="produk_id" value="<?php echo $p['id']; ?>">

            Jumlah:
            <input type="number" name="jumlah" min="1" max="<?php echo $p['stok']; ?>" value="1" required>

            <button type="submit">Tambah ke Keranjang</button>
        </form>

    </div>
<?php } ?>
