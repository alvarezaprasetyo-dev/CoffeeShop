# Coffee Shop

Sistem informasi Coffee Shop berbasis web untuk mengelola data master, pemesanan pelanggan melalui QR Code meja, pembayaran Midtrans Sandbox, pengelolaan pesanan oleh kasir, serta analisis dan prediksi penjualan oleh manajer. Dikembangkan sebagai proyek praktikum Pemrograman Web.

## Fitur aplikasi

| Pengguna | Fitur |
| --- | --- |
| Admin | Dashboard, informasi stok menipis, pengelolaan kategori, produk dan meja, serta cetak QR Code. |
| Pelanggan | Membuka menu melalui QR meja, mengatur keranjang, checkout dan pembayaran Midtrans Snap. |
| Kasir | Dashboard pembayaran, daftar dan detail pesanan, penyelesaian pesanan dan riwayat transaksi. |
| Manajer | Dashboard analitik dengan filter tanggal, laporan penjualan dan ekspor PDF, prediksi pendapatan bulanan menggunakan SMA dengan evaluasi MAE, MSE dan MAPE. |

Akses staf dibatasi berdasarkan role melalui middleware. Pelanggan membuka menu berdasarkan kode QR meja tanpa login staf.

## Teknologi dan persyaratan sistem

- PHP 8.3 atau lebih baru yang kompatibel dengan seluruh dependency pada `composer.lock`.
- Composer 2.x (runtime API minimal 2.2), Laravel 13.43.0 sesuai lockfile.
- MySQL, misalnya melalui XAMPP dengan versi PHP yang sesuai.
- Blade, Bootstrap 5.3.3 dan Bootstrap Icons melalui CDN.
- Midtrans PHP SDK, Simple QrCode dan Laravel DomPDF.
- Ekstensi PHP yang diperlukan, antara lain PDO MySQL, OpenSSL, Mbstring, XML/DOM, GD, Fileinfo, Curl dan Zip (disarankan). Ikuti pesan Composer apabila ada ekstensi tambahan yang kurang.
- Koneksi internet untuk mengunduh dependency, memuat aset CDN dan menguji pembayaran.
- Git (opsional untuk clone), Cloudflared (opsional untuk akses publik), Node.js dan npm apabila menggunakan aset Vite.

Unduh Composer di https://getcomposer.org/download/. Pada Windows, pilih executable PHP yang sesuai ketika menjalankan `Composer-Setup.exe`. Jangan menggunakan PHP bawaan XAMPP yang terlalu lama. Verifikasi melalui terminal baru:

```powershell
php -v
composer --version
```

## Instalasi pada perangkat baru (Windows)

### 1. Ambil source code

Clone repository melalui terminal:

```powershell
git clone https://github.com/alvarezaprasetyo-dev/CoffeeShop.git
cd CoffeeShop
```

Alternatif: pilih **Code > Download ZIP** pada GitHub, ekstrak ZIP, lalu buka folder yang berisi `artisan`, `composer.json` dan `composer.lock` di VS Code. Semua perintah Artisan dan Composer berikut dijalankan dari folder tersebut.

### 2. Buat konfigurasi lokal

Pada PowerShell:

```powershell
Copy-Item .env.example .env
```

Jika `.env` sudah tersedia, jangan menimpanya. Aktifkan MySQL melalui XAMPP. Aktifkan Apache jika menggunakan phpMyAdmin, lalu buka http://localhost/phpmyadmin/ dan buat database kosong `coffeeshop`. Gunakan nama database lain bila diperlukan agar tidak menimpa database yang sudah ada.

Sesuaikan bagian berikut di `.env` (contoh untuk MySQL lokal):

```dotenv
APP_NAME="Coffee Shop"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coffeeshop
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username, password dan port MySQL dengan perangkat masing-masing. Pertahankan konfigurasi lainnya dari `.env.example`.

### 3. Instal dependency

```powershell
composer install
composer check-platform-reqs
```

Composer membuat folder `vendor` berdasarkan `composer.json` dan `composer.lock`. Tidak perlu menginstal Laravel atau SDK pembayaran secara terpisah. Jangan menghapus lockfile, menjalankan `composer update`, atau menggunakan `--ignore-platform-reqs` sebagai jalan pintas instalasi.

### 4. Siapkan aplikasi dan database

```powershell
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan optimize:clear
```

Jalankan langkah ini pada instalasi baru dengan database kosong. Jangan menjalankan `migrate:fresh` pada database yang berisi data penting. `UserSeeder` juga dapat mereset password akun demo ketika dijalankan ulang.

Jika `public/storage` sudah ada, periksa apakah tautannya mengarah ke `storage/app/public` pada perangkat ini sebelum membuat ulang tautan. Jika halaman tertentu membutuhkan aset Vite dan muncul pesan manifest tidak ditemukan, instal Node.js yang kompatibel, kemudian jalankan `npm install` dan `npm run build`. Layout utama menggunakan Bootstrap CDN.

### 5. Jalankan aplikasi

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Buka http://127.0.0.1:8000/login pada browser. Biarkan terminal Laravel dan MySQL tetap berjalan. Gunakan port lain jika port 8000 sudah dipakai, dan sesuaikan `APP_URL` serta target tunnel.

## Akun demo

Akun berikut dibuat otomatis oleh `UserSeeder`.

| Role | Email | Password demo |
| --- | --- | --- |
| Admin | admin@coffeeshop.com | admin123 |
| Kasir | kasir@coffeeshop.com | kasir123 |
| Manajer | manajer@coffeeshop.com | manajer123 |

Akun ini hanya untuk demonstrasi lokal/sandbox. Ganti password demo sebelum membuka aplikasi ke internet dan jangan gunakan data pelanggan asli.

## Data awal dan prediksi

`DatabaseSeeder` menjalankan `UserSeeder`, `KategoriSeeder`, `ProdukSeeder`, `MejaSeeder` dan `HistoriPenjualanSeeder` secara berurutan. Seeder historis menghasilkan 60 transaksi simulasi berstatus lunas/selesai pada database baru, masing-masing 10 transaksi per bulan dari Juni sampai November 2026. Produk, kuantitas dan tanggal dibuat secara acak sehingga nominal hasil instalasi dapat berbeda.

Pada dashboard manajer, pilih rentang 1 Juni–30 November 2026 untuk melihat data historis; filter default dashboard mengikuti bulan berjalan. Pada menu prediksi, pilih Juni–November 2026 dan periode SMA 3 untuk memperkirakan pendapatan Desember 2026. Periode SMA dapat diatur dari 2 sampai 12; sediakan data aktual yang cukup untuk menghitung prediksi dan evaluasi. MAE, MSE dan MAPE mengukur galat terhadap data aktual yang tersedia.

## Akses QR Code melalui HP

**Prasyarat portabilitas:** pastikan kedua URL pada `resources/views/meja/index.blade.php` (generator QR dan tombol Buka Menu Pelanggan) mengambil `config('app.url')`, bukan domain Cloudflare yang ditulis permanen. Pada snapshot repository yang diperiksa, kedua URL tersebut masih hardcode. Perbaiki sebelum mengikuti langkah berikut:

```php
@php
    $urlPelanggan = rtrim(config('app.url'), '/')
        . '/meja/' . rawurlencode($meja->kode_qr);
@endphp
```

Letakkan di dalam perulangan meja, gunakan `->generate($urlPelanggan)` untuk QR dan `href="{{ $urlPelanggan }}"` untuk tombol menu. Pastikan halaman cetak QR juga memakai alamat yang sama.

### Pilihan A — Cloudflare Quick Tunnel (untuk HP dan webhook)

1. Unduh Cloudflared dari https://developers.cloudflare.com/cloudflare-one/connections/connect-networks/downloads/.
2. Jalankan Laravel pada port 8000 dan buka terminal PowerShell lain pada folder tempat executable Cloudflared berada.

```powershell
.\cloudflared-windows-amd64.exe tunnel --url http://127.0.0.1:8000
```

Jika Cloudflared sudah ada di PATH, gunakan `cloudflared tunnel --url http://127.0.0.1:8000`.

3. Salin URL HTTPS yang benar-benar dihasilkan oleh tunnel. Atur `.env` menggunakan URL tersebut, tanpa garis miring di akhir:

```dotenv
APP_URL=https://GANTI-DENGAN-DOMAIN-TUNNEL-AKTIF.trycloudflare.com
APP_DEBUG=false
```

4. Pada terminal proyek terpisah, jalankan `php artisan optimize:clear`. Jika perubahan belum terbaca, restart Laravel, bukan tunnel.
5. Masuk ke menu Admin > Meja, refresh halaman, dan scan QR yang baru dihasilkan menggunakan HP. Biarkan tunnel, Laravel dan MySQL aktif.

Quick Tunnel memiliki domain sementara. Jika membuat tunnel baru, sesuaikan `APP_URL`, bersihkan cache, perbarui URL webhook Midtrans dan cetak ulang QR lama. Jangan memakai URL tunnel milik pengembang pada perangkat lain.

### Pilihan B — Wi-Fi lokal (tanpa tunnel)

Hubungkan HP dan komputer ke jaringan privat yang sama. Jalankan `ipconfig` untuk melihat IPv4 komputer, kemudian jalankan Laravel dengan `php artisan serve --host=0.0.0.0 --port=8000`. Atur `APP_URL` ke IP komputer tersebut, misalnya `http://192.168.1.10:8000`, dan jalankan `php artisan optimize:clear`. Izinkan koneksi pada firewall jaringan privat bila diperlukan. Cara ini tidak menyediakan webhook publik bagi Midtrans.

## Konfigurasi Midtrans Sandbox

Untuk pembayaran, siapkan akun Sandbox di https://dashboard.midtrans.com/. Ambil Server Key dan Client Key dari menu Access Keys, lalu isi konfigurasi berikut pada `.env` lokal:

```dotenv
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

Isi dua key yang kosong dengan kredensial Sandbox sendiri. Jangan menyimpan key asli di GitHub atau README. Setelah mengubahnya, jalankan `php artisan optimize:clear`.

Pada dashboard Midtrans Sandbox, atur **Payment Notification URL** ke URL publik aktif dengan akhiran `/midtrans/notification`, misalnya:

```text
https://GANTI-DENGAN-DOMAIN-TUNNEL-AKTIF.trycloudflare.com/midtrans/notification
```

Endpoint aplikasi menerima POST. PaymentController menggunakan callback transaksi berbasis `APP_URL` untuk mengarahkan pelanggan kembali ke menu meja. Jika dashboard masih memakai `example.com`, periksa pengaturan redirect bawaan serta gunakan pesanan baru agar callback lama yang tersimpan pada Snap Token tidak digunakan kembali. Redirect browser bukan bukti pembayaran lunas; periksa status pembayaran hasil webhook pada server.

Gunakan akun Sandbox terpisah bila beberapa perangkat diuji bersamaan. Jika berbagi akun, perubahan URL notifikasi bawaan dapat mengganggu proyek lain. Jangan melakukan transaksi uang sungguhan. Gunakan simulator pembayaran resmi Sandbox sesuai metode pembayaran yang dipilih.

## Skenario pengujian manual

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Login masing-masing role | Dashboard sesuai hak akses; password salah ditolak. |
| Kelola kategori, produk dan meja | Data valid tersimpan; input wajib kosong ditolak. |
| Scan QR meja | Menu meja yang sesuai terbuka; kode QR tidak valid ditolak. |
| Keranjang dan checkout | Jumlah dan total sesuai; keranjang kosong atau stok tidak cukup ditolak. |
| Pembayaran Sandbox | Snap terbuka; notifikasi valid memperbarui status pembayaran. |
| Kasir | Pesanan lunas dapat dilihat dan diselesaikan. |
| Manajer | Filter historis menampilkan data, laporan PDF dapat diunduh, prediksi dan galat ditampilkan jika data cukup. |

Tabel ini adalah skenario dan hasil yang diharapkan, bukan klaim seluruh pengujian telah lulus.

## Struktur proyek

```text
CoffeeShop/
├── app/Http/Controllers/    # Logika aplikasi
├── app/Models/              # Model data Eloquent
├── config/                  # Konfigurasi aplikasi
├── database/migrations/     # Struktur database
├── database/seeders/        # Data awal dan historis
├── resources/views/         # Template Blade
├── routes/web.php           # Route aplikasi
├── public/                  # Aset publik
├── storage/                 # Penyimpanan aplikasi
├── .env.example             # Template konfigurasi
├── composer.json            # Daftar dependency
├── composer.lock            # Versi dependency terkunci
└── README.md                # Panduan instalasi
```

## Pemecahan masalah

| Masalah | Solusi |
| --- | --- |
| `composer` tidak dikenali | Instal Composer, periksa PATH, lalu buka terminal baru. |
| PHP atau ekstensi tidak kompatibel | Periksa `php -v`, `php --ini`, `php -m` dan pesan Composer. Aktifkan ekstensi pada php.ini yang dipakai CLI. |
| `vendor/autoload.php` tidak ditemukan | Jalankan `composer install` dari root proyek. |
| Database connection refused / unknown database | Aktifkan MySQL, buat database dan periksa konfigurasi `.env`. |
| No application encryption key | Jalankan `php artisan key:generate` pada instalasi baru. |
| Gambar produk tidak tampil | Periksa file aset dan tautan `public/storage`; jalankan `php artisan storage:link` bila belum ada. |
| QR mengarah ke link lama | Periksa hardcode URL, APP_URL, cache dan QR cetakan lama. |
| Pembayaran belum lunas pada aplikasi | Periksa tunnel, kredensial Sandbox, URL webhook, dashboard transaksi Midtrans dan `storage/logs/laravel.log`. |
| Redirect ke example.com | Periksa callback, APP_URL, konfigurasi redirect dashboard dan lakukan transaksi baru. |
| Dashboard historis kosong | Pilih rentang Juni–November 2026 dan pastikan seeder berhasil. |

## Pengumpulan dan keamanan

Sertakan source code, `composer.json`, `composer.lock`, `.env.example`, migration, seeder, aset yang diperlukan dan README ini. Jangan sertakan `vendor`, `node_modules`, `.env` pribadi, log, cache, backup database pribadi atau kredensial asli. Pertahankan direktori penyimpanan yang diperlukan Laravel. Lakukan pengujian instalasi baru pada salinan dan database kosong sebelum mengumpulkan proyek. Cloudflare bukan hosting permanen; aplikasi tidak tersedia melalui tunnel ketika server lokal mati.

Repository: https://github.com/alvarezaprasetyo-dev/CoffeeShop
