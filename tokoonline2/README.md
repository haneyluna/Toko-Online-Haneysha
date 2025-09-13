# Toko Kue Online

Ini adalah proyek aplikasi web toko kue online sederhana yang dibangun menggunakan PHP dan MySQL.

## Fitur

### Untuk Pengguna

- **Beranda**: Menampilkan semua produk yang tersedia.
- **Keranjang Belanja**: Pengguna dapat menambahkan produk ke keranjang, mengubah jumlah, atau menghapusnya.
- **Login & Registrasi**: Pengguna harus mendaftar dan login untuk dapat melakukan checkout.
- **Checkout**: Proses pemesanan dengan mengisi alamat dan memilih metode pembayaran.
- **Profil Pengguna**: Pengguna dapat melihat riwayat pesanan mereka.

### Untuk Admin

- **Dashboard**: Menampilkan ringkasan statistik (total pengguna, produk, pesanan, dan pendapatan).
- **Manajemen Produk**: Admin dapat menambah, mengubah, dan menghapus produk.
- **Manajemen Pesanan**: Admin dapat melihat semua pesanan yang masuk dan memperbarui statusnya.
- **Manajemen Pengguna**: Admin dapat mengaktifkan atau menonaktifkan akun pengguna.

## Cara Penggunaan

1.  **Setup Database**:
    -   Buat database baru di MySQL dengan nama `tokoonline2`.
    -   Impor file `database.sql` ke dalam database tersebut. Ini akan membuat semua tabel yang diperlukan dan mengisi beberapa data contoh.

2.  **Konfigurasi Koneksi**:
    -   Buka file `config.php`.
    -   Sesuaikan nilai `DB_SERVER`, `DB_USERNAME`, `DB_PASSWORD`, dan `DB_NAME` agar sesuai dengan pengaturan server database Anda.

3.  **Jalankan Aplikasi**:
    -   Letakkan semua file proyek di dalam direktori web server Anda (misalnya, `htdocs` untuk XAMPP).
    -   Buka browser dan akses URL proyek (misalnya, `http://localhost/tokoonline2`).

4.  **Akun Admin**:
    -   Gunakan kredensial berikut untuk login sebagai admin:
        -   **Email**: `admin@toko.com`
        -   **Password**: `password` (atau sesuai dengan yang ada di `database.sql` jika Anda mengubahnya).
