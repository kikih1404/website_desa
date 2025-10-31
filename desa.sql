-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table desa_situihang.admin
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `reset_token` varchar(64) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.admin: ~1 rows (approximately)
INSERT INTO `admin` (`id`, `username`, `password`, `email`, `reset_token`, `token_expiry`) VALUES
	(1, 'desa situhiang', '$2y$10$ykD0qtW0ELZ35WncQGgzgeB9HWwj60b2L/CJhjC5TLjcmwOi8MKR2', 'dsituhiang@gmail.com', NULL, NULL);

-- Dumping structure for table desa_situihang.apbd_belanja
CREATE TABLE IF NOT EXISTS `apbd_belanja` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `bidang` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` bigint DEFAULT '0',
  `persentase` decimal(5,2) DEFAULT '0.00',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.apbd_belanja: ~9 rows (approximately)
INSERT INTO `apbd_belanja` (`id`, `tahun`, `bidang`, `jumlah`, `persentase`) VALUES
	(1, '2024', 'Pemerintahan Desa', 200000000, 28.60),
	(2, '2024', 'Pembangunan Desa', 300000000, 42.90),
	(3, '2024', 'Pembinaan Kemasyarakatan', 100000000, 14.30),
	(4, '2024', 'Pemberdayaan Masyarakat', 100000000, 14.30),
	(9, '2025', 'bidang pemerintah desa', 974190987, 43.90),
	(10, '2025', 'bidang pembangunan desa', 1006334500, 43.35),
	(11, '2025', 'bidang pembinaan kemasyarakatan', 2150000, 0.10),
	(12, '2025', 'bidang pemberdayaan masyarakat', 43550000, 1.96),
	(13, '2025', 'bidang penanggulangan bencana, keaadan darurat dan mendesak', 192800000, 8.69);

-- Dumping structure for table desa_situihang.apbd_pendapatan
CREATE TABLE IF NOT EXISTS `apbd_pendapatan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `sumber` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` bigint DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.apbd_pendapatan: ~8 rows (approximately)
INSERT INTO `apbd_pendapatan` (`id`, `tahun`, `sumber`, `jumlah`) VALUES
	(1, '2024', 'Dana Desa', 500000000),
	(2, '2024', 'Bagi Hasil Pajak', 150000000),
	(3, '2024', 'Lain-lain', 100000000),
	(7, '2025', 'pendapatan asli desa (PAD)', 25400000),
	(8, '2025', 'dana desa (DD)', 1518520000),
	(9, '2025', 'dana bagi hasil pajak (DBHP)', 41757100),
	(10, '2025', 'alokasi dana desa (ADD)', 807914000),
	(11, '2025', 'bantuan provinsi (PBP)', 130000000);

-- Dumping structure for table desa_situihang.apbd_summary
CREATE TABLE IF NOT EXISTS `apbd_summary` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `pendapatan` bigint DEFAULT '0',
  `belanja` bigint DEFAULT '0',
  `penerimaan` bigint DEFAULT '0',
  `pengeluaran` bigint DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.apbd_summary: ~2 rows (approximately)
INSERT INTO `apbd_summary` (`id`, `tahun`, `pendapatan`, `belanja`, `penerimaan`, `pengeluaran`, `created_at`) VALUES
	(1, '2024', 750000000, 700000000, 100000000, 80000000, '2025-09-21 05:20:03'),
	(2, '2025', 0, 0, 120000000, 100000000, '2025-09-21 05:20:03');

-- Dumping structure for table desa_situihang.berita
CREATE TABLE IF NOT EXISTS `berita` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `isi` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_general_ci DEFAULT 'Umum',
  `tanggal` datetime DEFAULT CURRENT_TIMESTAMP,
  `penulis` varchar(100) COLLATE utf8mb4_general_ci DEFAULT 'Admin',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.berita: ~20 rows (approximately)
INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `kategori`, `tanggal`, `penulis`) VALUES
	(1, 'Festival Desa Meriah', 'Warga Desa Situihang menggelar festival tahunan dengan berbagai lomba dan hiburan rakyat.', 'festival.jpg', 'Kegiatan', '2025-09-01 10:00:00', 'Admin'),
	(2, 'Gotong Royong Bersama', 'Warga bergotong royong membersihkan saluran irigasi menjelang musim tanam.', 'gotong.jpg', 'Kegiatan', '2025-09-05 08:30:00', 'Admin'),
	(3, 'Pelatihan UMKM Desa', 'Pelatihan pengembangan usaha kecil menengah diikuti 50 warga desa.', 'umkm.jpg', 'Ekonomi', '2025-08-15 14:00:00', 'Admin'),
	(4, 'Pembangunan Jalan Baru', 'Proyek pembangunan jalan desa sepanjang 2 km resmi dimulai.', 'jalan.jpg', 'Infrastruktur', '2025-07-20 09:00:00', 'Admin'),
	(5, 'Posyandu Balita', 'Kegiatan posyandu rutin dilakukan untuk memantau kesehatan balita.', 'posyandu.jpg', 'Kesehatan', '2025-09-08 08:00:00', 'Admin'),
	(6, 'Lomba Voli Antar RT', 'Turnamen voli antar RT digelar untuk mempererat persaudaraan warga.', 'voli.jpg', 'Olahraga', '2025-06-11 16:00:00', 'Admin'),
	(7, 'Bazar Ramadan', 'Bazar murah Ramadan di lapangan desa ramai dikunjungi warga.', 'bazar.jpg', 'Ekonomi', '2025-03-28 17:00:00', 'Admin'),
	(8, 'Panen Raya Padi', 'Petani desa mengadakan panen raya padi dengan hasil melimpah.', 'panen.jpg', 'Pertanian', '2025-04-02 07:30:00', 'Admin'),
	(9, 'Pelatihan Digital Marketing', 'Warga desa diberikan pelatihan pemasaran digital untuk UMKM.', 'digital.jpg', 'Ekonomi', '2025-05-10 13:00:00', 'Admin'),
	(10, 'Senam Pagi Bersama', 'Kegiatan senam pagi massal diikuti ratusan warga desa.', 'senam.jpg', 'Olahraga', '2025-02-12 06:00:00', 'Admin'),
	(11, 'Pentas Seni Anak Sekolah', 'Siswa SD menampilkan tari tradisional dan drama lokal.', 'seni.jpg', 'Pendidikan', '2025-06-25 19:00:00', 'Admin'),
	(12, 'Pelatihan Menjahit', 'Pelatihan menjahit diberikan kepada ibu rumah tangga untuk meningkatkan keterampilan.', 'menjahit.jpg', 'Ekonomi', '2025-08-05 09:00:00', 'Admin'),
	(13, 'Kerja Bakti Masjid', 'Warga membersihkan masjid menjelang bulan Ramadan.', 'masjid.jpg', 'Kegiatan', '2025-03-10 15:00:00', 'Admin'),
	(14, 'Turnamen Sepak Bola Desa', 'Turnamen sepak bola antar dusun berlangsung meriah.', 'sepakbola.jpg', 'Olahraga', '2025-04-18 15:30:00', 'Admin'),
	(15, 'Vaksinasi Gratis', 'Dinas kesehatan memberikan layanan vaksinasi gratis di balai desa.', 'vaksin.jpg', 'Kesehatan', '2025-05-22 09:30:00', 'Admin'),
	(16, 'Pengajian Akbar', 'Pengajian akbar dihadiri oleh ustadz kondang dari kota.', 'pengajian.jpg', 'Keagamaan', '2025-01-15 18:30:00', 'Admin'),
	(17, 'Peresmian Jembatan Desa', 'Jembatan penghubung antar dusun resmi digunakan.', 'jembatan.jpg', 'Infrastruktur', '2025-02-25 11:00:00', 'Admin'),
	(18, 'Festival Kuliner Tradisional', 'Berbagai makanan khas daerah ditampilkan dalam festival kuliner.', 'kuliner.jpg', 'Budaya', '2025-07-05 10:30:00', 'Admin'),
	(19, 'Pameran Kerajinan Tangan', 'Kerajinan lokal dipamerkan dalam acara khusus di balai desa.', 'kerajinan.jpg', 'Ekonomi', '2025-08-18 14:00:00', 'Admin'),
	(20, 'Donor Darah Massal', 'PMI bekerja sama dengan desa mengadakan kegiatan donor darah.', 'donor.jpg', 'Kesehatan', '2025-09-02 09:00:00', 'Admin');

-- Dumping structure for table desa_situihang.dusun_stats
CREATE TABLE IF NOT EXISTS `dusun_stats` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_dusun` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.dusun_stats: ~3 rows (approximately)
INSERT INTO `dusun_stats` (`id`, `nama_dusun`, `jumlah`) VALUES
	(1, 'Dusun I', 500),
	(2, 'Dusun II', 600),
	(3, 'Dusun III', 400);

-- Dumping structure for table desa_situihang.galeri
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) NOT NULL,
  `keterangan` text,
  `tipe` enum('foto','video') NOT NULL DEFAULT 'foto',
  `file` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table desa_situihang.galeri: ~10 rows (approximately)
INSERT INTO `galeri` (`id`, `judul`, `keterangan`, `tipe`, `file`, `link`, `tanggal`) VALUES
	(1, 'Festival Desa 2025', 'Kegiatan tahunan festival desa yang meriah.', 'foto', 'festival_desa.jpg', NULL, '2025-09-01 10:30:00'),
	(2, 'Senam Pagi Bersama', 'Warga berkumpul untuk olahraga rutin tiap minggu.', 'foto', 'senam_pagi.png', NULL, '2025-09-02 07:00:00'),
	(3, 'Lomba Panjat Pinang', 'Perayaan HUT RI dengan lomba panjat pinang.', 'foto', 'panjat_pinang.jpeg', NULL, '2025-08-17 14:00:00'),
	(4, 'Video Profil Desa', 'Video singkat memperkenalkan potensi desa.', 'video', 'profil_desa.mp4', NULL, '2025-08-20 09:15:00'),
	(5, 'Gotong Royong Bersih Desa', 'Kegiatan kerja bakti membersihkan lingkungan.', 'foto', 'gotong_royong.jpg', NULL, '2025-08-25 08:00:00'),
	(6, 'Pelatihan UMKM Desa', 'Pelatihan untuk meningkatkan keterampilan UMKM.', 'foto', 'pelatihan_umkm.png', NULL, '2025-08-28 13:45:00'),
	(7, 'Video Dokumentasi Festival', 'Dokumentasi video acara festival desa 2025.', 'video', 'festival_desa.mp4', NULL, '2025-09-01 18:00:00'),
	(8, 'Wisata Alam Desa', 'Panorama indah destinasi wisata alam desa.', 'foto', 'wisata_alam.jpeg', NULL, '2025-09-03 16:20:00'),
	(9, 'Turnamen Sepak Bola Antar RT', 'Kompetisi antar RT untuk mempererat persaudaraan.', 'foto', 'turnamen_sepakbola.jpg', NULL, '2025-09-05 15:00:00'),
	(10, 'Video Tari Tradisional', 'Pertunjukan tari tradisional khas desa.', 'video', 'tari_tradisional.mp4', NULL, '2025-09-07 20:10:00'),
	(11, 'contoh', 'percobaan', 'foto', '1758022581_kelebihan-dan-kekurangan-topologi-star-e1576330425535.jpg', '', '2025-09-16 18:36:21');

-- Dumping structure for table desa_situihang.kontak_pesan
CREATE TABLE IF NOT EXISTS `kontak_pesan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `subjek` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_kirim` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.kontak_pesan: ~0 rows (approximately)

-- Dumping structure for table desa_situihang.letak_geografis
CREATE TABLE IF NOT EXISTS `letak_geografis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `deskripsi` text NOT NULL,
  `link_maps` varchar(500) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table desa_situihang.letak_geografis: ~0 rows (approximately)

-- Dumping structure for table desa_situihang.pekerjaan_stats
CREATE TABLE IF NOT EXISTS `pekerjaan_stats` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jenis_pekerjaan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.pekerjaan_stats: ~5 rows (approximately)
INSERT INTO `pekerjaan_stats` (`id`, `jenis_pekerjaan`, `jumlah`) VALUES
	(1, 'Petani', 300),
	(2, 'Pedagang', 120),
	(3, 'Guru', 35),
	(4, 'Karyawan Swasta', 250),
	(5, 'Pelajar/Mahasiswa', 400);

-- Dumping structure for table desa_situihang.pendidikan_stats
CREATE TABLE IF NOT EXISTS `pendidikan_stats` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jenjang` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.pendidikan_stats: ~7 rows (approximately)
INSERT INTO `pendidikan_stats` (`id`, `jenjang`, `jumlah`) VALUES
	(1, 'Tidak Sekolah', 50),
	(2, 'SD', 400),
	(3, 'SMP', 350),
	(4, 'SMA', 450),
	(5, 'D3', 70),
	(6, 'S1', 120),
	(7, 'S2', 20);

-- Dumping structure for table desa_situihang.penduduk
CREATE TABLE IF NOT EXISTS `penduduk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `total` int DEFAULT '0',
  `laki` int DEFAULT '0',
  `perempuan` int DEFAULT '0',
  `kk` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.penduduk: ~0 rows (approximately)
INSERT INTO `penduduk` (`id`, `tahun`, `total`, `laki`, `perempuan`, `kk`) VALUES
	(1, '2025', 7698, 3891, 3807, 2576);

-- Dumping structure for table desa_situihang.pengaturan_desa
CREATE TABLE IF NOT EXISTS `pengaturan_desa` (
  `id` int NOT NULL,
  `nama_desa` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi_singkat` text COLLATE utf8mb4_general_ci,
  `alamat_singkat` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alamat_lengkap` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_facebook` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_instagram` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_whatsapp` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `embed_peta` text COLLATE utf8mb4_general_ci,
  `pembuat` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.pengaturan_desa: ~1 rows (approximately)
INSERT INTO `pengaturan_desa` (`id`, `nama_desa`, `deskripsi_singkat`, `alamat_singkat`, `alamat_lengkap`, `telepon`, `email`, `link_facebook`, `link_instagram`, `link_whatsapp`, `embed_peta`, `pembuat`, `updated_at`) VALUES
	(1, 'Desa Situihang', 'Desa yang cerah dan bersahabat, menuju masyarakat yang sejahtera, adil, dan makmur.', 'Kec. Pagelaran, Kab. Cianjur, Jawa Barat', 'Jl. Raya Situihang No. 123', '085724844653', 'dsituhiang@gmail.com', 'https://facebook.com/desasituihang', 'https://instagram.com/desasituihang', 'https://wa.me/6285724844653', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d114683.62115565722!2d107.23280465206498!3d-7.1084561591711815!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68609a20c86223%3A0xe08e9708e1cb4153!2sSituhiang%2C%20Kec.%20Pagelaran%2C%20Kabupaten%20Cianjur%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1758801723133!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade', 'KIKIH KURNIAWAN', '2025-09-26 17:42:20');

-- Dumping structure for table desa_situihang.perangkat_desa
CREATE TABLE IF NOT EXISTS `perangkat_desa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jabatan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.perangkat_desa: ~7 rows (approximately)
INSERT INTO `perangkat_desa` (`id`, `nama`, `jabatan`, `foto`) VALUES
	(1, 'ARIFIN HIDAYAT, S.IP', 'Kepala Desa', '1758800021_IMG-20250911-WA0020.jpg'),
	(2, 'SUMARNO, S.Pd', 'Sekertaris Desa', '1758883334_IMG-20250911-WA0018.jpg'),
	(3, 'BADRUTAMAN, SE', 'Kaur Keuangan', '1758883442_IMG-20250911-WA0021.jpg'),
	(4, 'ILYAS TOHA NURJAMAN', 'Kaur Perencanaan', '1758883515_IMG-20250911-WA0022.jpg'),
	(5, 'SAMSUL, SE', 'Kasi Kersa', '1758883609_IMG-20250911-WA0023.jpg'),
	(6, 'H. RAMDANI ISKANDAR, S.Pd.I', 'Kasi Pelayanan', '1758883678_IMG-20250911-WA0024.jpg'),
	(7, 'SUGILAR', 'Kaur Umum', '1758883965_IMG-20250911-WA0019.jpg');

-- Dumping structure for table desa_situihang.perkawinan_stats
CREATE TABLE IF NOT EXISTS `perkawinan_stats` (
  `id` int NOT NULL AUTO_INCREMENT,
  `status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.perkawinan_stats: ~4 rows (approximately)
INSERT INTO `perkawinan_stats` (`id`, `status`, `jumlah`) VALUES
	(1, 'Belum Kawin', 520),
	(2, 'Kawin', 850),
	(3, 'Cerai Hidup', 40),
	(4, 'Cerai Mati', 90);

-- Dumping structure for table desa_situihang.peta_administratif
CREATE TABLE IF NOT EXISTS `peta_administratif` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) NOT NULL,
  `file_peta` varchar(255) NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table desa_situihang.peta_administratif: ~0 rows (approximately)

-- Dumping structure for table desa_situihang.potensi_desa
CREATE TABLE IF NOT EXISTS `potensi_desa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.potensi_desa: ~2 rows (approximately)
INSERT INTO `potensi_desa` (`id`, `judul`, `deskripsi`, `gambar`) VALUES
	(1, 'Pertanian Padi', 'Desa Situihang memiliki lahan pertanian padi yang luas dan produktif.', 'padi.jpg'),
	(2, 'Kerajinan Anyaman Bambu', 'Warga desa membuat kerajinan bambu sebagai potensi ekonomi.', 'bambu.jpg');

-- Dumping structure for table desa_situihang.profil_desa
CREATE TABLE IF NOT EXISTS `profil_desa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_desa` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_kepala` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sambutan` text COLLATE utf8mb4_general_ci,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.profil_desa: ~0 rows (approximately)
INSERT INTO `profil_desa` (`id`, `nama_desa`, `nama_kepala`, `sambutan`, `foto`, `updated_at`) VALUES
	(1, 'DESA SITUHIANG', 'ARIFIN HIDAYAT, S.IP', 'Selamat datang di website resmi Desa Situihang. Semoga website ini bermanfaat untuk masyarakat.', '1757774656_pak kades.jpg', '2025-09-13 14:44:16');

-- Dumping structure for table desa_situihang.struktur_organisasi
CREATE TABLE IF NOT EXISTS `struktur_organisasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) NOT NULL,
  `file_struktur` varchar(255) NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table desa_situihang.struktur_organisasi: ~1 rows (approximately)
INSERT INTO `struktur_organisasi` (`id`, `judul`, `file_struktur`, `updated_at`) VALUES
	(2, 'Struktur Organisasi Desa Situhiang', '1758801945_Screenshot 2025-09-25 190510.png', '2025-09-25 12:05:45');

-- Dumping structure for table desa_situihang.umkm
CREATE TABLE IF NOT EXISTS `umkm` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `harga` decimal(15,2) DEFAULT '0.00',
  `nama_penjual` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kontak_penjual` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.umkm: ~2 rows (approximately)
INSERT INTO `umkm` (`id`, `nama_produk`, `deskripsi`, `harga`, `nama_penjual`, `kontak_penjual`, `gambar`) VALUES
	(1, 'Keripik Pisang', 'Keripik pisang khas Desa Situihang.', 15000.00, NULL, NULL, 'keripik.jpg'),
	(2, 'Kopi Desa Situihang', 'Kopi asli Desa Situihang yang nikmat.', 25000.00, NULL, NULL, 'kopi.jpg');

-- Dumping structure for table desa_situihang.umur_stats
CREATE TABLE IF NOT EXISTS `umur_stats` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kelompok_umur` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `laki` int NOT NULL,
  `perempuan` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.umur_stats: ~18 rows (approximately)
INSERT INTO `umur_stats` (`id`, `kelompok_umur`, `laki`, `perempuan`) VALUES
	(1, '0-4', 36, 42),
	(2, '5-9', 139, 129),
	(3, '10-14', 108, 133),
	(4, '15-19', 82, 115),
	(5, '20-24', 109, 94),
	(6, '25-29', 116, 92),
	(7, '30-34', 102, 103),
	(8, '35-39', 67, 77),
	(9, '40-44', 75, 62),
	(10, '45-49', 62, 50),
	(11, '50-54', 50, 54),
	(12, '55-59', 49, 50),
	(13, '60-64', 37, 50),
	(14, '65-69', 34, 56),
	(15, '70-74', 12, 12),
	(16, '75-79', 20, 24),
	(17, '80-84', 8, 28),
	(18, '85+', 20, 12);

-- Dumping structure for table desa_situihang.visi_misi
CREATE TABLE IF NOT EXISTS `visi_misi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table desa_situihang.visi_misi: ~0 rows (approximately)

-- Dumping structure for table desa_situihang.wisata
CREATE TABLE IF NOT EXISTS `wisata` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table desa_situihang.wisata: ~0 rows (approximately)
INSERT INTO `wisata` (`id`, `nama`, `deskripsi`, `gambar`, `tanggal`) VALUES
	(1, 'Curug Situihang', 'Air terjun alami dengan panorama indah di Desa Situihang.', 'curug.jpg', '2025-09-09');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
