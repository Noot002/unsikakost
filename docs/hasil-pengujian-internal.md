# Hasil Pengujian Internal

Pengujian internal dijalankan pada aplikasi web UnsikaKost. Ini bukan evaluasi pengguna dan tidak memuat skor usability.

## Lingkungan

- Laravel 13.44.1, PHP 8.5.9.
- MariaDB 10.4.32 (XAMPP).
- Database pengujian: `unsikakost_test`.
- Perintah: `php artisan test`.

## Hasil

- 37 tes lulus, 146 assertion.
- 25 tes berasal dari scaffold autentikasi Breeze.
- 12 tes berasal dari fitur UnsikaKost.

## Pemetaan skenario

| ID | Skenario | Status internal | Bukti otomatis |
|---|---|---|---|
| TC-01 | Pencarian dan filter katalog | Lulus | `test_catalog_search_and_filters_work` |
| TC-02 | Detail kos | Lulus | `test_guest_sees_only_verified_kos_in_catalog` |
| TC-03 | Tambah kamar dan validasi kamar | Lulus | `test_kamar_validation_rejects_empty_duplicate_and_negative_price` |
| TC-04 | Validasi penghuni | Lulus | `test_penghuni_validation_rejects_invalid_nik_and_phone` |
| TC-05 | Sewa dan pembayaran | Lulus | `test_rent_is_calculated_and_payment_can_be_marked_paid` |
| TC-06 | Akses dan verifikasi | Lulus | `test_role_boundaries_are_enforced`, `test_owner_creates_pending_kos_and_admin_verifies_it` |

## Cakupan lain

- Katalog hanya menampilkan kos terverifikasi.
- Pemilik tidak dapat mengubah kos milik pemilik lain.
- Halaman dashboard, kos, kamar, penghuni, transaksi, verifikasi, dan riwayat berhasil dirender.
- Perhitungan sewa: Rp800.000 × 3 bulan = Rp2.400.000.
- Tandai lunas mengubah status dan mengisi waktu pembayaran.

## Keterbatasan

- 15 kos awal belum memiliki kamar, harga, dan status; data tersebut perlu diisi pemilik.
- Kontak awal disamarkan.
- Peta, ulasan, notifikasi, dan grafik ditunda.
- URL deployment publik belum dibuat.
- Evaluasi pengguna nyata belum dijalankan.
