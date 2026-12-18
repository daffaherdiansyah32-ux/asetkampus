# ERD Aset Kampus

Diagram ini mencakup entitas domain inventaris dan peminjaman serta tabel `users` Laravel yang berelasi dengan data domain. Tabel bawaan Laravel lainnya (`cache`, `jobs`, `sessions`, dan `password_reset_tokens`) tidak ditampilkan.

## Sumber dbdiagram.io

File [asetkampus.dbml](asetkampus.dbml) berisi enam tabel dan foreign key sesuai migration aplikasi. Untuk melihat atau mengekspor diagram di dbdiagram.io, buat diagram baru lalu impor/tempel isi file DBML tersebut ke editor DBML. Diagram PNG lokal tersedia di [erd.png](erd.png).

```mermaid
erDiagram
    KATEGORI_ASET {
        bigint id PK
        varchar nama UK
        text deskripsi
        timestamp created_at
        timestamp updated_at
    }

    LOKASI {
        bigint id PK
        varchar kode_lokasi UK
        varchar nama_lokasi
        varchar gedung
        varchar ruangan
        text keterangan
        timestamp created_at
        timestamp updated_at
    }

    ASET {
        bigint id PK
        varchar kode_aset UK
        varchar nama_aset
        bigint kategori_aset_id FK
        bigint lokasi_id FK
        varchar merk
        text deskripsi
        enum kondisi
        enum status
        varchar foto_path
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        varchar remember_token
        enum role
        timestamp created_at
        timestamp updated_at
    }

    PEMINJAMAN {
        bigint id PK
        bigint aset_id FK
        bigint peminjam_id FK
        bigint disetujui_oleh FK
        date tanggal_pinjam
        date tanggal_rencana_kembali
        date tanggal_dikembalikan
        text tujuan
        enum status
        text catatan_admin
        timestamp created_at
        timestamp updated_at
    }

    PERAWATAN {
        bigint id PK
        bigint aset_id FK
        bigint user_id FK
        bigint peminjaman_id FK
        enum jenis
        varchar kondisi_sebelum
        varchar kondisi_sesudah
        date tanggal
        text deskripsi
        decimal biaya
        timestamp created_at
        timestamp updated_at
    }

    KATEGORI_ASET ||--o{ ASET : mengelompokkan
    LOKASI o|--o{ ASET : menempatkan
    ASET ||--o{ PEMINJAMAN : dipinjam
    USERS ||--o{ PEMINJAMAN : peminjam_id
    USERS o|--o{ PEMINJAMAN : disetujui_oleh
    ASET ||--o{ PERAWATAN : memiliki
    USERS o|--o{ PERAWATAN : user_id
    PEMINJAMAN o|--o{ PERAWATAN : peminjaman_id
```

## Integritas dan indeks

- `kategori_aset.nama`, `lokasi.kode_lokasi`, `aset.kode_aset`, dan `users.email` unik.
- `users.role` hanya menerima `Admin` atau `Peminjam`; pendaftaran baru menggunakan `Peminjam`.
- Indeks pencarian mencakup kombinasi kategori/status aset, status/tanggal peminjaman, aset/tanggal perawatan, serta kolom relasi yang digunakan pada query.
- Penghapusan kategori, aset, peminjam, dan aset pada riwayat perawatan dibatasi (`RESTRICT`) agar catatan historis tetap utuh.
- `aset.lokasi_id`, `peminjaman.disetujui_oleh`, `perawatan.user_id`, dan `perawatan.peminjaman_id` opsional dan memakai `SET NULL` saat data induknya dihapus.

## Menyiapkan database

Gunakan MySQL atau MariaDB yang berjalan di `127.0.0.1:3306`, buat database `db_asetkampus`, lalu isi kredensial lokal pada `.env`. `.env.example` memakai `root` tanpa password sebagai nilai awal yang umum pada Laragon; ubah jika konfigurasi lokal berbeda.

```sh
php artisan migrate
```
