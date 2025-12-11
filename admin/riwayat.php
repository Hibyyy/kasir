<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$q = mysqli_query($conn, "
    SELECT t.id, t.id_user, t.total, t.status, t.tanggal,
           u.username
    FROM transaksi t
    JOIN users u ON u.id = t.id_user
    ORDER BY t.tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head><title>Riwayat Transaksi (Admin)</title></head>
<a href="dashboard.php" style="
    display:inline-block;
    padding:8px 16px;
    background:#6a8dff;
    color:white;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
">Kembali ke Dashboard</a>

<body>
<h2>Daftar Transaksi</h2>
<table border="1" cellpadding="6">
<tr>
  <th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
</tr>
<?php while ($row = mysqli_fetch_assoc($q)): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['username']) ?></td>
  <td>Rp<?= number_format($row['total']) ?></td>
  <td><?= $row['status'] ?></td>
  <td><?= $row['tanggal'] ?></td>
  <td>
    <a href="detail_transaksi.php?id=<?= $row['id'] ?>">Detail</a>
    <?php if ($row['status'] === 'pending'): ?>
      | <a href="update_transaksi.php?id=<?= $row['id'] ?>&aksi=terima" onclick="return confirm('Terima transaksi ini?')">Terima</a>
      | <a href="update_transaksi.php?id=<?= $row['id'] ?>&aksi=tolak" onclick="return confirm('Tolak transaksi ini?')">Tolak</a>
    <?php endif; ?>
  </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
