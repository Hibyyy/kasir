<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { die("ID transaksi tidak valid"); }

$master = mysqli_fetch_assoc(mysqli_query($conn, "SELECT t.*, u.username FROM transaksi t JOIN users u ON u.id=t.id_user WHERE t.id=$id"));
if (!$master) die("Transaksi tidak ditemukan");

$details = mysqli_query($conn, "
    SELECT d.*, p.nama_produk, p.harga
    FROM detail_transaksi d
    JOIN produk p ON p.id = d.id_produk
    WHERE d.id_transaksi = $id
");
?>
<!DOCTYPE html>
<html>
<head><title>Detail Transaksi #<?= $master['id'] ?></title></head>
<body>
<h2>Detail Transaksi #<?= $master['id'] ?></h2>
<p>User: <?= htmlspecialchars($master['username']) ?></p>
<p>Tanggal: <?= $master['tanggal'] ?></p>
<p>Status: <?= $master['status'] ?></p>
<p>Total: Rp<?= number_format($master['total']) ?></p>

<table border="1" cellpadding="6">
<tr><th>Produk</th><th>Qty</th><th>Subtotal</th></tr>
<?php while ($d = mysqli_fetch_assoc($details)): ?>
<tr>
  <td><?= htmlspecialchars($d['nama_produk']) ?></td>
  <td><?= $d['qty'] ?></td>
  <td>Rp<?= number_format($d['subtotal']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<p>
<?php if ($master['status'] === 'pending'): ?>
  <a href="update_transaksi.php?id=<?= $master['id'] ?>&aksi=terima">Terima</a> |
  <a href="update_transaksi.php?id=<?= $master['id'] ?>&aksi=tolak">Tolak</a>
<?php endif; ?>
 | <a href="riwayat.php">Kembali</a>
</p>
</body>
</html>
