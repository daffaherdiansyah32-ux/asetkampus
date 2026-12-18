# AsetKampus

**Tugas UAS Rekayasa Web — AsetKampus**

**Mahasiswa:** Daffa Herdiansyah

**NIM:** 251011700647

Aplikasi Laravel untuk mengelola inventaris aset kampus, permintaan peminjaman, persetujuan admin, pengembalian, dan riwayat perawatan. Aplikasi menyediakan antarmuka Blade serta REST API versi 1 menggunakan Laravel Sanctum.

## Teknologi

- PHP 8.2 atau lebih baru, Laravel 12, Eloquent ORM
- MySQL/MariaDB untuk lingkungan lokal dan produksi
- Laravel Breeze untuk autentikasi web dan Laravel Sanctum untuk token API
- Blade, Tailwind CSS, Vite, dan JavaScript `fetch`
- PHPUnit untuk pengujian

## Fitur

- Registrasi, login, logout, pembatasan percobaan login, dan pembagian role `Admin`/`Peminjam`.
- CRUD aset dan kategori dengan pencarian, pagination, validasi berbahasa Indonesia, serta upload foto JPG/PNG maksimal 2 MB.
- Pengajuan peminjaman hanya untuk aset tersedia dan berkondisi baik; pengajuan menunggu persetujuan admin.
- Persetujuan/penolakan admin, pencatatan pengembalian, dan riwayat perubahan kondisi pada perawatan.
- Dashboard responsif dengan ringkasan yang diambil langsung dari API.
- REST API `/api/v1` dengan token Bearer, role authorization, validasi, dan format JSON konsisten.
- Form aset menyediakan pilihan kategori dan lokasi awal yang dibuat oleh `KategoriLokasiSeeder`.

## Hak akses

| Fitur | Admin | Peminjam |
|---|---:|---:|
| Dashboard sesuai role | Ya | Ya |
| Lihat daftar/detail aset | Ya | Ya |
| Buat/perbarui/hapus aset dan kategori | Ya | Tidak |
| Lihat seluruh peminjaman | Ya | Tidak |
| Lihat riwayat peminjaman sendiri | Ya | Ya |
| Ajukan peminjaman | Tidak | Ya |
| Setujui/tolak peminjaman | Ya | Tidak |
| Catat pengembalian (web: admin/pemilik; API: admin) dan kelola perawatan | Ya | Pengembalian miliknya melalui web |

Pengguna baru selalu mendapatkan role `Peminjam`; form registrasi tidak menerima perubahan role.

## Struktur data dan relasi

- `users`: akun dan role; berelasi dengan peminjaman sebagai peminjam/pemberi persetujuan serta perawatan sebagai petugas.
- `kategori_aset` dan `lokasi`: masing-masing memiliki banyak aset.
- `aset`: dimiliki satu kategori, opsional menempati satu lokasi, dan memiliki banyak peminjaman/perawatan.
- `peminjaman`: terkait dengan satu aset dan satu peminjam, serta opsional dengan admin yang memprosesnya.
- `perawatan`: terkait dengan aset, opsional dengan petugas dan peminjaman; menyimpan kondisi sebelum/sesudah.
- `personal_access_tokens`: token API Sanctum.

Diagram: [docs/erd.png](docs/erd.png), [DBML untuk dbdiagram.io](docs/asetkampus.dbml), dan [catatan ERD](docs/erd_asetkampus.md).

## Screenshot aplikasi

Tangkapan layar halaman login dari aplikasi lokal: [docs/screenshot-login.png](docs/screenshot-login.png).

## Instalasi lokal

Persyaratan: PHP 8.2+, Composer, Node.js/npm, dan MySQL/MariaDB.

```powershell
git clone <url-repository>
cd asetkampus
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Atur `.env` untuk database lokal, `APP_URL`, dan akun admin yang akan dibuat:

```dotenv
APP_ENV=local
APP_DEBUG=true
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_asetkampus
DB_USERNAME=root
DB_PASSWORD=
ADMIN_NAME=Administrator
ADMIN_EMAIL=admin@contoh.test
ADMIN_PASSWORD=<kata-sandi-kuat-lokal>
```

Buat database kosong bernama `db_asetkampus`, kemudian jalankan:

```powershell
php artisan migrate
php artisan db:seed
php artisan db:seed --class=AdminSeeder
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Jangan gunakan contoh kredensial di atas sebagai kata sandi produksi. Seeder admin membaca `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`; kredensial tidak disimpan dalam repository. `DatabaseSeeder` mengisi data demo aset/kategori/lokasi. Registrasi web dapat digunakan untuk membuat akun peminjam.

## Akun pengujian

Feature tests membuat Admin dan Peminjam sementara melalui model factory, lalu menghapus data tes melalui transaksi/database SQLite in-memory. Tidak ada akun tetap atau kata sandi uji yang disimpan di repository. Untuk uji manual lokal, buat Admin melalui `ADMIN_EMAIL`/`ADMIN_PASSWORD` pada `.env` dan jalankan `php artisan db:seed --class=AdminSeeder`; Peminjam dapat dibuat melalui halaman registrasi.

## Pengujian

Konfigurasi PHPUnit menggunakan SQLite in-memory (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`) pada [phpunit.xml](phpunit.xml). Karena itu `RefreshDatabase` tidak mengubah database MySQL lokal/produksi.

```powershell
php artisan test
```

Hasil terakhir: **59 tes lulus, 291 assertions**. Cakupan termasuk autentikasi, akses role, CRUD dan upload, aturan bisnis peminjaman/pengembalian, API/token, throttling, serta verifikasi isolasi database. Ringkasan/bukti hasil ada di [docs/bukti-pengujian.txt](docs/bukti-pengujian.txt).

## REST API v1

Semua endpoint berada di `/api/v1`. Login membuat token Sanctum; untuk endpoint terlindungi kirim:

```http
Authorization: Bearer <token>
Accept: application/json
```

| Method | Endpoint | Akses |
|---|---|---|
| `POST` | `/api/v1/auth/token` | Publik, throttle |
| `POST` | `/api/v1/auth/logout` | Token aktif |
| `GET` | `/api/v1/dashboard` | Admin/Peminjam |
| `GET` | `/api/v1/aset`, `/api/v1/aset/{id}` | Admin/Peminjam |
| `POST` | `/api/v1/aset` | Admin |
| `PUT` | `/api/v1/aset/{id}` | Admin |
| `DELETE` | `/api/v1/aset/{id}` | Admin |
| `GET` | `/api/v1/peminjaman` | Admin: semua; Peminjam: miliknya |
| `POST` | `/api/v1/peminjaman` | Peminjam |
| `POST` | `/api/v1/peminjaman/{id}/persetujuan` | Admin |
| `POST` | `/api/v1/peminjaman/{id}/pengembalian` | Admin |

Daftar aset mendukung `search`, `page`, dan `per_page`. Login mengembalikan token; logout mencabut token yang sedang digunakan. Respons memakai `success`, `message`, dan `data`; status validasi `422`, belum login `401`, tidak berizin `403`, tidak ditemukan `404`. Dashboard web menggunakan session Sanctum same-origin, sedangkan Postman menggunakan Bearer token.

Koleksi lengkap (12 request, contoh body dan respons): [docs/postman_collection.json](docs/postman_collection.json).

## Debugging

Temuan dari `storage/logs/laravel.log` dan pemeriksaan tes, penyebab, serta penyelesaian terdokumentasikan di [docs/debugging.md](docs/debugging.md). Log memuat catatan historis; kredensial dan isi `.env` tidak dicatat dalam dokumentasi.

## Deployment

Deployment produksi **belum dilakukan**. Untuk menyiapkan server:

1. Arahkan document root web server ke folder `public/`; gunakan HTTPS dan database produksi terpisah.
2. Sediakan `.env` melalui secret manager/environment server. Minimal atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, `APP_KEY` yang telah dibuat, serta `DB_CONNECTION`, host, nama database, username, dan password produksi.
3. Jangan menyalin `.env` lokal ke repository/server publik, jangan membagikan `APP_KEY`, dan jangan mengganti `APP_KEY` pada instalasi aktif tanpa rencana migrasi data terenkripsi.
4. Jalankan proses rilis:

```powershell
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5. Pastikan hak tulis `storage/` dan `bootstrap/cache/`, siapkan backup database/file upload, aktifkan HTTPS, dan pantau log. `APP_DEBUG=false` wajib digunakan pada produksi.

Nilai produksi dan keberhasilan koneksi database harus diisi/diperiksa pada server tujuan. Perintah cache di atas telah diverifikasi di lingkungan pengembangan; hal itu bukan bukti aplikasi telah dideploy.
