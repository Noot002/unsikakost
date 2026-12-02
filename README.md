# UnsikaKost

Direktori kos dan pengelolaan sewa untuk area kampus Universitas Singaperbangsa Karawang (Unsika). Aplikasi web Laravel ini merupakan implementasi MVP dari project Komputer & Masyarakat.

## Lingkup MVP

Tujuh fitur inti:

1. Katalog dan pencarian kos (nama/alamat, desa, kategori, status, harga).
2. Detail kos dan kontak tersamar.
3. Akun dan peran: admin, pemilik, mahasiswa.
4. Pengelolaan kos, kamar, dan status kamar oleh pemilik.
5. Pengelolaan penghuni dan sewa.
6. Pencatatan dan riwayat pembayaran.
7. Verifikasi kos oleh admin sebelum tampil di katalog.

Di luar lingkup: peta, ulasan/rating, notifikasi, grafik okupansi, payment gateway, dan pengelolaan pengguna oleh admin.

## Data awal

- 15 kos diimpor dari `Listing_UnsikaKost.xlsx` ke `database/seeders/data/kos.csv`.
- Nama, kategori, desa, dan alamat dipertahankan; harga dan status kamar sengaja kosong dan tampil sebagai “Belum tersedia”.
- Nomor kontak disamarkan menjadi `08xx-xxxx-xxxx`. Pemilik dapat mengganti kontak melalui dashboard.
- Tidak ada NIK, nomor HP, atau data pribadi pengguna nyata di seeder.
- Akun demo memakai nama generik dan domain `@unsikakost.test`.

## Kebutuhan

- PHP 8.3 atau lebih baru (diuji pada PHP 8.5.9).
- Composer 2.x.
- Node.js 20 atau lebih baru dan npm.
- MariaDB/MySQL (diuji pada MariaDB 10.4.32 XAMPP).

## Menjalankan aplikasi

1. **Nyalakan MySQL dari XAMPP.**  
   Mengapa: aplikasi menyimpan data kos, kamar, penghuni, dan transaksi di database.

2. **Pasang dependensi PHP.**  
   ```bash
   composer install
   ```
   Mengapa: folder `vendor` berisi framework dan library yang dipakai aplikasi.

3. **Siapkan file lingkungan.**  
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Mengapa: `.env` menyimpan konfigurasi lokal, dan `APP_KEY` dipakai untuk enkripsi sesi.

4. **Buat database.**  
   ```sql
   CREATE DATABASE unsikakost CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   Mengapa: migrasi dan seeder membutuhkan database kosong.

5. **Jalankan migrasi dan seeder.**  
   ```bash
   php artisan migrate --seed
   ```
   Mengapa: perintah ini membuat 5 tabel inti, akun demo, dan 15 kos awal.

6. **Pasang dan bangun aset frontend.**  
   ```bash
   npm install
   npm run build
   ```
   Mengapa: Tailwind CSS dan Alpine.js dipakai oleh tampilan.

7. **Jalankan server lokal.**  
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@unsikakost.test` | `password` |
| Pemilik | `pemilik1@unsikakost.test` | `password` |
| Pemilik | `pemilik2@unsikakost.test` | `password` |
| Mahasiswa | `mahasiswa@unsikakost.test` | `password` |

Ganti password akun demo sebelum aplikasi dipakai di luar lingkungan lokal.

## Pengujian

```bash
php artisan test
```

Hasil implementasi: 37 tes lulus (146 assertion), mencakup katalog, pencarian, peran, CRUD, validasi, transaksi, dan verifikasi. Rincian ada di `docs/hasil-pengujian-internal.md`.

## Struktur data

Lima tabel inti:

- `users` — akun dan peran.
- `kos` — data kos dan status verifikasi.
- `kamar` — kamar, harga, fasilitas, status.
- `penghuni` — penghuni dan tautan akun mahasiswa.
- `transaksi` — sewa, listrik, air, atau biaya lain.

Harga dan status katalog dihitung dari kamar, bukan disimpan di tabel `kos`.

## Evaluasi pengguna

Instrumen ringkas ada di `docs/evaluasi.md`: lima tugas uji, kuesioner lima item, dan lembar observasi. Instrumen disiapkan sebelum pengambilan data. Pengujian pengguna nyata belum dilakukan pada tahap implementasi ini.

## Deployment

### Cloudflare Tunnel untuk evaluasi

1. Pastikan MySQL XAMPP menyala dan aplikasi berjalan dengan `php artisan serve`.
2. Jalankan tunnel dari folder proyek:
   ```powershell
   .\tools\cloudflared.exe tunnel --url http://127.0.0.1:8000 --protocol http2 --edge-ip-version 4
   ```
   Flag IPv4 dipakai bila jaringan memblokir koneksi edge lewat IPv6/port 7844.
3. Salin URL `https://....trycloudflare.com` yang muncul.
4. Buat kredensial evaluasi sementara:
   ```powershell
   php scripts\set-eval-accounts.php
   ```
   Kredensial tersimpan di `docs/akun-evaluasi.local.md` (diabaikan Git).
5. Bagikan URL dan kredensial hanya kepada penguji. Hentikan tunnel setelah sesi selesai.
6. Kembalikan akun demo:
   ```powershell
   php scripts\set-eval-accounts.php --reset
   ```

Tunnel `trycloudflare.com` bersifat sementara, URL berubah setiap kali dijalankan, dan bergantung pada komputer tetap menyala. `APP_DEBUG` sudah diset `false`; jangan mengaktifkannya saat URL publik aktif.

### Hosting permanen

- Siapkan database MySQL, atur `.env`, jalankan `composer install --no-dev`, `npm run build`, `php artisan migrate --force`, dan arahkan document root ke folder `public`.
- Sebelum publikasi: set `APP_DEBUG=false`, `APP_ENV=production`, ganti password akun demo, dan jangan membagikan `.env`.
- URL publik permanen belum dibuat pada tahap ini.

## Catatan

- Data 15 kos belum memuat kamar dan harga; pemilik perlu menambahkan kamar melalui dashboard agar katalog menampilkan harga dan status.
- Peta lokasi, ulasan, notifikasi, dan grafik okupansi ditunda agar jumlah fitur inti tetap tujuh.
- Proyek ini tidak melakukan commit atau push otomatis.
