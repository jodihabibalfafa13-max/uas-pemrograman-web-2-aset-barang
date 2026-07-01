-- =====================================================================
-- UAS Pemrograman Web II
-- Nama Project : uas_251011700378_asetbarang
-- Kategori     : Data Aset Barang (digit terakhir NIM = 8)
-- =====================================================================
-- Database sudah dibuat sendiri oleh mahasiswa, script ini HANYA berisi
-- pembuatan tabel yang dibutuhkan aplikasi. Jalankan pada database yang
-- sudah dibuat (contoh nama database: db_uas_aset_barang) lewat
-- phpMyAdmin / HeidiSQL / mysql client.
-- =====================================================================

-- -----------------------------------------------------
-- Tabel users (untuk Login & Registrasi)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Tabel aset_barang (tabel utama CRUD)
-- Baris pertama (id) wajib diisi NIM mahasiswa: 251011700378
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `aset_barang` (
  `id` VARCHAR(20) NOT NULL,
  `nama_barang` VARCHAR(150) NOT NULL,
  `kode_aset` VARCHAR(50) NOT NULL,
  `kategori_aset` ENUM('Elektronik','Furnitur','Kendaraan','Peralatan Kantor','Lainnya') NOT NULL DEFAULT 'Elektronik',
  `lokasi` VARCHAR(100) NOT NULL,
  `jumlah` INT(11) NOT NULL DEFAULT 1,
  `kondisi` ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  `tanggal_perolehan` DATE NOT NULL,
  `status_aset` ENUM('Aktif','Dalam Perbaikan','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  `foto_aset` VARCHAR(255) DEFAULT NULL,
  `tanggal_input` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Data awal (minimal 5 baris, baris pertama id = NIM)
-- -----------------------------------------------------
INSERT INTO `aset_barang`
(`id`,`nama_barang`,`kode_aset`,`kategori_aset`,`lokasi`,`jumlah`,`kondisi`,`tanggal_perolehan`,`status_aset`,`foto_aset`)
VALUES
('251011700378','Laptop Asus Vivobook','AST-0001','Elektronik','Ruang IT',5,'Baik','2024-01-10','Aktif',NULL),
('251011700379','Meja Kerja Kayu','AST-0002','Furnitur','Ruang Staff',10,'Baik','2023-06-15','Aktif',NULL),
('251011700380','Proyektor Epson','AST-0003','Elektronik','Ruang Rapat',2,'Rusak Ringan','2022-11-20','Dalam Perbaikan',NULL),
('251011700381','Kursi Kantor','AST-0004','Furnitur','Ruang Staff',15,'Baik','2023-06-15','Aktif',NULL),
('251011700382','Mobil Operasional Avanza','AST-0005','Kendaraan','Garasi Kampus',1,'Baik','2021-03-05','Aktif',NULL);
