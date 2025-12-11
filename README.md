PROJECT: Aplikasi Kasir Generik
Stack: PHP (native) + MySQL, XAMPP

1. Tujuan
   - Aplikasi kasir sederhana untuk toko generik (toko roti/kafe/toko buku dll).
   - Fitur: register, login, role admin/user, CRUD produk, transaksi, riwayat, logout.

2. Struktur file (ringkas)
   - config/koneksi.php : koneksi DB
   - auth/ : register, login, logout
   - admin/ : dashboard, produk, tambah/edit/hapus
   - user/ : transaksi, riwayat
   - proses/ : script POST/GET untuk operasi CRUD dan transaksi

3. Alur logika singkat
   - User register -> login -> jika admin -> ke admin/dashboard -> kelola produk (CRUD)
   - Jika user -> ke user/transaksi -> pilih produk + jumlah -> proses_transaksi menyimpan transaksi + detail -> update stok.

4. Validasi & debugging
   - Validasi input: required, angka untuk harga/qty/stok.
   - Proteksi dasar: mysqli_real_escape_string dan (int) casting.
   - Debug: lihat log Apache/PHP di XAMPP (see troubleshooting).

5. Cara uji (test cases)
   - Register user baru -> login -> tambah barang (admin) -> buat transaksi (user) -> cek stok berkurang -> cek riwayat menampilkan detail

6. Bukti (bisa disertakan)
   - Screenshot halaman login, dashboard admin, daftar produk, form transaksi, pesan sukses transaksi, hasil query di phpMyAdmin (tabel transaksi & detail).
