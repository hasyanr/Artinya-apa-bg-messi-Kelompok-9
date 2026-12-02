CREATE DATABASE IF NOT EXISTS `greenstep_db`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `greenstep_db`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `kategori` (
  `id_kategori`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(50)  NOT NULL,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `kategori_nama_unique` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pengguna` (
  `id_pengguna` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama`        VARCHAR(100) NOT NULL,
  `email`       VARCHAR(100) NOT NULL,
  `password`    VARCHAR(255) NOT NULL,
  `foto_profil` VARCHAR(255) NULL DEFAULT NULL,
  `total_poin`  INT UNSIGNED NOT NULL DEFAULT 0,
  `tanggal_daftar` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `remember_token` VARCHAR(64) NULL DEFAULT NULL,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `pengguna_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `misi` (
  `id_misi`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_kategori` INT UNSIGNED NOT NULL,
  `judul`       VARCHAR(100) NOT NULL,
  `deskripsi`   TEXT         NOT NULL,
  `poin`        INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_misi`),
  KEY `misi_id_kategori_index` (`id_kategori`),
  CONSTRAINT `misi_kategori_fk` FOREIGN KEY (`id_kategori`)
    REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `artikel` (
  `id_artikel`  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_kategori` INT UNSIGNED NOT NULL,
  `judul`       VARCHAR(150) NOT NULL,
  `isi`         TEXT         NOT NULL,
  `gambar_url`  VARCHAR(255) NULL DEFAULT NULL,
  `jenis`       ENUM('artikel','berita') NOT NULL DEFAULT 'artikel',
  `tanggal`     DATE         NOT NULL,
  PRIMARY KEY (`id_artikel`),
  KEY `artikel_id_kategori_index` (`id_kategori`),
  CONSTRAINT `artikel_kategori_fk` FOREIGN KEY (`id_kategori`)
    REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `log_misi` (
  `id_log`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna`     INT UNSIGNED NOT NULL,
  `id_misi`         INT UNSIGNED NOT NULL,
  `status`          ENUM('belum','selesai') NOT NULL DEFAULT 'belum',
  `tanggal_selesai` DATE NULL DEFAULT NULL,
  PRIMARY KEY (`id_log`),
  UNIQUE KEY `log_misi_pengguna_misi_unique` (`id_pengguna`, `id_misi`),
  KEY `log_misi_id_misi_index` (`id_misi`),
  CONSTRAINT `log_misi_pengguna_fk` FOREIGN KEY (`id_pengguna`)
    REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `log_misi_misi_fk` FOREIGN KEY (`id_misi`)
    REFERENCES `misi` (`id_misi`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin`       INT UNSIGNED NOT NULL DEFAULT 1,
  `username`       VARCHAR(50)  NOT NULL,
  `password`       VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(64)  NULL DEFAULT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `admin_username_unique` (`username`),
  CONSTRAINT `admin_hanya_satu` CHECK (`id_admin` = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Sampah'),
(2, 'Air'),
(3, 'Energi'),
(4, 'Kebiasaan'),
(5, 'Transportasi');

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `email`, `password`, `foto_profil`, `total_poin`) VALUES
(1, 'Hasya', 'hasya@example.com', SHA2('greenstep123', 256), 'img/profil/hasya.png', 100),
(2, 'Naomi', 'naomi@example.com', SHA2('greenstep123', 256), 'img/profil/naomi.png', 75),
(3, 'Rani',  'rani@example.com',  SHA2('greenstep123', 256), NULL, 45),
(4, 'Dika',  'dika@example.com',  SHA2('greenstep123', 256), NULL, 25);

INSERT INTO `misi` (`id_misi`, `id_kategori`, `judul`, `deskripsi`, `poin`) VALUES
(1, 1, '3 Hari Tanpa Kantong Plastik', 'Bawa tas belanja sendiri dan hindari kantong plastik sekali pakai selama 3 hari berturut-turut.', 30),
(2, 2, 'Hemat Air Hari Ini', 'Matikan keran saat menyikat gigi dan mandi dengan waktu yang lebih singkat dari biasanya.', 15),
(3, 3, 'Cabut Charger Setelah Dipakai', 'Cabut semua charger dan alat elektronik yang tidak digunakan sepanjang hari ini.', 10),
(4, 4, 'Bawa Tumbler Sendiri', 'Gunakan tumbler atau botol minum sendiri dan hindari membeli minuman dalam kemasan sekali pakai.', 20),
(5, 5, 'Jalan Kaki atau Sepeda', 'Gunakan jalan kaki, sepeda, atau transportasi umum untuk perjalanan singkatmu hari ini.', 25);

INSERT INTO `artikel` (`id_artikel`, `id_kategori`, `judul`, `isi`, `gambar_url`, `jenis`, `tanggal`) VALUES
(1, 1, 'Cara Memilah Sampah Organik dan Anorganik',
 'Sampah organik berasal dari makhluk hidup dan mudah terurai, misalnya sisa makanan, kulit buah, dan daun kering. Sampah anorganik sulit terurai, misalnya plastik, kaca, logam, dan kertas. Siapkan minimal dua tempat sampah di rumah atau kos, lalu pisahkan keduanya sejak awal. Sampah berbahaya seperti baterai bekas dan lampu sebaiknya dipisah lagi dan tidak dicampur dengan sampah rumah tangga biasa.',
 'img/artikel/pilah-sampah.jpg', 'artikel', '2026-11-02'),
(2, 2, 'Tips Hemat Air di Rumah dan Kos',
 'Air bersih jumlahnya terbatas, jadi menghematnya adalah kebiasaan yang penting. Matikan keran saat menyikat gigi atau menyabuni tangan, persingkat waktu mandi, dan segera perbaiki keran yang menetes. Air bekas cucian sayur atau buah bisa dipakai lagi untuk menyiram tanaman.',
 'img/artikel/hemat-air.jpg', 'artikel', '2026-11-03'),
(3, 3, 'Mengenal Jejak Karbon dan Cara Menghitungnya',
 'Jejak karbon adalah jumlah gas rumah kaca, terutama karbon dioksida, yang dihasilkan dari aktivitas kita sehari-hari. Sumbernya antara lain listrik, transportasi, dan makanan. Untuk menghitungnya, catat dulu pemakaian listrik, jarak perjalanan, dan kebiasaan konsumsimu, lalu masukkan ke kalkulator jejak karbon. Dari hasilnya kamu bisa tahu kebiasaan mana yang paling perlu dikurangi.',
 'img/artikel/jejak-karbon.jpg', 'artikel', '2026-11-04'),
(4, 4, 'Kenapa Tumbler Lebih Baik daripada Kemasan Sekali Pakai',
 'Satu tumbler bisa dipakai berulang kali selama bertahun-tahun, sedangkan botol atau gelas sekali pakai langsung menjadi sampah setelah dipakai satu kali. Dengan membawa tumbler sendiri, jumlah sampah plastik yang kamu hasilkan berkurang. Banyak kedai kopi juga memberi potongan harga kalau pembeli membawa tumbler sendiri.',
 'img/artikel/tumbler.jpg', 'artikel', '2026-11-05'),
(5, 5, 'Transportasi Ramah Lingkungan untuk Mahasiswa',
 'Untuk perjalanan jarak dekat di sekitar kampus, berjalan kaki atau bersepeda tidak menghasilkan emisi sama sekali. Untuk jarak yang lebih jauh, transportasi umum atau berangkat bareng teman membuat emisi per orang lebih kecil dibanding setiap orang memakai kendaraan pribadi sendiri-sendiri.',
 'img/artikel/transportasi.jpg', 'artikel', '2026-11-06'),
(6, 1, 'Hari Peduli Sampah Nasional, 21 Februari',
 'Setiap tanggal 21 Februari, Indonesia memperingati Hari Peduli Sampah Nasional. Peringatan ini berawal dari longsoran di TPA Leuwigajah, Jawa Barat, pada 21 Februari 2005. Hari ini menjadi pengingat bahwa sampah perlu dikelola dengan benar mulai dari sumbernya, termasuk dari rumah kita sendiri.',
 'img/artikel/hpsn.jpg', 'berita', '2026-02-21'),
(7, 2, 'Hari Air Dunia, 22 Maret',
 'Hari Air Dunia diperingati setiap tahun pada 22 Maret. Peringatan ini mengajak semua orang menyadari pentingnya air bersih dan menjaga sumber air agar tetap tersedia untuk generasi berikutnya.',
 'img/artikel/hari-air.jpg', 'berita', '2026-03-22');

INSERT INTO `log_misi` (`id_log`, `id_pengguna`, `id_misi`, `status`, `tanggal_selesai`) VALUES
(1,  1, 1, 'selesai', '2026-11-02'),
(2,  1, 2, 'selesai', '2026-11-03'),
(3,  1, 3, 'selesai', '2026-11-04'),
(4,  1, 4, 'selesai', '2026-11-05'),
(5,  1, 5, 'selesai', '2026-11-06'),
(6,  2, 1, 'selesai', '2026-11-03'),
(7,  2, 2, 'belum',   NULL),
(8,  2, 4, 'selesai', '2026-11-05'),
(9,  2, 5, 'selesai', '2026-11-07'),
(10, 3, 1, 'belum',   NULL),
(11, 3, 2, 'selesai', '2026-11-04'),
(12, 3, 3, 'selesai', '2026-11-06'),
(13, 3, 4, 'selesai', '2026-11-08'),
(14, 4, 2, 'selesai', '2026-11-07'),
(15, 4, 3, 'selesai', '2026-11-09'),
(16, 4, 5, 'belum',   NULL);

INSERT IGNORE INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$em7GUDqId2RJZ5kLSWURYu.pqhar/Omdv0k19iKJf8VBhUbGQFa22');