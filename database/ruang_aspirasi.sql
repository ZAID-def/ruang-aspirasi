-- Ruang Aspirasi SMK IT Baitul Aziz Majalaya
-- Struktur 24 tabel + data simulasi seimbang: 8 akun x 4 aspirasi = 32 aspirasi, 6 per unit, 24 pilihan lokasi. Kata sandi semua akun demo: aspirasi
-- Impor lewat phpMyAdmin: tab Import > pilih file ini > Kirim. Database ruang_aspirasi dibuat otomatis.

CREATE DATABASE IF NOT EXISTS `ruang_aspirasi` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ruang_aspirasi`;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `aspirasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aspirasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_tiket` varchar(20) NOT NULL,
  `subkategori_id` bigint(20) unsigned NOT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `urgensi` enum('Tinggi','Sedang','Rendah') NOT NULL,
  `status` enum('Diajukan','Perlu Klarifikasi','Diverifikasi','Ditolak','Ditugaskan','Diproses','Menunggu Keputusan','Dieskalasi','Selesai','Ditutup') NOT NULL DEFAULT 'Diajukan',
  `anonim` tinyint(1) NOT NULL DEFAULT 0,
  `unit_id` bigint(20) unsigned DEFAULT NULL,
  `tenggat` datetime DEFAULT NULL,
  `status_sebelum_eskalasi` enum('Diajukan','Perlu Klarifikasi','Diverifikasi','Ditolak','Ditugaskan','Diproses','Menunggu Keputusan','Dieskalasi','Selesai','Ditutup') DEFAULT NULL,
  `pernah_dieskalasi` tinyint(1) NOT NULL DEFAULT 0,
  `waktu_diverifikasi` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `waktu_ditutup` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `aspirasi_kode_tiket_unique` (`kode_tiket`),
  KEY `aspirasi_subkategori_id_foreign` (`subkategori_id`),
  KEY `aspirasi_unit_id_foreign` (`unit_id`),
  KEY `aspirasi_status_index` (`status`),
  KEY `aspirasi_tenggat_index` (`tenggat`),
  CONSTRAINT `aspirasi_subkategori_id_foreign` FOREIGN KEY (`subkategori_id`) REFERENCES `subkategori` (`id`),
  CONSTRAINT `aspirasi_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `unit` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `aspirasi` WRITE;
/*!40000 ALTER TABLE `aspirasi` DISABLE KEYS */;
INSERT INTO `aspirasi` VALUES
(1,'ASP-2610-0001',1,'Kipas angin kelas XI RPL 2 mati','Dua kipas angin di kelas XI RPL 2 tidak berputar sejak Senin. Kelas terasa sangat panas setelah pukul 10.','Gedung A, ruang 204','Sedang','Ditutup',0,1,NULL,NULL,0,'2026-10-19 09:00:00','2026-10-22 10:00:00','2026-10-22 13:00:00','2026-10-19 08:00:00','2026-10-22 13:00:00'),
(2,'ASP-2610-0002',17,'Wi-Fi ruang guru putus-putus','Koneksi Wi-Fi di ruang guru sering terputus setiap 10–15 menit sehingga pengisian nilai daring terganggu.','Ruang guru lantai 1','Sedang','Ditutup',0,3,NULL,NULL,0,'2026-10-19 09:10:00','2026-10-22 10:10:00','2026-10-22 13:10:00','2026-10-19 08:10:00','2026-10-22 13:10:00'),
(3,'ASP-2610-0003',14,'Format surat tugas belum seragam','Setiap bagian memakai format surat tugas yang berbeda sehingga sering dikembalikan oleh dinas.','Tata usaha','Rendah','Ditutup',0,2,NULL,NULL,0,'2026-10-19 09:20:00','2026-10-22 10:20:00','2026-10-22 13:20:00','2026-10-19 08:20:00','2026-10-22 13:20:00'),
(4,'ASP-2610-0004',25,'Usulan jadwal piket ruang guru bergilir','Usul agar kebersihan dan kerapian ruang guru dijadwalkan bergilir per rumpun mata pelajaran.','Ruang guru','Rendah','Ditutup',0,4,NULL,NULL,0,'2026-10-19 09:30:00','2026-10-22 10:30:00','2026-10-22 13:30:00','2026-10-19 08:30:00','2026-10-22 13:30:00'),
(5,'ASP-2610-0005',26,'Informasi dinas sering terlambat sampai','Informasi dari dinas sering baru diteruskan satu-dua hari kemudian lewat grup pesan yang terlalu ramai.','—','Rendah','Ditutup',0,4,NULL,NULL,0,'2026-10-29 09:31:00','2026-11-04 10:31:00','2026-11-16 10:04:00','2026-10-29 08:31:00','2026-11-16 10:04:00'),
(6,'ASP-2611-0006',2,'Atap lab TKJ bocor saat hujan','Atap di atas meja praktik lab TKJ bocor saat hujan deras sehingga perangkat harus ditutup plastik.','Lab TKJ, gedung B','Sedang','Dieskalasi',0,1,'2026-11-19 09:04:00','Diproses',1,'2026-11-10 09:04:00',NULL,NULL,'2026-11-10 08:04:00','2026-11-20 08:01:00'),
(7,'ASP-2611-0007',17,'Internet lab komputer 1 mati','Internet di lab komputer 1 mati sejak pagi sehingga praktik siswa terganggu.','Lab komputer 1','Sedang','Dieskalasi',0,3,'2026-11-19 09:14:00','Diproses',1,'2026-11-10 09:14:00',NULL,NULL,'2026-11-10 08:14:00','2026-11-20 08:01:00'),
(8,'ASP-2611-0008',16,'Pengembalian dana belanja kegiatan belum diproses','Nota belanja kegiatan bulan lalu sudah diserahkan tetapi dana talangan belum dikembalikan.','Tata usaha, bagian keuangan','Sedang','Dieskalasi',0,2,'2026-11-19 09:24:00','Diproses',1,'2026-11-10 09:24:00',NULL,NULL,'2026-11-10 08:24:00','2026-11-20 08:01:00'),
(9,'ASP-2611-0009',27,'Dugaan penggunaan fasilitas sekolah untuk kepentingan pribadi','Fasilitas lab dipakai di luar jam sekolah untuk kegiatan berbayar tanpa izin tertulis.','—','Sedang','Dieskalasi',1,4,'2026-11-19 09:35:00','Diproses',1,'2026-11-10 09:35:00',NULL,NULL,'2026-11-10 08:35:00','2026-11-20 08:01:00'),
(10,'ASP-2611-0010',26,'Usulan lomba kebersihan kelas antarsiswa','Usul diadakan lomba kebersihan kelas antarsiswa setiap bulan untuk menjaga kebersihan.','Seluruh kelas','Rendah','Ditolak',0,NULL,NULL,NULL,0,NULL,NULL,NULL,'2026-11-18 09:10:00','2026-11-18 10:40:00'),
(11,'ASP-2611-0011',6,'Menu kantin kurang bervariasi','Menu makanan di kantin hampir sama setiap hari dan pilihan makanan sehat masih sedikit.','Kantin','Rendah','Ditolak',1,NULL,NULL,NULL,0,NULL,NULL,NULL,'2026-11-18 09:11:00','2026-11-18 10:41:00'),
(12,'ASP-2611-0012',2,'Kursi lab praktik banyak yang patah','Sekitar 15 kursi di lab praktik RPL patah kaki atau sandarannya, sebagian siswa berdiri saat praktik.','Lab RPL','Sedang','Selesai',1,1,NULL,NULL,0,'2026-11-20 09:01:00','2026-11-27 11:01:00',NULL,'2026-11-20 08:01:00','2026-11-27 11:01:00'),
(13,'ASP-2611-0013',18,'Proyektor ruang X TKJ 1 buram','Gambar proyektor sangat buram dan berwarna kekuningan sehingga materi presentasi sulit dibaca.','Gedung B, ruang 105','Sedang','Selesai',0,3,NULL,NULL,0,'2026-11-20 09:11:00','2026-11-27 11:11:00',NULL,'2026-11-20 08:11:00','2026-11-27 11:11:00'),
(14,'ASP-2611-0014',15,'Data kepangkatan di sistem sekolah tidak sesuai','Data riwayat kepangkatan di sistem sekolah tidak sesuai dengan SK terakhir yang sudah diserahkan.','Tata usaha','Rendah','Selesai',1,2,NULL,NULL,0,'2026-11-20 09:21:00','2026-11-27 11:21:00',NULL,'2026-11-20 08:21:00','2026-11-27 11:21:00'),
(15,'ASP-2611-0015',24,'Pembagian shift kebersihan dirasa tidak adil','Pembagian shift sore dan hari Sabtu selalu diberikan kepada orang yang sama sejak tiga bulan terakhir.','—','Sedang','Selesai',0,4,NULL,NULL,0,'2026-11-20 09:32:00','2026-11-27 11:32:00',NULL,'2026-11-20 08:32:00','2026-11-27 11:32:00'),
(16,'ASP-2611-0016',4,'AC ruang guru perlu diganti','AC ruang guru sudah tidak dingin meski sudah diservis dua kali dalam enam bulan terakhir.','Ruang guru lantai 1','Rendah','Menunggu Keputusan',0,1,'2026-12-11 09:05:00',NULL,0,'2026-11-23 09:05:00',NULL,NULL,'2026-11-23 08:05:00','2026-11-25 10:05:00'),
(17,'ASP-2611-0017',18,'Perlu tambahan komputer lab multimedia','Delapan komputer lab multimedia sudah tidak bisa menjalankan aplikasi desain yang dipakai praktik.','Lab multimedia','Sedang','Menunggu Keputusan',0,3,'2026-12-02 09:15:00',NULL,0,'2026-11-23 09:15:00',NULL,NULL,'2026-11-23 08:15:00','2026-11-25 10:15:00'),
(18,'ASP-2611-0018',22,'Usulan ruang laktasi untuk pegawai','Belum ada ruang khusus untuk pegawai yang menyusui; selama ini memakai ruang UKS bergantian dengan siswa.','Gedung A','Rendah','Menunggu Keputusan',0,2,'2026-12-11 09:25:00',NULL,0,'2026-11-23 09:25:00',NULL,NULL,'2026-11-23 08:25:00','2026-11-25 10:25:00'),
(19,'ASP-2611-0019',3,'Air toilet guru lantai 2 mati','Air di toilet guru lantai 2 tidak mengalir sejak pagi sehingga toilet tidak bisa dipakai.','Gedung A lantai 2','Sedang','Diproses',0,1,'2026-12-03 09:02:00',NULL,0,'2026-11-24 09:02:00',NULL,NULL,'2026-11-24 08:02:00','2026-11-25 08:02:00'),
(20,'ASP-2611-0020',19,'Akun e-rapor wali kelas tidak bisa masuk','Tiga wali kelas tidak bisa masuk ke e-rapor sejak pembaruan sistem kemarin.','Ruang TU','Rendah','Diproses',1,3,'2026-12-14 09:12:00',NULL,0,'2026-11-24 09:12:00',NULL,NULL,'2026-11-24 08:12:00','2026-11-25 08:12:00'),
(21,'ASP-2611-0021',16,'Uang transport pendamping PKL belum cair','Uang transport pendampingan PKL bulan lalu belum dibayarkan kepada pegawai pendamping.','Tata usaha, bagian keuangan','Sedang','Diproses',0,2,'2026-12-03 09:22:00',NULL,0,'2026-11-24 09:22:00',NULL,NULL,'2026-11-24 08:22:00','2026-11-25 08:22:00'),
(22,'ASP-2611-0022',23,'Kelebihan jam kerja saat kegiatan belum diperhitungkan','Jam kerja tambahan saat kegiatan akhir pekan belum pernah diperhitungkan sebagai lembur atau pengganti hari.','—','Sedang','Diproses',1,4,'2026-12-03 09:33:00',NULL,0,'2026-11-24 09:33:00',NULL,NULL,'2026-11-24 08:33:00','2026-11-25 08:33:00'),
(23,'ASP-2611-0023',5,'Debu menumpuk di perpustakaan','Rak dan meja baca perpustakaan berdebu tebal, beberapa guru bersin saat mencari buku.','Perpustakaan','Rendah','Ditugaskan',0,1,'2026-12-15 09:03:00',NULL,0,'2026-11-25 09:03:00',NULL,NULL,'2026-11-25 08:03:00','2026-11-25 09:33:00'),
(24,'ASP-2611-0024',18,'Komputer layanan TU sangat lambat','Komputer di meja layanan tata usaha butuh lebih dari lima menit untuk menyala dan sering macet saat mencetak.','Ruang TU','Sedang','Ditugaskan',0,3,'2026-12-04 09:13:00',NULL,0,'2026-11-25 09:13:00',NULL,NULL,'2026-11-25 08:13:00','2026-11-25 09:43:00'),
(25,'ASP-2611-0025',21,'Usulan pelatihan pembuatan soal HOTS','Usul diadakan pelatihan internal pembuatan soal HOTS sebelum penilaian akhir semester.','Aula','Rendah','Ditugaskan',0,2,'2026-12-15 09:23:00',NULL,0,'2026-11-25 09:23:00',NULL,NULL,'2026-11-25 08:23:00','2026-11-25 09:53:00'),
(26,'ASP-2611-0026',25,'Usulan SOP izin keluar pada jam kerja','Belum ada prosedur tertulis untuk izin keluar sekolah pada jam kerja sehingga pencatatannya berbeda-beda.','—','Rendah','Ditugaskan',0,4,'2026-12-15 09:34:00',NULL,0,'2026-11-25 09:34:00',NULL,NULL,'2026-11-25 08:34:00','2026-11-25 10:04:00'),
(27,'ASP-2611-0027',9,'Laptop inventaris hilang dari ruang rapat','Satu laptop inventaris yang ditinggal di ruang rapat setelah rapat sore tidak ditemukan keesokan harinya.','Ruang rapat','Sedang','Perlu Klarifikasi',1,NULL,'2026-11-27 09:12:00',NULL,0,NULL,NULL,NULL,'2026-11-26 09:12:00','2026-11-26 10:42:00'),
(28,'ASP-2611-0028',15,'Berkas kenaikan gaji berkala belum diproses','Berkas kenaikan gaji berkala saya belum diproses meski sudah diserahkan.','Tata usaha','Rendah','Perlu Klarifikasi',0,NULL,'2026-11-27 09:13:00',NULL,0,NULL,NULL,NULL,'2026-11-26 09:13:00','2026-11-26 10:43:00'),
(29,'ASP-2611-0029',8,'Kunci lab jaringan sering hilang','Kunci lab jaringan sering tidak ada di tempatnya sehingga praktik terlambat dimulai.','Lab jaringan','Sedang','Diverifikasi',0,NULL,'2026-12-08 09:44:00',NULL,0,'2026-11-27 09:44:00',NULL,NULL,'2026-11-26 09:44:00','2026-11-27 09:44:00'),
(30,'ASP-2611-0030',1,'Meja guru di kelas XII TKJ goyang','Meja guru di kelas XII TKJ 2 goyang dan salah satu lacinya lepas.','Gedung B, ruang 201','Sedang','Diverifikasi',0,NULL,'2026-12-08 09:45:00',NULL,0,'2026-11-27 09:45:00',NULL,NULL,'2026-11-26 09:45:00','2026-11-27 09:45:00'),
(31,'ASP-2611-0031',7,'Taman depan sekolah tidak terawat','Rumput taman depan sudah tinggi dan beberapa tanaman hias mati sehingga kesan pertama sekolah kurang baik.','Taman depan','Rendah','Diajukan',1,NULL,'2026-12-01 14:07:00',NULL,0,NULL,NULL,NULL,'2026-11-30 14:07:22','2026-11-30 14:07:22'),
(32,'ASP-2611-0032',12,'Retakan di dinding tangga gedung B','Muncul retakan memanjang sekitar satu meter di dinding tangga gedung B antara lantai 1 dan 2.','Tangga gedung B','Tinggi','Diajukan',0,NULL,'2026-12-01 10:47:00',NULL,0,NULL,NULL,NULL,'2026-11-30 14:47:22','2026-11-30 14:47:22');
/*!40000 ALTER TABLE `aspirasi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `aturan_sla`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aturan_sla` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `urgensi` enum('Tinggi','Sedang','Rendah') NOT NULL,
  `batas_verifikasi` smallint(5) unsigned NOT NULL,
  `satuan_verifikasi` enum('jam','hari') NOT NULL DEFAULT 'jam',
  `batas_penyelesaian` smallint(5) unsigned NOT NULL,
  `satuan_penyelesaian` enum('jam','hari') NOT NULL DEFAULT 'hari',
  `diubah_oleh` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `aturan_sla_urgensi_unique` (`urgensi`),
  KEY `aturan_sla_diubah_oleh_foreign` (`diubah_oleh`),
  CONSTRAINT `aturan_sla_diubah_oleh_foreign` FOREIGN KEY (`diubah_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `aturan_sla` WRITE;
/*!40000 ALTER TABLE `aturan_sla` DISABLE KEYS */;
INSERT INTO `aturan_sla` VALUES
(1,'Tinggi',4,'jam',2,'hari',NULL,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(2,'Sedang',1,'hari',7,'hari',NULL,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(3,'Rendah',1,'hari',14,'hari',NULL,'2026-11-30 15:17:20','2026-11-30 15:17:20');
/*!40000 ALTER TABLE `aturan_sla` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `identitas_penyampai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `identitas_penyampai` (
  `aspirasi_id` bigint(20) unsigned NOT NULL,
  `pengguna_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`aspirasi_id`),
  KEY `identitas_penyampai_pengguna_id_index` (`pengguna_id`),
  CONSTRAINT `identitas_penyampai_aspirasi_id_foreign` FOREIGN KEY (`aspirasi_id`) REFERENCES `aspirasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `identitas_penyampai_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `identitas_penyampai` WRITE;
/*!40000 ALTER TABLE `identitas_penyampai` DISABLE KEYS */;
INSERT INTO `identitas_penyampai` VALUES
(1,1),
(9,1),
(13,1),
(25,1),
(7,2),
(12,2),
(15,2),
(21,2),
(18,3),
(24,3),
(26,3),
(27,3),
(2,4),
(8,4),
(22,4),
(28,4),
(4,5),
(14,5),
(19,5),
(29,5),
(5,6),
(20,6),
(23,6),
(30,6),
(6,7),
(10,7),
(17,7),
(31,7),
(3,8),
(11,8),
(16,8),
(32,8);
/*!40000 ALTER TABLE `identitas_penyampai` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(3) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES
(1,'SAR','Sarana dan Prasarana','2026-11-30 15:17:20','2026-11-30 15:17:20'),
(2,'KBR','Kebersihan dan Lingkungan','2026-11-30 15:17:20','2026-11-30 15:17:20'),
(3,'AMN','Keamanan dan Keselamatan','2026-11-30 15:17:20','2026-11-30 15:17:20'),
(4,'ADM','Layanan Administrasi','2026-11-30 15:17:20','2026-11-30 15:17:20'),
(5,'TIK','Layanan Teknologi Informasi','2026-11-30 15:17:20','2026-11-30 15:17:20'),
(6,'KPG','Kepegawaian dan Kesejahteraan','2026-11-30 15:17:20','2026-11-30 15:17:20'),
(7,'TKB','Tata Kelola dan Kebijakan','2026-11-30 15:17:20','2026-11-30 15:17:20');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `lampiran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lampiran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `aspirasi_id` bigint(20) unsigned NOT NULL,
  `nama_berkas` varchar(200) NOT NULL,
  `path` varchar(255) NOT NULL,
  `jenis` varchar(60) NOT NULL,
  `ukuran` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lampiran_aspirasi_id_foreign` (`aspirasi_id`),
  CONSTRAINT `lampiran_aspirasi_id_foreign` FOREIGN KEY (`aspirasi_id`) REFERENCES `aspirasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `lampiran` WRITE;
/*!40000 ALTER TABLE `lampiran` DISABLE KEYS */;
INSERT INTO `lampiran` VALUES
(1,12,'foto_sar-02.jpg','lampiran/2026/11/e6b5b6ae-e4b8-48da-be20-38de758bed47.jpg','image/jpeg',8289,'2026-11-20 08:01:00','2026-11-20 08:01:00'),
(2,14,'foto_adm-02.jpg','lampiran/2026/11/097b2aa8-318a-49a6-baaa-941cb49cb8f0.jpg','image/jpeg',8289,'2026-11-20 08:21:00','2026-11-20 08:21:00'),
(3,16,'foto_sar-04.jpg','lampiran/2026/11/7dc644c1-0b42-479f-8a9b-6d87b7e69c98.jpg','image/jpeg',8289,'2026-11-23 08:05:00','2026-11-23 08:05:00'),
(4,18,'foto_kpg-03.jpg','lampiran/2026/11/89e89c51-5eb6-4d7f-b989-d2f8668a62d9.jpg','image/jpeg',8289,'2026-11-23 08:25:00','2026-11-23 08:25:00'),
(5,22,'foto_kpg-04.jpg','lampiran/2026/11/e0517c19-9b7b-4f10-a1be-344cd2b7086c.jpg','image/jpeg',8289,'2026-11-24 08:33:00','2026-11-24 08:33:00'),
(6,24,'foto_tik-02.jpg','lampiran/2026/11/20d9251e-2ea0-45c5-82fe-2560586cc6b8.jpg','image/jpeg',8289,'2026-11-25 08:13:00','2026-11-25 08:13:00'),
(7,30,'foto_sar-01.jpg','lampiran/2026/11/79259940-9b4e-4729-94cb-0090a076b55d.jpg','image/jpeg',8289,'2026-11-26 09:45:00','2026-11-26 09:45:00'),
(8,31,'foto_kbr-03.jpg','lampiran/2026/11/9ba5e2fa-9f6b-4fc3-ab27-0ebd839be564.jpg','image/jpeg',8289,'2026-11-30 14:07:22','2026-11-30 14:07:22');
/*!40000 ALTER TABLE `lampiran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `log_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_audit` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pengguna_id` bigint(20) unsigned DEFAULT NULL,
  `label` varchar(60) DEFAULT NULL,
  `peran` varchar(4) DEFAULT NULL,
  `aksi` varchar(255) NOT NULL,
  `objek` varchar(255) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `log_audit_pengguna_id_foreign` (`pengguna_id`),
  KEY `log_audit_waktu_index` (`waktu`),
  CONSTRAINT `log_audit_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=144 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `log_audit` WRITE;
/*!40000 ALTER TABLE `log_audit` DISABLE KEYS */;
INSERT INTO `log_audit` VALUES
(1,1,NULL,'P','Ajukan aspirasi','ASP-2610-0001',NULL,'2026-10-19 08:00:00'),
(2,4,NULL,'P','Ajukan aspirasi','ASP-2610-0002',NULL,'2026-10-19 08:10:00'),
(3,8,NULL,'P','Ajukan aspirasi','ASP-2610-0003',NULL,'2026-10-19 08:20:00'),
(4,5,NULL,'P','Ajukan aspirasi','ASP-2610-0004',NULL,'2026-10-19 08:30:00'),
(5,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2610-0001',NULL,'2026-10-19 09:00:00'),
(6,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2610-0002',NULL,'2026-10-19 09:10:00'),
(7,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2610-0003',NULL,'2026-10-19 09:20:00'),
(8,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2610-0001',NULL,'2026-10-19 09:30:00'),
(9,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2610-0004',NULL,'2026-10-19 09:30:00'),
(10,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2610-0002',NULL,'2026-10-19 09:40:00'),
(11,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2610-0003',NULL,'2026-10-19 09:50:00'),
(12,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2610-0004',NULL,'2026-10-19 10:00:00'),
(13,4,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2610-0001',NULL,'2026-10-20 08:00:00'),
(14,5,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2610-0002',NULL,'2026-10-20 08:10:00'),
(15,6,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2610-0003',NULL,'2026-10-20 08:20:00'),
(16,7,NULL,'PM','Ubah status Ditugaskan → Diproses','ASP-2610-0004',NULL,'2026-10-20 08:30:00'),
(17,4,NULL,'UN','Catat progres tindak lanjut','ASP-2610-0001',NULL,'2026-10-20 11:00:00'),
(18,5,NULL,'UN','Catat progres tindak lanjut','ASP-2610-0002',NULL,'2026-10-20 11:10:00'),
(19,6,NULL,'UN','Catat progres tindak lanjut','ASP-2610-0003',NULL,'2026-10-20 11:20:00'),
(20,7,NULL,'PM','Catat progres tindak lanjut','ASP-2610-0004',NULL,'2026-10-20 11:30:00'),
(21,4,NULL,'UN','Ubah status Diproses → Selesai','ASP-2610-0001',NULL,'2026-10-22 10:00:00'),
(22,5,NULL,'UN','Ubah status Diproses → Selesai','ASP-2610-0002',NULL,'2026-10-22 10:10:00'),
(23,6,NULL,'UN','Ubah status Diproses → Selesai','ASP-2610-0003',NULL,'2026-10-22 10:20:00'),
(24,7,NULL,'PM','Ubah status Diproses → Selesai','ASP-2610-0004',NULL,'2026-10-22 10:30:00'),
(25,1,NULL,'P','Ubah status Selesai → Ditutup','ASP-2610-0001',NULL,'2026-10-22 13:00:00'),
(26,4,NULL,'P','Ubah status Selesai → Ditutup','ASP-2610-0002',NULL,'2026-10-22 13:10:00'),
(27,8,NULL,'P','Ubah status Selesai → Ditutup','ASP-2610-0003',NULL,'2026-10-22 13:20:00'),
(28,5,NULL,'P','Ubah status Selesai → Ditutup','ASP-2610-0004',NULL,'2026-10-22 13:30:00'),
(29,6,NULL,'P','Ajukan aspirasi','ASP-2610-0005',NULL,'2026-10-29 08:31:00'),
(30,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2610-0005',NULL,'2026-10-29 09:31:00'),
(31,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2610-0005',NULL,'2026-10-29 10:01:00'),
(32,7,NULL,'PM','Ubah status Ditugaskan → Diproses','ASP-2610-0005',NULL,'2026-10-30 08:31:00'),
(33,7,NULL,'PM','Ubah status Diproses → Selesai','ASP-2610-0005',NULL,'2026-11-04 10:31:00'),
(34,7,NULL,'P','Ajukan aspirasi','ASP-2611-0006',NULL,'2026-11-10 08:04:00'),
(35,2,NULL,'P','Ajukan aspirasi','ASP-2611-0007',NULL,'2026-11-10 08:14:00'),
(36,4,NULL,'P','Ajukan aspirasi','ASP-2611-0008',NULL,'2026-11-10 08:24:00'),
(37,NULL,'Penyampai anonim','P','Ajukan aspirasi','ASP-2611-0009',NULL,'2026-11-10 08:35:00'),
(38,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0006',NULL,'2026-11-10 09:04:00'),
(39,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0007',NULL,'2026-11-10 09:14:00'),
(40,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0008',NULL,'2026-11-10 09:24:00'),
(41,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0006',NULL,'2026-11-10 09:34:00'),
(42,7,NULL,'PM','Ubah status Diajukan → Diverifikasi','ASP-2611-0009',NULL,'2026-11-10 09:35:00'),
(43,7,NULL,'PM','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0009',NULL,'2026-11-10 09:35:00'),
(44,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0007',NULL,'2026-11-10 09:44:00'),
(45,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0008',NULL,'2026-11-10 09:54:00'),
(46,4,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0006',NULL,'2026-11-11 08:04:00'),
(47,5,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0007',NULL,'2026-11-11 08:14:00'),
(48,6,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0008',NULL,'2026-11-11 08:24:00'),
(49,7,NULL,'PM','Ubah status Ditugaskan → Diproses','ASP-2611-0009',NULL,'2026-11-11 08:35:00'),
(50,NULL,'Sistem','SYS','Ubah status Selesai → Ditutup','ASP-2610-0005',NULL,'2026-11-16 10:04:00'),
(51,4,NULL,'UN','Catat progres tindak lanjut','ASP-2611-0006',NULL,'2026-11-16 10:04:00'),
(52,5,NULL,'UN','Catat progres tindak lanjut','ASP-2611-0007',NULL,'2026-11-16 10:14:00'),
(53,6,NULL,'UN','Catat progres tindak lanjut','ASP-2611-0008',NULL,'2026-11-16 10:24:00'),
(54,7,NULL,'PM','Catat progres tindak lanjut','ASP-2611-0009',NULL,'2026-11-16 10:35:00'),
(55,7,NULL,'P','Ajukan aspirasi','ASP-2611-0010',NULL,'2026-11-18 09:10:00'),
(56,NULL,'Penyampai anonim','P','Ajukan aspirasi','ASP-2611-0011',NULL,'2026-11-18 09:11:00'),
(57,3,NULL,'PG','Ubah status Diajukan → Ditolak','ASP-2611-0010',NULL,'2026-11-18 10:40:00'),
(58,3,NULL,'PG','Ubah status Diajukan → Ditolak','ASP-2611-0011',NULL,'2026-11-18 10:41:00'),
(59,NULL,'Sistem','SYS','Ubah status Diproses → Dieskalasi','ASP-2611-0006',NULL,'2026-11-20 08:01:00'),
(60,NULL,'Sistem','SYS','Ubah status Diproses → Dieskalasi','ASP-2611-0007',NULL,'2026-11-20 08:01:00'),
(61,NULL,'Sistem','SYS','Ubah status Diproses → Dieskalasi','ASP-2611-0008',NULL,'2026-11-20 08:01:00'),
(62,NULL,'Sistem','SYS','Ubah status Diproses → Dieskalasi','ASP-2611-0009',NULL,'2026-11-20 08:01:00'),
(63,NULL,'Penyampai anonim','P','Ajukan aspirasi','ASP-2611-0012',NULL,'2026-11-20 08:01:00'),
(64,1,NULL,'P','Ajukan aspirasi','ASP-2611-0013',NULL,'2026-11-20 08:11:00'),
(65,NULL,'Penyampai anonim','P','Ajukan aspirasi','ASP-2611-0014',NULL,'2026-11-20 08:21:00'),
(66,2,NULL,'P','Ajukan aspirasi','ASP-2611-0015',NULL,'2026-11-20 08:32:00'),
(67,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0012',NULL,'2026-11-20 09:01:00'),
(68,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0013',NULL,'2026-11-20 09:11:00'),
(69,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0014',NULL,'2026-11-20 09:21:00'),
(70,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0012',NULL,'2026-11-20 09:31:00'),
(71,7,NULL,'PM','Ubah status Diajukan → Diverifikasi','ASP-2611-0015',NULL,'2026-11-20 09:32:00'),
(72,7,NULL,'PM','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0015',NULL,'2026-11-20 09:32:00'),
(73,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0013',NULL,'2026-11-20 09:41:00'),
(74,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0014',NULL,'2026-11-20 09:51:00'),
(75,4,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0012',NULL,'2026-11-23 08:01:00'),
(76,8,NULL,'P','Ajukan aspirasi','ASP-2611-0016',NULL,'2026-11-23 08:05:00'),
(77,5,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0013',NULL,'2026-11-23 08:11:00'),
(78,7,NULL,'P','Ajukan aspirasi','ASP-2611-0017',NULL,'2026-11-23 08:15:00'),
(79,6,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0014',NULL,'2026-11-23 08:21:00'),
(80,3,NULL,'P','Ajukan aspirasi','ASP-2611-0018',NULL,'2026-11-23 08:25:00'),
(81,7,NULL,'PM','Ubah status Ditugaskan → Diproses','ASP-2611-0015',NULL,'2026-11-23 08:32:00'),
(82,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0016',NULL,'2026-11-23 09:05:00'),
(83,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0017',NULL,'2026-11-23 09:15:00'),
(84,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0018',NULL,'2026-11-23 09:25:00'),
(85,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0016',NULL,'2026-11-23 09:35:00'),
(86,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0017',NULL,'2026-11-23 09:45:00'),
(87,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0018',NULL,'2026-11-23 09:55:00'),
(88,5,NULL,'P','Ajukan aspirasi','ASP-2611-0019',NULL,'2026-11-24 08:02:00'),
(89,4,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0016',NULL,'2026-11-24 08:05:00'),
(90,NULL,'Penyampai anonim','P','Ajukan aspirasi','ASP-2611-0020',NULL,'2026-11-24 08:12:00'),
(91,5,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0017',NULL,'2026-11-24 08:15:00'),
(92,2,NULL,'P','Ajukan aspirasi','ASP-2611-0021',NULL,'2026-11-24 08:22:00'),
(93,6,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0018',NULL,'2026-11-24 08:25:00'),
(94,NULL,'Penyampai anonim','P','Ajukan aspirasi','ASP-2611-0022',NULL,'2026-11-24 08:33:00'),
(95,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0019',NULL,'2026-11-24 09:02:00'),
(96,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0020',NULL,'2026-11-24 09:12:00'),
(97,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0021',NULL,'2026-11-24 09:22:00'),
(98,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0019',NULL,'2026-11-24 09:32:00'),
(99,7,NULL,'PM','Ubah status Diajukan → Diverifikasi','ASP-2611-0022',NULL,'2026-11-24 09:33:00'),
(100,7,NULL,'PM','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0022',NULL,'2026-11-24 09:33:00'),
(101,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0020',NULL,'2026-11-24 09:42:00'),
(102,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0021',NULL,'2026-11-24 09:52:00'),
(103,4,NULL,'UN','Catat progres tindak lanjut','ASP-2611-0012',NULL,'2026-11-24 10:01:00'),
(104,5,NULL,'UN','Catat progres tindak lanjut','ASP-2611-0013',NULL,'2026-11-24 10:11:00'),
(105,6,NULL,'UN','Catat progres tindak lanjut','ASP-2611-0014',NULL,'2026-11-24 10:21:00'),
(106,7,NULL,'PM','Catat progres tindak lanjut','ASP-2611-0015',NULL,'2026-11-24 10:32:00'),
(107,4,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0019',NULL,'2026-11-25 08:02:00'),
(108,6,NULL,'P','Ajukan aspirasi','ASP-2611-0023',NULL,'2026-11-25 08:03:00'),
(109,5,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0020',NULL,'2026-11-25 08:12:00'),
(110,3,NULL,'P','Ajukan aspirasi','ASP-2611-0024',NULL,'2026-11-25 08:13:00'),
(111,6,NULL,'UN','Ubah status Ditugaskan → Diproses','ASP-2611-0021',NULL,'2026-11-25 08:22:00'),
(112,1,NULL,'P','Ajukan aspirasi','ASP-2611-0025',NULL,'2026-11-25 08:23:00'),
(113,7,NULL,'PM','Ubah status Ditugaskan → Diproses','ASP-2611-0022',NULL,'2026-11-25 08:33:00'),
(114,3,NULL,'P','Ajukan aspirasi','ASP-2611-0026',NULL,'2026-11-25 08:34:00'),
(115,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0023',NULL,'2026-11-25 09:03:00'),
(116,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0024',NULL,'2026-11-25 09:13:00'),
(117,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0025',NULL,'2026-11-25 09:23:00'),
(118,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0023',NULL,'2026-11-25 09:33:00'),
(119,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0026',NULL,'2026-11-25 09:34:00'),
(120,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0024',NULL,'2026-11-25 09:43:00'),
(121,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0025',NULL,'2026-11-25 09:53:00'),
(122,3,NULL,'PG','Ubah status Diverifikasi → Ditugaskan','ASP-2611-0026',NULL,'2026-11-25 10:04:00'),
(123,4,NULL,'UN','Ubah status Diproses → Menunggu Keputusan','ASP-2611-0016',NULL,'2026-11-25 10:05:00'),
(124,5,NULL,'UN','Ubah status Diproses → Menunggu Keputusan','ASP-2611-0017',NULL,'2026-11-25 10:15:00'),
(125,6,NULL,'UN','Ubah status Diproses → Menunggu Keputusan','ASP-2611-0018',NULL,'2026-11-25 10:25:00'),
(126,NULL,'Penyampai anonim','P','Ajukan aspirasi','ASP-2611-0027',NULL,'2026-11-26 09:12:00'),
(127,4,NULL,'P','Ajukan aspirasi','ASP-2611-0028',NULL,'2026-11-26 09:13:00'),
(128,5,NULL,'P','Ajukan aspirasi','ASP-2611-0029',NULL,'2026-11-26 09:44:00'),
(129,6,NULL,'P','Ajukan aspirasi','ASP-2611-0030',NULL,'2026-11-26 09:45:00'),
(130,4,NULL,'UN','Catat progres tindak lanjut','ASP-2611-0019',NULL,'2026-11-26 10:02:00'),
(131,5,NULL,'UN','Catat progres tindak lanjut','ASP-2611-0020',NULL,'2026-11-26 10:12:00'),
(132,6,NULL,'UN','Catat progres tindak lanjut','ASP-2611-0021',NULL,'2026-11-26 10:22:00'),
(133,7,NULL,'PM','Catat progres tindak lanjut','ASP-2611-0022',NULL,'2026-11-26 10:33:00'),
(134,3,NULL,'PG','Ubah status Diajukan → Perlu Klarifikasi','ASP-2611-0027',NULL,'2026-11-26 10:42:00'),
(135,3,NULL,'PG','Ubah status Diajukan → Perlu Klarifikasi','ASP-2611-0028',NULL,'2026-11-26 10:43:00'),
(136,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0029',NULL,'2026-11-27 09:44:00'),
(137,3,NULL,'PG','Ubah status Diajukan → Diverifikasi','ASP-2611-0030',NULL,'2026-11-27 09:45:00'),
(138,4,NULL,'UN','Ubah status Diproses → Selesai','ASP-2611-0012',NULL,'2026-11-27 11:01:00'),
(139,5,NULL,'UN','Ubah status Diproses → Selesai','ASP-2611-0013',NULL,'2026-11-27 11:11:00'),
(140,6,NULL,'UN','Ubah status Diproses → Selesai','ASP-2611-0014',NULL,'2026-11-27 11:21:00'),
(141,7,NULL,'PM','Ubah status Diproses → Selesai','ASP-2611-0015',NULL,'2026-11-27 11:32:00'),
(142,NULL,'Penyampai anonim','P','Ajukan aspirasi','ASP-2611-0031',NULL,'2026-11-30 14:07:22'),
(143,8,NULL,'P','Ajukan aspirasi','ASP-2611-0032',NULL,'2026-11-30 14:47:22');
/*!40000 ALTER TABLE `log_audit` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `lokasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lokasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `urutan` smallint(5) unsigned NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lokasi_nama_unique` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `lokasi` WRITE;
/*!40000 ALTER TABLE `lokasi` DISABLE KEYS */;
INSERT INTO `lokasi` VALUES
(1,'Gedung A',10,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(2,'Gedung B',20,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(3,'Ruang kelas',30,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(4,'Lab komputer',40,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(5,'Lab RPL',50,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(6,'Lab TKJ',60,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(7,'Lab multimedia',70,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(8,'Lab jaringan',80,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(9,'Perpustakaan',90,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(10,'Ruang guru',100,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(11,'Ruang tata usaha',110,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(12,'Ruang kepala sekolah',120,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(13,'Ruang rapat',130,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(14,'Aula',140,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(15,'Musala',150,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(16,'Kantin',160,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(17,'Toilet guru dan pegawai',170,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(18,'Toilet siswa',180,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(19,'UKS',190,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(20,'Area parkir',200,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(21,'Lapangan',210,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(22,'Taman dan halaman',220,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(23,'Seluruh area sekolah',230,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(24,'Tidak terkait lokasi tertentu',240,1,'2026-11-30 15:17:20','2026-11-30 15:17:20');
/*!40000 ALTER TABLE `lokasi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_pengguna_dan_peran_tables',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_11_24_000100_create_aspirasi_tables',1),
(5,'2026_11_30_000100_create_lokasi_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pengguna_id` bigint(20) unsigned NOT NULL,
  `aspirasi_id` bigint(20) unsigned DEFAULT NULL,
  `pesan` varchar(255) NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifikasi_aspirasi_id_foreign` (`aspirasi_id`),
  KEY `notifikasi_pengguna_id_dibaca_index` (`pengguna_id`,`dibaca`),
  CONSTRAINT `notifikasi_aspirasi_id_foreign` FOREIGN KEY (`aspirasi_id`) REFERENCES `aspirasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notifikasi_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=220 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES
(1,1,1,'Aspirasi ASP-2610-0001 diterima dan menunggu verifikasi.',1,'2026-10-19 08:00:00','2026-11-30 15:17:24'),
(2,3,1,'Aspirasi baru ASP-2610-0001 menunggu verifikasi.',1,'2026-10-19 08:00:00','2026-11-30 15:17:24'),
(3,4,2,'Aspirasi ASP-2610-0002 diterima dan menunggu verifikasi.',1,'2026-10-19 08:10:00','2026-11-30 15:17:24'),
(4,3,2,'Aspirasi baru ASP-2610-0002 menunggu verifikasi.',1,'2026-10-19 08:10:00','2026-11-30 15:17:24'),
(5,8,3,'Aspirasi ASP-2610-0003 diterima dan menunggu verifikasi.',1,'2026-10-19 08:20:00','2026-11-30 15:17:24'),
(6,3,3,'Aspirasi baru ASP-2610-0003 menunggu verifikasi.',1,'2026-10-19 08:20:00','2026-11-30 15:17:24'),
(7,5,4,'Aspirasi ASP-2610-0004 diterima dan menunggu verifikasi.',1,'2026-10-19 08:30:00','2026-11-30 15:17:24'),
(8,3,4,'Aspirasi baru ASP-2610-0004 menunggu verifikasi.',1,'2026-10-19 08:30:00','2026-11-30 15:17:24'),
(9,1,1,'Aspirasi ASP-2610-0001 telah diverifikasi.',1,'2026-10-19 09:00:00','2026-11-30 15:17:24'),
(10,4,2,'Aspirasi ASP-2610-0002 telah diverifikasi.',1,'2026-10-19 09:10:00','2026-11-30 15:17:24'),
(11,8,3,'Aspirasi ASP-2610-0003 telah diverifikasi.',1,'2026-10-19 09:20:00','2026-11-30 15:17:24'),
(12,1,1,'Aspirasi ASP-2610-0001 telah ditugaskan ke unit penanggung jawab.',1,'2026-10-19 09:30:00','2026-11-30 15:17:24'),
(13,4,1,'Tugas baru ASP-2610-0001: Kipas angin kelas XI RPL 2 mati',1,'2026-10-19 09:30:00','2026-11-30 15:17:24'),
(14,5,4,'Aspirasi ASP-2610-0004 telah diverifikasi.',1,'2026-10-19 09:30:00','2026-11-30 15:17:24'),
(15,4,2,'Aspirasi ASP-2610-0002 telah ditugaskan ke unit penanggung jawab.',1,'2026-10-19 09:40:00','2026-11-30 15:17:24'),
(16,5,2,'Tugas baru ASP-2610-0002: Wi-Fi ruang guru putus-putus',1,'2026-10-19 09:40:00','2026-11-30 15:17:24'),
(17,8,3,'Aspirasi ASP-2610-0003 telah ditugaskan ke unit penanggung jawab.',1,'2026-10-19 09:50:00','2026-11-30 15:17:24'),
(18,6,3,'Tugas baru ASP-2610-0003: Format surat tugas belum seragam',1,'2026-10-19 09:50:00','2026-11-30 15:17:24'),
(19,5,4,'Aspirasi ASP-2610-0004 telah ditugaskan ke unit penanggung jawab.',1,'2026-10-19 10:00:00','2026-11-30 15:17:24'),
(20,7,4,'Tugas baru ASP-2610-0004: Usulan jadwal piket ruang guru bergilir',1,'2026-10-19 10:00:00','2026-11-30 15:17:24'),
(21,8,4,'Tugas baru ASP-2610-0004: Usulan jadwal piket ruang guru bergilir',1,'2026-10-19 10:00:00','2026-11-30 15:17:24'),
(22,1,1,'Aspirasi ASP-2610-0001 sedang ditindaklanjuti.',1,'2026-10-20 08:00:00','2026-11-30 15:17:24'),
(23,4,2,'Aspirasi ASP-2610-0002 sedang ditindaklanjuti.',1,'2026-10-20 08:10:00','2026-11-30 15:17:24'),
(24,8,3,'Aspirasi ASP-2610-0003 sedang ditindaklanjuti.',1,'2026-10-20 08:20:00','2026-11-30 15:17:24'),
(25,5,4,'Aspirasi ASP-2610-0004 sedang ditindaklanjuti.',1,'2026-10-20 08:30:00','2026-11-30 15:17:24'),
(26,1,1,'Ada progres baru pada aspirasi ASP-2610-0001.',1,'2026-10-20 11:00:00','2026-11-30 15:17:24'),
(27,4,2,'Ada progres baru pada aspirasi ASP-2610-0002.',1,'2026-10-20 11:10:00','2026-11-30 15:17:24'),
(28,8,3,'Ada progres baru pada aspirasi ASP-2610-0003.',1,'2026-10-20 11:20:00','2026-11-30 15:17:24'),
(29,5,4,'Ada progres baru pada aspirasi ASP-2610-0004.',1,'2026-10-20 11:30:00','2026-11-30 15:17:24'),
(30,1,1,'Aspirasi ASP-2610-0001 selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan.',1,'2026-10-22 10:00:00','2026-11-30 15:17:24'),
(31,4,2,'Aspirasi ASP-2610-0002 selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan.',1,'2026-10-22 10:10:00','2026-11-30 15:17:24'),
(32,8,3,'Aspirasi ASP-2610-0003 selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan.',1,'2026-10-22 10:20:00','2026-11-30 15:17:24'),
(33,5,4,'Aspirasi ASP-2610-0004 selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan.',1,'2026-10-22 10:30:00','2026-11-30 15:17:24'),
(34,4,1,'ASP-2610-0001 ditutup dengan skor kepuasan 4/5.',1,'2026-10-22 13:00:00','2026-11-30 15:17:24'),
(35,5,2,'ASP-2610-0002 ditutup dengan skor kepuasan 3/5.',1,'2026-10-22 13:10:00','2026-11-30 15:17:24'),
(36,6,3,'ASP-2610-0003 ditutup dengan skor kepuasan 5/5.',1,'2026-10-22 13:20:00','2026-11-30 15:17:24'),
(37,7,4,'ASP-2610-0004 ditutup dengan skor kepuasan 4/5.',1,'2026-10-22 13:30:00','2026-11-30 15:17:24'),
(38,8,4,'ASP-2610-0004 ditutup dengan skor kepuasan 4/5.',1,'2026-10-22 13:30:00','2026-11-30 15:17:24'),
(39,6,5,'Aspirasi ASP-2610-0005 diterima dan menunggu verifikasi.',1,'2026-10-29 08:31:00','2026-11-30 15:17:24'),
(40,3,5,'Aspirasi baru ASP-2610-0005 menunggu verifikasi.',1,'2026-10-29 08:31:00','2026-11-30 15:17:24'),
(41,6,5,'Aspirasi ASP-2610-0005 telah diverifikasi.',1,'2026-10-29 09:31:00','2026-11-30 15:17:24'),
(42,6,5,'Aspirasi ASP-2610-0005 telah ditugaskan ke unit penanggung jawab.',1,'2026-10-29 10:01:00','2026-11-30 15:17:24'),
(43,7,5,'Tugas baru ASP-2610-0005: Informasi dinas sering terlambat sampai',1,'2026-10-29 10:01:00','2026-11-30 15:17:24'),
(44,8,5,'Tugas baru ASP-2610-0005: Informasi dinas sering terlambat sampai',1,'2026-10-29 10:01:00','2026-11-30 15:17:24'),
(45,6,5,'Aspirasi ASP-2610-0005 sedang ditindaklanjuti.',1,'2026-10-30 08:31:00','2026-11-30 15:17:24'),
(46,6,5,'Aspirasi ASP-2610-0005 selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan.',1,'2026-11-04 10:31:00','2026-11-30 15:17:24'),
(47,7,6,'Aspirasi ASP-2611-0006 diterima dan menunggu verifikasi.',1,'2026-11-10 08:04:00','2026-11-30 15:17:24'),
(48,3,6,'Aspirasi baru ASP-2611-0006 menunggu verifikasi.',1,'2026-11-10 08:04:00','2026-11-30 15:17:24'),
(49,2,7,'Aspirasi ASP-2611-0007 diterima dan menunggu verifikasi.',1,'2026-11-10 08:14:00','2026-11-30 15:17:24'),
(50,3,7,'Aspirasi baru ASP-2611-0007 menunggu verifikasi.',1,'2026-11-10 08:14:00','2026-11-30 15:17:24'),
(51,4,8,'Aspirasi ASP-2611-0008 diterima dan menunggu verifikasi.',1,'2026-11-10 08:24:00','2026-11-30 15:17:24'),
(52,3,8,'Aspirasi baru ASP-2611-0008 menunggu verifikasi.',1,'2026-11-10 08:24:00','2026-11-30 15:17:24'),
(53,1,9,'Aspirasi ASP-2611-0009 diterima dan menunggu verifikasi.',1,'2026-11-10 08:35:00','2026-11-30 15:17:24'),
(54,7,9,'Aspirasi baru ASP-2611-0009 menunggu verifikasi.',1,'2026-11-10 08:35:00','2026-11-30 15:17:24'),
(55,8,9,'Aspirasi baru ASP-2611-0009 menunggu verifikasi.',1,'2026-11-10 08:35:00','2026-11-30 15:17:24'),
(56,7,6,'Aspirasi ASP-2611-0006 telah diverifikasi.',1,'2026-11-10 09:04:00','2026-11-30 15:17:24'),
(57,2,7,'Aspirasi ASP-2611-0007 telah diverifikasi.',1,'2026-11-10 09:14:00','2026-11-30 15:17:24'),
(58,4,8,'Aspirasi ASP-2611-0008 telah diverifikasi.',1,'2026-11-10 09:24:00','2026-11-30 15:17:24'),
(59,7,6,'Aspirasi ASP-2611-0006 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-10 09:34:00','2026-11-30 15:17:24'),
(60,4,6,'Tugas baru ASP-2611-0006: Atap lab TKJ bocor saat hujan',1,'2026-11-10 09:34:00','2026-11-30 15:17:24'),
(61,1,9,'Aspirasi ASP-2611-0009 telah diverifikasi.',1,'2026-11-10 09:35:00','2026-11-30 15:17:24'),
(62,1,9,'Aspirasi ASP-2611-0009 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-10 09:35:00','2026-11-30 15:17:24'),
(63,8,9,'Tugas baru ASP-2611-0009: Dugaan penggunaan fasilitas sekolah untuk kepentingan pribadi',1,'2026-11-10 09:35:00','2026-11-30 15:17:24'),
(64,2,7,'Aspirasi ASP-2611-0007 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-10 09:44:00','2026-11-30 15:17:24'),
(65,5,7,'Tugas baru ASP-2611-0007: Internet lab komputer 1 mati',1,'2026-11-10 09:44:00','2026-11-30 15:17:24'),
(66,4,8,'Aspirasi ASP-2611-0008 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-10 09:54:00','2026-11-30 15:17:24'),
(67,6,8,'Tugas baru ASP-2611-0008: Pengembalian dana belanja kegiatan belum diproses',1,'2026-11-10 09:54:00','2026-11-30 15:17:24'),
(68,7,6,'Aspirasi ASP-2611-0006 sedang ditindaklanjuti.',1,'2026-11-11 08:04:00','2026-11-30 15:17:24'),
(69,2,7,'Aspirasi ASP-2611-0007 sedang ditindaklanjuti.',1,'2026-11-11 08:14:00','2026-11-30 15:17:24'),
(70,4,8,'Aspirasi ASP-2611-0008 sedang ditindaklanjuti.',1,'2026-11-11 08:24:00','2026-11-30 15:17:24'),
(71,1,9,'Aspirasi ASP-2611-0009 sedang ditindaklanjuti.',1,'2026-11-11 08:35:00','2026-11-30 15:17:24'),
(72,6,5,'Aspirasi ASP-2610-0005 telah ditutup.',1,'2026-11-16 10:04:00','2026-11-30 15:17:24'),
(73,7,6,'Ada progres baru pada aspirasi ASP-2611-0006.',1,'2026-11-16 10:04:00','2026-11-30 15:17:24'),
(74,2,7,'Ada progres baru pada aspirasi ASP-2611-0007.',1,'2026-11-16 10:14:00','2026-11-30 15:17:24'),
(75,4,8,'Ada progres baru pada aspirasi ASP-2611-0008.',1,'2026-11-16 10:24:00','2026-11-30 15:17:24'),
(76,1,9,'Ada progres baru pada aspirasi ASP-2611-0009.',1,'2026-11-16 10:35:00','2026-11-30 15:17:24'),
(77,7,10,'Aspirasi ASP-2611-0010 diterima dan menunggu verifikasi.',1,'2026-11-18 09:10:00','2026-11-30 15:17:24'),
(78,3,10,'Aspirasi baru ASP-2611-0010 menunggu verifikasi.',1,'2026-11-18 09:10:00','2026-11-30 15:17:24'),
(79,8,11,'Aspirasi ASP-2611-0011 diterima dan menunggu verifikasi.',1,'2026-11-18 09:11:00','2026-11-30 15:17:24'),
(80,3,11,'Aspirasi baru ASP-2611-0011 menunggu verifikasi.',1,'2026-11-18 09:11:00','2026-11-30 15:17:24'),
(81,7,10,'Aspirasi ASP-2611-0010 ditolak. Lihat alasannya pada detail tiket.',1,'2026-11-18 10:40:00','2026-11-30 15:17:24'),
(82,8,11,'Aspirasi ASP-2611-0011 ditolak. Lihat alasannya pada detail tiket.',1,'2026-11-18 10:41:00','2026-11-30 15:17:24'),
(83,7,6,'Aspirasi ASP-2611-0006 melewati tenggat SLA dan dieskalasi ke pimpinan.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(84,7,6,'ASP-2611-0006 melewati tenggat SLA dan masuk daftar eskalasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(85,8,6,'ASP-2611-0006 melewati tenggat SLA dan masuk daftar eskalasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(86,4,6,'ASP-2611-0006 melewati tenggat SLA.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(87,2,7,'Aspirasi ASP-2611-0007 melewati tenggat SLA dan dieskalasi ke pimpinan.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(88,7,7,'ASP-2611-0007 melewati tenggat SLA dan masuk daftar eskalasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(89,8,7,'ASP-2611-0007 melewati tenggat SLA dan masuk daftar eskalasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(90,5,7,'ASP-2611-0007 melewati tenggat SLA.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(91,4,8,'Aspirasi ASP-2611-0008 melewati tenggat SLA dan dieskalasi ke pimpinan.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(92,7,8,'ASP-2611-0008 melewati tenggat SLA dan masuk daftar eskalasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(93,8,8,'ASP-2611-0008 melewati tenggat SLA dan masuk daftar eskalasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(94,6,8,'ASP-2611-0008 melewati tenggat SLA.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(95,1,9,'Aspirasi ASP-2611-0009 melewati tenggat SLA dan dieskalasi ke pimpinan.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(96,7,9,'ASP-2611-0009 melewati tenggat SLA dan masuk daftar eskalasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(97,8,9,'ASP-2611-0009 melewati tenggat SLA dan masuk daftar eskalasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(98,2,12,'Aspirasi ASP-2611-0012 diterima dan menunggu verifikasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(99,3,12,'Aspirasi baru ASP-2611-0012 menunggu verifikasi.',1,'2026-11-20 08:01:00','2026-11-30 15:17:24'),
(100,1,13,'Aspirasi ASP-2611-0013 diterima dan menunggu verifikasi.',1,'2026-11-20 08:11:00','2026-11-30 15:17:24'),
(101,3,13,'Aspirasi baru ASP-2611-0013 menunggu verifikasi.',1,'2026-11-20 08:11:00','2026-11-30 15:17:24'),
(102,5,14,'Aspirasi ASP-2611-0014 diterima dan menunggu verifikasi.',1,'2026-11-20 08:21:00','2026-11-30 15:17:24'),
(103,3,14,'Aspirasi baru ASP-2611-0014 menunggu verifikasi.',1,'2026-11-20 08:21:00','2026-11-30 15:17:24'),
(104,2,15,'Aspirasi ASP-2611-0015 diterima dan menunggu verifikasi.',1,'2026-11-20 08:32:00','2026-11-30 15:17:24'),
(105,7,15,'Aspirasi baru ASP-2611-0015 menunggu verifikasi.',1,'2026-11-20 08:32:00','2026-11-30 15:17:24'),
(106,8,15,'Aspirasi baru ASP-2611-0015 menunggu verifikasi.',1,'2026-11-20 08:32:00','2026-11-30 15:17:24'),
(107,2,12,'Aspirasi ASP-2611-0012 telah diverifikasi.',1,'2026-11-20 09:01:00','2026-11-30 15:17:24'),
(108,1,13,'Aspirasi ASP-2611-0013 telah diverifikasi.',1,'2026-11-20 09:11:00','2026-11-30 15:17:24'),
(109,5,14,'Aspirasi ASP-2611-0014 telah diverifikasi.',1,'2026-11-20 09:21:00','2026-11-30 15:17:24'),
(110,2,12,'Aspirasi ASP-2611-0012 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-20 09:31:00','2026-11-30 15:17:24'),
(111,4,12,'Tugas baru ASP-2611-0012: Kursi lab praktik banyak yang patah',1,'2026-11-20 09:31:00','2026-11-30 15:17:24'),
(112,2,15,'Aspirasi ASP-2611-0015 telah diverifikasi.',1,'2026-11-20 09:32:00','2026-11-30 15:17:24'),
(113,2,15,'Aspirasi ASP-2611-0015 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-20 09:32:00','2026-11-30 15:17:24'),
(114,8,15,'Tugas baru ASP-2611-0015: Pembagian shift kebersihan dirasa tidak adil',1,'2026-11-20 09:32:00','2026-11-30 15:17:24'),
(115,1,13,'Aspirasi ASP-2611-0013 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-20 09:41:00','2026-11-30 15:17:24'),
(116,5,13,'Tugas baru ASP-2611-0013: Proyektor ruang X TKJ 1 buram',1,'2026-11-20 09:41:00','2026-11-30 15:17:24'),
(117,5,14,'Aspirasi ASP-2611-0014 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-20 09:51:00','2026-11-30 15:17:24'),
(118,6,14,'Tugas baru ASP-2611-0014: Data kepangkatan di sistem sekolah tidak sesuai',1,'2026-11-20 09:51:00','2026-11-30 15:17:24'),
(119,2,12,'Aspirasi ASP-2611-0012 sedang ditindaklanjuti.',1,'2026-11-23 08:01:00','2026-11-30 15:17:24'),
(120,8,16,'Aspirasi ASP-2611-0016 diterima dan menunggu verifikasi.',1,'2026-11-23 08:05:00','2026-11-30 15:17:24'),
(121,3,16,'Aspirasi baru ASP-2611-0016 menunggu verifikasi.',1,'2026-11-23 08:05:00','2026-11-30 15:17:24'),
(122,1,13,'Aspirasi ASP-2611-0013 sedang ditindaklanjuti.',1,'2026-11-23 08:11:00','2026-11-30 15:17:24'),
(123,7,17,'Aspirasi ASP-2611-0017 diterima dan menunggu verifikasi.',1,'2026-11-23 08:15:00','2026-11-30 15:17:24'),
(124,3,17,'Aspirasi baru ASP-2611-0017 menunggu verifikasi.',1,'2026-11-23 08:15:00','2026-11-30 15:17:24'),
(125,5,14,'Aspirasi ASP-2611-0014 sedang ditindaklanjuti.',1,'2026-11-23 08:21:00','2026-11-30 15:17:24'),
(126,3,18,'Aspirasi ASP-2611-0018 diterima dan menunggu verifikasi.',1,'2026-11-23 08:25:00','2026-11-30 15:17:24'),
(127,2,15,'Aspirasi ASP-2611-0015 sedang ditindaklanjuti.',1,'2026-11-23 08:32:00','2026-11-30 15:17:24'),
(128,8,16,'Aspirasi ASP-2611-0016 telah diverifikasi.',1,'2026-11-23 09:05:00','2026-11-30 15:17:24'),
(129,7,17,'Aspirasi ASP-2611-0017 telah diverifikasi.',1,'2026-11-23 09:15:00','2026-11-30 15:17:24'),
(130,3,18,'Aspirasi ASP-2611-0018 telah diverifikasi.',1,'2026-11-23 09:25:00','2026-11-30 15:17:24'),
(131,8,16,'Aspirasi ASP-2611-0016 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-23 09:35:00','2026-11-30 15:17:24'),
(132,4,16,'Tugas baru ASP-2611-0016: AC ruang guru perlu diganti',1,'2026-11-23 09:35:00','2026-11-30 15:17:24'),
(133,7,17,'Aspirasi ASP-2611-0017 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-23 09:45:00','2026-11-30 15:17:24'),
(134,5,17,'Tugas baru ASP-2611-0017: Perlu tambahan komputer lab multimedia',1,'2026-11-23 09:45:00','2026-11-30 15:17:24'),
(135,3,18,'Aspirasi ASP-2611-0018 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-23 09:55:00','2026-11-30 15:17:24'),
(136,6,18,'Tugas baru ASP-2611-0018: Usulan ruang laktasi untuk pegawai',1,'2026-11-23 09:55:00','2026-11-30 15:17:24'),
(137,5,19,'Aspirasi ASP-2611-0019 diterima dan menunggu verifikasi.',1,'2026-11-24 08:02:00','2026-11-30 15:17:24'),
(138,3,19,'Aspirasi baru ASP-2611-0019 menunggu verifikasi.',1,'2026-11-24 08:02:00','2026-11-30 15:17:24'),
(139,8,16,'Aspirasi ASP-2611-0016 sedang ditindaklanjuti.',1,'2026-11-24 08:05:00','2026-11-30 15:17:24'),
(140,6,20,'Aspirasi ASP-2611-0020 diterima dan menunggu verifikasi.',1,'2026-11-24 08:12:00','2026-11-30 15:17:24'),
(141,3,20,'Aspirasi baru ASP-2611-0020 menunggu verifikasi.',1,'2026-11-24 08:12:00','2026-11-30 15:17:24'),
(142,7,17,'Aspirasi ASP-2611-0017 sedang ditindaklanjuti.',1,'2026-11-24 08:15:00','2026-11-30 15:17:24'),
(143,2,21,'Aspirasi ASP-2611-0021 diterima dan menunggu verifikasi.',1,'2026-11-24 08:22:00','2026-11-30 15:17:24'),
(144,3,21,'Aspirasi baru ASP-2611-0021 menunggu verifikasi.',1,'2026-11-24 08:22:00','2026-11-30 15:17:24'),
(145,3,18,'Aspirasi ASP-2611-0018 sedang ditindaklanjuti.',1,'2026-11-24 08:25:00','2026-11-30 15:17:24'),
(146,4,22,'Aspirasi ASP-2611-0022 diterima dan menunggu verifikasi.',1,'2026-11-24 08:33:00','2026-11-30 15:17:24'),
(147,7,22,'Aspirasi baru ASP-2611-0022 menunggu verifikasi.',1,'2026-11-24 08:33:00','2026-11-30 15:17:24'),
(148,8,22,'Aspirasi baru ASP-2611-0022 menunggu verifikasi.',1,'2026-11-24 08:33:00','2026-11-30 15:17:24'),
(149,5,19,'Aspirasi ASP-2611-0019 telah diverifikasi.',1,'2026-11-24 09:02:00','2026-11-30 15:17:24'),
(150,6,20,'Aspirasi ASP-2611-0020 telah diverifikasi.',1,'2026-11-24 09:12:00','2026-11-30 15:17:24'),
(151,2,21,'Aspirasi ASP-2611-0021 telah diverifikasi.',1,'2026-11-24 09:22:00','2026-11-30 15:17:24'),
(152,5,19,'Aspirasi ASP-2611-0019 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-24 09:32:00','2026-11-30 15:17:24'),
(153,4,19,'Tugas baru ASP-2611-0019: Air toilet guru lantai 2 mati',1,'2026-11-24 09:32:00','2026-11-30 15:17:24'),
(154,4,22,'Aspirasi ASP-2611-0022 telah diverifikasi.',1,'2026-11-24 09:33:00','2026-11-30 15:17:24'),
(155,4,22,'Aspirasi ASP-2611-0022 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-24 09:33:00','2026-11-30 15:17:24'),
(156,8,22,'Tugas baru ASP-2611-0022: Kelebihan jam kerja saat kegiatan belum diperhitungkan',1,'2026-11-24 09:33:00','2026-11-30 15:17:24'),
(157,6,20,'Aspirasi ASP-2611-0020 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-24 09:42:00','2026-11-30 15:17:24'),
(158,5,20,'Tugas baru ASP-2611-0020: Akun e-rapor wali kelas tidak bisa masuk',1,'2026-11-24 09:42:00','2026-11-30 15:17:24'),
(159,2,21,'Aspirasi ASP-2611-0021 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-24 09:52:00','2026-11-30 15:17:24'),
(160,6,21,'Tugas baru ASP-2611-0021: Uang transport pendamping PKL belum cair',1,'2026-11-24 09:52:00','2026-11-30 15:17:24'),
(161,2,12,'Ada progres baru pada aspirasi ASP-2611-0012.',1,'2026-11-24 10:01:00','2026-11-30 15:17:24'),
(162,1,13,'Ada progres baru pada aspirasi ASP-2611-0013.',1,'2026-11-24 10:11:00','2026-11-30 15:17:24'),
(163,5,14,'Ada progres baru pada aspirasi ASP-2611-0014.',1,'2026-11-24 10:21:00','2026-11-30 15:17:24'),
(164,2,15,'Ada progres baru pada aspirasi ASP-2611-0015.',1,'2026-11-24 10:32:00','2026-11-30 15:17:24'),
(165,5,19,'Aspirasi ASP-2611-0019 sedang ditindaklanjuti.',1,'2026-11-25 08:02:00','2026-11-30 15:17:24'),
(166,6,23,'Aspirasi ASP-2611-0023 diterima dan menunggu verifikasi.',1,'2026-11-25 08:03:00','2026-11-30 15:17:24'),
(167,3,23,'Aspirasi baru ASP-2611-0023 menunggu verifikasi.',1,'2026-11-25 08:03:00','2026-11-30 15:17:24'),
(168,6,20,'Aspirasi ASP-2611-0020 sedang ditindaklanjuti.',1,'2026-11-25 08:12:00','2026-11-30 15:17:24'),
(169,3,24,'Aspirasi ASP-2611-0024 diterima dan menunggu verifikasi.',1,'2026-11-25 08:13:00','2026-11-30 15:17:24'),
(170,2,21,'Aspirasi ASP-2611-0021 sedang ditindaklanjuti.',1,'2026-11-25 08:22:00','2026-11-30 15:17:24'),
(171,1,25,'Aspirasi ASP-2611-0025 diterima dan menunggu verifikasi.',1,'2026-11-25 08:23:00','2026-11-30 15:17:24'),
(172,3,25,'Aspirasi baru ASP-2611-0025 menunggu verifikasi.',1,'2026-11-25 08:23:00','2026-11-30 15:17:24'),
(173,4,22,'Aspirasi ASP-2611-0022 sedang ditindaklanjuti.',1,'2026-11-25 08:33:00','2026-11-30 15:17:24'),
(174,3,26,'Aspirasi ASP-2611-0026 diterima dan menunggu verifikasi.',1,'2026-11-25 08:34:00','2026-11-30 15:17:24'),
(175,6,23,'Aspirasi ASP-2611-0023 telah diverifikasi.',1,'2026-11-25 09:03:00','2026-11-30 15:17:24'),
(176,3,24,'Aspirasi ASP-2611-0024 telah diverifikasi.',1,'2026-11-25 09:13:00','2026-11-30 15:17:24'),
(177,1,25,'Aspirasi ASP-2611-0025 telah diverifikasi.',1,'2026-11-25 09:23:00','2026-11-30 15:17:24'),
(178,6,23,'Aspirasi ASP-2611-0023 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-25 09:33:00','2026-11-30 15:17:24'),
(179,4,23,'Tugas baru ASP-2611-0023: Debu menumpuk di perpustakaan',1,'2026-11-25 09:33:00','2026-11-30 15:17:24'),
(180,3,26,'Aspirasi ASP-2611-0026 telah diverifikasi.',1,'2026-11-25 09:34:00','2026-11-30 15:17:24'),
(181,3,24,'Aspirasi ASP-2611-0024 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-25 09:43:00','2026-11-30 15:17:24'),
(182,5,24,'Tugas baru ASP-2611-0024: Komputer layanan TU sangat lambat',1,'2026-11-25 09:43:00','2026-11-30 15:17:24'),
(183,1,25,'Aspirasi ASP-2611-0025 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-25 09:53:00','2026-11-30 15:17:24'),
(184,6,25,'Tugas baru ASP-2611-0025: Usulan pelatihan pembuatan soal HOTS',1,'2026-11-25 09:53:00','2026-11-30 15:17:24'),
(185,3,26,'Aspirasi ASP-2611-0026 telah ditugaskan ke unit penanggung jawab.',1,'2026-11-25 10:04:00','2026-11-30 15:17:24'),
(186,7,26,'Tugas baru ASP-2611-0026: Usulan SOP izin keluar pada jam kerja',1,'2026-11-25 10:04:00','2026-11-30 15:17:24'),
(187,8,26,'Tugas baru ASP-2611-0026: Usulan SOP izin keluar pada jam kerja',1,'2026-11-25 10:04:00','2026-11-30 15:17:24'),
(188,8,16,'Aspirasi ASP-2611-0016 menunggu keputusan pimpinan.',1,'2026-11-25 10:05:00','2026-11-30 15:17:24'),
(189,7,16,'ASP-2611-0016 menunggu keputusan pimpinan.',1,'2026-11-25 10:05:00','2026-11-30 15:17:24'),
(190,8,16,'ASP-2611-0016 menunggu keputusan pimpinan.',1,'2026-11-25 10:05:00','2026-11-30 15:17:24'),
(191,7,17,'Aspirasi ASP-2611-0017 menunggu keputusan pimpinan.',1,'2026-11-25 10:15:00','2026-11-30 15:17:24'),
(192,7,17,'ASP-2611-0017 menunggu keputusan pimpinan.',1,'2026-11-25 10:15:00','2026-11-30 15:17:24'),
(193,8,17,'ASP-2611-0017 menunggu keputusan pimpinan.',1,'2026-11-25 10:15:00','2026-11-30 15:17:24'),
(194,3,18,'Aspirasi ASP-2611-0018 menunggu keputusan pimpinan.',1,'2026-11-25 10:25:00','2026-11-30 15:17:24'),
(195,7,18,'ASP-2611-0018 menunggu keputusan pimpinan.',1,'2026-11-25 10:25:00','2026-11-30 15:17:24'),
(196,8,18,'ASP-2611-0018 menunggu keputusan pimpinan.',1,'2026-11-25 10:25:00','2026-11-30 15:17:24'),
(197,3,27,'Aspirasi ASP-2611-0027 diterima dan menunggu verifikasi.',1,'2026-11-26 09:12:00','2026-11-30 15:17:24'),
(198,4,28,'Aspirasi ASP-2611-0028 diterima dan menunggu verifikasi.',1,'2026-11-26 09:13:00','2026-11-30 15:17:24'),
(199,3,28,'Aspirasi baru ASP-2611-0028 menunggu verifikasi.',1,'2026-11-26 09:13:00','2026-11-30 15:17:24'),
(200,5,29,'Aspirasi ASP-2611-0029 diterima dan menunggu verifikasi.',1,'2026-11-26 09:44:00','2026-11-30 15:17:24'),
(201,3,29,'Aspirasi baru ASP-2611-0029 menunggu verifikasi.',1,'2026-11-26 09:44:00','2026-11-30 15:17:24'),
(202,6,30,'Aspirasi ASP-2611-0030 diterima dan menunggu verifikasi.',1,'2026-11-26 09:45:00','2026-11-30 15:17:24'),
(203,3,30,'Aspirasi baru ASP-2611-0030 menunggu verifikasi.',1,'2026-11-26 09:45:00','2026-11-30 15:17:24'),
(204,5,19,'Ada progres baru pada aspirasi ASP-2611-0019.',1,'2026-11-26 10:02:00','2026-11-30 15:17:24'),
(205,6,20,'Ada progres baru pada aspirasi ASP-2611-0020.',1,'2026-11-26 10:12:00','2026-11-30 15:17:24'),
(206,2,21,'Ada progres baru pada aspirasi ASP-2611-0021.',1,'2026-11-26 10:22:00','2026-11-30 15:17:24'),
(207,4,22,'Ada progres baru pada aspirasi ASP-2611-0022.',1,'2026-11-26 10:33:00','2026-11-30 15:17:24'),
(208,3,27,'Aspirasi ASP-2611-0027 memerlukan klarifikasi dari Anda.',1,'2026-11-26 10:42:00','2026-11-30 15:17:24'),
(209,4,28,'Aspirasi ASP-2611-0028 memerlukan klarifikasi dari Anda.',1,'2026-11-26 10:43:00','2026-11-30 15:17:24'),
(210,5,29,'Aspirasi ASP-2611-0029 telah diverifikasi.',1,'2026-11-27 09:44:00','2026-11-30 15:17:24'),
(211,6,30,'Aspirasi ASP-2611-0030 telah diverifikasi.',1,'2026-11-27 09:45:00','2026-11-30 15:17:24'),
(212,2,12,'Aspirasi ASP-2611-0012 selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan.',1,'2026-11-27 11:01:00','2026-11-30 15:17:24'),
(213,1,13,'Aspirasi ASP-2611-0013 selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan.',1,'2026-11-27 11:11:00','2026-11-30 15:17:24'),
(214,5,14,'Aspirasi ASP-2611-0014 selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan.',1,'2026-11-27 11:21:00','2026-11-30 15:17:24'),
(215,2,15,'Aspirasi ASP-2611-0015 selesai ditindaklanjuti. Mohon konfirmasi dan isi survei kepuasan.',1,'2026-11-27 11:32:00','2026-11-30 15:17:24'),
(216,7,31,'Aspirasi ASP-2611-0031 diterima dan menunggu verifikasi.',0,'2026-11-30 14:07:22','2026-11-30 14:07:22'),
(217,3,31,'Aspirasi baru ASP-2611-0031 menunggu verifikasi.',0,'2026-11-30 14:07:22','2026-11-30 14:07:22'),
(218,8,32,'Aspirasi ASP-2611-0032 diterima dan menunggu verifikasi.',0,'2026-11-30 14:47:22','2026-11-30 14:47:22'),
(219,3,32,'Aspirasi baru ASP-2611-0032 menunggu verifikasi.',0,'2026-11-30 14:47:22','2026-11-30 14:47:22');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_induk` varchar(30) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `kelompok` enum('guru','pegawai') NOT NULL,
  `jabatan` varchar(150) DEFAULT NULL,
  `unit_id` bigint(20) unsigned DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `waktu_persetujuan` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengguna_nomor_induk_unique` (`nomor_induk`),
  UNIQUE KEY `pengguna_email_unique` (`email`),
  KEY `pengguna_unit_id_foreign` (`unit_id`),
  CONSTRAINT `pengguna_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `unit` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES
(1,'BA-1021','Rina Hartati','rina@smkit-baitulaziz.sch.id','$2y$12$kIYUM0xjNZJV3l05zhjnsO9QFari7ouj/pKhWBqv4JPiaZmvxbpZu','guru','Guru produktif RPL, wali kelas XI RPL 2',NULL,1,NULL,NULL,'2026-11-30 15:17:21','2026-11-30 15:17:24'),
(2,'BA-2034','Dedi Supriadi','dedi@smkit-baitulaziz.sch.id','$2y$12$zUihF7J4CMelU.EtCV19GuDGxF8LieARctn1lrjvTQ.t.Mh10yxfK','pegawai','Petugas kebersihan',NULL,1,NULL,NULL,'2026-11-30 15:17:21','2026-11-30 15:17:24'),
(3,'BA-2011','Asep Saepudin','asep@smkit-baitulaziz.sch.id','$2y$12$47hmHwFJ11zuXG2x3SHFhe.ADAoz4yJmh7ijjBYX3/GLs98HRzH.W','pegawai','Staf tata usaha, pengelola aspirasi',2,1,NULL,NULL,'2026-11-30 15:17:21','2026-11-30 15:17:24'),
(4,'BA-2007','Yusuf Maulana','yusuf@smkit-baitulaziz.sch.id','$2y$12$VVf/ZHqn8vB9YUpJmT46SOPokZQp/NFuWrptJ.KyHYnKpI7E4kr72','pegawai','Koordinator sarana dan prasarana',1,1,NULL,NULL,'2026-11-30 15:17:22','2026-11-30 15:17:24'),
(5,'BA-2019','Hendra Gunawan','hendra@smkit-baitulaziz.sch.id','$2y$12$0bJ16Pq3nkePliyVzjujauX/iGSdBr9brhFDZCNOxVt/WQ7ip/Jtm','pegawai','Teknisi TIK',3,1,NULL,NULL,'2026-11-30 15:17:22','2026-11-30 15:17:24'),
(6,'BA-2002','Lilis Suryani','lilis@smkit-baitulaziz.sch.id','$2y$12$SwXatt/2nHQhmf/Wd..SWO2NZjvxVnwFQaqUSEl4gRJyS7pCSN2dq','pegawai','Kepala tata usaha',2,1,NULL,NULL,'2026-11-30 15:17:22','2026-11-30 15:17:24'),
(7,'BA-1001','Ahmad Fauzi','ahmad@smkit-baitulaziz.sch.id','$2y$12$.skGMlAGh4BykKt7TX.AjuvgHYg7uyU5pdhb5RlphjW550XzAgHJy','guru','Kepala sekolah (guru dengan tugas tambahan)',4,1,NULL,NULL,'2026-11-30 15:17:22','2026-11-30 15:17:24'),
(8,'BA-1004','Nur Aini','nur@smkit-baitulaziz.sch.id','$2y$12$gPurj/l50NwEUyusFv19EeFhZ6cqzM0R48kZmble9ocE.91ayr6XK','guru','Wakil kepala sekolah bidang sarana prasarana',4,1,NULL,NULL,'2026-11-30 15:17:22','2026-11-30 15:17:24');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pengguna_peran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna_peran` (
  `pengguna_id` bigint(20) unsigned NOT NULL,
  `peran_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`pengguna_id`,`peran_id`),
  KEY `pengguna_peran_peran_id_foreign` (`peran_id`),
  CONSTRAINT `pengguna_peran_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pengguna_peran_peran_id_foreign` FOREIGN KEY (`peran_id`) REFERENCES `peran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pengguna_peran` WRITE;
/*!40000 ALTER TABLE `pengguna_peran` DISABLE KEYS */;
INSERT INTO `pengguna_peran` VALUES
(1,1),
(2,1),
(3,1),
(3,2),
(4,1),
(4,3),
(5,1),
(5,3),
(6,1),
(6,3),
(7,1),
(7,4),
(8,1),
(8,4);
/*!40000 ALTER TABLE `pengguna_peran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `peran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `peran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(4) NOT NULL,
  `nama_peran` varchar(60) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `peran_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `peran` WRITE;
/*!40000 ALTER TABLE `peran` DISABLE KEYS */;
INSERT INTO `peran` VALUES
(1,'P','Penyampai'),
(2,'PG','Pengelola Aspirasi'),
(3,'UN','Unit Penanggung Jawab'),
(4,'PM','Pimpinan');
/*!40000 ALTER TABLE `peran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `riwayat_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_status` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `aspirasi_id` bigint(20) unsigned NOT NULL,
  `status_lama` enum('Diajukan','Perlu Klarifikasi','Diverifikasi','Ditolak','Ditugaskan','Diproses','Menunggu Keputusan','Dieskalasi','Selesai','Ditutup') DEFAULT NULL,
  `status_baru` enum('Diajukan','Perlu Klarifikasi','Diverifikasi','Ditolak','Ditugaskan','Diproses','Menunggu Keputusan','Dieskalasi','Selesai','Ditutup') NOT NULL,
  `pelaku_peran` varchar(4) NOT NULL,
  `pelaku_id` bigint(20) unsigned DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `riwayat_status_aspirasi_id_foreign` (`aspirasi_id`),
  KEY `riwayat_status_pelaku_id_foreign` (`pelaku_id`),
  KEY `riwayat_status_waktu_index` (`waktu`),
  CONSTRAINT `riwayat_status_aspirasi_id_foreign` FOREIGN KEY (`aspirasi_id`) REFERENCES `aspirasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `riwayat_status_pelaku_id_foreign` FOREIGN KEY (`pelaku_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=128 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `riwayat_status` WRITE;
/*!40000 ALTER TABLE `riwayat_status` DISABLE KEYS */;
INSERT INTO `riwayat_status` VALUES
(1,1,NULL,'Diajukan','P',1,'Aspirasi dikirim','2026-10-19 08:00:00'),
(2,2,NULL,'Diajukan','P',4,'Aspirasi dikirim','2026-10-19 08:10:00'),
(3,3,NULL,'Diajukan','P',8,'Aspirasi dikirim','2026-10-19 08:20:00'),
(4,4,NULL,'Diajukan','P',5,'Aspirasi dikirim','2026-10-19 08:30:00'),
(5,1,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi SAR-01 · urgensi Sedang','2026-10-19 09:00:00'),
(6,2,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi TIK-01 · urgensi Sedang','2026-10-19 09:10:00'),
(7,3,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi ADM-01 · urgensi Rendah','2026-10-19 09:20:00'),
(8,1,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Sarana dan Prasarana','2026-10-19 09:30:00'),
(9,4,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi TKB-01 · urgensi Rendah','2026-10-19 09:30:00'),
(10,2,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Teknologi Informasi','2026-10-19 09:40:00'),
(11,3,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Tata Usaha','2026-10-19 09:50:00'),
(12,4,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Pimpinan','2026-10-19 10:00:00'),
(13,1,'Ditugaskan','Diproses','UN',4,'Tindak lanjut dimulai','2026-10-20 08:00:00'),
(14,2,'Ditugaskan','Diproses','UN',5,'Tindak lanjut dimulai','2026-10-20 08:10:00'),
(15,3,'Ditugaskan','Diproses','UN',6,'Tindak lanjut dimulai','2026-10-20 08:20:00'),
(16,4,'Ditugaskan','Diproses','PM',7,'Tindak lanjut dimulai','2026-10-20 08:30:00'),
(17,1,'Diproses','Selesai','UN',4,'Tindak lanjut selesai, bukti dicatat','2026-10-22 10:00:00'),
(18,2,'Diproses','Selesai','UN',5,'Tindak lanjut selesai, bukti dicatat','2026-10-22 10:10:00'),
(19,3,'Diproses','Selesai','UN',6,'Tindak lanjut selesai, bukti dicatat','2026-10-22 10:20:00'),
(20,4,'Diproses','Selesai','PM',7,'Tindak lanjut selesai, bukti dicatat','2026-10-22 10:30:00'),
(21,1,'Selesai','Ditutup','P',1,'Dikonfirmasi penyampai · kepuasan 4/5','2026-10-22 13:00:00'),
(22,2,'Selesai','Ditutup','P',4,'Dikonfirmasi penyampai · kepuasan 3/5','2026-10-22 13:10:00'),
(23,3,'Selesai','Ditutup','P',8,'Dikonfirmasi penyampai · kepuasan 5/5','2026-10-22 13:20:00'),
(24,4,'Selesai','Ditutup','P',5,'Dikonfirmasi penyampai · kepuasan 4/5','2026-10-22 13:30:00'),
(25,5,NULL,'Diajukan','P',6,'Aspirasi dikirim','2026-10-29 08:31:00'),
(26,5,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi TKB-02 · urgensi Rendah','2026-10-29 09:31:00'),
(27,5,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Pimpinan','2026-10-29 10:01:00'),
(28,5,'Ditugaskan','Diproses','PM',7,'Tindak lanjut dimulai','2026-10-30 08:31:00'),
(29,5,'Diproses','Selesai','PM',7,'Tindak lanjut selesai, bukti dicatat','2026-11-04 10:31:00'),
(30,6,NULL,'Diajukan','P',7,'Aspirasi dikirim','2026-11-10 08:04:00'),
(31,7,NULL,'Diajukan','P',2,'Aspirasi dikirim','2026-11-10 08:14:00'),
(32,8,NULL,'Diajukan','P',4,'Aspirasi dikirim','2026-11-10 08:24:00'),
(33,9,NULL,'Diajukan','P',NULL,'Aspirasi dikirim dengan mode anonim','2026-11-10 08:35:00'),
(34,6,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi SAR-02 · urgensi Sedang','2026-11-10 09:04:00'),
(35,7,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi TIK-01 · urgensi Sedang','2026-11-10 09:14:00'),
(36,8,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi ADM-03 · urgensi Sedang','2026-11-10 09:24:00'),
(37,6,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Sarana dan Prasarana','2026-11-10 09:34:00'),
(38,9,'Diajukan','Diverifikasi','PM',7,'Diklasifikasi TKB-03 · urgensi Sedang','2026-11-10 09:35:00'),
(39,9,'Diverifikasi','Ditugaskan','PM',7,'Subkategori sensitif diteruskan langsung ke Pimpinan','2026-11-10 09:35:00'),
(40,7,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Teknologi Informasi','2026-11-10 09:44:00'),
(41,8,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Tata Usaha','2026-11-10 09:54:00'),
(42,6,'Ditugaskan','Diproses','UN',4,'Tindak lanjut dimulai','2026-11-11 08:04:00'),
(43,7,'Ditugaskan','Diproses','UN',5,'Tindak lanjut dimulai','2026-11-11 08:14:00'),
(44,8,'Ditugaskan','Diproses','UN',6,'Tindak lanjut dimulai','2026-11-11 08:24:00'),
(45,9,'Ditugaskan','Diproses','PM',7,'Tindak lanjut dimulai','2026-11-11 08:35:00'),
(46,5,'Selesai','Ditutup','SYS',NULL,'Ditutup otomatis: tujuh hari tanpa tanggapan penyampai','2026-11-16 10:04:00'),
(47,10,NULL,'Diajukan','P',7,'Aspirasi dikirim','2026-11-18 09:10:00'),
(48,11,NULL,'Diajukan','P',NULL,'Aspirasi dikirim dengan mode anonim','2026-11-18 09:11:00'),
(49,10,'Diajukan','Ditolak','PG',3,'Di luar cakupan: menyangkut kegiatan kesiswaan. Silakan sampaikan kepada wakil kepala sekolah bidang kesiswaan.','2026-11-18 10:40:00'),
(50,11,'Diajukan','Ditolak','PG',3,'Di luar cakupan: kantin dikelola koperasi sekolah. Aspirasi sudah diteruskan secara lisan kepada pengurus koperasi.','2026-11-18 10:41:00'),
(51,6,'Diproses','Dieskalasi','SYS',NULL,'Tenggat SLA terlampaui','2026-11-20 08:01:00'),
(52,7,'Diproses','Dieskalasi','SYS',NULL,'Tenggat SLA terlampaui','2026-11-20 08:01:00'),
(53,8,'Diproses','Dieskalasi','SYS',NULL,'Tenggat SLA terlampaui','2026-11-20 08:01:00'),
(54,9,'Diproses','Dieskalasi','SYS',NULL,'Tenggat SLA terlampaui','2026-11-20 08:01:00'),
(55,12,NULL,'Diajukan','P',NULL,'Aspirasi dikirim dengan mode anonim','2026-11-20 08:01:00'),
(56,13,NULL,'Diajukan','P',1,'Aspirasi dikirim','2026-11-20 08:11:00'),
(57,14,NULL,'Diajukan','P',NULL,'Aspirasi dikirim dengan mode anonim','2026-11-20 08:21:00'),
(58,15,NULL,'Diajukan','P',2,'Aspirasi dikirim','2026-11-20 08:32:00'),
(59,12,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi SAR-02 · urgensi Sedang','2026-11-20 09:01:00'),
(60,13,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi TIK-02 · urgensi Sedang','2026-11-20 09:11:00'),
(61,14,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi ADM-02 · urgensi Rendah','2026-11-20 09:21:00'),
(62,12,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Sarana dan Prasarana','2026-11-20 09:31:00'),
(63,15,'Diajukan','Diverifikasi','PM',7,'Diklasifikasi KPG-08 · urgensi Sedang','2026-11-20 09:32:00'),
(64,15,'Diverifikasi','Ditugaskan','PM',7,'Subkategori sensitif diteruskan langsung ke Pimpinan','2026-11-20 09:32:00'),
(65,13,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Teknologi Informasi','2026-11-20 09:41:00'),
(66,14,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Tata Usaha','2026-11-20 09:51:00'),
(67,12,'Ditugaskan','Diproses','UN',4,'Tindak lanjut dimulai','2026-11-23 08:01:00'),
(68,16,NULL,'Diajukan','P',8,'Aspirasi dikirim','2026-11-23 08:05:00'),
(69,13,'Ditugaskan','Diproses','UN',5,'Tindak lanjut dimulai','2026-11-23 08:11:00'),
(70,17,NULL,'Diajukan','P',7,'Aspirasi dikirim','2026-11-23 08:15:00'),
(71,14,'Ditugaskan','Diproses','UN',6,'Tindak lanjut dimulai','2026-11-23 08:21:00'),
(72,18,NULL,'Diajukan','P',3,'Aspirasi dikirim','2026-11-23 08:25:00'),
(73,15,'Ditugaskan','Diproses','PM',7,'Tindak lanjut dimulai','2026-11-23 08:32:00'),
(74,16,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi SAR-04 · urgensi Rendah','2026-11-23 09:05:00'),
(75,17,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi TIK-02 · urgensi Sedang','2026-11-23 09:15:00'),
(76,18,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi KPG-03 · urgensi Rendah','2026-11-23 09:25:00'),
(77,16,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Sarana dan Prasarana','2026-11-23 09:35:00'),
(78,17,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Teknologi Informasi','2026-11-23 09:45:00'),
(79,18,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Tata Usaha','2026-11-23 09:55:00'),
(80,19,NULL,'Diajukan','P',5,'Aspirasi dikirim','2026-11-24 08:02:00'),
(81,16,'Ditugaskan','Diproses','UN',4,'Tindak lanjut dimulai','2026-11-24 08:05:00'),
(82,20,NULL,'Diajukan','P',NULL,'Aspirasi dikirim dengan mode anonim','2026-11-24 08:12:00'),
(83,17,'Ditugaskan','Diproses','UN',5,'Tindak lanjut dimulai','2026-11-24 08:15:00'),
(84,21,NULL,'Diajukan','P',2,'Aspirasi dikirim','2026-11-24 08:22:00'),
(85,18,'Ditugaskan','Diproses','UN',6,'Tindak lanjut dimulai','2026-11-24 08:25:00'),
(86,22,NULL,'Diajukan','P',NULL,'Aspirasi dikirim dengan mode anonim','2026-11-24 08:33:00'),
(87,19,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi SAR-03 · urgensi Sedang','2026-11-24 09:02:00'),
(88,20,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi TIK-03 · urgensi Rendah','2026-11-24 09:12:00'),
(89,21,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi ADM-03 · urgensi Sedang','2026-11-24 09:22:00'),
(90,19,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Sarana dan Prasarana','2026-11-24 09:32:00'),
(91,22,'Diajukan','Diverifikasi','PM',7,'Diklasifikasi KPG-04 · urgensi Sedang','2026-11-24 09:33:00'),
(92,22,'Diverifikasi','Ditugaskan','PM',7,'Subkategori sensitif diteruskan langsung ke Pimpinan','2026-11-24 09:33:00'),
(93,20,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Teknologi Informasi','2026-11-24 09:42:00'),
(94,21,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Tata Usaha','2026-11-24 09:52:00'),
(95,19,'Ditugaskan','Diproses','UN',4,'Tindak lanjut dimulai','2026-11-25 08:02:00'),
(96,23,NULL,'Diajukan','P',6,'Aspirasi dikirim','2026-11-25 08:03:00'),
(97,20,'Ditugaskan','Diproses','UN',5,'Tindak lanjut dimulai','2026-11-25 08:12:00'),
(98,24,NULL,'Diajukan','P',3,'Aspirasi dikirim','2026-11-25 08:13:00'),
(99,21,'Ditugaskan','Diproses','UN',6,'Tindak lanjut dimulai','2026-11-25 08:22:00'),
(100,25,NULL,'Diajukan','P',1,'Aspirasi dikirim','2026-11-25 08:23:00'),
(101,22,'Ditugaskan','Diproses','PM',7,'Tindak lanjut dimulai','2026-11-25 08:33:00'),
(102,26,NULL,'Diajukan','P',3,'Aspirasi dikirim','2026-11-25 08:34:00'),
(103,23,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi KBR-01 · urgensi Rendah','2026-11-25 09:03:00'),
(104,24,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi TIK-02 · urgensi Sedang','2026-11-25 09:13:00'),
(105,25,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi KPG-02 · urgensi Rendah','2026-11-25 09:23:00'),
(106,23,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Sarana dan Prasarana','2026-11-25 09:33:00'),
(107,26,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi TKB-01 · urgensi Rendah','2026-11-25 09:34:00'),
(108,24,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Teknologi Informasi','2026-11-25 09:43:00'),
(109,25,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Tata Usaha','2026-11-25 09:53:00'),
(110,26,'Diverifikasi','Ditugaskan','PG',3,'Ditugaskan ke unit Pimpinan','2026-11-25 10:04:00'),
(111,16,'Diproses','Menunggu Keputusan','UN',4,'Penggantian membutuhkan anggaran di luar rencana tahun berjalan.','2026-11-25 10:05:00'),
(112,17,'Diproses','Menunggu Keputusan','UN',5,'Pengadaan komputer baru memerlukan persetujuan anggaran kepala sekolah.','2026-11-25 10:15:00'),
(113,18,'Diproses','Menunggu Keputusan','UN',6,'Penyediaan ruang baru memerlukan keputusan kebijakan dan anggaran pimpinan.','2026-11-25 10:25:00'),
(114,27,NULL,'Diajukan','P',NULL,'Aspirasi dikirim dengan mode anonim','2026-11-26 09:12:00'),
(115,28,NULL,'Diajukan','P',4,'Aspirasi dikirim','2026-11-26 09:13:00'),
(116,29,NULL,'Diajukan','P',5,'Aspirasi dikirim','2026-11-26 09:44:00'),
(117,30,NULL,'Diajukan','P',6,'Aspirasi dikirim','2026-11-26 09:45:00'),
(118,27,'Diajukan','Perlu Klarifikasi','PG',3,'Mohon sebutkan nomor inventaris laptop dan waktu terakhir laptop terlihat.','2026-11-26 10:42:00'),
(119,28,'Diajukan','Perlu Klarifikasi','PG',3,'Mohon sebutkan tanggal penyerahan berkas dan nomor SK kenaikan gaji berkala terakhir.','2026-11-26 10:43:00'),
(120,29,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi AMN-01 · urgensi Sedang','2026-11-27 09:44:00'),
(121,30,'Diajukan','Diverifikasi','PG',3,'Diklasifikasi SAR-01 · urgensi Sedang','2026-11-27 09:45:00'),
(122,12,'Diproses','Selesai','UN',4,'Tindak lanjut selesai, bukti dicatat','2026-11-27 11:01:00'),
(123,13,'Diproses','Selesai','UN',5,'Tindak lanjut selesai, bukti dicatat','2026-11-27 11:11:00'),
(124,14,'Diproses','Selesai','UN',6,'Tindak lanjut selesai, bukti dicatat','2026-11-27 11:21:00'),
(125,15,'Diproses','Selesai','PM',7,'Tindak lanjut selesai, bukti dicatat','2026-11-27 11:32:00'),
(126,31,NULL,'Diajukan','P',NULL,'Aspirasi dikirim dengan mode anonim','2026-11-30 14:07:22'),
(127,32,NULL,'Diajukan','P',8,'Aspirasi dikirim','2026-11-30 14:47:22');
/*!40000 ALTER TABLE `riwayat_status` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `subkategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subkategori` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(6) NOT NULL,
  `kategori_id` bigint(20) unsigned NOT NULL,
  `nama` varchar(120) NOT NULL,
  `unit_default_id` bigint(20) unsigned NOT NULL,
  `urgensi_default` enum('Tinggi','Sedang','Rendah') NOT NULL DEFAULT 'Sedang',
  `sensitif` tinyint(1) NOT NULL DEFAULT 0,
  `keselamatan` tinyint(1) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subkategori_kode_unique` (`kode`),
  KEY `subkategori_kategori_id_foreign` (`kategori_id`),
  KEY `subkategori_unit_default_id_foreign` (`unit_default_id`),
  CONSTRAINT `subkategori_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`),
  CONSTRAINT `subkategori_unit_default_id_foreign` FOREIGN KEY (`unit_default_id`) REFERENCES `unit` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `subkategori` WRITE;
/*!40000 ALTER TABLE `subkategori` DISABLE KEYS */;
INSERT INTO `subkategori` VALUES
(1,'SAR-01',1,'Ruang kelas dan perabot',1,'Sedang',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(2,'SAR-02',1,'Laboratorium dan peralatan praktik',1,'Sedang',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(3,'SAR-03',1,'Toilet dan air bersih',1,'Sedang',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(4,'SAR-04',1,'Ruang guru dan ruang kerja',1,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(5,'KBR-01',2,'Kebersihan area',1,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(6,'KBR-02',2,'Pengelolaan sampah',1,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(7,'KBR-03',2,'Taman dan area terbuka',1,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(8,'AMN-01',3,'Akses dan kunci ruang',1,'Sedang',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(9,'AMN-02',3,'Kehilangan barang',1,'Sedang',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(10,'AMN-03',3,'Parkir',1,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(11,'AMN-04',3,'Bahaya kelistrikan',1,'Tinggi',0,1,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(12,'AMN-05',3,'Kerusakan struktur bangunan',1,'Tinggi',0,1,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(13,'AMN-06',3,'Kondisi darurat dan kesehatan kerja',1,'Tinggi',0,1,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(14,'ADM-01',4,'Persuratan',2,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(15,'ADM-02',4,'Administrasi kepegawaian',2,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(16,'ADM-03',4,'Layanan keuangan internal',2,'Sedang',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(17,'TIK-01',5,'Jaringan internet',3,'Sedang',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(18,'TIK-02',5,'Komputer dan proyektor',3,'Sedang',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(19,'TIK-03',5,'Akun aplikasi sekolah',3,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(20,'KPG-01',6,'Jadwal dan beban kerja',2,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(21,'KPG-02',6,'Pengembangan kompetensi',2,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(22,'KPG-03',6,'Fasilitas kesejahteraan',2,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(23,'KPG-04',6,'Hak dan kesejahteraan kepegawaian',4,'Sedang',1,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(24,'KPG-08',6,'Hubungan kerja dan perlakuan',4,'Sedang',1,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(25,'TKB-01',7,'Usulan kebijakan atau prosedur',4,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(26,'TKB-02',7,'Komunikasi internal',4,'Rendah',0,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20'),
(27,'TKB-03',7,'Dugaan pelanggaran kebijakan internal',4,'Sedang',1,0,1,'2026-11-30 15:17:20','2026-11-30 15:17:20');
/*!40000 ALTER TABLE `subkategori` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `survei_kepuasan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `survei_kepuasan` (
  `aspirasi_id` bigint(20) unsigned NOT NULL,
  `skor` tinyint(3) unsigned NOT NULL,
  `komentar` text DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`aspirasi_id`),
  CONSTRAINT `survei_kepuasan_aspirasi_id_foreign` FOREIGN KEY (`aspirasi_id`) REFERENCES `aspirasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `survei_kepuasan` WRITE;
/*!40000 ALTER TABLE `survei_kepuasan` DISABLE KEYS */;
INSERT INTO `survei_kepuasan` VALUES
(1,4,'Terima kasih, sudah ditangani.','2026-10-22 13:00:00'),
(2,3,'Terima kasih, sudah ditangani.','2026-10-22 13:10:00'),
(3,5,'Terima kasih, sudah ditangani.','2026-10-22 13:20:00'),
(4,4,'Terima kasih, sudah ditangani.','2026-10-22 13:30:00');
/*!40000 ALTER TABLE `survei_kepuasan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tindak_lanjut`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tindak_lanjut` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `aspirasi_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned DEFAULT NULL,
  `pengguna_id` bigint(20) unsigned DEFAULT NULL,
  `jenis` enum('Progres','Permintaan keputusan','Penyelesaian') NOT NULL,
  `catatan` text NOT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `bukti_nama` varchar(200) DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `tindak_lanjut_aspirasi_id_foreign` (`aspirasi_id`),
  KEY `tindak_lanjut_unit_id_foreign` (`unit_id`),
  KEY `tindak_lanjut_pengguna_id_foreign` (`pengguna_id`),
  CONSTRAINT `tindak_lanjut_aspirasi_id_foreign` FOREIGN KEY (`aspirasi_id`) REFERENCES `aspirasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tindak_lanjut_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tindak_lanjut_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `unit` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tindak_lanjut` WRITE;
/*!40000 ALTER TABLE `tindak_lanjut` DISABLE KEYS */;
INSERT INTO `tindak_lanjut` VALUES
(1,1,1,4,'Progres','Teknisi sarpras sudah mengecek ke lokasi.',NULL,NULL,'2026-10-20 11:00:00'),
(2,2,3,5,'Progres','Teknisi TIK sudah mendiagnosis masalah.',NULL,NULL,'2026-10-20 11:10:00'),
(3,3,2,6,'Progres','Bagian tata usaha sedang memeriksa berkas terkait.',NULL,NULL,'2026-10-20 11:20:00'),
(4,4,4,7,'Progres','Pimpinan sudah membahas dalam rapat koordinasi.',NULL,NULL,'2026-10-20 11:30:00'),
(5,1,1,4,'Penyelesaian','Perbaikan selesai dan sudah dicek ulang.','bukti/2026/10/9c351043-1c5d-4ef7-838d-42bc9dd50905.jpg','bukti_sar-01.jpg','2026-10-22 10:00:00'),
(6,2,3,5,'Penyelesaian','Perangkat sudah diperbaiki dan diuji.','bukti/2026/10/426bfa91-2e93-4737-9361-20a2b7af5d47.jpg','bukti_tik-01.jpg','2026-10-22 10:10:00'),
(7,3,2,6,'Penyelesaian','Berkas sudah diproses dan diserahkan.','bukti/2026/10/e17e51a7-2c30-4256-b1b5-2ee8e391b8f7.jpg','bukti_adm-01.jpg','2026-10-22 10:20:00'),
(8,4,4,7,'Penyelesaian','Keputusan pimpinan sudah disampaikan dalam rapat dinas.','bukti/2026/10/3eabb189-0f85-4c77-8098-e142d8b9c0f3.jpg','bukti_tkb-01.jpg','2026-10-22 10:30:00'),
(9,5,4,7,'Penyelesaian','Keputusan pimpinan sudah disampaikan dalam rapat dinas.','bukti/2026/11/05a66783-bc21-4460-989d-cfd38e9569ee.jpg','bukti_tkb-02.jpg','2026-11-04 10:31:00'),
(10,6,1,4,'Progres','Teknisi sarpras sudah mengecek ke lokasi.',NULL,NULL,'2026-11-16 10:04:00'),
(11,7,3,5,'Progres','Teknisi TIK sudah mendiagnosis masalah.',NULL,NULL,'2026-11-16 10:14:00'),
(12,8,2,6,'Progres','Bagian tata usaha sedang memeriksa berkas terkait.',NULL,NULL,'2026-11-16 10:24:00'),
(13,9,4,7,'Progres','Pimpinan sudah membahas dalam rapat koordinasi.',NULL,NULL,'2026-11-16 10:35:00'),
(14,12,1,4,'Progres','Teknisi sarpras sudah mengecek ke lokasi.',NULL,NULL,'2026-11-24 10:01:00'),
(15,13,3,5,'Progres','Teknisi TIK sudah mendiagnosis masalah.',NULL,NULL,'2026-11-24 10:11:00'),
(16,14,2,6,'Progres','Bagian tata usaha sedang memeriksa berkas terkait.',NULL,NULL,'2026-11-24 10:21:00'),
(17,15,4,7,'Progres','Pimpinan sudah membahas dalam rapat koordinasi.',NULL,NULL,'2026-11-24 10:32:00'),
(18,16,1,4,'Permintaan keputusan','Penggantian membutuhkan anggaran di luar rencana tahun berjalan.',NULL,NULL,'2026-11-25 10:05:00'),
(19,17,3,5,'Permintaan keputusan','Pengadaan komputer baru memerlukan persetujuan anggaran kepala sekolah.',NULL,NULL,'2026-11-25 10:15:00'),
(20,18,2,6,'Permintaan keputusan','Penyediaan ruang baru memerlukan keputusan kebijakan dan anggaran pimpinan.',NULL,NULL,'2026-11-25 10:25:00'),
(21,19,1,4,'Progres','Teknisi sarpras sudah mengecek ke lokasi.',NULL,NULL,'2026-11-26 10:02:00'),
(22,20,3,5,'Progres','Teknisi TIK sudah mendiagnosis masalah.',NULL,NULL,'2026-11-26 10:12:00'),
(23,21,2,6,'Progres','Bagian tata usaha sedang memeriksa berkas terkait.',NULL,NULL,'2026-11-26 10:22:00'),
(24,22,4,7,'Progres','Pimpinan sudah membahas dalam rapat koordinasi.',NULL,NULL,'2026-11-26 10:33:00'),
(25,12,1,4,'Penyelesaian','Perbaikan selesai dan sudah dicek ulang.','bukti/2026/11/89a95129-f4c2-4b81-bd17-991aadac456d.jpg','bukti_sar-02.jpg','2026-11-27 11:01:00'),
(26,13,3,5,'Penyelesaian','Perangkat sudah diperbaiki dan diuji.','bukti/2026/11/39b9b0c2-0117-438d-840b-21fd38efb46b.jpg','bukti_tik-02.jpg','2026-11-27 11:11:00'),
(27,14,2,6,'Penyelesaian','Berkas sudah diproses dan diserahkan.','bukti/2026/11/e279f886-d5a5-47f7-8132-d7e3e75321bb.jpg','bukti_adm-02.jpg','2026-11-27 11:21:00'),
(28,15,4,7,'Penyelesaian','Keputusan pimpinan sudah disampaikan dalam rapat dinas.','bukti/2026/11/c8f192ca-cc9a-4f71-894f-68ca8acaf5c1.jpg','bukti_kpg-08.jpg','2026-11-27 11:32:00');
/*!40000 ALTER TABLE `tindak_lanjut` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `unit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `unit` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `koordinator_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unit_kode_unique` (`kode`),
  KEY `unit_koordinator_id_foreign` (`koordinator_id`),
  CONSTRAINT `unit_koordinator_id_foreign` FOREIGN KEY (`koordinator_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `unit` WRITE;
/*!40000 ALTER TABLE `unit` DISABLE KEYS */;
INSERT INTO `unit` VALUES
(1,'SAR','Sarana dan Prasarana',4,'2026-11-30 15:17:20','2026-11-30 15:17:22'),
(2,'TU','Tata Usaha',6,'2026-11-30 15:17:20','2026-11-30 15:17:22'),
(3,'TIK','Teknologi Informasi',5,'2026-11-30 15:17:20','2026-11-30 15:17:22'),
(4,'PIM','Pimpinan',7,'2026-11-30 15:17:20','2026-11-30 15:17:22');
/*!40000 ALTER TABLE `unit` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

