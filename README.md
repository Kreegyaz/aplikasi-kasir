# Aplikasi Kasir

Aplikasi kasir, stok, dan keuangan untuk toko pakan ternak. Dibuat dengan Laravel 13, Blade, Alpine.js, dan Tailwind CSS dengan gaya shadcn/ui.

## Fitur

- **Kasir:** cari produk, jual eceran (misalnya 0,5 kg), diskon, hitung kembalian, cetak nota 80 mm.
- **Stok:** berkurang saat penjualan, bertambah saat pembelian, dengan peringatan stok menipis.
- **Keuangan:** pengeluaran, laba bersih harian, belanja stok, dan produk terlaris per periode.
- **Data toko:** kategori, pemasok, pelanggan, pengguna, dan identitas toko.
- **Riwayat perubahan:** siapa menambah, mengubah, menghapus, atau membatalkan data, lengkap dengan nilai lamanya.
- **Hak akses:** admin membuka semua menu, kasir hanya halaman kasir dan riwayat transaksi.

## Instalasi

Butuh PHP 8.3+, Composer, Node.js 20+, dan MySQL atau MariaDB.

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Buat database `kasir`, sesuaikan `DB_*` di `.env`, lalu:

```bash
php artisan migrate
php artisan buat:admin
php artisan serve
```

Aktifkan OPcache di `php.ini` (`zend_extension=opcache` dan `opcache.enable=1`); tanpa itu halaman terbuka 3-10 kali lebih lambat.

Buka http://localhost:8000. Akun kasir dibuat dari menu Pengguna.

Untuk mencoba dengan data contoh, jalankan `php artisan db:seed` di database kosong. Akunnya `admin@example.com` dan `kasir@example.com`, password `password`. Jangan pakai di database toko.

## Pengembangan

```bash
npm run dev            # muat ulang tampilan otomatis
php artisan test       # tes memakai SQLite di memori
vendor/bin/pint        # rapikan format kode
```

## Cara laba dihitung

Laba bersih = penjualan − modal barang terjual − pengeluaran. Modal memakai harga beli saat barang terjual. Harga beli produk mengikuti pembelian terakhir, bukan rata-rata. Belanja stok ditampilkan terpisah karena barangnya belum tentu terjual.
