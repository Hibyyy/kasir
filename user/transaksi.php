<?php
include "../config/koneksi.php";
session_start();

/* CEK LOGIN */
if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* VALIDASI DATA */
if (!isset($_POST['qty']) || !is_array($_POST['qty'])) {
    die("Tidak ada produk yang dipilih.");
}

$produkDipilih = [];
$total = 0;

foreach ($_POST['qty'] as $id_produk => $jumlah) {

    $id_produk = (int)$id_produk;
    $jumlah    = (int)$jumlah;
    if ($jumlah <= 0) continue;

    $q = mysqli_query($conn, "
        SELECT * FROM produk 
        WHERE id = $id_produk 
        AND status = 'aktif'
    ");

    $p = mysqli_fetch_assoc($q);
    if (!$p) continue;

    if ($jumlah > $p['stok']) {
        die("Stok {$p['nama_produk']} tidak mencukupi.");
    }

    $subtotal = $p['harga'] * $jumlah;
    $total += $subtotal;

    $produkDipilih[] = [
        'id'       => $p['id'],
        'nama'     => $p['nama_produk'],
        'harga'    => $p['harga'],
        'qty'      => $jumlah,
        'subtotal' => $subtotal
    ];
}

if (count($produkDipilih) === 0) {
    die("Tidak ada produk valid yang dipilih.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Transaksi</title>

    <style>
        :root {
            --primary: #9BB4C0;
            --surface: #E1D0B3;
            --accent: #A18D6D;
            --danger: #703B3B;
            --bg: #f4f6f7;
            --text-dark: #3a3a3a;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(180deg, #f4f6f7, #eef1f2);
            margin: 0;
            color: var(--text-dark);
        }

        .navbar {
            background: linear-gradient(90deg, var(--primary), #b9ccd5);
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            color: #fff;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }

        .container {
            width: 92%;
            max-width: 900px;
            margin: auto;
            padding: 30px 0;
        }

        h2 {
            margin-bottom: 18px;
        }

        .card {
            background: #fff;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
        }

        th {
            background: var(--surface);
            color: #5a4b32;
        }

        .total {
            font-size: 20px;
            font-weight: 700;
            color: var(--accent);
        }

        label {
            font-weight: 600;
        }

        input[type=number] {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 15px;
        }

        .btn {
            margin-top: 18px;
            padding: 14px;
            width: 100%;
            background: linear-gradient(90deg, var(--accent), #b39b7b);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn:hover {
            background: linear-gradient(90deg, #8c7758, var(--accent));
        }
    </style>
</head>

<body>

<div class="navbar">
    <strong>CoffeMe</strong>
    <a href="dashboard.php">← Kembali</a>
</div>

<div class="container">

    <h2>Konfirmasi Pesanan</h2>

    <div class="card">
        <table>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>

            <?php foreach ($produkDipilih as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['nama']) ?></td>
                <td>Rp<?= number_format($p['harga']) ?></td>
                <td><?= $p['qty'] ?></td>
                <td>Rp<?= number_format($p['subtotal']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="card">
        <p class="total">Total Bayar: Rp<?= number_format($total) ?></p>

        <form action="../proses/proses_transaksi.php" method="POST">
            <?php foreach ($produkDipilih as $p): ?>
                <input type="hidden" name="produk[<?= $p['id'] ?>]" value="<?= $p['qty'] ?>">
            <?php endforeach; ?>

            <input type="hidden" name="total" value="<?= $total ?>">

            <label>Uang Bayar</label>
            <input type="number" name="bayar" min="<?= $total ?>" required>

            <button type="submit" class="btn">
                Proses Pembayaran
            </button>
        </form>
    </div>

</div>

</body>
</html>
