<?php
session_start();
include "../config/koneksi.php";

// Cek login dan role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil semua transaksi
$q = mysqli_query($conn, "
    SELECT t.id, t.id_user, t.total, t.status, t.tanggal,
           u.username, u.nama
    FROM transaksi t
    JOIN users u ON u.id = t.id_user
    ORDER BY t.tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi User</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: left;
        }
        th { background: #efefef; }
        .btn {
            padding: 5px 10px;
            background: #4285f4;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-red {
            padding: 5px 10px;
            background: #e53935;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-green {
            padding: 5px 10px;
            background: #43a047;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h2>Daftar Transaksi User</h2>

<a href="dashboard.php" style="
    display:inline-block;
    padding:8px 16px;
    background:#6a8dff;
    color:white;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
">Kembali ke Dashboard</a>


<table>
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Total</th>
        <th>Status</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($q)): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['nama']) ?> (<?= htmlspecialchars($row['username']) ?>)</td>
        <td>Rp<?= number_format($row['total']) ?></td>
        <td><?= $row['status'] ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td>

            <a class="btn" href="transaksi_detail.php?id=<?= $row['id'] ?>">Detail</a>

            <?php if ($row['status'] == 'pending'): ?>

                <a class="btn-green"
                   href="update_transaksi.php?id=<?= $row['id'] ?>&aksi=terima"
                   onclick="return confirm('Terima transaksi ini?')">
                    Terima
                </a>

                <a class="btn-red"
                   href="update_transaksi.php?id=<?= $row['id'] ?>&aksi=tolak"
                   onclick="return confirm('Tolak transaksi ini?')">
                    Tolak
                </a>

            <?php endif; ?>

        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
