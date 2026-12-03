# Web App Ticketing The Nice Park Rumpin

Aplikasi Laravel untuk pembelian tiket umum dan pemesanan paket kunjungan sekolah di The Nice Park Rumpin. Pembayaran memakai Midtrans Sandbox, e-ticket terbit hanya setelah status pembayaran diverifikasi dari server.

## Fitur

- Register, login, logout (Laravel Breeze) dengan dua peran: `customer` dan `admin`.
- Katalog dan halaman detail tiket serta paket sekolah (bisa dilihat tanpa login).
- Pemesanan tiket umum dengan total dihitung di server.
- Pengajuan paket sekolah: ditinjau admin (setujui atau tolak dengan alasan) sebelum pelanggan boleh membayar.
- Pembayaran Midtrans Sandbox (Snap), verifikasi status lewat API server Midtrans, webhook, dan cek manual.
- E-ticket, riwayat pesanan, dan detail pesanan milik pelanggan sendiri.
- Admin: CRUD tiket dan paket, pengajuan sekolah, pantau pesanan dan pembayaran, dashboard ringkasan.
- Pesanan lewat batas bayar otomatis kedaluwarsa (`orders:expire`).

## Kebutuhan

PHP 8.3 atau lebih baru, Composer, Node.js dan npm. Database memakai SQLite sehingga tidak perlu menyiapkan MySQL.

## Instalasi

```bash
git clone <url-repository>
cd <nama-folder>
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka http://localhost:8000.

## Konfigurasi Midtrans Sandbox

1. Daftar atau masuk di https://dashboard.sandbox.midtrans.com dan pilih environment **Sandbox**.
2. Buka Settings, Access Keys, lalu salin Server Key dan Client Key.
3. Isi di file `.env` (jangan di `.env.example`, jangan di-commit):

```
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```

4. Setelah membayar, Midtrans mengembalikan pelanggan ke halaman cek status aplikasi, dan server menanyakan status asli ke Midtrans sebelum e-ticket terbit. Untuk webhook di lingkungan lokal, buka tunnel (misalnya ngrok) lalu isi Payment Notification URL di dashboard Sandbox dengan `https://<alamat-tunnel>/midtrans/notification`. Tanpa webhook, alur tetap berjalan lewat tombol cek status.

Kartu uji Sandbox: nomor `4811 1111 1111 1114`, CVV `123`, tanggal kedaluwarsa bebas yang akan datang, OTP `112233`.

## Akun uji (dari seeder)

| Peran | Email | Password |
| --- | --- | --- |
| Admin | admin@nicepark.test | password |
| Pelanggan | pelanggan@nicepark.test | password |

Seeder juga membuat 2 tiket umum dan 2 paket sekolah.

## Cara memakai

**Pelanggan, tiket umum:** pilih tiket di katalog, login, isi tanggal dan jumlah, buat pesanan, klik Bayar, selesaikan di Midtrans, lalu e-ticket muncul di halaman pesanan.

**Pelanggan, paket sekolah:** pilih paket, isi data sekolah, penanggung jawab, telepon, tanggal, dan jumlah peserta, lalu kirim. Status awal Menunggu. Setelah admin menyetujui, tombol Bayar tersedia (batas bayar 3 hari). Jika ditolak, alasan tampil di detail pesanan.

**Admin:** login lalu buka `/admin`. Menu produk untuk CRUD tiket dan paket, menu pengajuan sekolah untuk setujui atau tolak, menu pesanan untuk memantau pembayaran.

## Menjalankan tes

```bash
php artisan test
```

Tes mencakup hak akses, perhitungan total di server, validasi, alur persetujuan sekolah, penerbitan e-ticket tanpa duplikat, kedaluwarsa pesanan, dan jumlah kueri. Panggilan nyata ke Midtrans tidak dites otomatis; buktinya diambil manual dari Sandbox (lihat laporan pengujian).

## Bukti optimasi N+1

```bash
php artisan report:query-count --limit=10
```

Perintah ini membandingkan jumlah kueri riwayat pesanan dengan lazy loading dan dengan eager loading (`with()`), hanya membaca data. Jalankan setelah ada beberapa pesanan di database.

## Pesanan kedaluwarsa

```bash
php artisan orders:expire        # manual
php artisan schedule:work        # otomatis setiap 5 menit selama pengembangan
```

## Struktur singkat

- `app/Models`: User, Product, Order, OrderItem, SchoolSubmission, Payment, ETicket
- `app/Http/Controllers`: katalog, pesanan, pengajuan sekolah, pembayaran, e-ticket; folder `Admin` untuk sisi pengelola
- `app/Services/PaymentService.php`: transaksi Midtrans dan verifikasi status
- `app/Policies/OrderPolicy.php`, `app/Http/Middleware/EnsureRole.php`: otorisasi
- `resources/views`: tampilan Blade
- `database/migrations`, `database/seeders`: skema dan data awal
