<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="main">

    <h1>Tambah Produk</h1>

    <div class="card" style="max-width:500px;">
        <form action="../proses/proses_produk.php" method="POST">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-group">
                <input type="text" name="nama_produk" placeholder="Nama Produk" required>
            </div>

            <div class="form-group">
                <input type="number" name="harga" placeholder="Harga" required>
            </div>

            <div class="form-group">
                <input type="number" name="stok" placeholder="Stok" required>
            </div>

            <button type="submit">Simpan</button>
        </form>
    </div>

</div>
</body>
</html>
