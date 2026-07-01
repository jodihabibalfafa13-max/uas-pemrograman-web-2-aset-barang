# UAS Pemrograman Web II — Sistem Manajemen Aset Barang

**Nama Project:** `uas_251011700378_asetbarang`
**NIM:** 251011700378 (digit terakhir = 8 → **Data Aset Barang**)
**Stack:** PHP Native (OOP) + MySQL (PDO), tanpa framework, tanpa composer.

## 1. Struktur Folder (MVC)

```
uas_251011700378_asetbarang/
├── config/
│   └── Database.php          # Class koneksi database (PDO)
├── models/
│   ├── User.php               # Model untuk tabel users (login/registrasi)
│   └── Aset.php                # Model untuk tabel aset_barang (CRUD, search, laporan)
├── controllers/
│   ├── AuthController.php     # Logika login, registrasi, logout
│   ├── AsetController.php     # Logika CRUD, validasi, upload file
│   ├── process_login.php      # Entry point form login
│   ├── process_register.php   # Entry point form registrasi
│   ├── process_tambah.php     # Entry point form tambah data
│   ├── process_edit.php       # Entry point form edit data
│   ├── process_delete.php     # Entry point hapus data
│   ├── export_pdf.php         # Export laporan ke PDF (pakai FPDF)
│   └── export_excel.php       # Export laporan ke Excel (.xls)
├── views/
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php          # List data + statistik + searching
│   ├── tambah.php             # Form create
│   ├── edit.php                # Form update
│   ├── laporan.php            # Report data + filter + tombol export
│   └── partials/sidebar.php
├── includes/
│   └── session_check.php      # Session management & auth guard
├── libs/fpdf/                 # Library FPDF (murni PHP, untuk export PDF)
├── uploads/                   # Folder penyimpanan foto aset
├── assets/css/style.css
├── database.sql               # Script pembuatan tabel + data awal
├── index.php                  # Entry point aplikasi
└── logout.php
```

## 2. Cara Menjalankan (XAMPP / Laragon)

1. Copy folder `uas_251011700378_asetbarang` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka **phpMyAdmin**, pastikan database Anda sudah dibuat (misal `db_uas_aset_barang`).
3. Import file `database.sql` ke database tersebut (isinya membuat tabel `users` & `aset_barang`, plus 5 data awal — baris pertama `id = 251011700378`).
4. Buka `config/Database.php`, sesuaikan `$db_name`, `$username`, `$password` dengan konfigurasi lokal Anda:
   ```php
   private string $db_name = "db_uas_aset_barang";
   private string $username = "root";
   private string $password = "";
   ```
5. Jalankan Apache & MySQL dari XAMPP/Laragon.
6. Akses melalui browser: `http://localhost/uas_251011700378_asetbarang/`
7. Registrasi akun baru terlebih dahulu di halaman **Registrasi**, lalu login.

## 3. Pemenuhan Ketentuan Soal UAS

| No | Ketentuan Soal | Implementasi |
|----|-----------------|--------------|
| 1 | Login, Registrasi, Session Management | `AuthController.php`, `User.php`, `includes/session_check.php` — password di-hash `password_hash()`, session dicek di setiap halaman terproteksi (`requireLogin()`) |
| 2 | CRUD Data & Searching (min. 5 baris, baris pertama id = NIM) | `Aset.php` + `AsetController.php`; data awal di `database.sql` baris pertama `id = 251011700378`; searching lewat kolom pencarian di dashboard |
| 3 | Report Data (PDF & Excel) | `controllers/export_pdf.php` (FPDF, class `LaporanPDF extends FPDF`) & `controllers/export_excel.php` (format .xls) |
| 4 | Konsep OOP | Encapsulation (properti `private` + getter/setter di semua Model), Inheritance (`LaporanPDF extends FPDF`), Polymorphism (override `Header()`/`Footer()` FPDF), Abstraksi (Controller memisahkan logika dari View) |
| 5 | Validasi Data & Upload File | `AsetController::validate()` (field wajib, jumlah harus angka) dan `handleUpload()` (jenis file JPG/PNG/PDF, maks 2MB) |

## 4. Field Data Aset Barang

| Field | Keterangan |
|---|---|
| id | ID/NIM (primary key, baris pertama diisi NIM: 251011700378) |
| nama_barang | Nama aset |
| kode_aset | Kode inventaris aset |
| kategori_aset | Elektronik / Furnitur / Kendaraan / Peralatan Kantor / Lainnya |
| lokasi | Lokasi penyimpanan aset |
| jumlah | Jumlah unit |
| kondisi | Baik / Rusak Ringan / Rusak Berat |
| tanggal_perolehan | Tanggal aset diperoleh |
| status_aset | Aktif / Dalam Perbaikan / Tidak Aktif |
| foto_aset | File foto/dokumen aset (opsional, upload) |

## 5. Konsep OOP yang Diterapkan

- **Encapsulation** — semua properti Model (`User`, `Aset`) bersifat `private`, diakses lewat getter/setter.
- **Inheritance** — `LaporanPDF extends FPDF` mewarisi seluruh fungsi pembuatan PDF dari library FPDF.
- **Polymorphism** — method `Header()` dan `Footer()` bawaan FPDF di-*override* di `LaporanPDF` agar tampil sesuai kebutuhan laporan.
- **Abstraction** — Controller (`AuthController`, `AsetController`) menyembunyikan detail query SQL dari View; View hanya memanggil method Controller/Model.

## 6. Login Default untuk Testing

Tidak ada akun default — silakan registrasi mandiri melalui halaman **Registrasi** karena password disimpan ter-hash (tidak bisa diisi manual lewat SQL tanpa hashing).

## 7. Catatan

- Aplikasi ini sudah diuji end-to-end (registrasi, login, tambah, edit, cari, hapus, upload file, export PDF, export Excel) menggunakan PHP 8.3 + MariaDB dan seluruhnya berjalan tanpa error.
- Silakan sesuaikan tampilan/tema warna di `assets/css/style.css` jika ingin membuat tampilan lebih unik sesuai ketentuan soal (setiap mahasiswa wajib tampilan berbeda).
