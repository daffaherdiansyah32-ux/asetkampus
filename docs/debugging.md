# Catatan debugging AsetKampus

Pemeriksaan menggunakan log lokal `storage/logs/laravel.log`, pengujian fitur, pemeriksaan route/query, dan verifikasi build. Entri log yang disebutkan di bawah adalah riwayat lokal pada 15–17 Desember 2026; bukan log produksi.

## 1. Halaman riwayat perawatan menghasilkan HTTP 500

- **Gejala:** log mencatat `View [perawatan.index] not found`.
- **Penyebab:** `PerawatanController::index` merender `perawatan.index`, tetapi view belum tersedia saat error dicatat.
- **File terkait:** `app/Http/Controllers/PerawatanController.php`, `resources/views/perawatan/index.blade.php`.
- **Solusi:** sediakan view index yang menampilkan riwayat perawatan, relasi aset, dan pagination.
- **Hasil:** view sekarang ada dan controller eager-load relasi `aset` dan `petugas`. Halaman/riwayat ikut divalidasi oleh feature tests; akses admin dan aturan perubahan perawatan juga diuji.

## 2. Layout Blade menghasilkan `Undefined variable $slot`

- **Gejala:** log mencatat `Undefined variable $slot` ketika layout digunakan halaman berbasis section.
- **Penyebab:** layout campuran antara pola component slot (`$slot`) dan pola section (`@extends`/`@yield`).
- **File terkait:** `resources/views/layouts/app.blade.php`, `resources/views/dashboard.blade.php`.
- **Solusi:** layout menyediakan area `@yield('content')` untuk halaman section dan fallback slot opsional untuk penggunaan component.
- **Hasil:** dashboard admin dan peminjam diuji merender dengan sukses; layout menampilkan konten sesuai pola yang digunakan.

## 3. Halaman login gagal karena Vite manifest belum dibuat

- **Gejala:** log mencatat `Vite manifest not found at public/build/manifest.json`.
- **Penyebab:** aset frontend belum dibangun. `public/build/` memang tidak disimpan di Git.
- **File terkait:** `resources/views/layouts/guest.blade.php`, `resources/views/layouts/app.blade.php`, `package.json`.
- **Solusi:** jalankan `npm ci` lalu `npm run build` saat instalasi/rilis.
- **Hasil:** manifest lokal berhasil dibuat melalui build Vite; halaman Blade dapat menggunakan aset yang telah dibangun. Build harus diulang pada environment deployment baru.

## 4. Pembuatan admin gagal karena kolom `role` belum ada di database

- **Gejala:** log mencatat `Unknown column 'role' in 'field list'` saat seeder menyimpan user admin.
- **Penyebab:** schema database yang dipakai belum menjalankan migration role sebelum seeding.
- **File terkait:** migration `database/migrations/*add_role_to_users_table.php`, `database/seeders/AdminSeeder.php`.
- **Solusi:** jalankan `php artisan migrate` sebelum `php artisan db:seed --class=AdminSeeder`; seeder juga mensyaratkan `ADMIN_EMAIL` dan `ADMIN_PASSWORD`.
- **Hasil:** status migration lokal menunjukkan migration role dan Sanctum sudah diterapkan. Prosedur instalasi README mengikuti urutan migration lalu seeding.

## 5. Risiko tes mengakses database aplikasi

- **Gejala:** konfigurasi PHPUnit sebelumnya menonaktifkan baris SQLite, sehingga konfigurasi `DB_*` lokal berpotensi dipakai bersama `RefreshDatabase`.
- **Penyebab:** koneksi testing tidak ditentukan secara aktif di `phpunit.xml`.
- **File terkait:** `phpunit.xml`, `tests/Feature/TestingDatabaseIsolationTest.php`.
- **Solusi:** tetapkan `DB_CONNECTION=sqlite` dan `DB_DATABASE=:memory:` dengan `force="true"` pada konfigurasi PHPUnit agar variable environment host tidak dapat mengganti koneksi tes.
- **Hasil:** tes verifikasi memastikan koneksi test SQLite in-memory. Seluruh 58 tes lulus di database terisolasi; database lokal/produksi tidak dipakai oleh suite.

## Pemeriksaan tambahan

- **Route dan middleware:** tes mencakup guest diarahkan ke login, peminjam mendapat 403 untuk dashboard admin, dan borrower hanya melihat peminjaman sendiri.
- **Validasi/API:** tes mencakup 401, 403, 404, 422, token logout, dan throttle login.
- **Query/N+1:** halaman perawatan menggunakan `with(['aset', 'petugas'])`; query daftar aset dan peminjaman juga eager-load relasi yang dirender. Tidak ada N+1 baru yang terindikasi dari pemeriksaan query tersebut.
- **Cache:** `php artisan route:cache` berhasil. Tes aplikasi penuh: 58 passed, 285 assertions.
