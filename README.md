# Aplikasi Faktur Jatuh Tempo Apotek

Aplikasi sederhana berbasis **PHP Native + MySQL** untuk membantu admin klinik/apotek mencatat faktur dari PBF dan memantau tanggal jatuh tempo pembayaran.

## Status Project

Project masih tahap pengembangan awal.

Versi saat ini: `v0.2-dev`

## Fitur Saat Ini

- Master data PBF
- Tambah, edit, dan hapus PBF
- Tambah, edit, dan hapus faktur
- Pilih PBF dari database saat input faktur
- Default tempo pembayaran mengikuti data PBF
- Hitung tanggal jatuh tempo otomatis
- Status faktur otomatis:
  - Aman
  - H-7 sampai H-1
  - Jatuh tempo hari ini
  - Lewat jatuh tempo
  - Lunas
- Dashboard ringkas
- Tandai faktur sebagai lunas
- Export CSV

## Teknologi

- PHP Native
- MySQL / MariaDB
- HTML
- CSS
- JavaScript

## Struktur Folder

```text
faktur-apotek-klinik/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── database/
│   └── schema.sql
├── docs/
│   └── ROADMAP.md
├── config.example.php
├── index.php
├── pbf.php
├── edit_faktur.php
├── edit_pbf.php
├── export_csv.php
├── simpan_faktur.php
├── simpan_pbf.php
├── update_faktur.php
├── update_pbf.php
├── update_status.php
├── hapus_faktur.php
├── hapus_pbf.php
├── .gitignore
├── CHANGELOG.md
├── LICENSE
└── README.md
```

## Cara Install di XAMPP

1. Copy folder project ke folder `htdocs`.

   Contoh:

   ```text
   C:\xampp\htdocs\faktur-apotek-klinik
   ```

2. Buka `phpMyAdmin`.

3. Import file:

   ```text
   database/schema.sql
   ```

4. Copy file:

   ```text
   config.example.php
   ```

   lalu ubah namanya menjadi:

   ```text
   config.php
   ```

5. Sesuaikan konfigurasi database di `config.php`.

   Contoh XAMPP default:

   ```php
   $host = 'localhost';
   $dbname = 'faktur_apotek';
   $username = 'root';
   $password = '';
   ```

6. Jalankan aplikasi melalui browser:

   ```text
   http://localhost/faktur-apotek-klinik
   ```

## Upload ke GitHub

Jalankan perintah berikut di folder project:

```bash
git init
git add .
git commit -m "Initial commit aplikasi faktur apotek"
git branch -M main
git remote add origin https://github.com/USERNAME/faktur-apotek-klinik.git
git push -u origin main
```

Ganti `USERNAME` dengan username GitHub kamu.

## Catatan Keamanan

File `config.php` tidak boleh di-upload ke GitHub karena berisi username dan password database. File ini sudah masuk ke `.gitignore`.

Gunakan `config.example.php` sebagai contoh konfigurasi untuk developer lain.

## Rencana Pengembangan

Lihat file:

```text
docs/ROADMAP.md
```
