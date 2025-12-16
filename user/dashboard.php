<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}


// AMBIL PARAMETER FILTER
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

$kategori_filter_id = isset($_GET['kategori']) && is_numeric($_GET['kategori'])
    ? (int) $_GET['kategori']
    : null;


// AMBIL LIST KATEGORI
$kategori_list = mysqli_query($conn, "
    SELECT * FROM kategori 
    ORDER BY nama_kategori ASC
");

// QUERY PRODUK (DINAMIS & TERPISAH)
// *** CATATAN: Field 'stok' sudah ada di sini, jadi tidak perlu diubah ***
$sql = "SELECT * FROM produk WHERE status = 'aktif'";

if ($keyword !== '') {
    $safe_keyword = mysqli_real_escape_string($conn, $keyword);
    $sql .= " AND nama_produk LIKE '%$safe_keyword%'";
}

if ($kategori_filter_id !== null) {
    $sql .= " AND kategori_id = $kategori_filter_id";
}

$sql .= " ORDER BY id DESC";

$produk = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>CoffeMe</title>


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

    /* NAVBAR */
    .navbar {
        background: linear-gradient(90deg, var(--primary), #b9ccd5);
        padding: 16px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    .navbar a {
        color: #fff;
        text-decoration: none;
        font-weight: 600;
    }

    /* SEARCH */
    .search-box {
        margin: 24px auto;
        width: 95%;
        max-width: 1400px;
    }

    .search-box input {
        width: 100%;
        padding: 14px;
        font-size: 15px;
        border-radius: 10px;
        border: none;
        outline: none;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    /* KATEGORI */
    .kategori-list {
        display: flex;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }

    .kategori-list a {
        padding: 8px 16px;
        background: var(--surface);
        border-radius: 20px;
        text-decoration: none;
        color: #5a4b32;
        font-size: 14px;
        transition: .2s;
    }

    .kategori-list a:hover {
        background: var(--accent);
        color: #fff;
    }

    .kategori-list a.active {
        background: var(--accent);
        color: #fff;
        font-weight: 600;
    }

    /* LAYOUT */
    .container {
        display: grid;
        grid-template-columns: 3fr 1.2fr;
        gap: 22px;
        width: 95%;
        max-width: 1400px;
        margin: auto;
        padding-bottom: 40px;
    }

    /* PRODUK */
    .produk-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 18px;
    }

    .produk-card {
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        transition: transform .2s;
    }

    .produk-card:hover {
        transform: translateY(-4px);
    }

    .produk-card img {
        width: 100%;
        height: 160px;
        object-fit: cover;
    }

    .produk-body {
        padding: 14px;
    }

    .produk-body p {
        margin: 6px 0;
        color: var(--accent);
        font-weight: 600;
    }

    /* STOK BARU */
    .produk-stok {
        font-size: 13px;
        color: #777;
        margin: 0 0 10px 0; /* Margin bawah untuk memisahkan dari kontrol QTY */
    }
    
    .stok-habis {
        color: var(--danger);
        font-weight: 600;
    }
    /* END STOK BARU */


    /* QTY */
    .qty-control {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-top: 10px;
    }

    .qty-control button {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        background: var(--primary);
        color: #fff;
        font-size: 18px;
        cursor: pointer;
    }

    /* CART */
    .cart {
        background: #fff;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        position: sticky;
        top: 20px;
    }

    .cart h3 {
        margin-top: 0;
        color: var(--accent);
    }

    .cart-total {
        margin-top: 12px;
        font-weight: 700;
    }

    /* BUTTON */
    .btn-submit {
        width: 100%;
        margin-top: 18px;
        padding: 14px;
        background: linear-gradient(90deg, var(--accent), #b39b7b);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: linear-gradient(90deg, #8c7758, var(--accent));
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .container {
            grid-template-columns: 1fr;
        }
    }
</style>

</head>

<body>

    <div class="navbar">
        <strong>CoffeMe</strong>
        <a href="../auth/logout.php">Logout</a>
    </div>

    <div class="search-box">
        <form method="GET">
            <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($keyword) ?>">
        </form>

        <div class="kategori-list">
            <a href="dashboard.php" class="<?= $kategori_filter_id === null ? 'active' : '' ?>">
                Semua
            </a>

            <?php while ($k = mysqli_fetch_assoc($kategori_list)): ?>
                <a href="dashboard.php?kategori=<?= $k['id'] ?>"
                    class="<?= $kategori_filter_id === (int) $k['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

    <form action="transaksi.php" method="POST">

        <div class="container">

            <div class="produk-list">
                <?php while ($p = mysqli_fetch_assoc($produk)): ?>
                    <?php
                    $gambar = !empty($p['gambar'])
                        ? "../uploads/produk/" . $p['gambar']
                        : "../assets/img/no-image.png";
                    
                    // Cek Stok
                    $stok_tersedia = (int) $p['stok'];
                    $stok_teks = $stok_tersedia > 0 ? "Stok: " . $stok_tersedia : "Stok Habis";
                    $stok_class = $stok_tersedia > 0 ? "" : "stok-habis";
                    $is_available = $stok_tersedia > 0;
                    ?>
                    <div class="produk-card">
                        <img src="<?= $gambar ?>">
                        <div class="produk-body">
                            <strong><?= htmlspecialchars($p['nama_produk']) ?></strong>
                            <p>Rp<?= number_format($p['harga']) ?></p>

                            <p class="produk-stok <?= $stok_class ?>">
                                <?= $stok_teks ?>
                            </p>
                            <div class="qty-control">
                                <button type="button" onclick="updateQty(<?= $p['id'] ?>,-1)"
                                    <?= $is_available ? '' : 'disabled' ?>>
                                    −
                                </button>
                                <span id="qty-<?= $p['id'] ?>">0</span>
                                <button type="button" onclick="updateQty(<?= $p['id'] ?>,1)"
                                    <?= $is_available ? '' : 'disabled' ?>>
                                    +
                                </button>
                            </div>

                            <input type="hidden" name="qty[<?= $p['id'] ?>]" id="input-<?= $p['id'] ?>" value="0">
                            <input type="hidden" id="price-<?= $p['id'] ?>" value="<?= $p['harga'] ?>">
                            <input type="hidden" id="name-<?= $p['id'] ?>"
                                value="<?= htmlspecialchars($p['nama_produk']) ?>">
                            <input type="hidden" id="stock-<?= $p['id'] ?>" value="<?= $p['stok'] ?>"> </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="cart">
                <h3>Cart</h3>
                <div id="cart-items"></div>
                <div class="cart-total">
                    Total: Rp<span id="cart-total">0</span>
                </div>

                <button type="submit" class="btn-submit">Pesan</button>
            </div>

        </div>
    </form>

    <script>
        let cart = {};

        function updateQty(id, change) {
            // Inisialisasi item jika belum ada
            if (!cart[id]) {
                cart[id] = {
                    qty: 0,
                    price: parseInt(document.getElementById('price-' + id).value),
                    name: document.getElementById('name-' + id).value,
                    stock: parseInt(document.getElementById('stock-' + id).value) // BARU: Ambil nilai stok
                };
            }

            let newQty = cart[id].qty + change;

            // Logika kontrol stok
            if (change > 0 && newQty > cart[id].stock) {
                alert(`Stok ${cart[id].name} hanya tersedia ${cart[id].stock}.`);
                return; // Batalkan penambahan jika melebihi stok
            }
            
            // Logika update kuantitas
            if (newQty <= 0) {
                delete cart[id]; // Hapus jika kuantitas <= 0
                // Perbarui tampilan kuantitas di card
                document.getElementById('qty-' + id).innerText = 0;
                document.getElementById('input-' + id).value = 0;
            } else {
                cart[id].qty = newQty; // Set kuantitas baru
                // Perbarui tampilan kuantitas di card
                document.getElementById('qty-' + id).innerText = cart[id].qty;
                document.getElementById('input-' + id).value = cart[id].qty;
            }

            renderCart();
        }

        function renderCart() {
            let html = '';
            let total = 0;

            for (let id in cart) {
                let item = cart[id];
                let subtotal = item.qty * item.price;
                total += subtotal;

                html += `
            <div>
                ${item.name} x${item.qty}
                <span style="float:right">Rp${subtotal.toLocaleString()}</span>
            </div>
        `;
            }

            document.getElementById('cart-items').innerHTML = html || '<p>Cart kosong</p>';
            document.getElementById('cart-total').innerText = total.toLocaleString();
        }
    </script>

</body>

</html>