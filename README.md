==================================================
☕ APLIKASI POINT OF SALE (POS) COFFEE SHOP
==================================================

Aplikasi Kasir POS Sederhana
Stack: PHP (Native) | MySQL
Environment: XAMPP (Apache & MySQL)

---

🌟 FITUR UTAMA

* **Autentikasi:** Register & Login.
* **Akses:** Role Management (Admin & User/Kasir).
* **Manajemen Menu:** CRUD (Create, Read, Update, Delete) Produk, Harga, dan Stok.
* **Transaksi:** Proses Penjualan di Halaman POS Kasir.
* **Riwayat:** Pencatatan dan Penelusuran Transaksi.
* **Output:** Tampilan Cetak Struk Pembayaran.

---

📂 STRUKTUR FILE PROYEK

coffee_shop_pos/
├── config/
│   └── koneksi.php       -> Konfigurasi koneksi database MySQL.
├── auth/
│   ├── register.php      -> Halaman Pendaftaran.
│   ├── login.php         -> Halaman Masuk.
│   └── logout.php        -> Proses Logout.
├── admin/
│   ├── dashboard.php     -> Dashboard Admin.
│   ├── produk.php        -> Kelola Produk (Menu, Stok, Harga).
│   └── kategori.php      -> Kelola Kategori Menu.
├── user/
│   ├── dashboard.php     -> Halaman POS (Kasir) - Transaksi.
│   ├── riwayat.php       -> Daftar Riwayat Transaksi.
│   └── struk.php         -> Tampilan Struk Pembayaran.
├── proses/
│   ├── produk_proses.php -> Backend: CRUD Produk.
│   └── transaksi_proses.php-> Backend: Proses Transaksi dan Update Stok.
└── index.php             -> Halaman Utama/Redirect.

---

🧠 ALUR LOGIKA SISTEM (WORKFLOW)

1.  **Akses Role Admin:**
    * Login sebagai Admin.
    * Mengelola produk di `admin/produk.php` (tambah/edit/hapus, atur stok dan harga).

2.  **Akses Role User (Kasir) & Transaksi:**
    * Login sebagai User/Kasir.
    * Mengakses Halaman POS di `user/dashboard.php`.
    * Memilih menu dan menentukan Quantity.
    * Melakukan konfirmasi transaksi.

3.  **Proses Backend Otomatis:**
    * Data ringkasan dicatat ke tabel `transaksi`.
    * Detail item dicatat ke tabel `transaksi_detail`.
    * Stok produk di database **berkurang secara otomatis**.


---

🔒 VALIDASI & KEAMANAN DASAR

* **Validasi Input:** Field wajib diisi, Harga/Stok/Quantity harus berupa angka.
* **Cek Stok:** Quantity pesanan tidak boleh melebihi stok yang tersedia.
* **Keamanan Dasar:** Penggunaan `mysqli_real_escape_string` dan *Casting* untuk integritas data.
* **Proteksi Halaman:** Penerapan Session untuk memproteksi direktori `admin/` dan `user/` berdasarkan role.

---

✅ CARA UJI (TEST CASES)

| No. | Skenario Uji | Verifikasi Hasil |
| :-- | :--- | :--- |
| 1. | Register dan Login Admin. | Berhasil mengakses Dashboard Admin. |
| 2. | Tambah Produk (sebagai Admin). | Produk muncul di menu Kasir, Stok terdata. |
| 3. | Login Kasir & Transaksi. | Stok produk berkurang, Total transaksi benar. |
| 4. | Cek Riwayat Transaksi. | Data transaksi tersimpan lengkap dan detail. |

==================================================
