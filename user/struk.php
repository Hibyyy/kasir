<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Struk tidak ditemukan");
}

$id_transaksi = (int) $_GET['id'];

// ===============================
// AMBIL DATA TRANSAKSI
// ===============================
$trx = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT t.*, u.username
        FROM transaksi t
        JOIN users u ON u.id = t.id_user
        WHERE t.id = $id_transaksi
    ")
);

if (!$trx) {
    die("Data transaksi tidak valid");
}

// ===============================
// AMBIL DETAIL PRODUK
// ===============================
$detail = mysqli_query($conn, "
    SELECT p.nama_produk, d.jumlah, d.harga
    FROM transaksi_detail d
    JOIN produk p ON p.id = d.id_produk
    WHERE d.id_transaksi = $id_transaksi
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            padding: 30px;
        }

        .struk {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .kode {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 20px;
            color: #0061ff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        td, th {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .total {
            font-weight: bold;
            text-align: right;
        }

        .summary td {
            border: none;
            padding-top: 6px;
        }

        .btn {
            display: block;
            margin-top: 15px;
            text-align: center;
            padding: 10px;
            background: #0061ff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn-print {
            background: #28a745;
        }

        /* ===============================
           MODE CETAK STRUK
           =============================== */
        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .struk {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }

            .btn,
            .btn-print {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="struk">
    <h2>STRUK PEMBAYARAN</h2>

    <!-- <div class="kode">
        KODE STRUK: TRX-<?= $trx['id'] ?>
    </div> -->

    <p>
        <strong>ID Transaksi:</strong> <?= $trx['id'] ?><br>
        <strong>Tanggal:</strong> <?= $trx['tanggal'] ?>
    </p>

    <table>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        <?php while ($d = mysqli_fetch_assoc($detail)): ?>
            <tr>
                <td><?= htmlspecialchars($d['nama_produk']) ?></td>
                <td><?= $d['jumlah'] ?></td>
                <td>Rp<?= number_format($d['harga'] * $d['jumlah']) ?></td>
            </tr>
        <?php endwhile; ?>

        <tr>
            <td colspan="2" class="total">TOTAL</td>
            <td class="total">Rp<?= number_format($trx['total']) ?></td>
        </tr>
    </table>

    <!-- RINGKASAN PEMBAYARAN -->
    <table class="summary">
        <tr>
            <td>Bayar</td>
            <td class="total">Rp<?= number_format($trx['bayar']) ?></td>
        </tr>
        <tr>
            <td>Kembalian</td>
            <td class="total">Rp<?= number_format($trx['kembalian']) ?></td>
        </tr>
    </table>

    <a class="btn btn-print" href="#" onclick="window.print()">Cetak Struk</a>
    <a class="btn" href="dashboard.php">Kembali ke Menu</a>
</div>

</body>
</html>
